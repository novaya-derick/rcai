<form wire:submit="login" class="space-y-5">
    <div>
        <label for="email" class="block text-sm font-medium text-stone-700">Email</label>
        <input id="email" type="email" wire:model="email" autofocus autocomplete="username"
               class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 shadow-sm focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none">
        @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="password" class="block text-sm font-medium text-stone-700">Password</label>
        <input id="password" type="password" wire:model="password" autocomplete="current-password"
               class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 shadow-sm focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none">
        @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <label class="flex items-center gap-2 text-sm text-stone-600">
        <input type="checkbox" wire:model="remember" class="rounded border-stone-300 text-green-800"> Remember me
    </label>
    <button type="submit" class="w-full rounded-lg bg-green-900 px-4 py-2.5 font-semibold text-white hover:bg-green-800 disabled:opacity-60" wire:loading.attr="disabled">
        <span wire:loading.remove>Sign in</span><span wire:loading>Signing in...</span>
    </button>
</form>
