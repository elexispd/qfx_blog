<div>
    @if($sent)
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-800 text-center">
            Message sent successfully. We’ll get back to you soon.
        </div>
    @endif

    <form wire:submit.prevent="submit" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="first_name" class="block text-sm font-medium text-slate-700">First name</label>
                <div class="mt-2">
                    <input type="text" id="first_name" wire:model="first_name" class="block w-full rounded-2xl bg-white border border-slate-200 text-slate-900 shadow-sm focus:border-[color:var(--color-accent)]/40 focus:ring-[color:var(--color-accent)]/25 p-3.5">
                </div>
                @error('first_name') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="last_name" class="block text-sm font-medium text-slate-700">Last name</label>
                <div class="mt-2">
                    <input type="text" id="last_name" wire:model="last_name" class="block w-full rounded-2xl bg-white border border-slate-200 text-slate-900 shadow-sm focus:border-[color:var(--color-accent)]/40 focus:ring-[color:var(--color-accent)]/25 p-3.5">
                </div>
                @error('last_name') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Email address</label>
            <div class="mt-2">
                <input type="email" id="email" wire:model="email" class="block w-full rounded-2xl bg-white border border-slate-200 text-slate-900 shadow-sm focus:border-[color:var(--color-accent)]/40 focus:ring-[color:var(--color-accent)]/25 p-3.5">
            </div>
            @error('email') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="message" class="block text-sm font-medium text-slate-700">Message</label>
            <div class="mt-2">
                <textarea id="message" wire:model="message" rows="6" class="block w-full rounded-2xl bg-white border border-slate-200 text-slate-900 shadow-sm focus:border-[color:var(--color-accent)]/40 focus:ring-[color:var(--color-accent)]/25 p-3.5"></textarea>
            </div>
            @error('message') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full btn-primary py-3.5" wire:loading.attr="disabled" wire:target="submit">
                <span wire:loading.remove wire:target="submit">Send message</span>
                <span wire:loading wire:target="submit">Sending...</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
            </button>
        </div>
    </form>

    @once
        <script>
            window.addEventListener('contact-sent', () => {
                window.scrollTo({ top: 0, left: 0, behavior: 'smooth' });
            });
        </script>
    @endonce
</div>
