<x-layouts.app title="Home - QFS DailyNews">
    @php
        $latestPosts = collect();

        try {
            $latestPosts = \App\Models\Article::where('is_published', true)
                ->orderBy('published_at', 'desc')
                ->limit(3)
                ->get();
        } catch (\Throwable $e) {
            $latestPosts = collect();
        }
    @endphp

    <section class="hero relative min-h-[75vh] flex items-center">
        <!-- The background image is now handled by .site-bg on the body -->


        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 flex justify-start">
            <div class="max-w-2xl scroll-fade-up text-left">
                <div class="inline-flex items-center gap-2 rounded-full bg-slate-900/60 backdrop-blur-md border border-white/20 px-4 py-2 text-sm text-slate-100 shadow-lg">
                    <span class="inline-block w-2 h-2 rounded-full bg-[color:var(--color-accent)] animate-pulse"></span>
                    QFS-DailyNews
                    <span class="text-slate-400">|</span>
                    Daily news & explainers
                </div>

                <h1 class="h-display mt-6 text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight text-white drop-shadow-lg">
                    PATRIOTS:
                    <br>
                    Quantum financial
                    <br>
                    system is here and we
                    <br>
                    will keep you
                    <br>
                    informed.
                </h1>

                <p class="mt-6 text-lg sm:text-xl text-slate-200 leading-relaxed drop-shadow max-w-xl">
                    Join NESARA/GESARA QFS telegram Group to stay updated as we bring you daily news on the quantum financial system
                </p>

                <div class="mt-8 flex flex-col sm:flex-row gap-4">
                        <a href="#" class="btn-primary px-8 py-4 text-[15px] sm:text-base font-bold">
                            Join on Telegram
                            <svg class="w-5 h-5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a href="#" class="btn-whatsapp px-8 py-4 text-[15px] sm:text-base font-bold">
                            Join on Whatsapp
                            <svg class="w-5 h-5 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </a>
                    </div>
            </div>
        </div>
    </section>

    <section class="relative z-10 bg-slate-50" data-cv>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 space-y-20">
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center scroll-fade-up" data-cv>
            <!-- Left Side: Interactive SVG Concept - Cybernetic Prismatic Shard -->
            <div class="lg:col-span-6 relative flex items-center justify-center min-h-[450px] sm:min-h-[550px] group" style="perspective: 1200px;">

                <!-- SVG Definitions -->
                <svg width="0" height="0" class="absolute pointer-events-none" aria-hidden="true">
                    <defs>
                        <!-- Asymmetrical Cyber-Shard Path -->
                        <clipPath id="cyber-shard-clip" clipPathUnits="objectBoundingBox">
                            <path d="M0.10,0.05 L0.85,0.00 L1.00,0.25 L0.95,0.85 L0.75,1.00 L0.00,0.90 L0.05,0.30 Z" />
                        </clipPath>

                        <!-- Floating Data Node Path -->
                        <clipPath id="data-node-clip" clipPathUnits="objectBoundingBox">
                            <path d="M0.50,0.00 L0.93,0.25 L0.93,0.75 L0.50,1.00 L0.07,0.75 L0.07,0.25 Z" />
                        </clipPath>
                    </defs>
                </svg>

                <!-- Ambient Glow (Scroll & Hover Reactive) -->
                <div class="absolute inset-0 bg-gradient-to-tr from-[color:var(--color-accent)]/40 via-sky-500/20 to-indigo-600/30 blur-[40px] rounded-full animate-pulse scale-90 group-hover:scale-110 transition-transform duration-1000 ease-out" aria-hidden="true"></div>

                <!-- Main Shard Element -->
                <div class="relative z-10 w-72 h-[22rem] sm:w-[24rem] sm:h-[30rem] transition-all duration-700 ease-[cubic-bezier(0.25,0.46,0.45,0.94)] group-hover:scale-[1.05] group-hover:-rotate-2 group-hover:translate-x-3 drop-shadow-[0_20px_40px_rgba(15,23,42,0.4)] cursor-pointer" tabindex="0" aria-label="Interactive visual of the QFS network. Click to trigger pulse.">

                    <!-- Clipped Image Wrapper -->
                    <div class="absolute inset-0 bg-slate-900" style="clip-path: url(#cyber-shard-clip);">
                        <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=800&q=80" alt="Abstract representation of quantum finance and secure data networks" class="w-full h-full object-cover transition-transform duration-[2s] group-hover:scale-110" loading="eager" decoding="async" />

                        <!-- Dynamic Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-br from-[color:var(--color-accent)]/50 to-transparent mix-blend-overlay opacity-70 group-hover:opacity-90 transition-opacity duration-500" aria-hidden="true"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent opacity-60"></div>
                    </div>

                    <!-- SVG Stroke & Neon Edge Overlay -->
                    <svg class="absolute inset-0 w-full h-full pointer-events-none drop-shadow-[0_0_15px_rgba(255,255,255,0.3)]" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M10,5 L85,0 L100,25 L95,85 L75,100 L0,90 L5,30 Z" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="3" vector-effect="non-scaling-stroke" />
                        <path d="M10,5 L85,0 L100,25 L95,85 L75,100 L0,90 L5,30 Z" fill="none" stroke="rgba(255,255,255,0.8)" stroke-width="1" vector-effect="non-scaling-stroke" stroke-dasharray="150" stroke-dashoffset="150" class="group-hover:animate-[dash_2s_ease-out_forwards]" />
                    </svg>
                </div>

                <!-- Secondary Floating Hex Node -->
                <div class="absolute z-20 -bottom-8 right-0 sm:-right-8 w-32 h-36 sm:w-44 sm:h-48 transition-all duration-700 ease-out group-hover:-translate-y-6 group-hover:rotate-6 drop-shadow-[0_25px_25px_rgba(0,0,0,0.5)] cursor-pointer" tabindex="0">
                    <div class="absolute inset-0 bg-slate-800" style="clip-path: url(#data-node-clip);">
                        <img src="https://images.unsplash.com/photo-1639322537228-f710d846310a?auto=format&fit=crop&w=400&q=80" alt="Technological circuit node highlighting security" class="w-full h-full object-cover transition-transform duration-[2s] group-hover:scale-125" loading="eager" decoding="async" />
                    </div>
                    <!-- Hexagon Stroke -->
                    <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M50,0 L93,25 L93,75 L50,100 L7,75 L7,25 Z" fill="none" stroke="rgba(255,255,255,0.9)" stroke-width="2" vector-effect="non-scaling-stroke" />
                    </svg>
                </div>

                <!-- Micro-Interaction Element (Orbiting Dot) -->
                <div class="absolute top-1/4 -left-4 sm:left-2 z-20 w-12 h-12 bg-white/10 backdrop-blur-xl rounded-full border border-white/40 shadow-[0_0_20px_rgba(255,255,255,0.2)] flex items-center justify-center animate-[bounce_4s_infinite] transition-all duration-300 hover:scale-125 hover:bg-white/20 hover:shadow-[0_0_30px_rgba(255,255,255,0.5)] focus:outline-none focus:ring-2 focus:ring-[color:var(--color-accent)]" aria-hidden="true">
                     <span class="w-3 h-3 rounded-full bg-[color:var(--color-accent)] animate-ping"></span>
                </div>
            </div>

            <!-- Right Side: Content -->
            <div class="lg:col-span-6 relative">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[color:var(--color-accent)]/10 border border-[color:var(--color-accent)]/20 text-[color:var(--color-accent)] text-sm font-bold tracking-wide uppercase shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-[color:var(--color-accent)] animate-pulse"></span>
                    About QFS-DailyNews
                </div>

                <h2 class="h-display mt-4 text-4xl sm:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-slate-900 to-slate-600 tracking-tight leading-tight">
                    Pioneering the Quantum <br class="hidden sm:block"> Financial Future
                </h2>

                <p class="mt-6 text-slate-600 leading-relaxed text-[17px] font-[400]">
                    QFS-DailyNews is dedicated to providing readers with the latest news and developments in finance and technology.
                    Our mission is to harness the power of emerging computing to enhance the security and efficiency of financial transactions.
                </p>

                <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="group relative p-5 rounded-2xl bg-white/60 backdrop-blur-sm border border-slate-200 hover:border-[color:var(--color-accent)]/50 transition-all duration-300 shadow-sm hover:shadow-md hover:-translate-y-1">
                        <div class="absolute inset-0 bg-gradient-to-br from-[color:var(--color-accent)]/5 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="relative flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-[color:var(--color-accent)]/10 flex items-center justify-center text-[color:var(--color-accent)] shadow-inner group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div>
                                <div class="font-bold text-slate-900">Expert Insights</div>
                                <div class="text-sm text-slate-500 mt-0.5">Clear & actionable</div>
                            </div>
                        </div>
                    </div>

                    <div class="group relative p-5 rounded-2xl bg-white/60 backdrop-blur-sm border border-slate-200 hover:border-orange-500/50 transition-all duration-300 shadow-sm hover:shadow-md hover:-translate-y-1">
                        <div class="absolute inset-0 bg-gradient-to-br from-orange-500/5 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="relative flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-orange-100 flex items-center justify-center text-orange-600 shadow-inner group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            </div>
                            <div>
                                <div class="font-bold text-slate-900">Cutting-Edge</div>
                                <div class="text-sm text-slate-500 mt-0.5">Security & Markets</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-10 flex items-center gap-4">
                    <a href="{{ route('about') }}" wire:navigate class="btn-primary px-8 py-3.5 shadow-lg shadow-[color:var(--color-accent)]/20 hover:shadow-[color:var(--color-accent)]/40 hover:-translate-y-0.5 transition-all">
                        Discover More <span aria-hidden="true" class="ml-2">→</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Ultra Modern Services Section -->
        <section class="relative scroll-fade-up rounded-[2.5rem] bg-slate-900 overflow-hidden shadow-[0_20px_50px_rgba(15,23,42,0.5)]" data-cv>
            <!-- Background Ambient Glow -->
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-[color:var(--color-accent)]/20 rounded-full blur-[100px] pointer-events-none"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-sky-500/20 rounded-full blur-[100px] pointer-events-none"></div>
            <!-- High-tech Texture Overlay -->
            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1639322537228-f710d846310a?auto=format&fit=crop&w=2000&q=80')] opacity-10 bg-cover bg-center mix-blend-overlay pointer-events-none"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-slate-900/80 to-slate-900 pointer-events-none"></div>

            <div class="relative z-10 px-6 sm:px-12 py-20 lg:py-24">
                <div class="text-center max-w-3xl mx-auto">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/5 border border-white/10 text-sky-400 text-sm font-bold tracking-wide uppercase shadow-sm mb-6 backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                        Our Services
                    </div>
                    <h2 class="h-display text-4xl sm:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-white via-slate-200 to-slate-400 tracking-tight leading-tight">
                        Next-Generation Insights
                    </h2>
                    <p class="mt-6 text-slate-400 text-[17px] font-[400] leading-relaxed max-w-2xl mx-auto">
                        Discover services tailored to keep you updated—ranging from daily news to deeper briefings. Engineered for the modern quantum era.
                    </p>
                </div>

                <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-10">
                    <!-- Service Card 1 -->
                    <div class="group relative flex flex-col rounded-3xl bg-white/5 backdrop-blur-xl border border-white/10 overflow-hidden hover:-translate-y-2 transition-all duration-500 shadow-xl hover:shadow-[0_20px_40px_rgba(var(--color-accent-rgb),0.15)] scroll-scale-in" style="transition-delay: 100ms;">
                        <div class="absolute inset-0 bg-gradient-to-br from-[color:var(--color-accent)]/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>

                        <div class="relative h-56 overflow-hidden">
                            <div class="absolute inset-0 bg-slate-900/40 group-hover:bg-slate-900/10 transition-colors duration-500 z-10"></div>
                            <img src="https://images.unsplash.com/photo-1488229297570-58520851e868?auto=format&fit=crop&w=800&q=80" alt="Daily News" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700" loading="lazy" />
                            <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-slate-900/90 to-transparent z-10"></div>
                        </div>

                        <div class="relative z-20 -mt-8 p-8 flex-1 flex flex-col">
                            <div class="w-14 h-14 rounded-2xl bg-slate-800/90 backdrop-blur-md border border-white/10 flex items-center justify-center mb-6 shadow-[0_0_20px_rgba(0,0,0,0.5)] group-hover:border-[color:var(--color-accent)]/50 group-hover:scale-110 transition-all duration-500">
                                <svg class="w-6 h-6 text-sky-400 group-hover:text-[color:var(--color-accent)] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v10a2 2 0 01-2 2z" /></svg>
                            </div>

                            <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-[color:var(--color-accent)] transition-colors">Daily News Updates</h3>
                            <p class="text-slate-400 leading-relaxed mb-8 flex-1 text-[15px]">
                                Receive daily insights on quantum breakthroughs, security updates, and trends that affect your world.
                            </p>

                            <a href="{{ route('services') }}" wire:navigate class="mt-auto flex items-center justify-between w-full p-4 rounded-2xl bg-white/5 border border-white/10 group-hover:bg-[color:var(--color-accent)]/10 group-hover:border-[color:var(--color-accent)]/30 transition-all duration-300">
                                <span class="font-semibold text-white group-hover:text-[color:var(--color-accent)] transition-colors">Discover More</span>
                                <span class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center group-hover:bg-[color:var(--color-accent)] group-hover:text-white transition-all duration-300">
                                    <svg class="w-4 h-4 transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </span>
                            </a>
                        </div>
                    </div>

                    <!-- Service Card 2 -->
                    <div class="group relative flex flex-col rounded-3xl bg-white/5 backdrop-blur-xl border border-white/10 overflow-hidden hover:-translate-y-2 transition-all duration-500 shadow-xl hover:shadow-[0_20px_40px_rgba(14,165,233,0.15)] scroll-scale-in" style="transition-delay: 200ms;">
                        <div class="absolute inset-0 bg-gradient-to-br from-sky-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>

                        <div class="relative h-56 overflow-hidden">
                            <div class="absolute inset-0 bg-slate-900/40 group-hover:bg-slate-900/10 transition-colors duration-500 z-10"></div>
                            <img src="https://images.unsplash.com/photo-1526378722484-bd91ca387e72?auto=format&fit=crop&w=800&q=80" alt="Quantum Insights" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700" loading="lazy" />
                            <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-slate-900/90 to-transparent z-10"></div>
                        </div>

                        <div class="relative z-20 -mt-8 p-8 flex-1 flex flex-col">
                            <div class="w-14 h-14 rounded-2xl bg-slate-800/90 backdrop-blur-md border border-white/10 flex items-center justify-center mb-6 shadow-[0_0_20px_rgba(0,0,0,0.5)] group-hover:border-sky-500/50 group-hover:scale-110 transition-all duration-500">
                                <svg class="w-6 h-6 text-[color:var(--color-accent)] group-hover:text-sky-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            </div>

                            <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-sky-400 transition-colors">Quantum Insights</h3>
                            <p class="text-slate-400 leading-relaxed mb-8 flex-1 text-[15px]">
                                Explore explainers on how emerging computation is reshaping the future of transactions.
                            </p>

                            <a href="{{ route('blog') }}" wire:navigate class="mt-auto flex items-center justify-between w-full p-4 rounded-2xl bg-white/5 border border-white/10 group-hover:bg-sky-500/10 group-hover:border-sky-500/30 transition-all duration-300">
                                <span class="font-semibold text-white group-hover:text-sky-400 transition-colors">Discover More</span>
                                <span class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center group-hover:bg-sky-500 group-hover:text-white transition-all duration-300">
                                    <svg class="w-4 h-4 transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </span>
                            </a>
                        </div>
                    </div>

                    <!-- Service Card 3 -->
                    <div class="group relative flex flex-col rounded-3xl bg-white/5 backdrop-blur-xl border border-white/10 overflow-hidden hover:-translate-y-2 transition-all duration-500 shadow-xl hover:shadow-[0_20px_40px_rgba(168,85,247,0.15)] scroll-scale-in" style="transition-delay: 300ms;">
                        <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>

                        <div class="relative h-56 overflow-hidden">
                            <div class="absolute inset-0 bg-slate-900/40 group-hover:bg-slate-900/10 transition-colors duration-500 z-10"></div>
                            <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80" alt="Security Consulting" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700" loading="lazy" />
                            <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-slate-900/90 to-transparent z-10"></div>
                        </div>

                        <div class="relative z-20 -mt-8 p-8 flex-1 flex flex-col">
                            <div class="w-14 h-14 rounded-2xl bg-slate-800/90 backdrop-blur-md border border-white/10 flex items-center justify-center mb-6 shadow-[0_0_20px_rgba(0,0,0,0.5)] group-hover:border-purple-500/50 group-hover:scale-110 transition-all duration-500">
                                <svg class="w-6 h-6 text-purple-400 group-hover:text-purple-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                            </div>

                            <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-purple-400 transition-colors">Security Consulting</h3>
                            <p class="text-slate-400 leading-relaxed mb-8 flex-1 text-[15px]">
                                Get advice on evolving threats and practical steps to secure systems and workflows.
                            </p>

                            <a href="{{ route('contact') }}" wire:navigate class="mt-auto flex items-center justify-between w-full p-4 rounded-2xl bg-white/5 border border-white/10 group-hover:bg-purple-500/10 group-hover:border-purple-500/30 transition-all duration-300">
                                <span class="font-semibold text-white group-hover:text-purple-400 transition-colors">Discover More</span>
                                <span class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center group-hover:bg-purple-500 group-hover:text-white transition-all duration-300">
                                    <svg class="w-4 h-4 transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        </div>
    </section>

    <!-- Full-Width Ultra-Modern Commitment to Innovation Section -->
    <section class="relative w-full overflow-hidden bg-white scroll-fade-up py-24 sm:py-32" data-cv>
        <!-- Solid well-designed shapes on both ends -->
        <!-- Left Shape (Coral/Accent) -->
        <div class="absolute top-0 bottom-0 left-0 w-full md:w-1/3 lg:w-[40%] bg-[color:var(--color-accent)] opacity-90 md:opacity-100" style="clip-path: polygon(0 0, 100% 0, 75% 100%, 0 100%);">
            <!-- Decorative inner pattern -->
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-20"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
        </div>

        <!-- Right Shape (Dark Slate) -->
        <div class="absolute top-0 bottom-0 right-0 w-full md:w-1/3 lg:w-[35%] bg-slate-900 hidden md:block" style="clip-path: polygon(25% 0, 100% 0, 100% 100%, 0 100%);">
            <!-- Glowing orb effect inside the right shape -->
            <div class="absolute top-1/4 right-1/4 w-64 h-64 bg-[color:var(--color-accent)]/20 rounded-full blur-[80px]"></div>
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/95 backdrop-blur-2xl rounded-[2rem] p-8 sm:p-12 lg:p-16 shadow-[0_30px_60px_-15px_rgba(0,0,0,0.3)] border border-white relative overflow-hidden">
                <!-- Ambient blur inside the white card -->
                <div class="absolute top-0 right-0 -mt-16 -mr-16 w-64 h-64 bg-[color:var(--color-accent)]/10 rounded-full blur-[60px] pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 -mb-16 -ml-16 w-64 h-64 bg-slate-900/5 rounded-full blur-[60px] pointer-events-none"></div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center relative z-10">
                    <div class="lg:col-span-6 order-2 lg:order-1">
                        <div class="relative rounded-[1.5rem] overflow-hidden shadow-2xl group transform hover:-translate-y-2 transition-all duration-500">
                            <div class="absolute inset-0 bg-[color:var(--color-accent)]/20 group-hover:bg-transparent transition-colors duration-500 z-10 pointer-events-none mix-blend-overlay"></div>
                            <!-- Image of a laptop with document opened and hands pressing keys -->
                            <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80" alt="Hands typing on laptop with documents" class="w-full h-[350px] sm:h-[450px] object-cover transform group-hover:scale-105 transition-transform duration-700">

                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-500 z-10"></div>

                            <!-- Floating interactive badge -->
                            <div class="absolute bottom-6 left-6 z-20 bg-white/90 backdrop-blur-md px-5 py-3 rounded-xl border border-white/50 shadow-xl transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500 delay-100">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[color:var(--color-accent-soft)] flex items-center justify-center">
                                        <svg class="w-5 h-5 text-[color:var(--color-accent)]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-slate-900">Always Evolving</div>
                                        <div class="text-xs text-slate-500 font-medium">Staying ahead of tech</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="lg:col-span-6 order-1 lg:order-2">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[color:var(--color-accent)]/10 border border-[color:var(--color-accent)]/20 text-[color:var(--color-accent)] text-sm font-bold tracking-wide uppercase shadow-sm mb-6">
                            <span class="w-2 h-2 rounded-full bg-[color:var(--color-accent)] animate-pulse"></span>
                            Continuous Growth
                        </div>
                        <h2 class="h-display text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.1]">
                            Commitment to <br/> <span class="text-transparent bg-clip-text bg-gradient-to-r from-[color:var(--color-accent)] to-orange-500">Innovation</span>
                        </h2>
                        <p class="mt-6 text-slate-600 leading-relaxed text-[1.1rem] font-[400]">
                            Dedicated to continuous improvement and staying ahead in technology innovations. We ensure our processes and content remain practical, secure, and constantly evolving to meet modern demands.
                        </p>

                        <div class="mt-10 flex flex-col sm:flex-row items-start sm:items-center gap-6">
                            <a href="{{ route('services') }}" wire:navigate class="group relative inline-flex items-center justify-center px-8 py-4 font-bold text-white bg-slate-900 rounded-full overflow-hidden transition-transform hover:-translate-y-1 hover:shadow-[0_20px_40px_-10px_rgba(15,23,42,0.5)]">
                                <span class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-black"></span>
                                <span class="absolute inset-0 w-full h-full transition-all duration-500 ease-out transform translate-x-[-100%] bg-[color:var(--color-accent)] group-hover:translate-x-0"></span>
                                <span class="relative flex items-center gap-2 text-white">
                                    Discover More
                                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </span>
                            </a>

                            <div class="flex items-center gap-4">
                                <div class="flex -space-x-3">
                                    <div class="w-12 h-12 rounded-full border-2 border-white shadow-md bg-slate-100 flex items-center justify-center overflow-hidden">
                                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80" alt="User" class="w-full h-full object-cover">
                                    </div>
                                    <div class="w-12 h-12 rounded-full border-2 border-white shadow-md bg-[color:var(--color-accent)] flex items-center justify-center text-white text-xs font-bold">
                                        99%
                                    </div>
                                </div>
                                <div class="text-sm font-medium text-slate-500 leading-tight">
                                    <span class="text-slate-900 font-bold block">Client Satisfaction</span>
                                    In tech innovation
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Resume original container -->
    <section class="relative z-10 bg-slate-50" data-cv>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 space-y-20">

        <section id="stats-section" class="relative bg-slate-900 rounded-[2rem] shadow-2xl scroll-fade-up overflow-hidden border border-slate-800" data-cv>
            <!-- Background Texture -->
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-20 pointer-events-none z-0"></div>

            <!-- Creative Abstract Shapes -->
            <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-[color:var(--color-accent)] opacity-10 rounded-full blur-[100px] pointer-events-none z-0 transform -translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-orange-600 opacity-10 rounded-full blur-[120px] pointer-events-none z-0 transform translate-x-1/3 translate-y-1/3"></div>

            <!-- Diagonal Geometric Overlays -->
            <div class="absolute inset-0 pointer-events-none z-0 overflow-hidden">
                <div class="absolute top-[-20%] left-[-10%] w-[50%] h-[150%] bg-gradient-to-r from-white/5 to-transparent transform rotate-[25deg] origin-top-left"></div>
                <div class="absolute bottom-[-20%] right-[-10%] w-[40%] h-[150%] bg-gradient-to-l from-white/5 to-transparent transform rotate-[25deg] origin-bottom-right"></div>
            </div>

            <div class="relative z-10 px-6 sm:px-12 py-16 sm:py-20">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12 sm:gap-8 lg:gap-12 text-center">
                    <div class="flex flex-col items-center justify-center">
                        <div class="text-5xl sm:text-6xl font-extrabold text-[color:var(--color-accent)] mb-4 tracking-tight drop-shadow-md">
                            <span class="counter" data-target="198">0</span>+
                        </div>
                        <div class="text-slate-300 font-medium text-[15px] sm:text-base leading-relaxed max-w-[200px]">
                            Over 10,000<br/>subscribers and...
                        </div>
                    </div>
                    <div class="flex flex-col items-center justify-center">
                        <div class="text-5xl sm:text-6xl font-extrabold text-[color:var(--color-accent)] mb-4 tracking-tight drop-shadow-md">
                            <span class="counter" data-target="895">0</span>+
                        </div>
                        <div class="text-slate-300 font-medium text-[15px] sm:text-base leading-relaxed max-w-[200px]">
                            More than 100 expert<br/>articles published...
                        </div>
                    </div>
                    <div class="flex flex-col items-center justify-center">
                        <div class="text-5xl sm:text-6xl font-extrabold text-[color:var(--color-accent)] mb-4 tracking-tight drop-shadow-md">
                            <span class="counter" data-target="450">0</span>+
                        </div>
                        <div class="text-slate-300 font-medium text-[15px] sm:text-base leading-relaxed max-w-[200px]">
                            Leading the way with<br/>50+ webinars hosted...
                        </div>
                    </div>
                    <div class="flex flex-col items-center justify-center">
                        <div class="text-5xl sm:text-6xl font-extrabold text-[color:var(--color-accent)] mb-4 tracking-tight drop-shadow-md">
                            <span class="counter" data-target="152">0</span>+
                        </div>
                        <div class="text-slate-300 font-medium text-[15px] sm:text-base leading-relaxed max-w-[200px]">
                            Partnered with top<br/>technology firms...
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Workflow Section -->
        <section id="workflow-section" class="relative py-16 sm:py-20 bg-slate-50 overflow-hidden" aria-label="Our Workflow Process">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-8 items-center">

                    <!-- Left Column: Content -->
                    <div class="scroll-fade-up lg:pr-8">
                        <div class="inline-flex items-center justify-center px-4 py-1.5 rounded-full bg-blue-100 border border-blue-200 text-blue-700 text-sm font-semibold tracking-wide uppercase mb-6 shadow-sm">
                            Workflow Process
                        </div>
                        <h2 class="text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight mb-6">
                            A seamless journey to <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">success.</span>
                        </h2>
                        <p class="text-lg text-slate-600 leading-relaxed mb-8">
                            Experience our interconnected process, designed to flow organically from initial consultation to final feedback. We ensure every step is optimized, transparent, and built to deliver exceptional results.
                        </p>

                        <div class="space-y-6">
                            <div class="flex items-start group">
                                <div class="flex-shrink-0 flex items-center justify-center w-12 h-12 rounded-full bg-blue-50 text-blue-600 font-bold shadow-sm border border-blue-200 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">1</div>
                                <div class="ml-4">
                                    <h4 class="text-xl font-bold text-slate-900">Consultation & Strategy</h4>
                                    <p class="mt-1 text-slate-500 text-base">Identifying goals, understanding needs, and mapping the vision.</p>
                                </div>
                            </div>
                            <div class="flex items-start group">
                                <div class="flex-shrink-0 flex items-center justify-center w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 font-bold shadow-sm border border-indigo-200 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">2</div>
                                <div class="ml-4">
                                    <h4 class="text-xl font-bold text-slate-900">Research & Discovery</h4>
                                    <p class="mt-1 text-slate-500 text-base">Curating insights, analyzing data, and defining the architecture.</p>
                                </div>
                            </div>
                            <div class="flex items-start group">
                                <div class="flex-shrink-0 flex items-center justify-center w-12 h-12 rounded-full bg-violet-50 text-violet-600 font-bold shadow-sm border border-violet-200 group-hover:bg-violet-600 group-hover:text-white transition-colors duration-300">3</div>
                                <div class="ml-4">
                                    <h4 class="text-xl font-bold text-slate-900">Agile Delivery</h4>
                                    <p class="mt-1 text-slate-500 text-base">Building out structured, high-performance solutions iteratively.</p>
                                </div>
                            </div>
                            <div class="flex items-start group">
                                <div class="flex-shrink-0 flex items-center justify-center w-12 h-12 rounded-full bg-purple-50 text-purple-600 font-bold shadow-sm border border-purple-200 group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300">4</div>
                                <div class="ml-4">
                                    <h4 class="text-xl font-bold text-slate-900">Feedback & Refinement</h4>
                                    <p class="mt-1 text-slate-500 text-base">Continuous improvement to ensure long-term value and stability.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Flow Canvas -->
                    <div class="relative w-full h-[500px] sm:h-[650px] bg-white rounded-[2.5rem] shadow-[0_20px_50px_-12px_rgba(0,0,0,0.1)] border border-slate-100 overflow-hidden group/canvas scroll-fade-up" style="animation-delay: 0.2s;">
                        <!-- Decorative background glow -->
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-3/4 h-3/4 bg-blue-50 rounded-full blur-3xl opacity-60 pointer-events-none"></div>

                        <canvas id="flow-canvas" class="absolute inset-0 w-full h-full"></canvas>

                        <!-- Nodes (Absolute Zig-Zag Positioning) -->
                        <div class="hub-container absolute top-[15%] left-[20%] flex flex-col items-center group cursor-pointer -translate-x-1/2 -translate-y-1/2">
                            <div class="relative w-16 h-16 rounded-full bg-white border-[4px] border-blue-500 shadow-[0_0_20px_rgba(59,130,246,0.4)] flex items-center justify-center text-blue-600 font-black text-2xl z-10 transition-transform duration-500 group-hover:scale-110 group-hover:shadow-[0_0_30px_rgba(59,130,246,0.6)]">
                                1
                                <div class="absolute inset-0 rounded-full bg-blue-400 opacity-20 animate-ping"></div>
                            </div>
                            <div class="mt-3 text-center transition-all duration-300 transform group-hover:-translate-y-1">
                                <h3 class="font-bold text-slate-900 text-sm sm:text-base bg-white/90 px-3 py-1 rounded-lg backdrop-blur-sm shadow-sm">Consultation</h3>
                            </div>
                        </div>

                        <div class="hub-container absolute top-[38%] right-[15%] flex flex-col items-center group cursor-pointer translate-x-1/2 -translate-y-1/2">
                            <div class="relative w-16 h-16 rounded-full bg-white border-[4px] border-indigo-500 shadow-[0_0_20px_rgba(99,102,241,0.4)] flex items-center justify-center text-indigo-600 font-black text-2xl z-10 transition-transform duration-500 group-hover:scale-110 group-hover:shadow-[0_0_30px_rgba(99,102,241,0.6)]">
                                2
                                <div class="absolute inset-0 rounded-full bg-indigo-400 opacity-20 animate-ping" style="animation-delay: 0.5s"></div>
                            </div>
                            <div class="mt-3 text-center transition-all duration-300 transform group-hover:-translate-y-1">
                                <h3 class="font-bold text-slate-900 text-sm sm:text-base bg-white/90 px-3 py-1 rounded-lg backdrop-blur-sm shadow-sm">Research</h3>
                            </div>
                        </div>

                        <div class="hub-container absolute bottom-[38%] left-[20%] flex flex-col items-center group cursor-pointer -translate-x-1/2 translate-y-1/2">
                            <div class="relative w-16 h-16 rounded-full bg-white border-[4px] border-violet-500 shadow-[0_0_20px_rgba(139,92,246,0.4)] flex items-center justify-center text-violet-600 font-black text-2xl z-10 transition-transform duration-500 group-hover:scale-110 group-hover:shadow-[0_0_30px_rgba(139,92,246,0.6)]">
                                3
                                <div class="absolute inset-0 rounded-full bg-violet-400 opacity-20 animate-ping" style="animation-delay: 1s"></div>
                            </div>
                            <div class="mt-3 text-center transition-all duration-300 transform group-hover:-translate-y-1">
                                <h3 class="font-bold text-slate-900 text-sm sm:text-base bg-white/90 px-3 py-1 rounded-lg backdrop-blur-sm shadow-sm">Delivery</h3>
                            </div>
                        </div>

                        <div class="hub-container absolute bottom-[15%] right-[20%] flex flex-col items-center group cursor-pointer translate-x-1/2 translate-y-1/2">
                            <div class="relative w-16 h-16 rounded-full bg-white border-[4px] border-purple-500 shadow-[0_0_20px_rgba(168,85,247,0.4)] flex items-center justify-center text-purple-600 font-black text-2xl z-10 transition-transform duration-500 group-hover:scale-110 group-hover:shadow-[0_0_30px_rgba(168,85,247,0.6)]">
                                4
                                <div class="absolute inset-0 rounded-full bg-purple-400 opacity-20 animate-ping" style="animation-delay: 1.5s"></div>
                            </div>
                            <div class="mt-3 text-center transition-all duration-300 transform group-hover:-translate-y-1">
                                <h3 class="font-bold text-slate-900 text-sm sm:text-base bg-white/90 px-3 py-1 rounded-lg backdrop-blur-sm shadow-sm">Feedback</h3>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const canvas = document.getElementById('flow-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            const hubs = document.querySelectorAll('.hub-container');

            let width, height;
            let paths = [];
            let progress = 0;
            let animationFrameId;

            const colors = [
                {r: 59, g: 130, b: 246}, // Blue
                {r: 99, g: 102, b: 241}, // Indigo
                {r: 139, g: 92, b: 246}, // Violet
                {r: 168, g: 85, b: 247}  // Purple
            ];

            function init() {
                const rect = canvas.parentElement.getBoundingClientRect();
                width = rect.width;
                height = rect.height;
                canvas.width = width * window.devicePixelRatio;
                canvas.height = height * window.devicePixelRatio;
                ctx.scale(window.devicePixelRatio, window.devicePixelRatio);

                generateNetwork();
            }

            function generateNetwork() {
                paths = [];

                const hubCenters = Array.from(hubs).map(hub => {
                    const rect = hub.querySelector('.w-16').getBoundingClientRect(); // get the circle
                    const canvasRect = canvas.getBoundingClientRect();
                    return {
                        x: rect.left - canvasRect.left + rect.width / 2,
                        y: rect.top - canvasRect.top + rect.height / 2
                    };
                });

                // Create organic branching network between hubs
                for (let i = 0; i < hubCenters.length - 1; i++) {
                    const start = hubCenters[i];
                    const end = hubCenters[i+1];
                    const dx = end.x - start.x;
                    const dy = end.y - start.y;

                    // Elegant S-curves based on position
                    // Ensure the curve bows out beautifully in the middle
                    const cp1x = start.x + dx * 0.5;
                    const cp1y = start.y;
                    const cp2x = start.x + dx * 0.5;
                    const cp2y = end.y;

                    // Main thick connecting trunk
                    paths.push({
                        startX: start.x, startY: start.y,
                        cp1x: cp1x, cp1y: cp1y,
                        cp2x: cp2x, cp2y: cp2y,
                        endX: end.x, endY: end.y,
                        colorStart: colors[i], colorEnd: colors[i+1],
                        thickness: 4,
                        dashOffset: Math.random() * 100,
                        speed: 1.2,
                        delay: i * 0.2, // sequential flow
                        isMain: true
                    });

                    // Generate beautiful flowing sub-paths (energy tendrils)
                    const numBranches = 10;
                    for (let j = 0; j < numBranches; j++) {
                        // Spread out the control points for an organic sweeping feel
                        const spreadX1 = (Math.random() - 0.5) * (Math.abs(dx) * 0.8 + 50);
                        const spreadY1 = (Math.random() - 0.5) * (Math.abs(dy) * 0.5 + 50);
                        const spreadX2 = (Math.random() - 0.5) * (Math.abs(dx) * 0.8 + 50);
                        const spreadY2 = (Math.random() - 0.5) * (Math.abs(dy) * 0.5 + 50);

                        paths.push({
                            startX: start.x, startY: start.y,
                            cp1x: cp1x + spreadX1,
                            cp1y: cp1y + spreadY1,
                            cp2x: cp2x + spreadX2,
                            cp2y: cp2y + spreadY2,
                            endX: end.x, endY: end.y,
                            colorStart: colors[i], colorEnd: colors[i+1],
                            thickness: Math.random() * 1.5 + 0.5,
                            dashOffset: Math.random() * 200,
                            speed: 0.8 + Math.random() * 1.5,
                            delay: i * 0.2 + Math.random() * 0.3,
                            isMain: false
                        });
                    }
                }
            }

            function draw() {
                ctx.clearRect(0, 0, width, height);

                if (progress < 1.5) { // allow time for delays
                    progress += 0.005; // smooth reveal
                }

                paths.forEach(path => {
                    const drawProgress = Math.max(0, Math.min(1, (progress - path.delay) * 2));
                    if (drawProgress <= 0) return;

                    // Draw base path
                    ctx.beginPath();
                    ctx.moveTo(path.startX, path.startY);

                    const t = drawProgress;

                    if (t >= 1) {
                        ctx.bezierCurveTo(path.cp1x, path.cp1y, path.cp2x, path.cp2y, path.endX, path.endY);
                    } else {
                        // De Casteljau's algorithm for drawing a partial bezier curve
                        const cx = path.startX + (path.cp1x - path.startX) * t;
                        const cy = path.startY + (path.cp1y - path.startY) * t;
                        const dx = path.cp1x + (path.cp2x - path.cp1x) * t;
                        const dy = path.cp1y + (path.cp2y - path.cp1y) * t;
                        const ex = path.cp2x + (path.endX - path.cp2x) * t;
                        const ey = path.cp2y + (path.endY - path.cp2y) * t;

                        const fx = cx + (dx - cx) * t;
                        const fy = cy + (dy - cy) * t;
                        const gx = dx + (ex - dx) * t;
                        const gy = dy + (ey - dy) * t;

                        const hx = fx + (gx - fx) * t;
                        const hy = fy + (gy - fy) * t;

                        ctx.bezierCurveTo(cx, cy, fx, fy, hx, hy);
                    }

                    const grad = ctx.createLinearGradient(path.startX, path.startY, path.endX, path.endY);
                    grad.addColorStop(0, `rgba(${path.colorStart.r}, ${path.colorStart.g}, ${path.colorStart.b}, ${path.isMain ? 0.3 : 0.15})`);
                    grad.addColorStop(1, `rgba(${path.colorEnd.r}, ${path.colorEnd.g}, ${path.colorEnd.b}, ${path.isMain ? 0.3 : 0.15})`);

                    ctx.strokeStyle = grad;
                    ctx.lineWidth = path.thickness;
                    ctx.lineCap = 'round';
                    ctx.stroke();

                    // Draw flowing energy dashes over the paths
                    if (t > 0.3) {
                        path.dashOffset -= path.speed;
                        ctx.save();
                        ctx.beginPath();
                        ctx.moveTo(path.startX, path.startY);

                        if (t >= 1) {
                            ctx.bezierCurveTo(path.cp1x, path.cp1y, path.cp2x, path.cp2y, path.endX, path.endY);
                            ctx.strokeStyle = `rgba(${path.colorEnd.r}, ${path.colorEnd.g}, ${path.colorEnd.b}, ${path.isMain ? 0.8 : 0.4})`;
                            ctx.lineWidth = path.thickness;
                            ctx.setLineDash([path.isMain ? 20 : 6, path.isMain ? 120 : 80]);
                            ctx.lineDashOffset = path.dashOffset;
                            ctx.stroke();
                        }
                        ctx.restore();
                    }
                });

                animationFrameId = requestAnimationFrame(draw);
            }

            // Init with slight delay to ensure layout is settled
            setTimeout(() => {
                init();

                const observer = new IntersectionObserver((entries) => {
                    if (entries[0].isIntersecting) {
                        progress = 0;
                        draw();
                        observer.disconnect();
                    }
                }, { threshold: 0.2 });
                observer.observe(document.getElementById('workflow-section'));

            }, 300); // slightly longer delay for font/layout load

            window.addEventListener('resize', () => {
                cancelAnimationFrame(animationFrameId);
                init();
                progress = 1.5; // instantly draw full on resize
                draw();
            });
        });
        </script>

        <section class="py-24 relative overflow-hidden bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-6 mb-16 scroll-fade-up">
                    <div class="max-w-2xl">
                        <div class="inline-flex items-center justify-center px-4 py-1.5 rounded-full bg-slate-100 border border-slate-200 text-slate-700 text-sm font-semibold tracking-wide uppercase mb-4 shadow-sm">
                            Our Journal
                        </div>
                        <h2 class="text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight">Latest <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">Stories.</span></h2>
                        <p class="mt-4 text-lg text-slate-600">Fresh reads, clear summaries, and practical takeaways to keep you ahead of the curve.</p>
                    </div>
                    <a href="{{ route('blog') }}" wire:navigate class="hidden sm:inline-flex items-center justify-center px-6 py-3 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800 transition-colors duration-300 shadow-lg shadow-slate-900/20 group">
                        <span class="text-white">View all stories</span>
                        <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 sm:gap-10">
                    @forelse($latestPosts as $post)
                        <a href="{{ route('blog') }}" wire:navigate class="group block h-full scroll-fade-up" style="animation-delay: {{ $loop->index * 0.1 }}s;">
                            <div class="relative h-full flex flex-col bg-white rounded-3xl border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden transition-all duration-500 hover:shadow-[0_20px_40px_rgb(0,0,0,0.08)] hover:-translate-y-2">
                                <!-- Image/Cover Area -->
                                <div class="relative h-56 w-full overflow-hidden bg-slate-100">
                                    @if($post->featured_image)
                                        <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                                        <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-slate-900/70 to-transparent z-10"></div>
                                    @else
                                        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-purple-500/10 z-10 mix-blend-overlay group-hover:opacity-0 transition-opacity duration-500"></div>
                                        <div class="absolute inset-0 bg-gradient-to-br from-slate-100 to-slate-200"></div>
                                        <div class="absolute inset-0 flex items-center justify-center opacity-20">
                                            <svg class="w-20 h-20 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v10a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                    <!-- Category Badge -->
                                    <div class="absolute top-4 left-4 z-20">
                                        <span class="px-3 py-1 bg-white/90 backdrop-blur-md rounded-lg text-xs font-bold text-slate-800 shadow-sm">
                                            Insight
                                        </span>
                                    </div>
                                </div>

                                <!-- Content Area -->
                                <div class="p-8 flex flex-col flex-grow relative bg-white z-20">
                                    <div class="flex items-center gap-3 text-sm text-slate-500 font-medium mb-3">
                                        <time datetime="{{ $post->published_at?->format('Y-m-d') ?? now()->format('Y-m-d') }}">
                                            {{ $post->published_at?->format('M j, Y') ?? 'Recent' }}
                                        </time>
                                        <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                        <span>5 min read</span>
                                    </div>

                                    <h3 class="text-2xl font-bold text-slate-900 leading-snug mb-3 group-hover:text-blue-600 transition-colors duration-300 line-clamp-2">
                                        {{ $post->title }}
                                    </h3>

                                    <p class="text-slate-600 leading-relaxed line-clamp-3 mb-6 flex-grow">
                                        {{ $post->excerpt ?? Str::limit(strip_tags($post->content), 140) }}
                                    </p>

                                    <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between">
                                        <span class="text-blue-600 font-semibold group-hover:text-blue-700 transition-colors">Read Article</span>
                                        <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                            <svg class="w-4 h-4 transform group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="md:col-span-3">
                            <div class="relative overflow-hidden rounded-[2.5rem] bg-slate-50 border border-slate-100 p-12 sm:p-20 text-center shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
                                <!-- Decorative background elements -->
                                <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
                                    <div class="absolute -top-24 -left-24 w-64 h-64 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70"></div>
                                    <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-indigo-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70"></div>
                                </div>

                                <div class="relative z-10">
                                    <div class="w-24 h-24 mx-auto rounded-full bg-white shadow-sm flex items-center justify-center text-slate-300 mb-8 border border-slate-100">
                                        <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v10a2 2 0 01-2 2z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h8" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 8h4" />
                                        </svg>
                                    </div>
                                    <h3 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-4 tracking-tight">No stories published yet</h3>
                                    <p class="text-lg text-slate-500 max-w-xl mx-auto mb-10 leading-relaxed">
                                        We are currently crafting some amazing content. Check back later for fresh insights, clear summaries, and practical takeaways.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="mt-10 sm:hidden">
                    <a href="{{ route('blog') }}" wire:navigate class="flex items-center justify-center w-full px-6 py-4 rounded-xl bg-slate-900 text-white font-semibold shadow-lg shadow-slate-900/20">
                        <span class="text-white">View all stories</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="py-24 relative overflow-hidden bg-slate-50">
            <!-- Decorative background elements -->
            <div class="absolute top-0 right-0 -mt-20 -mr-20 w-80 h-80 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>
            <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-80 h-80 bg-indigo-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-6 mb-16 scroll-fade-up">
                    <div class="max-w-2xl">
                        <div class="inline-flex items-center justify-center px-4 py-1.5 rounded-full bg-white border border-slate-200 text-slate-700 text-sm font-semibold tracking-wide uppercase mb-4 shadow-sm">
                            What Our Clients Say
                        </div>
                        <h2 class="text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight">Client <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">Testimonials.</span></h2>
                    </div>
                    <div class="max-w-md">
                        <p class="text-lg text-slate-600">Hear from our satisfied clients about how our services have helped them navigate the complexities of finance and cryptocurrency.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Testimonial 1 -->
                    <div class="bg-white rounded-3xl p-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 relative group hover:-translate-y-2 transition-transform duration-500 scroll-fade-up">
                        <div class="absolute top-8 right-8 text-blue-50 group-hover:text-blue-100 transition-colors duration-500">
                            <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                            </svg>
                        </div>
                        <div class="flex items-center gap-4 mb-6 relative z-10">
                            <img src="https://ui-avatars.com/api/?name=Smith&background=0D8ABC&color=fff&size=128" alt="Smith" class="w-14 h-14 rounded-full object-cover border-2 border-white shadow-md">
                            <div>
                                <h4 class="text-lg font-bold text-slate-900">Smith</h4>
                                <p class="text-sm text-slate-500">@smith</p>
                            </div>
                        </div>
                        <div class="flex gap-1 mb-6">
                            @for($i = 0; $i < 4; $i++)
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                            <svg class="w-5 h-5 text-slate-200" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        <p class="text-slate-600 leading-relaxed relative z-10">
                            "QFS-DailyNews has transformed the way I view investments in the crypto space. Their insights are invaluable and consistently help me make better financial decisions."
                        </p>
                    </div>

                    <!-- Testimonial 2 -->
                    <div class="bg-white rounded-3xl p-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 relative group hover:-translate-y-2 transition-transform duration-500 scroll-fade-up" style="animation-delay: 0.1s;">
                        <div class="absolute top-8 right-8 text-indigo-50 group-hover:text-indigo-100 transition-colors duration-500">
                            <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                            </svg>
                        </div>
                        <div class="flex items-center gap-4 mb-6 relative z-10">
                            <img src="https://ui-avatars.com/api/?name=Jones&background=4F46E5&color=fff&size=128" alt="Jones" class="w-14 h-14 rounded-full object-cover border-2 border-white shadow-md">
                            <div>
                                <h4 class="text-lg font-bold text-slate-900">Jones</h4>
                                <p class="text-sm text-slate-500">@jones</p>
                            </div>
                        </div>
                        <div class="flex gap-1 mb-6">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <p class="text-slate-600 leading-relaxed relative z-10">
                            "The knowledge I've gained from QFS-DailyNews's webinars has been a game changer for my investment strategies. Highly recommended to anyone serious about finance."
                        </p>
                    </div>

                    <!-- Testimonial 3 -->
                    <div class="bg-white rounded-3xl p-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 relative group hover:-translate-y-2 transition-transform duration-500 scroll-fade-up" style="animation-delay: 0.2s;">
                        <div class="absolute top-8 right-8 text-purple-50 group-hover:text-purple-100 transition-colors duration-500">
                            <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                            </svg>
                        </div>
                        <div class="flex items-center gap-4 mb-6 relative z-10">
                            <img src="https://ui-avatars.com/api/?name=Mary&background=7C3AED&color=fff&size=128" alt="Mary" class="w-14 h-14 rounded-full object-cover border-2 border-white shadow-md">
                            <div>
                                <h4 class="text-lg font-bold text-slate-900">Mary</h4>
                                <p class="text-sm text-slate-500">@mary</p>
                            </div>
                        </div>
                        <div class="flex gap-1 mb-6">
                            @for($i = 0; $i < 4; $i++)
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                            <svg class="w-5 h-5 text-slate-200" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        <p class="text-slate-600 leading-relaxed relative z-10">
                            "I appreciate the timely updates and expert analysis provided by QFS-DailyNews. Truly a top-notch service that I rely on every single day."
                        </p>
                    </div>
                </div>
            </div>
        </section>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const counters = document.querySelectorAll('.counter');

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const counter = entry.target;
                        const target = +counter.getAttribute('data-target');
                        const duration = 2000; // Total animation time in ms
                        const frameDuration = 1000 / 60; // 60fps
                        const totalFrames = Math.round(duration / frameDuration);
                        let frame = 0;

                        const easeOutQuad = t => t * (2 - t);

                        const animate = () => {
                            frame++;
                            const progress = easeOutQuad(frame / totalFrames);
                            const currentCount = Math.round(target * progress);

                            counter.innerText = currentCount;

                            if (frame < totalFrames) {
                                requestAnimationFrame(animate);
                            } else {
                                counter.innerText = target;
                            }
                        };

                        requestAnimationFrame(animate);
                        observer.unobserve(counter);
                    }
                });
            }, { threshold: 0.5 });

            counters.forEach(counter => {
                observer.observe(counter);
            });
        });
    </script>
</x-layouts.app>
