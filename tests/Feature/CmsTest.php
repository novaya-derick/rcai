<?php

namespace Tests\Feature;

use App\Livewire\Admin;
use App\Livewire\Auth\Login;
use App\Livewire\ContactForm;
use App\Models\ContentBlock;
use App\Models\Message;
use App\Models\Page;
use App\Models\PageBlock;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_render_seeded_content(): void
    {
        foreach (array_keys(config('cms.pages')) as $p) {
            $this->get($p === 'home' ? '/' : "/$p")->assertOk();
        }
        $this->get('/')->assertSee('Transforming semi-arid farming');
    }

    public function test_admin_requires_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_login(): void
    {
        Livewire::test(Login::class)->set('email', 'admin@rcai.test')->set('password', 'password-123')->call('login')->assertRedirect(route('admin.dashboard'));
        Livewire::test(Login::class)->set('email', 'admin@rcai.test')->set('password', 'bad')->call('login')->assertHasErrors('email');
    }

    public function test_contact_form_saves_message(): void
    {
        Livewire::test(ContactForm::class)->set('name', 'QA')->set('contact', 'qa@example.com')->set('message', 'Hello there')->call('submit')->assertHasNoErrors();
        $this->assertSame(1, Message::count());
        Livewire::test(ContactForm::class)->call('submit')->assertHasErrors(['name', 'contact', 'message']);
    }

    public function test_content_editing_flow(): void
    {
        $this->actingAs(User::first());
        $this->get('/admin')->assertOk();
        $this->get('/admin/blocks')->assertOk();
        $this->get('/admin/content')->assertNotFound();
        $this->get('/admin/content/home')->assertNotFound();

        foreach (array_keys(config('cms.pages')) as $p) {
            $this->get("/admin/pages?edit=$p")->assertOk();
        }

        // Edit the Home Hero block via BlockEditor
        $hero = ContentBlock::where('type', 'hero')->firstOrFail();
        Livewire::test(Admin\BlockEditor::class)
            ->dispatch('open-block-editor', blockId: $hero->id)
            ->set('data.title', 'QA headline')
            ->call('save')
            ->assertDispatched('block-saved');
        $this->get('/')->assertSee('QA headline');

        // Add, hide, reorder, and delete a block on Home page
        $home = Page::where('slug', 'home')->firstOrFail();
        Livewire::test(Admin\BlockEditor::class)
            ->dispatch('open-block-editor', type: 'facts', pageId: $home->id, isReusable: false)
            ->set('name', 'Extra Facts')
            ->set('data.items.0.title', '1,000')
            ->set('data.items.0.body', 'QA fact')
            ->call('save')
            ->assertHasNoErrors();
        $this->get('/')->assertSee('QA fact');

        $pb = PageBlock::where('page_id', $home->id)->latest('id')->firstOrFail();
        Livewire::test(Admin\Pages::class)
            ->call('edit', $home->id)
            ->call('toggleBlock', $pb->id);
        $this->get('/')->assertDontSee('QA fact');

        Livewire::test(Admin\Pages::class)
            ->call('edit', $home->id)
            ->call('moveBlock', $pb->id, 'up')
            ->call('removeBlock', $pb->id);
        $this->assertNull(ContentBlock::find($pb->content_block_id));
    }

    public function test_sdg_tags_support_links_opening_in_new_tab(): void
    {
        $this->actingAs(User::first());

        // Legacy comma-separated value still loads as plain tags
        $this->assertSame('SDG 1', Setting::tags('sdg_tags')[0]['label']);

        Livewire::test(Admin\Settings::class)
            ->call('addTag', 'sdg_tags')
            ->set('tagLists.sdg_tags.3.label', 'SDG 13')
            ->set('tagLists.sdg_tags.3.url', 'https://sdgs.un.org/goals/goal13')
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/')
            ->assertSee('href="https://sdgs.un.org/goals/goal13" target="_blank" rel="noopener noreferrer">SDG 13</a>', false)
            ->assertSee('<span>SDG 1</span>', false);

        Livewire::test(Admin\Settings::class)
            ->set('tagLists.sdg_tags.0.url', 'javascript:alert(1)')
            ->call('save')
            ->assertHasErrors('tagLists.sdg_tags.0.url');
    }

    public function test_settings_messages_account(): void
    {
        $this->actingAs(User::first());
        Livewire::test(Admin\Settings::class)
            ->set('values.phone', '+255 700 000 000')
            ->set('values.whatsapp', '+255 711 222 333')
            ->call('save')->assertHasNoErrors();
        $this->assertSame('+255 700 000 000', Setting::get('phone'));
        $this->get('/contact')->assertSee('+255 700 000 000');
        $this->get('/')->assertSee('https://wa.me/255711222333', false);

        $m = Message::create(['name' => 'A', 'contact' => 'a@b.co', 'topic' => 'Other', 'message' => 'hello world']);
        $this->get('/admin/messages')->assertOk();
        Livewire::test(Admin\Messages::class)->call('open', $m->id)->call('delete', $m->id);
        $this->assertSame(0, Message::count());

        $this->get('/admin/settings')->assertOk();
        $this->get('/admin/account')->assertOk();
        Livewire::test(Admin\Account::class)->set('current_password', 'password-123')->set('password', 'newpass123')->set('password_confirmation', 'newpass123')->call('savePassword')->assertHasNoErrors();
    }
}
