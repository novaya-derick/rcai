<?php

namespace App\Livewire\Admin;

use App\Models\SiteAsset;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Media library')]
class MediaLibrary extends Component
{
    use WithFileUploads, WithPagination;

    public array $uploads = [];

    public string $type = 'all';

    public string $search = '';

    public ?int $editingId = null;

    public string $editName = '';

    public string $editAlt = '';

    public ?string $notice = null;

    public function boot(): void
    {
        abort_unless(auth()->user()?->can('manage content'), 403);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function setType(string $type): void
    {
        $this->type = in_array($type, ['all', 'image', 'video']) ? $type : 'all';
        $this->resetPage();
    }

    public function updatedUploads(): void
    {
        $this->validate([
            'uploads.*' => 'file|mimes:jpg,jpeg,png,gif,webp,mp4,webm,mov,ogg,m4v|max:102400',
        ]);

        $count = 0;
        foreach ($this->uploads as $file) {
            SiteAsset::addToLibrary($file->getRealPath(), $file->getClientOriginalName(), preservingOriginal: false);
            $count++;
        }

        $this->uploads = [];
        $this->resetPage();
        $this->notice = $count === 1 ? '1 file uploaded.' : "{$count} files uploaded.";
    }

    public function startEdit(int $id): void
    {
        $media = SiteAsset::libraryQuery()->findOrFail($id);
        $this->editingId = $media->id;
        $this->editName = $media->name;
        $this->editAlt = (string) $media->getCustomProperty('alt', '');
        $this->resetValidation();
    }

    public function cancelEdit(): void
    {
        $this->reset(['editingId', 'editName', 'editAlt']);
        $this->resetValidation();
    }

    public function saveEdit(): void
    {
        $this->validate([
            'editName' => 'required|string|max:255',
            'editAlt' => 'nullable|string|max:255',
        ]);

        $media = SiteAsset::libraryQuery()->findOrFail($this->editingId);
        $media->name = $this->editName;
        $media->setCustomProperty('alt', $this->editAlt);
        $media->save();

        $this->cancelEdit();
        $this->notice = 'Media details updated.';
    }

    public function delete(int $id): void
    {
        SiteAsset::libraryQuery()->findOrFail($id)->delete();

        if ($this->editingId === $id) {
            $this->cancelEdit();
        }

        $this->notice = 'File deleted from Media Library.';
    }

    public function render()
    {
        $base = SiteAsset::libraryQuery();

        $items = SiteAsset::filterLibraryByType(clone $base, $this->type)
            ->when($this->search, fn ($q) => $q->where(fn ($sub) => $sub
                ->where('name', 'like', "%{$this->search}%")
                ->orWhere('file_name', 'like', "%{$this->search}%")))
            ->latest()
            ->paginate(24);

        return view('livewire.admin.media-library', [
            'items' => $items,
            'counts' => [
                'all' => (clone $base)->count(),
                'image' => SiteAsset::filterLibraryByType(clone $base, 'image')->count(),
                'video' => SiteAsset::filterLibraryByType(clone $base, 'video')->count(),
            ],
        ]);
    }
}
