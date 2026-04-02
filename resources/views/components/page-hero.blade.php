@props([
    'title',
    'description' => '',
    'backgroundImage' => 'https://images.unsplash.com/photo-1639322537228-f710d846310a?auto=format&fit=crop&q=80&w=2000',
    'breadcrumbs' => []
])

<div class="relative w-full overflow-hidden bg-slate-900 pt-16 pb-24 sm:pt-24 sm:pb-32">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0">
        <img src="{{ $backgroundImage }}" alt="Background" class="w-full h-full object-cover opacity-30" />
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/80 to-slate-900/40"></div>
    </div>

    <!-- Decorative elements -->
    <div class="absolute top-0 right-0 -mt-20 -mr-20 w-80 h-80 bg-[color:var(--color-accent)] rounded-full mix-blend-screen filter blur-[100px] opacity-30 animate-pulse"></div>
    <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-80 h-80 bg-blue-500 rounded-full mix-blend-screen filter blur-[100px] opacity-20"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col items-center">
        <!-- Breadcrumbs -->
        @if(!empty($breadcrumbs))
            <nav class="flex items-center space-x-2 text-sm font-medium mb-8 bg-white/10 backdrop-blur-md px-4 py-2 rounded-full border border-white/10" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="text-slate-300 hover:text-white transition-colors flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    Home
                </a>
                @foreach($breadcrumbs as $label => $url)
                    <svg class="w-4 h-4 text-slate-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    @if($loop->last)
                        <span class="text-[color:var(--color-accent)]" aria-current="page">{{ $label }}</span>
                    @else
                        <a href="{{ $url }}" class="text-slate-300 hover:text-white transition-colors">{{ $label }}</a>
                    @endif
                @endforeach
            </nav>
        @endif

        <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white tracking-tight mb-6 drop-shadow-lg">
            {{ $title }}
        </h1>
        
        @if($description)
            <p class="max-w-2xl text-lg sm:text-xl text-slate-300 leading-relaxed font-light">
                {{ $description }}
            </p>
        @endif
    </div>
</div>
