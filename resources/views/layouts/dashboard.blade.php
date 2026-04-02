<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? 'Dashboard | QFS DailyNews' }}</title>
        <meta name="theme-color" content="#f8fafc">
        <link rel="icon" type="image/png" href="{{ asset('qfs_logo.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('qfs_logo.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link href="{{ asset('css/style.css') }}" rel="stylesheet">
        @livewireStyles
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
    <body class="font-sans antialiased text-slate-900 bg-slate-50 selection:bg-[color:var(--color-accent)]/15 selection:text-slate-950 min-h-screen">
        <div class="fixed inset-0 -z-10" aria-hidden="true">
            <div class="absolute inset-0 bg-[radial-gradient(60%_60%_at_15%_10%,rgba(59,130,246,0.18)_0%,rgba(59,130,246,0)_55%),radial-gradient(55%_55%_at_85%_25%,rgba(168,85,247,0.16)_0%,rgba(168,85,247,0)_60%),radial-gradient(55%_60%_at_55%_90%,rgba(16,185,129,0.14)_0%,rgba(16,185,129,0)_60%)]"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-slate-50 via-white to-slate-100"></div>
        </div>

        <div class="min-h-screen flex">
            <aside class="hidden lg:block w-[18.5rem]">
                @php
                    $routeName = request()->route()?->getName();
                    $isActive = fn (?string $name) => $name && $routeName === $name;

                    $navMain = [
                        [
                            'label' => 'Dashboard',
                            'route' => 'admin.dashboard',
                            'icon' => 'home',
                        ],
                        [
                            'label' => 'Articles',
                            'route' => 'admin.articles.index',
                            'icon' => 'doc',
                            'badge' => \App\Models\Article::count(),
                            'badgeTone' => 'cyan',
                        ],
                        [
                            'label' => 'Categories',
                            'route' => 'admin.categories.index',
                            'icon' => 'folder',
                        ],
                        [
                            'label' => 'Newsletter',
                            'route' => 'admin.newsletters.index',
                            'icon' => 'spark',
                            'badge' => 'New',
                            'badgeTone' => 'magenta',
                        ],
                        [
                            'label' => 'Contacts',
                            'route' => 'admin.contacts.index',
                            'icon' => 'inbox',
                            'badge' => \App\Models\ContactMessage::count(),
                            'badgeTone' => 'blue',
                        ],
                        [
                            'label' => 'Settings',
                            'route' => null,
                            'icon' => 'settings',
                        ],
                    ];
                @endphp

                <div class="h-full bg-[#0A0B10] border-r border-slate-800/60 shadow-[0_0_40px_-10px_rgba(139,92,246,0.15)] p-6 flex flex-col relative overflow-hidden group/sidebar">
                    <!-- Geometric glowing accent -->
                    <div class="absolute -top-24 -right-24 w-48 h-48 bg-fuchsia-600/20 rounded-full blur-[3rem] group-hover/sidebar:bg-fuchsia-500/30 transition-colors duration-700"></div>
                    <div class="absolute -bottom-24 -left-24 w-56 h-56 bg-blue-600/20 rounded-full blur-[3rem] group-hover/sidebar:bg-blue-500/30 transition-colors duration-700"></div>

                    <div class="flex items-center gap-4 px-2 pt-2 relative z-10">
                        <span class="relative inline-flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-fuchsia-600 shadow-[0_0_20px_rgba(139,92,246,0.5)] animate-[pulse_3s_ease-in-out_infinite]">
                            <div class="absolute inset-[1px] rounded-xl bg-[#0A0B10] z-0"></div>
                            <svg class="w-5 h-5 text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-fuchsia-400 z-10" viewBox="0 0 24 24" fill="none" aria-hidden="true" style="stroke: url(#grad1);">
                                <defs>
                                    <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                                      <stop offset="0%" stop-color="#60A5FA" />
                                      <stop offset="100%" stop-color="#E879F9" />
                                    </linearGradient>
                                </defs>
                                <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke="url(#grad1)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <div class="leading-tight">
                            <div class="text-sm font-black tracking-widest text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-fuchsia-400 uppercase">QFS News</div>
                            <div class="text-[10px] font-bold text-white/70 tracking-widest uppercase mt-0.5">Admin System</div>
                        </div>
                    </div>

                    <nav class="mt-8 px-1 space-y-2 relative z-10">
                        <div class="text-[10px] font-black tracking-[0.2em] text-white/50 mb-4 px-3 uppercase">Core Modules</div>

                        @foreach($navMain as $item)
                            @php
                                $active = $isActive($item['route'] ?? null);
                                $disabled = empty($item['route']);

                                $baseClasses = 'group flex items-center justify-between gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition-all duration-300 relative overflow-hidden';
                                $activeClasses = 'text-white shadow-[0_0_20px_rgba(139,92,246,0.25)]';
                                $inactiveClasses = 'text-white/70 hover:text-white hover:bg-white/[0.03]';
                                $disabledClasses = 'opacity-50 cursor-not-allowed';
                            @endphp

                            @if($disabled)
                                <button type="button" class="{{ $baseClasses }} {{ $active ? $activeClasses : $inactiveClasses }} {{ $disabledClasses }}">
                            @else
                                <a href="{{ route($item['route']) }}" wire:navigate class="{{ $baseClasses }} {{ $active ? $activeClasses : $inactiveClasses }}">
                            @endif

                                @if($active)
                                    <!-- Active glowing border & background -->
                                    <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-fuchsia-600/20 border border-fuchsia-500/30 rounded-xl"></div>
                                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-gradient-to-b from-blue-400 to-fuchsia-400 rounded-r-full shadow-[0_0_10px_rgba(192,38,211,1)]"></div>
                                @else
                                    <!-- Hover accent bar -->
                                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-0 bg-fuchsia-500 rounded-r-full transition-all duration-300 group-hover:h-6 group-hover:shadow-[0_0_10px_rgba(192,38,211,0.6)]"></div>
                                @endif

                                <span class="flex items-center gap-3 min-w-0 relative z-10">
                                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg {{ $active ? 'bg-gradient-to-br from-blue-600 to-fuchsia-600 text-white shadow-[0_0_15px_rgba(139,92,246,0.5)]' : 'bg-slate-800/50 text-white/60 group-hover:text-fuchsia-400 group-hover:bg-slate-800' }} transition-all duration-300">
                                        @if(($item['icon'] ?? '') === 'home')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M3 10.5 12 3l9 7.5V21a1.5 1.5 0 0 1-1.5 1.5H4.5A1.5 1.5 0 0 1 3 21v-10.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                            </svg>
                                        @elseif(($item['icon'] ?? '') === 'doc')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M7 3h7l3 3v15a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                                <path d="M14 3v4h4" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                                <path d="M8 12h8M8 16h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                        @elseif(($item['icon'] ?? '') === 'spark')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M12 2l1.5 6.5L20 10l-6.5 1.5L12 18l-1.5-6.5L4 10l6.5-1.5L12 2Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                            </svg>
                                        @elseif(($item['icon'] ?? '') === 'folder')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-6l-2-2H5a2 2 0 0 0-2 2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        @elseif(($item['icon'] ?? '') === 'settings')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z" stroke="currentColor" stroke-width="2"/>
                                                <path d="M19.4 15a7.97 7.97 0 0 0 .1-1 7.97 7.97 0 0 0-.1-1l2-1.6-2-3.4-2.4 1a8.2 8.2 0 0 0-1.7-1L15 3h-6l-.3 2.9a8.2 8.2 0 0 0-1.7 1l-2.4-1-2 3.4 2 1.6a7.97 7.97 0 0 0-.1 1c0 .3 0 .7.1 1l-2 1.6 2 3.4 2.4-1a8.2 8.2 0 0 0 1.7 1L9 21h6l.3-2.9a8.2 8.2 0 0 0 1.7-1l2.4 1 2-3.4-2-1.6Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                            </svg>
                                        @elseif(($item['icon'] ?? '') === 'inbox')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M4 4h16v10l-3 3h-3l-2 3h-4l-2-3H4V4Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                                <path d="M4 14h4l2 3h4l2-3h4" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                            </svg>
                                        @endif
                                    </span>
                                    <span class="truncate tracking-wide text-white {{ $active ? 'font-bold' : '' }}">{{ $item['label'] }}</span>
                                </span>
                                <span class="flex items-center gap-2 flex-shrink-0 relative z-10">
                                    @if(!empty($item['badge']))
                                        @php
                                            $tone = $item['badgeTone'] ?? 'cyan';
                                            $badgeClasses = match ($tone) {
                                                'cyan' => 'bg-cyan-500/20 text-cyan-400 border border-cyan-500/30 shadow-[0_0_10px_rgba(6,182,212,0.3)]',
                                                'magenta' => 'bg-fuchsia-500/20 text-fuchsia-400 border border-fuchsia-500/30 shadow-[0_0_10px_rgba(217,70,239,0.3)]',
                                                default => 'bg-blue-500/20 text-blue-400 border border-blue-500/30 shadow-[0_0_10px_rgba(59,130,246,0.3)]',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center justify-center min-w-7 px-2 h-5 rounded-md text-[10px] font-black uppercase tracking-wider {{ $badgeClasses }}">
                                            {{ $item['badge'] }}
                                        </span>
                                    @endif
                                </span>
                            @if($disabled)
                                </button>
                            @else
                                </a>
                            @endif
                        @endforeach
                    </nav>

                    <div class="mt-auto px-1 pt-4 relative z-10">
                        <div class="rounded-2xl p-4 bg-slate-900/50 border border-slate-800 backdrop-blur-md relative overflow-hidden group/profile">
                            <div class="absolute inset-0 bg-gradient-to-br from-blue-600/5 to-fuchsia-600/5 opacity-0 group-hover/profile:opacity-100 transition-opacity duration-500"></div>
                            <div class="text-[10px] font-black tracking-widest text-white/50 uppercase">System Admin</div>
                            <div class="mt-1.5 text-xs font-bold text-white truncate">{{ auth()->user()?->email ?? 'admin@qfsnews.com' }}</div>
                            <livewire:auth.logout-button
                                label="Disconnect"
                                class="mt-4 relative w-full inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 bg-slate-950 border border-slate-800 hover:border-fuchsia-500/50 hover:bg-slate-900 text-white hover:text-white text-xs font-bold transition-all duration-300 hover:shadow-[0_0_15px_rgba(192,38,211,0.2)]"
                            />
                        </div>
                    </div>
                </div>
            </aside>

            <div class="flex-1 flex flex-col min-w-0">
                <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/70 backdrop-blur-xl">
                    <div class="px-4 sm:px-6 lg:px-10 py-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-white border border-slate-200 shadow-sm">
                                <svg class="w-5 h-5 text-slate-900" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <div class="leading-tight">
                                <div class="text-xs text-slate-500">QFS DailyNews</div>
                                <div class="text-lg font-extrabold tracking-tight text-slate-900">Admin</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <a href="{{ route('home') }}" wire:navigate class="hidden sm:inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 bg-white hover:bg-slate-50 border border-slate-200 text-sm font-semibold transition-colors shadow-sm">
                                <span>View site</span>
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M14 5l7 7m0 0-7 7m7-7H3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                            <livewire:auth.logout-button
                                label="Logout"
                                class="lg:hidden inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition-colors shadow-sm"
                            />
                        </div>
                    </div>
                </header>

                <main class="flex-1 px-4 sm:px-6 lg:px-10 py-8">
                    {{ $slot }}
                </main>
            </div>
        </div>

        @livewireScripts
    </body>
</html>
