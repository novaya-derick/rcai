<?php

namespace Tests\Feature;

use App\Livewire\Admin;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PagesAndPostsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_pages_and_posts_require_authentication_and_permission(): void
    {
        $this->get('/admin/pages')->assertRedirect('/login');
        $this->get('/admin/posts')->assertRedirect('/login');

        $plainUser = User::factory()->create();
        $this->actingAs($plainUser);
        $this->get('/admin/pages')->assertForbidden();
        $this->get('/admin/posts')->assertForbidden();

        Permission::findOrCreate('manage content');
        $plainUser->givePermissionTo('manage content');
        $this->get('/admin/pages')->assertOk();
        $this->get('/admin/posts')->assertOk();
    }

    public function test_admin_pages_crud_and_public_rendering(): void
    {
        Storage::fake('public');
        $this->actingAs(User::first());

        // Create a published page shown in the menu
        Livewire::test(Admin\Pages::class)
            ->call('create')
            ->set('form.title', 'Annual Report')
            ->set('form.excerpt', 'Summary of 2026.')
            ->set('form.body', "First paragraph.\n\nSecond paragraph.")
            ->set('form.status', 'published')
            ->set('form.show_in_menu', true)
            ->set('form.sort', 5)
            ->set('featured', UploadedFile::fake()->image('report.jpg'))
            ->call('save')
            ->assertHasNoErrors();

        $page = Page::where('slug', 'annual-report')->firstOrFail();
        $this->assertTrue($page->hasMedia('featured'));

        // Public page & menu link render
        $this->get('/')->assertSee('Annual Report');
        $this->get('/annual-report')
            ->assertOk()
            ->assertSee('Annual Report')
            ->assertSee('Summary of 2026.')
            ->assertSee('First paragraph.')
            ->assertSee('Second paragraph.');

        // Reserved slug validation
        Livewire::test(Admin\Pages::class)
            ->call('create')
            ->set('form.title', 'About Copy')
            ->set('form.slug', 'about')
            ->call('save')
            ->assertHasErrors('form.slug');

        // Edit to draft & remove image
        Livewire::test(Admin\Pages::class)
            ->call('edit', $page->id)
            ->call('removeImage')
            ->set('form.status', 'draft')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertFalse($page->fresh()->hasMedia('featured'));
        $this->get('/annual-report')->assertNotFound();

        // Delete
        Livewire::test(Admin\Pages::class)
            ->call('delete', $page->id);
        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }

    public function test_built_in_pages_are_synced_and_manageable_on_pages_screen(): void
    {
        $this->actingAs(User::first());

        $this->assertSame(6, Page::count());

        $home = Page::where('slug', 'home')->firstOrFail();
        $this->assertSame(4, $home->pageBlocks()->count());
        $this->assertStringContainsString('Transforming semi-arid farming', (string) $home->body);

        // Editing a built-in page shows its Page Blocks builder and locked URL
        $this->get('/admin/pages?edit=home')
            ->assertOk()
            ->assertSee('Page blocks')
            ->assertSee('Home Hero')
            ->assertSee('Built-in page URL is locked.');

        // Built-in page slug cannot be changed and cannot be deleted
        Livewire::test(Admin\Pages::class)
            ->call('edit', $home->id)
            ->set('form.slug', 'changed-home')
            ->call('save')
            ->assertHasNoErrors();
        $this->assertSame('home', $home->fresh()->slug);

        Livewire::test(Admin\Pages::class)
            ->call('delete', $home->id)
            ->assertForbidden();

        // Public nav does not duplicate built-in menu entries
        $html = $this->get('/')->assertOk()->getContent();
        preg_match('/<nav class="desk" aria-label="Main">.*?<\/nav>/s', $html, $m);
        $this->assertSame(1, substr_count($m[0] ?? '', '>About<'));
        $this->assertStringContainsString('id="mobile-menu"', $html);
        $this->assertStringContainsString('id="nav-toggle"', $html);

        // Unchecking show_in_footer removes the page from footer Explore while keeping it in the header menu
        Livewire::test(Admin\Pages::class)
            ->call('edit', $home->id)
            ->set('form.show_in_footer', false)
            ->call('save')
            ->assertHasNoErrors();

        $afterHtml = $this->get('/')->assertOk()->getContent();
        preg_match('/<footer>.*?<\/footer>/s', $afterHtml, $fm);
        $this->assertStringNotContainsString('>Home<', $fm[0] ?? '');

        // Other pages (e.g. about) show the delete option and can be deleted
        $about = Page::where('slug', 'about')->firstOrFail();
        $this->get('/admin/pages')->assertSee('title="Delete page"', false);
        Livewire::test(Admin\Pages::class)->call('delete', $about->id);
        $this->assertDatabaseMissing('pages', ['id' => $about->id]);
    }

    public function test_admin_posts_crud_and_blog_rendering(): void
    {
        Storage::fake('public');
        $admin = User::first();
        $this->actingAs($admin);

        // Create published post
        Livewire::test(Admin\Posts::class)
            ->call('create')
            ->set('form.title', 'Harvest Update')
            ->set('form.excerpt', 'Record sunflower yields.')
            ->set('form.body', "Paragraph one.\n\nParagraph two.")
            ->set('form.status', 'published')
            ->set('form.published_at', now()->subMinute()->format('Y-m-d\TH:i'))
            ->set('cover', UploadedFile::fake()->image('harvest.jpg'))
            ->call('save')
            ->assertHasNoErrors();

        $post = Post::where('slug', 'harvest-update')->firstOrFail();
        $this->assertSame($admin->id, $post->user_id);
        $this->assertTrue($post->hasMedia('cover'));

        // Blog nav link appears when published posts exist
        $this->get('/')->assertSee(route('blog'));
        $this->get('/blog')->assertOk()->assertSee('Harvest Update')->assertSee('Record sunflower yields.');
        $this->get('/blog/harvest-update')
            ->assertOk()
            ->assertSee('Harvest Update')
            ->assertSee('Paragraph one.')
            ->assertSee($admin->name);

        // Draft post is not visible publicly
        Livewire::test(Admin\Posts::class)
            ->call('create')
            ->set('form.title', 'Secret Draft')
            ->set('form.status', 'draft')
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/blog')->assertDontSee('Secret Draft');
        $this->get('/blog/secret-draft')->assertNotFound();

        // Remove cover image and delete published post
        Livewire::test(Admin\Posts::class)
            ->call('edit', $post->id)
            ->call('removeImage')
            ->set('form.title', 'Harvest Update Edited')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertFalse($post->fresh()->hasMedia('cover'));
        $this->get('/blog/harvest-update')->assertSee('Harvest Update Edited');

        Livewire::test(Admin\Posts::class)->call('delete', $post->id);
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }
}
