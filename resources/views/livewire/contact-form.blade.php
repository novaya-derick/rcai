<div class="fc">
<h3>{{ $formTitle }}</h3>
<p>{{ $formBody }}</p>

@if($sent)
<p class="alert" role="status">Thank you. Your message has been received and we will reply soon.</p>
@endif

<form wire:submit="submit" novalidate>
<label for="n">Your name</label>
<input id="n" wire:model="name" autocomplete="name">
@error('name')<p class="err">{{ $message }}</p>@enderror

<label for="e">Your email or phone, so we can reply</label>
<input id="e" wire:model="contact" autocomplete="email">
@error('contact')<p class="err">{{ $message }}</p>@enderror

<label for="t">What is this about?</label>
<select id="t" wire:model="topic">@foreach($topics as $t)<option>{{ $t }}</option>@endforeach</select>

<label for="m">Message</label>
<textarea id="m" rows="5" wire:model="message"></textarea>
@error('message')<p class="err">{{ $message }}</p>@enderror

<input class="hp" type="text" wire:model="website" tabindex="-1" autocomplete="off" aria-hidden="true">

<p style="margin-top:16px"><button class="btn p" type="submit" wire:loading.attr="disabled">
<span wire:loading.remove>Send message</span><span wire:loading>Sending...</span></button></p>
</form>
</div>
