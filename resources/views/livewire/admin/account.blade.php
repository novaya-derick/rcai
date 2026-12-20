<div class="w-full space-y-6">
    @if($notice)
    <div class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-900" x-data x-init="setTimeout(() => $wire.set('notice', null), 4000)">{{ $notice }}</div>
    @endif

    <form wire:submit="saveProfile" class="space-y-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
        <h2 class="font-semibold">Profile</h2>
        @foreach(['name' => ['Name', 'text'], 'email' => ['Email', 'email']] as $f => [$label, $type])
        <div>
            <label class="block text-sm font-medium">{{ $label }}</label>
            <input type="{{ $type }}" wire:model="{{ $f }}" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none">
            @error($f)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        @endforeach
        <button class="rounded-lg bg-green-900 px-5 py-2 font-semibold text-white hover:bg-green-800">Save profile</button>
    </form>

    <form wire:submit="savePassword" class="space-y-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
        <h2 class="font-semibold">Change password</h2>
        @foreach(['current_password' => 'Current password', 'password' => 'New password (min 8 characters)', 'password_confirmation' => 'Confirm new password'] as $f => $label)
        <div>
            <label class="block text-sm font-medium">{{ $label }}</label>
            <input type="password" wire:model="{{ $f }}" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none">
            @error($f)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        @endforeach
        <button class="rounded-lg bg-green-900 px-5 py-2 font-semibold text-white hover:bg-green-800">Update password</button>
    </form>
</div>
