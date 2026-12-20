<?php

namespace Tests\Feature;

use App\Livewire\Admin;
use App\Models\ContentBlock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_messages_and_embedded_livewire_components_enforce_permissions(): void
    {
        $plain = User::factory()->create();
        $this->actingAs($plain);

        $this->get('/admin/messages')->assertForbidden();
        $this->get('/admin/settings')->assertForbidden();

        // Embedded global Livewire components must also reject unauthorized users directly
        Livewire::test(Admin\BlockEditor::class)->assertForbidden();
        Livewire::test(Admin\MediaPicker::class)->assertForbidden();
        Livewire::test(Admin\Messages::class)->assertForbidden();

        Permission::findOrCreate('manage messages');
        $plain->givePermissionTo('manage messages');
        $this->get('/admin/messages')->assertOk();

        // Editor role sees content & messages links, but not Site settings
        $editor = User::factory()->create();
        $editor->assignRole('editor');
        $this->actingAs($editor);
        $this->get('/admin')
            ->assertOk()
            ->assertSee('Pages')
            ->assertSee('Messages')
            ->assertDontSee('Site settings');
    }

    public function test_svg_uploads_are_rejected_to_prevent_stored_xss(): void
    {
        Storage::fake('public');
        $this->actingAs(User::first());

        $svg = UploadedFile::fake()->createWithContent('evil.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');

        Livewire::test(Admin\MediaLibrary::class)
            ->set('uploads', [$svg])
            ->assertHasErrors('uploads.0');

        Livewire::test(Admin\Settings::class)
            ->set('favicon', $svg)
            ->call('save')
            ->assertHasErrors('favicon');
    }

    public function test_block_editor_rejects_javascript_urls_and_renderer_sanitizes(): void
    {
        $this->actingAs(User::first());

        Livewire::test(Admin\BlockEditor::class)
            ->dispatch('open-block-editor', type: 'hero', isReusable: true)
            ->set('name', 'XSS Hero')
            ->set('data.primary_url', 'javascript:alert(1)')
            ->call('save')
            ->assertHasErrors('data.primary_url');

        $block = new ContentBlock([
            'name' => 'Unsafe',
            'type' => 'hero',
            'variant' => 'default',
            'data' => [
                'title' => 'Hi',
                'primary_label' => 'Click',
                'primary_url' => 'javascript:alert(1)',
            ],
        ]);

        $html = view('components.render-block', ['block' => $block])->render();
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringContainsString('href="#"', $html);
    }
}
