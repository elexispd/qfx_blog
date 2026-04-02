<x-layouts.app title="About Us - QFS DailyNews">
    <x-page-hero 
        title="About QFS DailyNews" 
        description="We decode the complexities of quantum finance, cryptography, and global markets so you can stay ahead without the noise."
        backgroundImage="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=2000"
        :breadcrumbs="['About' => '#']"
    />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5">
                <div class="sticky top-32">
                    <h2 class="h-display text-3xl font-bold text-slate-900 leading-tight mb-4">
                        Clarity in a Complex World
                    </h2>
                    <p class="text-lg text-slate-600 leading-relaxed mb-8">
                        Our team transforms high-signal global developments into calm, readable briefings. Stay informed on the new financial paradigm without feeling overwhelmed.
                    </p>

                    <div class="mt-8 card p-7 relative overflow-hidden">
                    <div class="absolute inset-0 opacity-70 bg-[radial-gradient(60%_60%_at_25%_25%,rgba(14,165,233,0.12)_0%,rgba(14,165,233,0)_60%),radial-gradient(60%_60%_at_75%_70%,rgba(15,23,42,0.12)_0%,rgba(15,23,42,0)_62%)]"></div>
                    <div class="relative">
                        <div class="text-sm text-slate-600">What we optimize for</div>
                        <div class="mt-4 grid gap-3">
                            <div class="flex items-start gap-3 rounded-2xl bg-slate-50 border border-slate-200 p-4">
                                <div class="mt-1 h-9 w-9 rounded-2xl bg-white border border-slate-200 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-slate-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-slate-900 font-semibold">Clarity</div>
                                    <div class="text-sm text-slate-600">Summaries that explain the “why”.</div>
                                </div>
                            </div>
                            <div class="flex items-start gap-3 rounded-2xl bg-slate-50 border border-slate-200 p-4">
                                <div class="mt-1 h-9 w-9 rounded-2xl bg-white border border-slate-200 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-[color:var(--color-accent)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-slate-900 font-semibold">Security mindset</div>
                                    <div class="text-sm text-slate-600">Practical awareness of risks.</div>
                                </div>
                            </div>
                            <div class="flex items-start gap-3 rounded-2xl bg-slate-50 border border-slate-200 p-4">
                                <div class="mt-1 h-9 w-9 rounded-2xl bg-white border border-slate-200 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H14" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-slate-900 font-semibold">Consistency</div>
                                    <div class="text-sm text-slate-600">A layout that makes reading easy.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="card p-8 sm:p-10">
                    <div class="prose prose-lg max-w-none text-slate-700">
                        <p class="lead text-xl sm:text-2xl text-slate-900 mb-8 font-light">
                            QFS-DailyNews is built for professionals and curious readers who want trustworthy updates on finance, cryptography, and emerging computing.
                        </p>

                        <h3 class="h-display text-2xl font-semibold text-slate-900 mt-10 mb-4">Our mission</h3>
                        <p>
                            We focus on turning high-signal information into actionable, readable insights. The goal is simple: help you understand what changed, why it matters, and what to pay attention to next.
                        </p>

                        <h3 class="h-display text-2xl font-semibold text-slate-900 mt-10 mb-4">How we write</h3>
                        <p>
                            We prioritize clean typography, generous spacing, and clear summaries. You should be able to scan quickly, then dive deeper when something truly matters.
                        </p>

                        <h3 class="h-display text-2xl font-semibold text-slate-900 mt-10 mb-4">Join the conversation</h3>
                        <p>
                            Follow us on <a href="https://x.com" class="text-[color:var(--color-accent)] hover:text-[color:var(--color-accent-strong)]">X</a> for quick updates, or reach out directly with questions.
                        </p>

                        <div class="mt-12 pt-8 border-t border-slate-200 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('contact') }}" wire:navigate class="btn-primary px-6 py-3">
                                Contact us
                            </a>
                            <a href="{{ route('blog') }}" wire:navigate class="btn-ghost px-6 py-3">
                                Read the blog
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
