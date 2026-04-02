<div class="space-y-8">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full px-4 py-2 bg-white/80 border border-slate-200 text-xs font-semibold text-slate-700 shadow-sm">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                Live system
            </div>
            <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">Overview</h1>
            <p class="mt-2 text-slate-600 max-w-2xl">Publish faster, track growth, and keep everything clean with a modern workflow.</p>
        </div>

        <div class="flex items-center gap-3">
            <button
                type="button"
                wire:click="refreshData"
                wire:loading.attr="disabled"
                wire:target="refreshData"
                class="inline-flex items-center justify-center gap-2 rounded-2xl px-5 py-3 bg-white hover:bg-slate-50 border border-slate-200 text-sm font-semibold transition-colors shadow-sm"
            >
                <span wire:loading.remove wire:target="refreshData">Refresh</span>
                <span wire:loading wire:target="refreshData" class="inline-flex items-center gap-2">
                    Refreshing
                    <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-75" d="M21 12a9 9 0 0 1-9 9" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>
                    </svg>
                </span>
            </button>

            <a
                href="{{ route('blog') }}"
                wire:navigate
                class="inline-flex items-center justify-center gap-2 rounded-2xl px-5 py-3 bg-[color:var(--color-accent)] hover:bg-[color:var(--color-accent-strong)] text-white text-sm font-extrabold shadow-lg shadow-[color:var(--color-accent)]/20 transition-colors"
            >
                <span>Open blog</span>
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M14 5l7 7m0 0-7 7m7-7H3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="rounded-3xl p-6 bg-white/80 border border-slate-200 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="text-xs font-semibold text-slate-500">Total posts</div>
                    <div class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($postsCount) }}</div>
                </div>
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-900/5 border border-slate-200">
                    <svg class="w-5 h-5 text-slate-800" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M7 7h10M7 12h10M7 17h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M5 3h14a2 2 0 0 1 2 2v14l-4-3H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4 text-sm text-slate-500">Drafts + published</div>
        </div>

        <div class="rounded-3xl p-6 bg-gradient-to-br from-indigo-50 to-white border border-indigo-100 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="text-xs font-semibold text-slate-500">Published</div>
                    <div class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($publishedPostsCount) }}</div>
                </div>
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-white border border-indigo-100 shadow-sm">
                    <svg class="w-5 h-5 text-indigo-600" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M20 7 10.5 18 4 12.5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4 text-sm text-slate-500">Visible on the site</div>
        </div>

        <div class="rounded-3xl p-6 bg-gradient-to-br from-fuchsia-50 to-white border border-fuchsia-100 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="text-xs font-semibold text-slate-500">Subscribers</div>
                    <div class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($subscribersCount) }}</div>
                </div>
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-white border border-fuchsia-100 shadow-sm">
                    <svg class="w-5 h-5 text-fuchsia-600" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M16 11c1.657 0 3-1.567 3-3.5S17.657 4 16 4s-3 1.567-3 3.5S14.343 11 16 11Z" stroke="currentColor" stroke-width="2" />
                        <path d="M8 11c1.657 0 3-1.567 3-3.5S9.657 4 8 4 5 5.567 5 7.5 6.343 11 8 11Z" stroke="currentColor" stroke-width="2" />
                        <path d="M8 13c-2.761 0-5 2.015-5 4.5V20h10v-2.5C13 15.015 10.761 13 8 13Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M16 13c-1.588 0-3.004.67-4 1.736" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M21 20v-2.5c0-2.485-2.239-4.5-5-4.5" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4 text-sm text-slate-500">Newsletter growth</div>
        </div>

        <div class="rounded-3xl p-6 bg-gradient-to-br from-emerald-50 to-white border border-emerald-100 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="text-xs font-semibold text-slate-500">Active</div>
                    <div class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($activeSubscribersCount) }}</div>
                </div>
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-white border border-emerald-100 shadow-sm">
                    <svg class="w-5 h-5 text-emerald-600" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M9.5 12.5 11 14l3.5-4" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4 text-sm text-slate-500">Opted-in subscribers</div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <div class="xl:col-span-7 rounded-[2.5rem] border border-slate-200 bg-white/80 backdrop-blur-xl overflow-hidden shadow-sm">
            <div class="px-6 sm:px-8 py-6 flex items-center justify-between gap-4 border-b border-slate-200">
                <div>
                    <div class="text-sm font-extrabold text-slate-900 tracking-tight">Recent posts</div>
                    <div class="mt-1 text-xs text-slate-500">Latest content activity</div>
                </div>
                <div class="inline-flex items-center gap-2 rounded-full px-3 py-1 bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                    Updated now
                </div>
            </div>

            <div class="divide-y divide-slate-200/70">
                @forelse($recentPosts as $post)
                    <div class="px-6 sm:px-8 py-5 flex items-center justify-between gap-6">
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-slate-900 truncate">{{ $post->title }}</div>
                            <div class="mt-1 flex items-center gap-2 text-xs text-slate-500">
                                <span class="truncate">/{{ $post->slug }}</span>
                                <span class="text-slate-300">•</span>
                                <span>Created {{ optional($post->created_at)->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            @if($post->is_published)
                                <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Published
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                    Draft
                                </span>
                            @endif
                            <a href="{{ route('post.show', $post->slug) }}" wire:navigate class="hidden sm:inline-flex items-center justify-center gap-2 rounded-2xl px-4 py-2 bg-white hover:bg-slate-50 border border-slate-200 text-xs font-semibold transition-colors shadow-sm">
                                <span>View</span>
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M14 5l7 7m0 0-7 7m7-7H3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="px-6 sm:px-8 py-10 text-sm text-slate-500">No posts yet.</div>
                @endforelse
            </div>
        </div>

        <div class="xl:col-span-5 space-y-6">
            <div class="rounded-[2.5rem] border border-slate-200 bg-white/80 backdrop-blur-xl overflow-hidden shadow-sm">
                <div class="px-6 sm:px-8 py-6 border-b border-slate-200">
                    <div class="text-sm font-extrabold text-slate-900 tracking-tight">Subscribers</div>
                    <div class="mt-1 text-xs text-slate-500">Most recent signups</div>
                </div>
                <div class="divide-y divide-slate-200/70">
                    @forelse($recentSubscribers as $subscriber)
                        <div class="px-6 sm:px-8 py-4 flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-slate-900 truncate">{{ $subscriber->email }}</div>
                                <div class="mt-1 text-xs text-slate-500">Joined {{ optional($subscriber->created_at)->diffForHumans() }}</div>
                            </div>
                            @if($subscriber->is_active)
                                <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Active
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                    Inactive
                                </span>
                            @endif
                        </div>
                    @empty
                        <div class="px-6 sm:px-8 py-10 text-sm text-slate-500">No subscribers yet.</div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-[2.5rem] border border-slate-200 bg-white/80 backdrop-blur-xl overflow-hidden shadow-sm">
                <div class="px-6 sm:px-8 py-6 flex items-center justify-between gap-4 border-b border-slate-200">
                    <div>
                        <div class="text-sm font-extrabold text-slate-900 tracking-tight">Contact messages</div>
                        <div class="mt-1 text-xs text-slate-500">Latest messages from the contact form</div>
                    </div>
                    <div class="inline-flex items-center gap-2 rounded-full px-3 py-1 bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                        {{ number_format($contactMessagesCount) }} total
                    </div>
                </div>
                <div class="divide-y divide-slate-200/70">
                    @forelse($recentContactMessages as $contactMessage)
                        <div class="px-6 sm:px-8 py-4">
                            <div class="flex items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold text-slate-900 truncate">
                                        {{ trim(($contactMessage->first_name ?? '').' '.($contactMessage->last_name ?? '')) !== '' ? trim(($contactMessage->first_name ?? '').' '.($contactMessage->last_name ?? '')) : 'Unknown' }}
                                    </div>
                                    <div class="mt-1 text-xs text-slate-500 truncate">{{ $contactMessage->email }}</div>
                                </div>
                                <div class="text-xs text-slate-500 flex-shrink-0">
                                    {{ optional($contactMessage->created_at)->diffForHumans() }}
                                </div>
                            </div>
                            <div class="mt-3 text-sm text-slate-600">
                                <span class="line-clamp-3">{{ \Illuminate\Support\Str::limit($contactMessage->message, 180) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 sm:px-8 py-10 text-sm text-slate-500">No contact messages yet.</div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-[2.5rem] border border-slate-200 bg-gradient-to-br from-white/85 to-white/65 p-6 sm:p-8 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-sm font-extrabold text-slate-900 tracking-tight">Next actions</div>
                        <div class="mt-1 text-xs text-slate-500">A clean queue for a fast workflow</div>
                    </div>
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-900/5 border border-slate-200">
                        <svg class="w-5 h-5 text-slate-800" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 6v12M6 12h12" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                </div>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <a href="{{ route('blog') }}" wire:navigate class="rounded-2xl px-4 py-4 bg-white hover:bg-slate-50 border border-slate-200 transition-colors shadow-sm">
                        <div class="text-sm font-semibold text-slate-900">Review content</div>
                        <div class="mt-1 text-xs text-slate-500">Open public posts</div>
                    </a>
                    <a href="{{ route('newsletter') }}" wire:navigate class="rounded-2xl px-4 py-4 bg-white hover:bg-slate-50 border border-slate-200 transition-colors shadow-sm">
                        <div class="text-sm font-semibold text-slate-900">Newsletter</div>
                        <div class="mt-1 text-xs text-slate-500">Landing page</div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
