<div class="px-4 sm:px-6 lg:px-10 py-8">
    <div class="mb-8">
        <a href="{{ route('admin.newsletters.index') }}" wire:navigate class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors mb-4">
            <svg class="w-4 h-4 mr-1" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M19 12H5M12 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Back to Newsletters
        </a>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Broadcast Message</h1>
        <p class="mt-1 text-sm text-slate-500">Send a classic announcement to subscribers.</p>
    </div>

    @if (session()->has('message'))
        <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-800">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="send" class="max-w-6xl mx-auto flex flex-col lg:flex-row gap-8">
        <div class="flex-1 space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
                <div class="space-y-6">
                    <div>
                        <label for="subject" class="block text-sm font-semibold text-slate-900 mb-2">Subject</label>
                        <input type="text" id="subject" wire:model.live.debounce.400ms="subject" class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 text-sm py-2.5 px-3" placeholder="Announcement subject">
                        @error('subject') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Message</label>
                        <textarea wire:model="content" rows="10" class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 text-sm p-3" placeholder="Write your message..."></textarea>
                        @error('content') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-80 space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
                <h3 class="text-sm font-bold text-slate-900 mb-4 uppercase tracking-wider">Recipients</h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <input type="radio" id="mode_all" value="all" wire:model.live="mode" class="text-slate-900">
                        <label for="mode_all" class="text-sm font-medium text-slate-900">All Subscribers</label>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="radio" id="mode_selected" value="selected" wire:model.live="mode" class="text-slate-900">
                        <label for="mode_selected" class="text-sm font-medium text-slate-900">Selected Subscribers</label>
                    </div>

                    @if($mode === 'selected')
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Choose subscribers</label>
                            <div class="max-h-64 overflow-y-auto border border-slate-200 rounded-xl">
                                <ul class="divide-y divide-slate-200">
                                    @forelse($subscribers as $s)
                                        <li class="flex items-center gap-3 p-3">
                                            <input type="checkbox" value="{{ $s->id }}" wire:model="selected" class="text-slate-900">
                                            <span class="text-sm text-slate-800">{{ $s->email }}</span>
                                        </li>
                                    @empty
                                        <li class="p-3 text-sm text-slate-500">No subscribers.</li>
                                    @endforelse
                                </ul>
                            </div>
                            @error('selected') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 flex flex-col gap-3">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition-all shadow-sm ring-1 ring-inset ring-slate-900/10 disabled:opacity-70" wire:loading.attr="disabled">
                    <svg wire:loading.remove wire:target="send" class="w-4 h-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <svg wire:loading wire:target="send" class="animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span wire:loading.remove wire:target="send">Send Broadcast</span>
                    <span wire:loading wire:target="send">Sending...</span>
                </button>
            </div>
        </div>
    </form>
</div>
