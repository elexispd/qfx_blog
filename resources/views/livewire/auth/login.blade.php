<form wire:submit.prevent="signIn" class="space-y-5" novalidate>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email address</label>
        <input
            type="email"
            wire:model.defer="email"
            autocomplete="email"
            class="block w-full rounded-xl bg-slate-50/50 border border-slate-200 text-slate-900 shadow-sm focus:bg-white focus:border-[color:var(--color-accent)]/40 focus:ring-[color:var(--color-accent)]/25 p-3 transition-colors"
            required
            autofocus
        >
        @error('email')
            <p class="mt-2 text-sm text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
        <input
            type="password"
            wire:model.defer="password"
            autocomplete="current-password"
            class="block w-full rounded-xl bg-slate-50/50 border border-slate-200 text-slate-900 shadow-sm focus:bg-white focus:border-[color:var(--color-accent)]/40 focus:ring-[color:var(--color-accent)]/25 p-3 transition-colors"
            required
        >
        @error('password')
            <p class="mt-2 text-sm text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center justify-between pt-2 pb-4">
        <div class="flex items-center">
            <input
                id="remember_me"
                wire:model="remember"
                type="checkbox"
                class="h-4 w-4 rounded border-slate-300 text-[color:var(--color-accent)] focus:ring-[color:var(--color-accent)]"
            >
            <label for="remember_me" class="ml-2 block text-sm text-slate-600">
                Remember me
            </label>
        </div>
    </div>

    <button
        type="submit"
        class="w-full btn-primary py-3 flex justify-center items-center gap-2"
        wire:loading.attr="disabled"
        wire:target="signIn"
    >
        <span wire:loading.remove wire:target="signIn">Sign in</span>
        <span wire:loading wire:target="signIn" class="inline-flex items-center gap-2 whitespace-nowrap">Signing in...</span>
    </button>
</form>
