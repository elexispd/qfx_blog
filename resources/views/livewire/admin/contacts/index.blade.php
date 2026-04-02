<div class="px-4 sm:px-6 lg:px-10 py-8">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Contact messages</h1>
            <p class="mt-1 text-sm text-slate-500">Review messages submitted from the public contact form.</p>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Sender</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Email</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Message</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Received</th>
                        <th scope="col" class="relative px-6 py-3.5"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($messages as $message)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-slate-900">
                                    {{ trim(($message->first_name ?? '').' '.($message->last_name ?? '')) !== '' ? trim(($message->first_name ?? '').' '.($message->last_name ?? '')) : 'Unknown' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-slate-700">{{ $message->email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-slate-600">
                                    <span class="line-clamp-2">{{ \Illuminate\Support\Str::limit($message->message, 140) }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                {{ $message->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button type="button" class="text-blue-600 hover:text-blue-900" wire:click="viewMessage({{ $message->id }})">
                                    View
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                                No contact messages yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($messages->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $messages->links() }}
            </div>
        @endif
    </div>

    @if($showViewModal)
        <div class="fixed inset-0 z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <button type="button" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" wire:click="closeModal"></button>
            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div class="relative overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-2xl">
                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                            <div class="flex items-start justify-between gap-6">
                                <div class="min-w-0">
                                    <h3 class="text-base font-semibold leading-6 text-slate-900" id="modal-title">Contact message</h3>
                                    @if($selectedMessage)
                                        <div class="mt-2 text-sm text-slate-600">
                                            <div class="font-semibold text-slate-900">
                                                {{ trim(($selectedMessage->first_name ?? '').' '.($selectedMessage->last_name ?? '')) !== '' ? trim(($selectedMessage->first_name ?? '').' '.($selectedMessage->last_name ?? '')) : 'Unknown' }}
                                            </div>
                                            <div class="mt-0.5">{{ $selectedMessage->email }}</div>
                                            <div class="mt-2 text-xs text-slate-500">{{ optional($selectedMessage->created_at)->format('M d, Y \\a\\t g:i A') }}</div>
                                        </div>
                                    @endif
                                </div>
                                <button type="button" class="inline-flex items-center justify-center rounded-xl px-3 py-2 bg-white hover:bg-slate-50 border border-slate-200 text-sm font-semibold transition-colors shadow-sm" wire:click="closeModal">
                                    Close
                                </button>
                            </div>

                            <div class="mt-5">
                                @if($selectedMessage)
                                    <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 text-sm text-slate-700 whitespace-pre-wrap">
                                        {{ $selectedMessage->message }}
                                    </div>
                                @else
                                    <div class="text-sm text-slate-500">Message not found.</div>
                                @endif
                            </div>
                        </div>
                        <div class="bg-slate-50 px-4 py-3 sm:px-6 flex justify-end">
                            <button type="button" wire:click="closeModal" class="inline-flex justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50">
                                Done
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
