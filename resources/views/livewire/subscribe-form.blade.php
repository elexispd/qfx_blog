<div>
    @if((!$subscribed && session()->has('message')) || ($subscribed && $message))
        @if($variant === 'page')
            <div class="max-w-md mx-auto mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-800 text-center">
                {{ $subscribed ? $message : session('message') }}
            </div>
        @else
            <div class="mt-3 text-sm text-emerald-400 text-center lg:text-left">
                {{ $subscribed ? $message : session('message') }}
            </div>
        @endif
    @endif

    <form wire:submit.prevent="subscribe" method="POST" action="{{ route('newsletter.subscribe') }}" class="{{ $variant === 'page' ? 'max-w-md mx-auto space-y-4 relative z-10' : 'flex flex-col sm:flex-row gap-3 w-full max-w-md mx-auto lg:mx-0' }}">
        @csrf
        <div class="{{ $variant === 'page' ? '' : 'w-full' }}">
            <label for="newsletter_email" class="sr-only">Email Address</label>
            <input
                type="email"
                id="newsletter_email"
                wire:model="email"
                name="email"
                placeholder="{{ $variant === 'page' ? 'Your Email Address' : 'Enter your email address' }}"
                required
                class="{{ $variant === 'page'
                    ? 'w-full px-5 py-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[color:var(--color-accent)] focus:bg-white transition-all'
                    : 'w-full sm:w-72 px-5 py-3.5 bg-slate-900/80 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-[color:var(--color-accent)] focus:border-transparent transition-all shadow-inner' }}"
            >
        </div>
        <button
            type="submit"
            class="{{ $variant === 'page'
                ? 'w-full btn-primary px-8 py-4 rounded-xl font-bold text-lg shadow-lg shadow-[color:var(--color-accent)]/25 flex items-center justify-center gap-2 group'
                : 'btn-primary px-8 py-3.5 rounded-xl whitespace-nowrap shadow-lg shadow-[color:var(--color-accent)]/20 flex items-center justify-center gap-2 group' }}"
            wire:loading.attr="disabled"
            wire:target="subscribe"
        >
            <span wire:loading.remove wire:target="subscribe">{{ $variant === 'page' ? 'Subscribe Now' : 'Subscribe' }}</span>
            <span wire:loading wire:target="subscribe">Subscribing...</span>
            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
        </button>
    </form>

    @error('email')
        <p class="{{ $variant === 'page' ? 'text-xs text-slate-500 text-center mt-4' : 'mt-3 text-sm text-rose-400 text-center lg:text-left' }}">{{ $message }}</p>
    @enderror
</div>
