<x-layouts.app title="Blog & News - QFS DailyNews">
    <x-page-hero
        title="Latest Updates"
        description="Short, readable updates on quantum finance, security, and the tech shaping tomorrow’s transactions."
        backgroundImage="https://images.unsplash.com/photo-1614064641936-3899897943af?auto=format&fit=crop&q=80&w=2000"
        :breadcrumbs="['Blog' => '#']"
    />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-8">
                <div class="flex flex-wrap gap-2 text-sm mb-10">
                    <a
                        href="{{ route('blog', array_filter(['search' => request('search')])) }}"
                        wire:navigate
                        class="{{ request('category') ? 'px-3 py-1 rounded-full bg-white border border-slate-200 text-slate-700 hover:border-[color:var(--color-accent)]/40 hover:text-[color:var(--color-accent)] transition-colors' : 'px-3 py-1 rounded-full bg-[color:var(--color-accent)]/10 border border-[color:var(--color-accent)]/25 text-[color:var(--color-accent)] font-semibold' }}"
                    >
                        All
                    </a>
                    @foreach($categories as $categoryItem)
                        <a
                            href="{{ route('blog', array_filter(['category' => $categoryItem->slug, 'search' => request('search')])) }}"
                            wire:navigate
                            class="{{ request('category') === $categoryItem->slug ? 'px-3 py-1 rounded-full bg-[color:var(--color-accent)]/10 border border-[color:var(--color-accent)]/25 text-[color:var(--color-accent)] font-semibold' : 'px-3 py-1 rounded-full bg-white border border-slate-200 text-slate-700 hover:border-[color:var(--color-accent)]/40 hover:text-[color:var(--color-accent)] transition-colors' }}"
                        >
                            {{ $categoryItem->name }}
                        </a>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($posts as $post)
                        <article class="card group flex flex-col">
                            @if($post->featured_image)
                                <div class="h-48 overflow-hidden">
                                    <a href="{{ route('post.show', $post->slug ?? $post->id) }}" wire:navigate>
                                        <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500">
                                    </a>
                                </div>
                            @else
                                <div class="h-48 bg-[linear-gradient(120deg,rgba(var(--accent-rgb),0.14),rgba(14,165,233,0.10))] relative overflow-hidden">
                                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity bg-[radial-gradient(60%_60%_at_30%_25%,rgba(var(--accent-rgb),0.22)_0%,rgba(var(--accent-rgb),0)_60%),radial-gradient(60%_60%_at_70%_65%,rgba(14,165,233,0.18)_0%,rgba(14,165,233,0)_62%)]"></div>
                                    <div class="absolute left-6 bottom-6 flex items-center gap-2">
                                        <span class="inline-flex h-2 w-2 rounded-full bg-[color:var(--color-accent)]"></span>
                                        <span class="text-xs text-slate-700">Featured</span>
                                    </div>
                                    <a href="{{ route('post.show', $post->slug ?? $post->id) }}" class="absolute inset-0 z-10" wire:navigate></a>
                                </div>
                            @endif

                            <div class="p-7 flex-1 flex flex-col">
                                <div class="text-xs text-[color:var(--color-accent)] font-semibold">
                                    {{ $post->published_at?->format('F j, Y') ?? 'Recent' }}
                                </div>
                                <h2 class="mt-3 text-xl font-semibold text-slate-900 leading-snug">
                                    <a href="{{ route('post.show', $post->slug ?? $post->id) }}" class="hover:text-[color:var(--color-accent)] transition-colors" wire:navigate>
                                        <span class="line-clamp-2">{{ $post->title }}</span>
                                    </a>
                                </h2>
                                <p class="mt-3 text-slate-600 text-sm leading-relaxed flex-1">
                                    <span class="line-clamp-3">{{ $post->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($post->content), 160) }}</span>
                                </p>

                                <div class="mt-6 flex items-center justify-between">
                                    <a href="{{ route('post.show', $post->slug ?? $post->id) }}" wire:navigate class="text-sm font-semibold text-slate-900 hover:text-[color:var(--color-accent)] transition-colors">
                                        Read more →
                                    </a>
                                    <span class="text-xs text-slate-500">3 min read</span>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full card p-10 text-center">
                            <h3 class="h-display text-2xl font-semibold text-slate-900">No articles published yet</h3>
                            <p class="mt-2 text-slate-600">Check back soon for updates.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-10">
                    {{ $posts->links() }}
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="sticky top-32 space-y-8">
                    <!-- Search -->
                    <div class="card p-6">
                        <h3 class="h-display text-xl font-bold text-slate-900 mb-4 border-b border-slate-100 pb-4">Search</h3>
                        <form action="{{ route('blog') }}" method="GET" class="relative">
                            @if(request('category'))
                                <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif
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
</x-layouts.app>
