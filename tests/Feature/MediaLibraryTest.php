<?php

namespace Tests\Feature;

use App\Livewire\Admin;
use App\Models\ContentBlock;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteAsset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class MediaLibraryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_media_library_requires_auth_and_permission(): void
    {
        $this->get('/admin/media')->assertRedirect('/login');

        $user = User::factory()->create();
        $this->actingAs($user);
        $this->get('/admin/media')->assertForbidden();

        Permission::findOrCreate('manage content');
        $user->givePermissionTo('manage content');
        $this->get('/admin/media')->assertOk();
    }

    public function test_can_upload_filter_search_edit_and_delete_images_and_videos(): void
    {
        Storage::fake('public');
        $this->actingAs(User::first());

        $image = UploadedFile::fake()->image('sunflower-field.jpg', 800, 600);
        $video = UploadedFile::fake()->createWithContent('farm-tour.mp4', "\x00\x00\x00\x18ftypisom\x00\x00\x02\x00isomiso2mp41");

        Livewire::test(Admin\MediaLibrary::class)
            ->set('uploads', [$image, $video])
            ->assertHasNoErrors()
            ->assertSee('sunflower-field')
            ->assertSee('farm-tour')
            ->call('setType', 'video')
            ->assertSee('farm-tour')
            ->assertDontSee('sunflower-field')
            ->call('setType', 'image')
            ->assertSee('sunflower-field')
            ->assertDontSee('farm-tour')
            ->call('setType', 'all')
            ->set('search', 'sunflower')
            ->assertSee('sunflower-field')
            ->assertDontSee('farm-tour');

        $media = SiteAsset::libraryQuery()->where('file_name', 'sunflower-field.jpg')->firstOrFail();

        Livewire::test(Admin\MediaLibrary::class)
            ->call('startEdit', $media->id)
            ->set('editName', 'Kongwa Sunflowers')
            ->set('editAlt', 'Sunflower demonstration plot')
            ->call('saveEdit')
            ->assertHasNoErrors();

        $media->refresh();
        $this->assertSame('Kongwa Sunflowers', $media->name);
        $this->assertSame('Sunflower demonstration plot', $media->getCustomProperty('alt'));

        Livewire::test(Admin\MediaLibrary::class)->call('delete', $media->id);
        $this->assertNull(SiteAsset::findLibraryMedia($media->id));
    }

    public function test_media_picker_allows_reusing_image_and_video_across_multiple_areas(): void
    {
        Storage::fake('public');
        $this->actingAs(User::first());

        $imgFile = UploadedFile::fake()->image('shared-banner.png', 600, 400);
        $vidFile = UploadedFile::fake()->createWithContent('intro-clip.mp4', "\x00\x00\x00\x18ftypisom\x00\x00\x02\x00isomiso2mp41");

        $imgMedia = SiteAsset::addToLibrary($imgFile->getRealPath(), 'shared-banner.png', 'Shared Banner');
        $vidMedia = SiteAsset::addToLibrary($vidFile->getRealPath(), 'intro-clip.mp4', 'Intro Clip');

        // Picker dispatches media-selected with target & mediaId
        Livewire::test(Admin\MediaPicker::class)
            ->dispatch('open-media-picker', target: 'page-featured', type: 'image')
            ->assertSee('Shared Banner')
            ->assertDontSee('Intro Clip')
            ->call('select', $imgMedia->id)
            ->assertDispatched('media-selected', target: 'page-featured', mediaId: $imgMedia->id);

        // Reuse the same image + video on a Page
        Livewire::test(Admin\Pages::class)
            ->call('create')
            ->set('form.title', 'Media Demo Page')
            ->set('form.status', 'published')
            ->dispatch('media-selected', target: 'page-featured', mediaId: $imgMedia->id)
            ->dispatch('media-selected', target: 'page-video', mediaId: $vidMedia->id)
            ->call('save')
            ->assertHasNoErrors();

        $page = Page::where('slug', 'media-demo-page')->firstOrFail();
        $this->assertTrue($page->hasMedia('featured'));
        $this->assertTrue($page->hasMedia('video'));

        $this->get('/media-demo-page')
            ->assertOk()
            ->assertSee('<video', false);

        // Reuse the same image on a Post
        Livewire::test(Admin\Posts::class)
            ->call('create')
            ->set('form.title', 'Media Demo Post')
            ->set('form.status', 'published')
            ->dispatch('media-selected', target: 'post-cover', mediaId: $imgMedia->id)
            ->call('save')
            ->assertHasNoErrors();

        $post = Post::where('slug', 'media-demo-post')->firstOrFail();
        $this->assertTrue($post->hasMedia('cover'));

        // Reuse the same image on a ContentBlock via BlockEditor
        $cardBlock = ContentBlock::where('type', 'cards')->firstOrFail();
        Livewire::test(Admin\BlockEditor::class)
            ->dispatch('open-block-editor', blockId: $cardBlock->id)
            ->dispatch('media-selected', target: 'block-editor-item-0', mediaId: $imgMedia->id)
            ->call('save')
            ->assertHasNoErrors();

        $cardBlock->refresh();
        $this->assertSame($imgMedia->getUrl(), $cardBlock->data['items'][0]['image']);

        // Reuse the same image on Settings (logo)
        Livewire::test(Admin\Settings::class)
            ->dispatch('media-selected', target: 'logo', mediaId: $imgMedia->id)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertNotEmpty(SiteAsset::instance()->getFirstMediaUrl('logo'));

        // Deleting from Media Library does not remove already placed copies on Page/Post
        Livewire::test(Admin\MediaLibrary::class)->call('delete', $imgMedia->id);
        $this->assertTrue($page->fresh()->hasMedia('featured'));
        $this->assertTrue($post->fresh()->hasMedia('cover'));
    }

    public function test_direct_upload_on_page_also_stores_in_media_library(): void
    {
        Storage::fake('public');
        $this->actingAs(User::first());

        Livewire::test(Admin\Pages::class)
            ->call('create')
            ->set('form.title', 'Direct Upload Page')
            ->set('featured', UploadedFile::fake()->image('direct-upload.jpg'))
            ->call('save')
            ->assertHasNoErrors();

        $this->assertTrue(SiteAsset::libraryQuery()->where('file_name', 'direct-upload.jpg')->exists());
    }
}
