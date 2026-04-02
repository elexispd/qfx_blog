<x-layouts.guest title="Login - QFS DailyNews">
    <div class="fixed inset-0 -z-10" aria-hidden="true">
        <div
            class="absolute inset-0 bg-cover bg-center"
            style="background-image:url('https://images.unsplash.com/photo-1526378722484-bd91ca387e72?auto=format&fit=crop&q=70&w=1600')"
        ></div>
        <div class="absolute inset-0 bg-slate-950/70"></div>
        <div class="absolute inset-0 bg-[radial-gradient(60%_60%_at_20%_25%,rgba(168,85,247,0.35)_0%,rgba(168,85,247,0)_55%),radial-gradient(55%_55%_at_80%_65%,rgba(59,130,246,0.30)_0%,rgba(59,130,246,0)_60%)]"></div>
    </div>

    <div class="w-full max-w-5xl mx-auto grid md:grid-cols-2 gap-8 items-stretch">
        <div class="hidden md:flex flex-col justify-between rounded-3xl p-10 border border-white/10 bg-white/5 backdrop-blur-md shadow-2xl shadow-black/30">
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 focus:outline-none" wire:navigate>
                    <span class="text-3xl font-extrabold tracking-tight text-white">QFS-<span class="text-[color:var(--color-accent)]">DailyNews</span></span>
                </a>
                <p class="mt-4 text-white/80 text-base leading-relaxed max-w-md">
                    A premium news platform for quantum finance, cryptography, and global market intelligence.
                </p>

                <div class="mt-8 space-y-4 text-sm text-white/75">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-white/10 border border-white/10">
                            <svg class="h-3.5 w-3.5 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </span>
                        <span>Curated insights with high signal-to-noise reporting.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-white/10 border border-white/10">
                            <svg class="h-3.5 w-3.5 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3v2a3 3 0 006 0v-2c0-1.657-1.343-3-3-3z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11V9a5 5 0 0110 0v2"></path></svg>
                        </span>
                        <span>Secure admin workflows for content and subscribers.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-white/10 border border-white/10">
                            <svg class="h-3.5 w-3.5 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 13l3 3 7-7"></path></svg>
                        </span>
                        <span>Fast delivery with a modern Livewire experience.</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between gap-4 pt-10">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/10 px-4 py-2 text-xs font-medium text-white/85">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    System status: Operational
                </span>
                <span class="text-xs text-white/60">Admin sign-in</span>
            </div>
        </div>

        <div class="rounded-3xl bg-white shadow-2xl shadow-black/30 border border-black/5 overflow-hidden">
            <div class="p-8 sm:p-10">
                <div class="flex items-center justify-between gap-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 focus:outline-none" wire:navigate>
                        <span class="text-xl font-extrabold tracking-tight text-slate-900">QFS-<span class="text-[color:var(--color-accent)]">DailyNews</span></span>
                    </a>
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                        Secure Login
                    </span>
                </div>

                <h1 class="h-display mt-8 text-2xl sm:text-3xl font-bold text-slate-900">Welcome back</h1>
                <p class="mt-2 text-sm text-slate-600">Sign in to manage posts, subscribers, and broadcasts.</p>

                @if($errors->any())
                    <div class="mt-4 p-3 rounded-lg bg-rose-50 border border-rose-200">
                        <p class="text-sm text-rose-600 font-medium">{{ $errors->first() }}</p>
                    </div>
                @endif

                <div class="mt-8">
                    <livewire:auth.login />
                </div>

                <div class="mt-8 flex items-center justify-between gap-4">
                    <a href="{{ route('home') }}" wire:navigate class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Back to site
                    </a>
                    <span class="text-xs text-slate-400">Protected area</span>
                </div>
            </div>
        </div>
    </div>
</x-layouts.guest>
