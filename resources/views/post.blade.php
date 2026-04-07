<x-layouts.app :title="$post->title . ' - QFS DailyNews'">
    @php
        $randomPosts = collect();
        try {
            $randomPosts = \App\Models\Article::where('is_published', true)
                ->where('id', '!=', $post->id)
                ->inRandomOrder()
                ->limit(5)
                ->get();
        } catch (\Throwable $e) {
            $randomPosts = collect();
        }
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-8">
                <article class="card p-6 sm:p-10">
                    <header class="mb-8">
                        <div class="flex items-center gap-4 text-sm text-slate-500 mb-4">
                            <span class="text-[color:var(--color-accent)] font-semibold">
                                {{ $post->published_at?->format('F j, Y') ?? 'Recent' }}
                            </span>
                            <span>•</span>
                            <span>5 min read</span>
                            @if($post->reads_count > 0)
                                <span>•</span>
                                <span class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    {{ number_format($post->reads_count) }} {{ Str::plural('read', $post->reads_count) }}
                                </span>
                            @endif
                        </div>
                        <h1 class="h-display text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 leading-tight mb-6">
                            {{ $post->title }}
                        </h1>
                        @if($post->video_url)
                            <div class="rounded-2xl overflow-hidden mt-8 bg-slate-950 relative">
                                <video
                                    src="{{ $post->video_url }}"
                                    class="w-full h-auto max-h-[70vh] object-contain"
                                    autoplay
                                    muted
                                    loop
                                    playsinline
                                    controls
                                ></video>
                                <div class="pointer-events-none absolute top-4 left-4 inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-black/50 text-white text-xs font-semibold backdrop-blur">
                                    <span class="inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                                    Video
                                </div>
                            </div>
                        @elseif($post->featured_image)
                            <div class="rounded-2xl overflow-hidden mt-8 h-64 sm:h-96">
                                <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                            </div>
                        @endif
                    </header>

                    <div class="prose prose-slate max-w-none prose-a:text-[color:var(--color-accent)] hover:prose-a:text-blue-700 prose-img:rounded-xl">
                        {!! $post->content !!}
                    </div>
                </article>

                <div class="mt-8 flex justify-between items-center border-t border-slate-200 pt-8">
                    <a href="{{ route('blog') }}" class="inline-flex items-center text-sm font-semibold text-slate-900 hover:text-[color:var(--color-accent)] transition-colors" wire:navigate>
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Back to all articles
                    </a>
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="sticky top-32 space-y-8">
                    <!-- Search -->
                    <div class="card p-6">
                        <h3 class="h-display text-xl font-bold text-slate-900 mb-4 border-b border-slate-100 pb-4">Search</h3>
                        <form action="{{ route('blog') }}" method="GET" class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles..." class="w-full rounded-xl bg-slate-50 border border-slate-200 text-slate-900 shadow-sm focus:border-[color:var(--color-accent)]/40 focus:ring-[color:var(--color-accent)]/25 p-3.5 pr-10">
                            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-[color:var(--color-accent)]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </button>
                        </form>
                    </div>

                    <!-- You may also like -->
                    <div class="card p-6">
                        <h3 class="h-display text-xl font-bold text-slate-900 mb-6 border-b border-slate-100 pb-4">You may also like</h3>
                        <div class="space-y-6">
                            @forelse($randomPosts as $randomPost)
                                <article class="flex gap-4 group">
                                    @if($randomPost->featured_image)
                                        <div class="w-20 h-20 shrink-0 overflow-hidden rounded-lg">
                                            <a href="{{ route('post.show', $randomPost->slug ?? $randomPost->id) }}" wire:navigate>
                                                <img src="{{ $randomPost->featured_image }}" alt="{{ $randomPost->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                            </a>
                                        </div>
                                    @else
                                        <div class="w-20 h-20 shrink-0 bg-slate-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H14"></path></svg>
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="text-sm font-semibold text-slate-900 leading-snug group-hover:text-[color:var(--color-accent)] transition-colors">
                                            <a href="{{ route('post.show', $randomPost->slug ?? $randomPost->id) }}" wire:navigate>
                                                <span class="line-clamp-2">{{ $randomPost->title }}</span>
                                            </a>
                                        </h4>
                                        <div class="mt-2 text-xs text-slate-500">
                                            {{ $randomPost->published_at?->format('M j, Y') ?? 'Recent' }}
                                        </div>
                                    </div>
                                </article>
                            @empty
                                <p class="text-sm text-slate-500">No other posts available.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
