<?php

namespace App\Livewire\Admin;

use App\Models\SiteAsset;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class MediaPicker extends Component
{
    use WithFileUploads;

    public bool $open = false;

    public string $target = '';

    public string $type = 'image';

    public string $search = '';

    public $upload = null;

    public function boot(): void
    {
        abort_unless(auth()->user()?->can('manage content') || auth()->user()?->can('manage settings'), 403);
    }

    #[On('open-media-picker')]
    public function openPicker(string $target, string $type = 'image'): void
    {
        $this->target = $target;
        $this->type = in_array($type, ['all', 'image', 'video']) ? $type : 'image';
        $this->search = '';
        $this->upload = null;
        $this->resetValidation();
        $this->open = true;
    }

    public function updatedUpload(): void
    {
        $rule = match ($this->type) {
            'video' => 'file|mimes:mp4,webm,mov,ogg,m4v|max:102400',
            'image' => 'file|mimes:jpg,jpeg,png,gif,webp|max:10240',
            default => 'file|mimes:jpg,jpeg,png,gif,webp,mp4,webm,mov,ogg,m4v|max:102400',
        };

        $this->validate(['upload' => $rule]);

        $media = SiteAsset::addToLibrary(
            $this->upload->getRealPath(),
            $this->upload->getClientOriginalName(),
            preservingOriginal: false
        );

        $this->upload = null;
        $this->select($media->id);
    }

    public function select(int $mediaId): void
    {
        SiteAsset::libraryQuery()->findOrFail($mediaId);

        $this->dispatch('media-selected', target: $this->target, mediaId: $mediaId);
        $this->open = false;
    }

    public function close(): void
    {
        $this->open = false;
        $this->upload = null;
        $this->resetValidation();
    }

    public function render()
    {
        $items = $this->open
            ? SiteAsset::filterLibraryByType(SiteAsset::libraryQuery(), $this->type)
                ->when($this->search, fn ($q) => $q->where(fn ($sub) => $sub
                    ->where('name', 'like', "%{$this->search}%")
                    ->orWhere('file_name', 'like', "%{$this->search}%")))
                ->latest()
                ->limit(48)
                ->get()
            : collect();

        return view('livewire.admin.media-picker', ['items' => $items]);
    }
}
