<x-layouts.app title="Newsletter - QFS DailyNews">
    <x-page-hero
        title="Stay Ahead of the Curve"
        description="Join thousands of professionals receiving our weekly briefings on quantum finance, market shifts, and emerging tech."
        backgroundImage="https://images.unsplash.com/photo-1557426272-fc759fdf7a8d?auto=format&fit=crop&q=80&w=2000"
        :breadcrumbs="['Newsletter' => '#']"
    />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div class="max-w-3xl mx-auto">
            <div class="card p-8 sm:p-12 relative overflow-hidden bg-white shadow-xl shadow-slate-200/50">
                <!-- Decorative elements -->
                <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-[color:var(--color-accent)] opacity-[0.05] blur-3xl pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-64 h-64 rounded-full bg-blue-500 opacity-[0.05] blur-3xl pointer-events-none"></div>

                <div class="relative z-10 text-center mb-10">
                    <span class="inline-flex items-center justify-center px-4 py-1.5 rounded-full bg-blue-50 border border-blue-100 text-blue-700 text-sm font-semibold tracking-wide uppercase mb-6 shadow-sm">
                        Free Weekly Newsletter
                    </span>
                    <h2 class="h-display text-3xl sm:text-4xl font-extrabold text-slate-900 mb-4">
                        High Signal, Low Noise
                    </h2>
                    <p class="text-lg text-slate-600">
                        We read the technical papers, monitor the markets, and analyze the threats so you don't have to. Delivered every Tuesday.
                    </p>
                </div>

                <livewire:subscribe-form variant="page" />

                <div class="mt-16 grid grid-cols-1 sm:grid-cols-3 gap-6 text-center border-t border-slate-100 pt-10 relative z-10">
                    <div>
                        <div class="text-3xl font-extrabold text-slate-900 mb-1">10k+</div>
                        <div class="text-sm text-slate-500 font-medium uppercase tracking-wide">Subscribers</div>
                    </div>
                    <div>
                        <div class="text-3xl font-extrabold text-slate-900 mb-1">Weekly</div>
                        <div class="text-sm text-slate-500 font-medium uppercase tracking-wide">Delivery</div>
                    </div>
                    <div>
                        <div class="text-3xl font-extrabold text-slate-900 mb-1">100%</div>
                        <div class="text-sm text-slate-500 font-medium uppercase tracking-wide">Free</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
