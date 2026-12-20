<?php

namespace App\Livewire;

use App\Models\Message;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ContactForm extends Component
{
    public ?string $heading = null;

    public ?string $introText = null;

    #[Validate('required|string|max:120')]
    public string $name = '';

    #[Validate('required|string|max:160')]
    public string $contact = '';

    #[Validate('required|string|max:60')]
    public string $topic = 'Partnership';

    #[Validate('required|string|min:5|max:5000')]
    public string $message = '';

    public string $website = ''; // honeypot

    public bool $sent = false;

    public function submit(): void
    {
        $this->validate();

        if ($this->website !== '') { // bot
            $this->sent = true;

            return;
        }

        Message::create($this->only(['name', 'contact', 'topic', 'message']));

        $this->reset(['name', 'contact', 'message', 'website']);
        $this->sent = true;
    }

    public function render()
    {
        $b = \App\Models\Block::one('contact', 'form');

        return view('livewire.contact-form', [
            'formTitle' => $this->heading ?: $b?->title,
            'formBody' => $this->introText ?: $b?->body,
            'topics' => config('cms.topics'),
        ]);
    }
}
