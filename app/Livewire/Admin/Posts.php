<?php

namespace App\Livewire\Admin;

use App\Models\Post;
use App\Models\SiteAsset;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Posts')]
class Posts extends Component
{
    use WithFileUploads, WithPagination;

    public bool $editing = false;

    public ?int $postId = null;

    public string $search = '';

    public array $form = [];

    public $cover = null;

    public $video = null;

    public ?int $coverMediaId = null;

    public ?int $videoMediaId = null;

    public function boot(): void
    {
        abort_unless(auth()->user()?->can('manage content'), 403);
    }

    public function mount(): void
    {
        $this->blank();
    }

    protected function blank(): void
    {
        $this->postId = null;
        $this->cover = null;
        $this->video = null;
        $this->coverMediaId = null;
        $this->videoMediaId = null;
        $this->form = ['title' => '', 'slug' => '', 'excerpt' => '', 'body' => '', 'status' => 'draft', 'published_at' => now()->format('Y-m-d\TH:i')];
    }

    public function updatedCover(): void
    {
        $this->coverMediaId = null;
    }

    public function updatedVideo(): void
    {
        $this->videoMediaId = null;
    }

    #[On('media-selected')]
    public function onMediaSelected(string $target, int $mediaId): void
    {
        if ($target === 'post-cover') {
            $this->cover = null;
            $this->coverMediaId = $mediaId;
        } elseif ($target === 'post-video') {
            $this->video = null;
            $this->videoMediaId = $mediaId;
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->blank();
        $this->resetValidation();
        $this->editing = true;
    }

    public function edit(int $id): void
    {
        $p = Post::findOrFail($id);
        $this->blank();
        $this->postId = $p->id;
        $this->form = [
            'title' => $p->title,
            'slug' => $p->slug,
            'excerpt' => $p->excerpt ?? '',
            'body' => $p->body ?? '',
            'status' => $p->status,
            'published_at' => ($p->published_at ?? now())->format('Y-m-d\TH:i'),
        ];
        $this->resetValidation();
        $this->editing = true;
    }

    public function cancel(): void
    {
        $this->editing = false;
        $this->blank();
    }

    public function save(): void
    {
        $this->form['slug'] = Str::slug($this->form['slug'] ?: $this->form['title']);

        $this->validate([
            'form.title' => 'required|string|max:255',
            'form.slug' => ['required', 'max:255', Rule::unique('posts', 'slug')->ignore($this->postId)],
            'form.excerpt' => 'nullable|string|max:500',
            'form.body' => 'nullable|string',
            'form.status' => 'required|in:draft,published',
            'form.published_at' => 'nullable|date',
            'cover' => 'nullable|image|max:4096',
            'video' => 'nullable|file|mimes:mp4,webm,mov,ogg,m4v|max:102400',
        ], [], ['form.slug' => 'slug']);

        $data = $this->form;
        $data['published_at'] = $data['published_at'] ?: now();

        $post = Post::updateOrCreate(['id' => $this->postId], $data + ($this->postId ? [] : ['user_id' => auth()->id()]));

        if ($this->cover) {
            SiteAsset::addToLibrary($this->cover->getRealPath(), $this->cover->getClientOriginalName());
            $post->addMedia($this->cover->getRealPath())->usingFileName($this->cover->getClientOriginalName())->toMediaCollection('cover');
        } elseif ($media = SiteAsset::findLibraryMedia($this->coverMediaId)) {
            $media->copy($post, 'cover');
        }

        if ($this->video) {
            SiteAsset::addToLibrary($this->video->getRealPath(), $this->video->getClientOriginalName());
            $post->addMedia($this->video->getRealPath())->usingFileName($this->video->getClientOriginalName())->toMediaCollection('video');
        } elseif ($media = SiteAsset::findLibraryMedia($this->videoMediaId)) {
            $media->copy($post, 'video');
        }

        session()->flash('status', 'Post saved.');
        $this->cancel();
    }

    public function removeImage(string $collection = 'cover'): void
    {
        abort_unless(in_array($collection, ['cover', 'video']), 404);

        if ($collection === 'cover') {
            $this->cover = null;
            $this->coverMediaId = null;
        } else {
            $this->video = null;
            $this->videoMediaId = null;
        }

        if ($this->postId) {
            Post::findOrFail($this->postId)->clearMediaCollection($collection);
        }
    }

    public function delete(int $id): void
    {
        Post::findOrFail($id)->delete();
        session()->flash('status', 'Post deleted.');
    }

    public function render()
    {
        return view('livewire.admin.posts', [
            'posts' => Post::query()
                ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
                ->latest('published_at')->paginate(15),
            'current' => $this->postId ? Post::find($this->postId) : null,
            'pickedCover' => SiteAsset::findLibraryMedia($this->coverMediaId)?->getUrl(),
            'pickedVideo' => SiteAsset::findLibraryMedia($this->videoMediaId)?->getUrl(),
        ]);
    }
}
