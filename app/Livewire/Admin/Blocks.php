<?php

namespace App\Livewire\Admin;

use App\Models\ContentBlock;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Blocks')]
class Blocks extends Component
{
    use WithPagination;

    public string $search = '';

    public string $typeFilter = 'all';

    public ?string $notice = null;

    public function boot(): void
    {
        abort_unless(auth()->user()?->can('manage content'), 403);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedTypeFilter(): void
    {
        $this->resetPage();
    }

    #[On('block-saved')]
    public function onBlockSaved(): void
    {
        $this->notice = 'Block saved. Any linked pages now reflect the update.';
    }

    public function duplicate(int $id): void
    {
        $orig = ContentBlock::findOrFail($id);
        ContentBlock::create([
            'name' => $orig->name.' (Copy)',
            'type' => $orig->type,
            'variant' => $orig->variant,
            'is_reusable' => true,
            'data' => $orig->data ?? [],
        ]);
        $this->notice = 'Block duplicated.';
    }

    public function delete(int $id): void
    {
        ContentBlock::findOrFail($id)->delete();
        $this->notice = 'Block deleted.';
    }

    public function render()
    {
        $blocks = ContentBlock::query()
            ->with('pages:id,title,slug')
            ->when($this->typeFilter !== 'all', fn ($q) => $q->where('type', $this->typeFilter))
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->latest('updated_at')
            ->paginate(20);

        return view('livewire.admin.blocks', [
            'blocks' => $blocks,
            'types' => ContentBlock::types(),
        ]);
    }
}
