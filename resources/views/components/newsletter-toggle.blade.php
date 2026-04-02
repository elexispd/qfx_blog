<?php

use Livewire\Component;
use App\Models\Subscriber;
use Livewire\Attributes\Validate;

new class extends Component
{
    #[Validate('required|email')]
    public $email = '';

    public $subscribed = false;

    public function toggleSubscription()
    {
        $this->validate();

        $subscriber = Subscriber::firstOrCreate(
            ['email' => $this->email]
        );

        $subscriber->is_active = true;
        $subscriber->save();

        $this->subscribed = true;
        $this->email = '';
    }
};
?>

<div class="mb-12">
    <div class="card p-7 sm:p-8 relative overflow-hidden">
        <div class="absolute inset-0 opacity-70 bg-[radial-gradient(60%_60%_at_25%_25%,rgba(14,165,233,0.12)_0%,rgba(14,165,233,0)_60%),radial-gradient(60%_60%_at_75%_70%,rgba(14,165,233,0.12)_0%,rgba(14,165,233,0)_62%)]"></div>
        <div class="relative">
            <h3 class="h-display text-2xl font-bold text-slate-900">Get the weekly digest</h3>
            <p class="mt-2 text-slate-600 leading-relaxed">
                One email. Clear summaries. No noise. Stay in the loop on quantum finance and security.
            </p>

            @if($subscribed)
                <div class="mt-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-800 px-4 py-3 rounded-2xl flex items-center">
                    <svg class="w-5 h-5 mr-2 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    You’re subscribed. Welcome aboard.
                </div>
            @else
                <form wire:submit="toggleSubscription" class="mt-6 flex flex-col sm:flex-row gap-3">
                    <input type="email" wire:model="email" placeholder="Email address" class="flex-1 rounded-2xl bg-white border border-slate-200 text-slate-900 shadow-sm focus:border-[color:var(--color-accent)]/40 focus:ring-[color:var(--color-accent)]/25 p-3.5">
                    <button type="submit" class="btn-primary px-6 py-3.5 whitespace-nowrap">
                        Subscribe
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </form>
                @error('email') <span class="text-rose-600 text-sm mt-2 block">{{ $message }}</span> @enderror
                <div class="mt-3 text-xs text-slate-500">
                    Unsubscribe anytime.
                </div>
            @endif
        </div>
    </div>
</div>
