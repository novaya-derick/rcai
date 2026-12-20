<?php

namespace App\Livewire\Admin;

use App\Models\Message;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Messages')]
class Messages extends Component
{
    use WithPagination;

    public ?int $openId = null;

    public string $filter = 'all';

    public function boot(): void
    {
        abort_unless(auth()->user()?->can('manage messages'), 403);
    }

    public function open(int $id): void
    {
        $m = Message::findOrFail($id);
        $m->update(['is_read' => true]);
        $this->openId = $this->openId === $id ? null : $id;
    }

    public function toggleRead(int $id): void
    {
        $m = Message::findOrFail($id);
        $m->update(['is_read' => ! $m->is_read]);
    }

    public function delete(int $id): void
    {
        Message::findOrFail($id)->delete();
        if ($this->openId === $id) {
            $this->openId = null;
        }
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $q = Message::latest();
        if ($this->filter === 'unread') {
            $q->where('is_read', false);
        }

        return view('livewire.admin.messages', ['messages' => $q->paginate(15)]);
    }
}
