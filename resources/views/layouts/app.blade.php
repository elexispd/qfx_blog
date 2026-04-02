<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? 'QFS DailyNews | Quantum Finance System' }}</title>
        <meta name="theme-color" content="#f6f7fb">
        <link rel="icon" type="image/png" href="{{ asset('qfs_logo.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('qfs_logo.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="preconnect" href="https://images.unsplash.com" crossorigin>
        <link rel="preconnect" href="https://translate.googleapis.com" crossorigin>
        <link rel="preconnect" href="https://translate.google.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link href="{{ asset('css/style.css') }}" rel="stylesheet">
        @livewireStyles
    </head>
        @php
            $isHome = request()->routeIs('home');
        @endphp
    <body class="font-sans antialiased text-slate-900 selection:bg-[color:var(--color-accent)]/25 selection:text-slate-950 relative min-h-screen flex flex-col {{ $isHome ? 'is-home' : '' }}">
        <a href="#content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:rounded-full focus:bg-white focus:text-slate-950 focus:shadow-lg border border-slate-200">
            Skip to content
        </a>

        <div class="site-bg" aria-hidden="true"></div>

        @persist('site-nav')
            @php
                $nav = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'About', 'route' => 'about'],
                    ['label' => 'Services', 'route' => 'services'],
                    ['label' => 'Blog', 'route' => 'blog'],
                    ['label' => 'Contact', 'route' => 'contact'],
                    ['label' => 'Newsletter', 'route' => 'newsletter'],
                ];
            @endphp
            <div class="site-nav-wrap">
                <div class="nav-topbar" aria-label="Site top bar">
                    <div class="nav-topbar__inner">
                        <div class="nav-topbar__left">
                            <span class="inline-flex items-center gap-2">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.08 4.18 2 2 0 0 1 4.06 2h3a2 2 0 0 1 2 1.72c.12.86.3 1.7.57 2.5a2 2 0 0 1-.45 2.11L8.09 9.41a16 16 0 0 0 6.5 6.5l1.08-1.09a2 2 0 0 1 2.11-.45c.8.27 1.64.45 2.5.57A2 2 0 0 1 22 16.92Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                +44 745 341 8854
                            </span>
                        </div>
                        <div class="nav-topbar__center">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            United Kingdom
                        </div>
                        <div class="nav-topbar__right">
                            <a href="#" class="inline-flex items-center gap-2" aria-label="Facebook">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                            </a>
                            <a href="#" class="inline-flex items-center gap-2" aria-label="X">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                            </a>
                            <a href="#" class="inline-flex items-center gap-2" aria-label="Instagram">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5Zm10.05 2.3a.95.95 0 1 1 0 1.9.95.95 0 0 1 0-1.9ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 1.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <nav class="nav-shell" aria-label="Primary navigation">
                    <div class="nav-shell__inner">
                        <a href="{{ route('home') }}" wire:navigate class="brand focus:outline-none">
                            <span class="brand__mark" aria-hidden="true">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            </span>
                            <span class="text-xl font-extrabold tracking-tight text-slate-900">QFS-<span class="text-[color:var(--color-accent)]">DailyNews</span></span>
                        </a>

                        <ul class="nav-links" role="list">
                            @foreach($nav as $item)
                                @php
                                    $isActive = request()->routeIs($item['route']);
                                @endphp
                                <li>
                                    <a href="{{ route($item['route']) }}" wire:navigate class="{{ $isActive ? 'nav-link is-active' : 'nav-link' }}">
                                        {{ $item['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        <div class="hidden lg:flex items-center gap-3 flex-shrink-0">
                            <div class="nav-social">
                                <a href="#" class="nav-icon" aria-label="Facebook">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                                </a>
                                <a href="#" class="nav-icon" aria-label="X">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                                </a>
                            </div>
                            <a href="{{ route('contact') }}" wire:navigate class="btn-primary px-5 py-2.5 text-[14px] font-bold">
                                Learn More
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>

                        <div class="lg:hidden flex items-center pr-2">
                            <button
                                type="button"
                                class="p-2 rounded-full text-slate-800 hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-[color:var(--color-accent)]"
                                aria-label="Open menu"
                                aria-controls="mobile-menu"
                                aria-expanded="false"
                                data-mobile-menu-button
                                onclick="document.getElementById('mobile-menu').classList.toggle('hidden');"
                            >
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- Mobile Menu -->
            <div class="lg:hidden hidden fixed inset-0 z-40 bg-white/97 pt-28 px-4 overflow-y-auto" id="mobile-menu" data-mobile-menu>
                <button type="button" class="absolute top-8 right-6 p-2 rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200" onclick="document.getElementById('mobile-menu').classList.add('hidden');">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <div class="flex flex-col gap-3 max-w-sm mx-auto pb-10">
                    <div class="text-center mb-6">
                        <span class="text-2xl font-bold tracking-tight text-slate-900">
                            QFS-<span class="text-[color:var(--color-accent)]">DailyNews</span>
                        </span>
                    </div>
                    @foreach($nav ?? [] as $item)
                        <a href="{{ route($item['route'] ?? 'home') }}" wire:navigate class="px-6 py-4 rounded-2xl bg-white shadow-sm border border-slate-100 text-slate-800 font-semibold text-lg text-center hover:border-[color:var(--color-accent)]/30 hover:text-[color:var(--color-accent)] transition-all focus:outline-none focus:ring-2 focus:ring-[color:var(--color-accent)]" onclick="document.getElementById('mobile-menu').classList.add('hidden');">{{ $item['label'] ?? '' }}</a>
                    @endforeach
                    <div class="h-px bg-slate-200 my-4"></div>
                    <a href="{{ route('contact') }}" wire:navigate class="px-6 py-4 rounded-2xl bg-[color:var(--color-accent)] text-white font-bold text-lg text-center hover:bg-[color:var(--color-accent-strong)] transition-colors shadow-md focus:outline-none focus:ring-2 focus:ring-[color:var(--color-accent)]" onclick="document.getElementById('mobile-menu').classList.add('hidden');">Subscribe</a>
                </div>
            </div>
        @endpersist

        <main id="content" class="flex-grow pt-[7.5rem] lg:pt-[9.5rem]">
            {{ $slot }}
        </main>

        <footer class="mt-20 border-t border-slate-800 bg-slate-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <!-- Newsletter Section -->
                <div class="mb-16 rounded-[2.5rem] bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700 p-8 sm:p-12 relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-[color:var(--color-accent)] opacity-10 blur-3xl pointer-events-none"></div>
                    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-64 h-64 rounded-full bg-blue-500 opacity-5 blur-3xl pointer-events-none"></div>

                    <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-10">
                        <div class="max-w-xl text-center lg:text-left">
                            <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight mb-4">Join Our Newsletter</h2>
                            <p class="text-lg text-slate-400">
                                Get the latest news, deep-dive explainers, and practical insights delivered directly to your inbox every week. No spam, just quality content.
                            </p>
                        </div>
                        <div class="w-full lg:w-auto flex-shrink-0">
                            <livewire:subscribe-form variant="footer" />
                            <p class="mt-3 text-sm text-slate-500 text-center lg:text-left">
                                We care about your data in our <a href="#" class="text-slate-400 hover:text-white underline underline-offset-2 transition-colors">privacy policy</a>.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="card p-8 md:p-10 bg-slate-800 border-slate-700">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                        <div class="lg:col-span-5">
                            <div class="h-display text-2xl font-bold text-white">
                                QFS-<span class="text-[color:var(--color-accent)]">DailyNews</span>
                            </div>
                            <p class="mt-3 text-slate-400 leading-relaxed">
                                A clean, friendly blog for daily news, explainers, and practical insights—built for reading and returning.
                            </p>
                            <div class="mt-6 flex flex-wrap gap-3">
                                <a href="{{ route('blog') }}" wire:navigate class="btn-ghost px-5 py-2.5 text-slate-300 hover:text-white hover:bg-slate-700">Browse Articles</a>
                                <a href="{{ route('contact') }}" wire:navigate class="btn-primary px-5 py-2.5">Contact</a>
                            </div>
                        </div>

                        <div class="lg:col-span-7">
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
                                <div class="space-y-2">
                                    <div class="text-sm font-semibold text-slate-300">Pages</div>
                                    <a href="{{ route('home') }}" wire:navigate class="block text-slate-500 hover:text-[color:var(--color-accent)] transition-colors">Home</a>
                                    <a href="{{ route('about') }}" wire:navigate class="block text-slate-500 hover:text-[color:var(--color-accent)] transition-colors">About</a>
                                    <a href="{{ route('services') }}" wire:navigate class="block text-slate-500 hover:text-[color:var(--color-accent)] transition-colors">Services</a>
                                    <a href="{{ route('blog') }}" wire:navigate class="block text-slate-500 hover:text-[color:var(--color-accent)] transition-colors">Blog</a>
                                </div>
                                <div class="space-y-2">
                                    <div class="text-sm font-semibold text-slate-300">Resources</div>
                                    <a href="{{ route('contact') }}" wire:navigate class="block text-slate-500 hover:text-[color:var(--color-accent)] transition-colors">Contact</a>
                                    <a href="{{ route('login') }}" wire:navigate class="block text-slate-500 hover:text-[color:var(--color-accent)] transition-colors">Admin</a>
                                </div>
                                <div class="space-y-2">
                                    <div class="text-sm font-semibold text-slate-300">Community</div>
                                    <a href="#" class="block text-slate-500 hover:text-[color:var(--color-accent)] transition-colors">Telegram</a>
                                    <a href="#" class="block text-slate-500 hover:text-[color:var(--color-accent)] transition-colors">WhatsApp</a>
                                </div>
                                <div class="space-y-2">
                                    <div class="text-sm font-semibold text-slate-300">Social</div>
                                    <a href="#" class="block text-slate-500 hover:text-[color:var(--color-accent)] transition-colors">Facebook</a>
                                    <a href="#" class="block text-slate-500 hover:text-[color:var(--color-accent)] transition-colors">X</a>
                                    <a href="#" class="block text-slate-500 hover:text-[color:var(--color-accent)] transition-colors">Instagram</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 pt-6 border-t border-slate-700 flex flex-col sm:flex-row gap-3 justify-between text-sm text-slate-500">
                        <p>&copy; {{ date('Y') }} QFS DailyNews. All rights reserved.</p>
                        <p>Designed for daily reading.</p>
                    </div>
                </div>
            </div>
        </footer>

        <div id="google_translate_element" style="position: absolute; left: -9999px; top: 0; height: 0; overflow: hidden;"></div>

        <!-- Custom Professional Language Selector -->
        <div class="fixed bottom-6 right-6 z-50">
            <div class="relative group" id="custom-lang-selector">
                <button type="button" class="flex items-center gap-2 px-4 py-3 bg-white border border-slate-200 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 text-slate-700 font-semibold focus:outline-none focus:ring-2 focus:ring-[color:var(--color-accent)]" id="current-lang-btn">
                    <img src="https://flagcdn.com/w40/us.png" alt="English" class="w-5 h-5 rounded-full object-cover" id="current-lang-flag">
                    <span id="current-lang-name">English</span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform duration-300 group-hover:-rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                    </svg>
                </button>

                <!-- Dropdown Menu -->
                <div class="absolute bottom-full right-0 mb-3 w-48 bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden opacity-0 invisible translate-y-4 transition-all duration-300 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 origin-bottom-right">
                    <div class="py-2" id="lang-options">
                        <button type="button" class="w-full flex items-center gap-3 px-4 py-2.5 text-left hover:bg-slate-50 transition-colors" data-lang="en" data-flag="us">
                            <img src="https://flagcdn.com/w40/us.png" alt="English" class="w-5 h-5 rounded-full object-cover shadow-sm">
                            <span class="text-sm font-medium text-slate-700">English</span>
                        </button>
                        <button type="button" class="w-full flex items-center gap-3 px-4 py-2.5 text-left hover:bg-slate-50 transition-colors" data-lang="es" data-flag="es">
                            <img src="https://flagcdn.com/w40/es.png" alt="Spanish" class="w-5 h-5 rounded-full object-cover shadow-sm">
                            <span class="text-sm font-medium text-slate-700">Español</span>
                        </button>
                        <button type="button" class="w-full flex items-center gap-3 px-4 py-2.5 text-left hover:bg-slate-50 transition-colors" data-lang="fr" data-flag="fr">
                            <img src="https://flagcdn.com/w40/fr.png" alt="French" class="w-5 h-5 rounded-full object-cover shadow-sm">
                            <span class="text-sm font-medium text-slate-700">Français</span>
                        </button>
                        <button type="button" class="w-full flex items-center gap-3 px-4 py-2.5 text-left hover:bg-slate-50 transition-colors" data-lang="de" data-flag="de">
                            <img src="https://flagcdn.com/w40/de.png" alt="German" class="w-5 h-5 rounded-full object-cover shadow-sm">
                            <span class="text-sm font-medium text-slate-700">Deutsch</span>
                        </button>
                        <button type="button" class="w-full flex items-center gap-3 px-4 py-2.5 text-left hover:bg-slate-50 transition-colors" data-lang="zh-CN" data-flag="de">
                            <img src="https://flagcdn.com/w40/cn.png" alt="Chinese" class="w-5 h-5 rounded-full object-cover shadow-sm">
                            <span class="text-sm font-medium text-slate-700">中文</span>
                        </button>
                        <button type="button" class="w-full flex items-center gap-3 px-4 py-2.5 text-left hover:bg-slate-50 transition-colors" data-lang="ar" data-flag="sa">
                            <img src="https://flagcdn.com/w40/sa.png" alt="Arabic" class="w-5 h-5 rounded-full object-cover shadow-sm">
                            <span class="text-sm font-medium text-slate-700">العربية</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <style>
            /* Completely hide Google Translate default UI */
            .goog-te-banner-frame.skiptranslate { display: none !important; }
            body { top: 0px !important; position: static !important; }
            .goog-logo-link { display: none !important; }
            .goog-te-gadget { height: 0px !important; overflow: hidden; display: none !important; }
            .goog-te-spinner-pos { display: none !important; }
            #goog-gt-tt, .goog-te-balloon-frame { display: none !important; }
            .skiptranslate { display: none !important; }
            .skiptranslate.goog-te-gadget { display: none !important; }
            body > .skiptranslate { display: none !important; }
            /* Prevent tooltip text from showing up on hover over translated words */
            font { background-color: transparent !important; box-shadow: none !important; color: inherit !important; }
        </style>

        <script type="text/javascript">
            let translateLoaded = false;
            let pendingTranslateLang = null;

            function googleTranslateElementInit() {
                new google.translate.TranslateElement({
                    pageLanguage: 'en',
                    includedLanguages: 'en,es,fr,de,zh-CN,ar',
                    autoDisplay: false,
                    multilanguagePage: true
                }, 'google_translate_element');

                const cookie = getCookie('googtrans');
                const cookieLang = cookie ? cookie.split('/').pop() : null;
                const langToApply = pendingTranslateLang ?? cookieLang;
                if (langToApply && langToApply !== 'en') {
                    ensureTranslateReady((combo) => {
                        combo.value = langToApply;
                        combo.dispatchEvent(new Event('input', { bubbles: true, cancelable: true }));
                        combo.dispatchEvent(new Event('change', { bubbles: true, cancelable: true }));
                        combo.dispatchEvent(new Event('click', { bubbles: true, cancelable: true }));
                    });
                }
            }

            const supportedTranslateLanguages = ['en', 'es', 'fr', 'de', 'zh-CN', 'ar'];

            function loadTranslateScript() {
                if (translateLoaded) return;
                translateLoaded = true;
                const script = document.createElement('script');
                script.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
                script.async = true;
                script.onerror = () => {
                    translateLoaded = false;
                };
                document.body.appendChild(script);
            }

            function getCookie(name) {
                const value = `; ${document.cookie}`;
                const parts = value.split(`; ${name}=`);
                if (parts.length === 2) return parts.pop().split(';').shift();
                return null;
            }

            function setTranslateCookie(langCode) {
                document.cookie = `googtrans=/en/${langCode}; path=/;`;
                document.cookie = `googtrans=/en/${langCode}; path=/; domain=${window.location.hostname}`;
            }

            function detectDeviceLanguage() {
                const nav = (navigator.languages && navigator.languages.length ? navigator.languages[0] : navigator.language || 'en') || 'en';
                const code = String(nav).toLowerCase();
                if (supportedTranslateLanguages.includes(code)) return code;
                if (code.startsWith('en')) return 'en';
                if (code.startsWith('es')) return 'es';
                if (code.startsWith('fr')) return 'fr';
                if (code.startsWith('de')) return 'de';
                if (code.startsWith('zh')) return 'zh-CN';
                if (code.startsWith('ar')) return 'ar';
                return 'en';
            }

            function ensureTranslateReady(fn) {
                const ready = () => {
                    const combo = document.querySelector('select.goog-te-combo');
                    if (!combo) return false;
                    fn(combo);
                    return true;
                };

                if (ready()) return;

                const start = performance.now();
                const tick = () => {
                    if (ready()) return;
                    if (performance.now() - start > 10000) return;
                    requestAnimationFrame(tick);
                };

                const mo = new MutationObserver(() => {
                    if (ready()) mo.disconnect();
                });
                mo.observe(document.documentElement, { childList: true, subtree: true });
                tick();
            }

            function applyTranslation(langCode) {
                if (!langCode) return;
                pendingTranslateLang = langCode;
                setTranslateCookie(langCode);
                loadTranslateScript();
                ensureTranslateReady((combo) => {
                    combo.value = langCode;
                    combo.dispatchEvent(new Event('input', { bubbles: true, cancelable: true }));
                    combo.dispatchEvent(new Event('change', { bubbles: true, cancelable: true }));
                    combo.dispatchEvent(new Event('click', { bubbles: true, cancelable: true }));
                });
            }

            function initLanguageSelector() {
                const currentLangBtn = document.getElementById('current-lang-btn');
                if (!currentLangBtn) return;
                if (currentLangBtn.dataset.translateBound === 'true') return;
                currentLangBtn.dataset.translateBound = 'true';

                const langOptions = document.querySelectorAll('#lang-options button');
                const currentLangFlag = document.getElementById('current-lang-flag');
                const currentLangName = document.getElementById('current-lang-name');

                const updateCustomUiFromCode = (langCode) => {
                    const option = document.querySelector(`#lang-options button[data-lang="${langCode}"]`);
                    if (!option) return;
                    if (currentLangName) currentLangName.textContent = option.querySelector('span')?.textContent ?? 'English';
                    if (currentLangFlag) currentLangFlag.src = option.querySelector('img')?.src ?? currentLangFlag.src;
                };

                currentLangBtn.addEventListener('click', loadTranslateScript, { once: true });
                currentLangBtn.addEventListener('pointerenter', loadTranslateScript, { once: true });

                const savedLangCookie = getCookie('googtrans');
                if (savedLangCookie) {
                    const savedLangCode = savedLangCookie.split('/').pop();
                    updateCustomUiFromCode(savedLangCode);
                    if (savedLangCode && savedLangCode !== 'en') applyTranslation(savedLangCode);
                } else {
                    const detected = detectDeviceLanguage();
                    if (detected !== 'en') {
                        updateCustomUiFromCode(detected);
                        applyTranslation(detected);
                    }
                }

                langOptions.forEach((button) => {
                    button.addEventListener('click', (e) => {
                        e.preventDefault();
                        const langCode = button.getAttribute('data-lang');
                        if (!langCode) return;

                        if (currentLangName) currentLangName.textContent = button.querySelector('span')?.textContent ?? 'English';
                        if (currentLangFlag) currentLangFlag.src = button.querySelector('img')?.src ?? currentLangFlag.src;

                        applyTranslation(langCode);
                    });
                });
            }

            document.addEventListener('DOMContentLoaded', initLanguageSelector);

            // Handle active nav state dynamically for Livewire navigation
            document.addEventListener('livewire:navigated', () => {
                initLanguageSelector();
                const currentPath = window.location.pathname;

                // Desktop nav links
                document.querySelectorAll('.nav-link').forEach(link => {
                    try {
                        const linkPath = new URL(link.href).pathname;
                        if (linkPath === currentPath) {
                            link.classList.add('is-active');
                        } else {
                            link.classList.remove('is-active');
                        }
                    } catch (e) {}
                });

                // Mobile nav links
                document.querySelectorAll('#mobile-menu a').forEach(link => {
                    try {
                        const linkPath = new URL(link.href).pathname;
                        if (linkPath === currentPath) {
                            link.classList.add('border-[color:var(--color-accent)]', 'text-[color:var(--color-accent)]');
                            link.classList.remove('border-slate-100', 'text-slate-800');
                        } else {
                            if(!link.classList.contains('bg-[color:var(--color-accent)]')) { // Skip the Subscribe button
                                link.classList.remove('border-[color:var(--color-accent)]', 'text-[color:var(--color-accent)]');
                                link.classList.add('border-slate-100', 'text-slate-800');
                            }
                        }
                    } catch (e) {}
                });
            });
        </script>

        @livewireScripts
    </body>
</html>
