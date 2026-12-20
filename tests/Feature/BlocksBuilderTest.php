<?php

namespace Tests\Feature;

use App\Livewire\Admin;
use App\Models\ContentBlock;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class BlocksBuilderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_blocks_library_requires_auth_and_permission(): void
    {
        $this->get('/admin/blocks')->assertRedirect('/login');

        $user = User::factory()->create();
        $this->actingAs($user);
        $this->get('/admin/blocks')->assertForbidden();

        Permission::findOrCreate('manage content');
        $user->givePermissionTo('manage content');
        $this->get('/admin/blocks')->assertOk();
    }

    public function test_reusable_block_can_be_synced_or_customized_per_page(): void
    {
        $this->actingAs(User::first());

        // Create a reusable block in the central Blocks area
        Livewire::test(Admin\BlockEditor::class)
            ->dispatch('open-block-editor', type: 'text', isReusable: true)
            ->set('name', 'Shared Promo Banner')
            ->set('data.title', 'Original Shared Title')
            ->set('data.body', 'Original shared body text.')
            ->call('save')
            ->assertHasNoErrors();

        $block = ContentBlock::where('name', 'Shared Promo Banner')->firstOrFail();

        // Create two custom published pages
        $pageA = Page::create(['title' => 'Page Alpha', 'slug' => 'page-alpha', 'status' => 'published', 'sort' => 70]);
        $pageB = Page::create(['title' => 'Page Beta', 'slug' => 'page-beta', 'status' => 'published', 'sort' => 80]);

        // Attach synced to Page Alpha and as an independent copy to Page Beta
        Livewire::test(Admin\Pages::class)
            ->call('edit', $pageA->id)
            ->call('attachBlock', $block->id, true);

        Livewire::test(Admin\Pages::class)
            ->call('edit', $pageB->id)
            ->call('attachBlock', $block->id, false);

        $this->get('/page-alpha')->assertOk()->assertSee('Original Shared Title');
        $this->get('/page-beta')->assertOk()->assertSee('Original Shared Title');

        // Edit the copied block on Page Beta -> must NOT change Page Alpha or original block
        $betaCopy = $pageB->pageBlocks()->firstOrFail()->block;
        $this->assertNotSame($block->id, $betaCopy->id);

        Livewire::test(Admin\BlockEditor::class)
            ->dispatch('open-block-editor', blockId: $betaCopy->id)
            ->set('data.title', 'Beta Custom Title')
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/page-beta')->assertSee('Beta Custom Title')->assertDontSee('Original Shared Title');
        $this->get('/page-alpha')->assertSee('Original Shared Title')->assertDontSee('Beta Custom Title');

        // Edit the original reusable block -> updates Page Alpha (synced), not Page Beta
        Livewire::test(Admin\BlockEditor::class)
            ->dispatch('open-block-editor', blockId: $block->id)
            ->set('data.title', 'Updated Shared Title')
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/page-alpha')->assertSee('Updated Shared Title');
        $this->get('/page-beta')->assertSee('Beta Custom Title')->assertDontSee('Updated Shared Title');

        // Duplicating and deleting from Blocks library
        Livewire::test(Admin\Blocks::class)
            ->call('duplicate', $block->id)
            ->assertSee('Shared Promo Banner (Copy)')
            ->call('delete', $block->id);

        $this->assertNull(ContentBlock::find($block->id));
    }

    public function test_block_background_color_image_and_overlay_render_on_page(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $this->actingAs(User::first());

        $file = \Illuminate\Http\UploadedFile::fake()->image('bg.jpg', 800, 400);
        $img = \App\Models\SiteAsset::addToLibrary($file->getRealPath(), 'bg.jpg', 'BG');

        $page = Page::create(['title' => 'Styled', 'slug' => 'styled', 'status' => 'published', 'sort' => 95]);

        Livewire::test(Admin\BlockEditor::class)
            ->dispatch('open-block-editor', type: 'text', pageId: $page->id, isReusable: false)
            ->set('name', 'Styled Text')
            ->set('data.title', 'Styled Heading')
            ->set('data.style.bg_color', '#112233')
            ->set('data.style.overlay_color', '#000000')
            ->set('data.style.overlay_opacity', 60)
            ->set('data.style.text', 'light')
            ->dispatch('media-selected', target: 'block-editor-bg', mediaId: $img->id)
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/styled')
            ->assertOk()
            ->assertSee('Styled Heading')
            ->assertSee('background-color:#112233', false)
            ->assertSee('background-image:url(', false)
            ->assertSee('blk-ov', false)
            ->assertSee('opacity:0.6', false)
            ->assertSee('blk-light', false);

        // Hero with art=none and no right image renders full-width without fallback SVG
        $hero = ContentBlock::where('type', 'hero')->firstOrFail();
        $data = $hero->data;
        $data['image'] = '';
        $data['art'] = 'none';
        $data['style'] = ['bg_color' => '', 'bg_image' => $img->getUrl(), 'fixed' => false, 'overlay_color' => '#000000', 'overlay_opacity' => 55, 'text' => 'light'];
        $hero->update(['data' => $data]);

        $this->get('/')
            ->assertOk()
            ->assertSee('hero-full', false)
            ->assertDontSee('Illustration of a sunflower field under a bright sun');

        // Invalid color rejected
        Livewire::test(Admin\BlockEditor::class)
            ->dispatch('open-block-editor', type: 'text', isReusable: true)
            ->set('data.style.bg_color', 'red')
            ->call('save')
            ->assertHasErrors('data.style.bg_color');
    }

    public function test_synced_block_can_be_detached_into_independent_copy(): void
    {
        $this->actingAs(User::first());

        $shared = ContentBlock::create([
            'name' => 'Synced Cards',
            'type' => 'cards',
            'variant' => 'alt',
            'is_reusable' => true,
            'data' => [
                'title' => 'Shared Cards Heading',
                'body' => '',
                'card_href' => '',
                'items' => [['title' => 'Card One', 'body' => 'Body One', 'icon' => 'field', 'image' => '', 'is_active' => true]],
            ],
        ]);

        $page = Page::create(['title' => 'Detached Demo', 'slug' => 'detached-demo', 'status' => 'published', 'sort' => 90]);

        Livewire::test(Admin\Pages::class)
            ->call('edit', $page->id)
            ->call('attachBlock', $shared->id, true);

        $pb = $page->pageBlocks()->firstOrFail();
        $this->assertSame($shared->id, $pb->content_block_id);

        Livewire::test(Admin\Pages::class)
            ->call('edit', $page->id)
            ->call('detachCopy', $pb->id);

        $this->assertNotSame($shared->id, $pb->fresh()->content_block_id);
        $this->get('/detached-demo')->assertOk()->assertSee('Shared Cards Heading')->assertSee('Card One');
    }
}
