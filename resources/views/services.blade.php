<x-layouts.app title="Services - QFS DailyNews">
    <x-page-hero 
        title="Our Services" 
        description="Comprehensive insights and strategic guidance for navigating the quantum financial ecosystem."
        backgroundImage="https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&q=80&w=2000"
        :breadcrumbs="['Services' => '#']"
    />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-[color:var(--color-accent)] font-semibold tracking-wide uppercase text-sm mb-3">What We Offer</h2>
            <h3 class="h-display text-3xl sm:text-4xl font-bold text-slate-900 mb-4">Discover an array of expert solutions</h3>
            <p class="text-lg text-slate-600">
                Tailored strategies to keep you updated on the dynamic world of finance and cryptocurrency, from daily intelligence to post-quantum security frameworks.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div class="group card overflow-hidden flex flex-col hover:-translate-y-1 transition-all duration-300">
                <div class="h-48 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1504868584819-f8e8b4b6d7e3?auto=format&fit=crop&q=80&w=800" alt="Daily Intelligence Briefings" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <svg class="w-8 h-8 mb-2 text-[color:var(--color-accent)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H14"></path></svg>
                    </div>
                </div>
                <div class="p-6 sm:p-8 flex-grow flex flex-col">
                    <h3 class="h-display text-xl font-bold text-slate-900 mb-3">Daily Intelligence Briefings</h3>
                    <p class="text-slate-600 mb-6 flex-grow leading-relaxed">
                        Get real-time updates and deep analysis on quantum advancements, digital asset trends, and systemic shifts in global banking that impact your portfolio.
                    </p>
                    <a href="{{ route('blog') }}" wire:navigate class="inline-flex items-center text-sm font-bold text-[color:var(--color-accent)] group-hover:text-blue-700 transition-colors mt-auto">
                        Discover More
                        <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="group card overflow-hidden flex flex-col hover:-translate-y-1 transition-all duration-300">
                <div class="h-48 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1639322537228-f710d846310a?auto=format&fit=crop&q=80&w=800" alt="Quantum Technology Analysis" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <svg class="w-8 h-8 mb-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                </div>
                <div class="p-6 sm:p-8 flex-grow flex flex-col">
                    <h3 class="h-display text-xl font-bold text-slate-900 mb-3">Quantum Technology Analysis</h3>
                    <p class="text-slate-600 mb-6 flex-grow leading-relaxed">
                        Navigate the future of finance with expert perspectives on how quantum computing is actively reshaping payment networks and algorithmic trading.
                    </p>
                    <a href="{{ route('contact') }}" wire:navigate class="inline-flex items-center text-sm font-bold text-[color:var(--color-accent)] group-hover:text-blue-700 transition-colors mt-auto">
                        Discover More
                        <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="group card overflow-hidden flex flex-col hover:-translate-y-1 transition-all duration-300">
                <div class="h-48 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1563986768494-4dee2763ff0f?auto=format&fit=crop&q=80&w=800" alt="Blockchain & Threat Mitigation" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <svg class="w-8 h-8 mb-2 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                </div>
                <div class="p-6 sm:p-8 flex-grow flex flex-col">
                    <h3 class="h-display text-xl font-bold text-slate-900 mb-3">Blockchain & Threat Mitigation</h3>
                    <p class="text-slate-600 mb-6 flex-grow leading-relaxed">
                        Safeguard your digital wealth with advanced advisory services focused on protecting distributed ledger assets against next-generation vulnerabilities.
                    </p>
                    <a href="{{ route('contact') }}" wire:navigate class="inline-flex items-center text-sm font-bold text-[color:var(--color-accent)] group-hover:text-blue-700 transition-colors mt-auto">
                        Discover More
                        <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Service 4 -->
            <div class="group card overflow-hidden flex flex-col hover:-translate-y-1 transition-all duration-300">
                <div class="h-48 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&q=80&w=800" alt="Future-Proof Wealth Strategies" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <svg class="w-8 h-8 mb-2 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                </div>
                <div class="p-6 sm:p-8 flex-grow flex flex-col">
                    <h3 class="h-display text-xl font-bold text-slate-900 mb-3">Future-Proof Wealth Strategies</h3>
                    <p class="text-slate-600 mb-6 flex-grow leading-relaxed">
                        Discover sophisticated capital allocation frameworks that blend traditional finance with quantum-resilient blockchain protocols for sustained growth.
                    </p>
                    <a href="{{ route('contact') }}" wire:navigate class="inline-flex items-center text-sm font-bold text-[color:var(--color-accent)] group-hover:text-blue-700 transition-colors mt-auto">
                        Discover More
                        <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Service 5 -->
            <div class="group card overflow-hidden flex flex-col hover:-translate-y-1 transition-all duration-300">
                <div class="h-48 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1621416894569-0f39ed31d247?auto=format&fit=crop&q=80&w=800" alt="Post-Quantum Asset Storage" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <svg class="w-8 h-8 mb-2 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                </div>
                <div class="p-6 sm:p-8 flex-grow flex flex-col">
                    <h3 class="h-display text-xl font-bold text-slate-900 mb-3">Post-Quantum Asset Storage</h3>
                    <p class="text-slate-600 mb-6 flex-grow leading-relaxed">
                        Ensure absolute sovereignty over your holdings with our curated selection of quantum-resistant cryptographic wallets and safe custody solutions.
                    </p>
                    <a href="{{ route('contact') }}" wire:navigate class="inline-flex items-center text-sm font-bold text-[color:var(--color-accent)] group-hover:text-blue-700 transition-colors mt-auto">
                        Discover More
                        <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Service 6 -->
            <div class="group card overflow-hidden flex flex-col hover:-translate-y-1 transition-all duration-300">
                <div class="h-48 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1591115765373-5207764f72e7?auto=format&fit=crop&q=80&w=800" alt="Exclusive Masterclasses" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <svg class="w-8 h-8 mb-2 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                </div>
                <div class="p-6 sm:p-8 flex-grow flex flex-col">
                    <h3 class="h-display text-xl font-bold text-slate-900 mb-3">Exclusive Masterclasses</h3>
                    <p class="text-slate-600 mb-6 flex-grow leading-relaxed">
                        Join our immersive, expert-led sessions designed to accelerate your mastery of the evolving quantum financial landscape and decentralized markets.
                    </p>
                    <a href="{{ route('contact') }}" wire:navigate class="inline-flex items-center text-sm font-bold text-[color:var(--color-accent)] group-hover:text-blue-700 transition-colors mt-auto">
                        Discover More
                        <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
