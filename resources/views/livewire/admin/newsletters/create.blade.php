<div class="px-4 sm:px-6 lg:px-10 py-8">
    <div class="mb-8">
        <a href="{{ route('admin.newsletters.index') }}" wire:navigate class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors mb-4">
            <svg class="w-4 h-4 mr-1" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M19 12H5M12 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Back to Newsletters
        </a>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Create New Campaign</h1>
    </div>

    <form wire:submit="save" class="max-w-6xl mx-auto flex flex-col lg:flex-row gap-8">
        <!-- Main Content Column -->
        <div class="flex-1 space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
                <div class="space-y-6">
                    <!-- Subject -->
                    <div>
                        <label for="subject" class="block text-sm font-semibold text-slate-900 mb-2">Subject Line</label>
                        <input type="text" id="subject" wire:model="subject" class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500 text-sm py-2.5 px-3" placeholder="Enter engaging subject...">
                        @error('subject') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Rich Text Content -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Content</label>
                        <div wire:ignore>
                            <div x-data="{ content: @entangle('content') }"
                                 x-init="
                                    let quill = new Quill($refs.editor, {
                                        theme: 'snow',
                                        placeholder: 'Design your newsletter content...',
                                        modules: {
                                            toolbar: [
                                                [{ 'header': [1, 2, 3, false] }],
                                                ['bold', 'italic', 'underline', 'strike'],
                                                ['blockquote', 'code-block'],
                                                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                                                [{ 'align': [] }],
                                                ['link', 'image', 'video'],
                                                ['clean']
                                            ]
                                        }
                                    });
                                    quill.clipboard.dangerouslyPasteHTML(content || '');
                                    quill.on('text-change', () => {
                                        content = quill.root.innerHTML;
                                    });
                                 "
                            >
                                <div x-ref="editor" class="bg-white border-slate-300 rounded-b-xl text-base" style="min-height: 500px; font-family: inherit;"></div>
                            </div>
                        </div>
                        @error('content') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Settings Column -->
        <div class="w-full lg:w-80 space-y-6">
            <!-- Publishing Card -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
                <h3 class="text-sm font-bold text-slate-900 mb-4 uppercase tracking-wider">Campaign Settings</h3>
                
                <div class="space-y-5">
                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-700 mb-2">Action</label>
                        <select id="status" wire:model="status" class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500 text-sm py-2.5 px-3">
                            <option value="draft">Save as Draft</option>
                            <option value="sent">Send Now</option>
                        </select>
                        @error('status') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Actions Card -->
            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 flex flex-col gap-3">
                @if (session()->has('message'))
                    <div class="p-3 mb-2 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-800 text-center">
                        {{ session('message') }}
                    </div>
                @endif
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition-all shadow-sm ring-1 ring-inset ring-slate-900/10 disabled:opacity-70 disabled:cursor-not-allowed" wire:loading.attr="disabled">
                    <svg wire:loading.remove wire:target="save" class="w-4 h-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <svg wire:loading wire:target="save" class="animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span wire:loading.remove wire:target="save">Save Campaign</span>
                    <span wire:loading wire:target="save">Saving...</span>
                </button>
                <button type="button" wire:navigate href="{{ route('admin.newsletters.index') }}" class="w-full px-5 py-3 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition-colors shadow-sm text-center">
                    Back to Newsletters
                </button>
            </div>
        </div>
    </form>

    @assets
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    <style>
        .ql-toolbar.ql-snow {
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
            border-color: #cbd5e1;
            background-color: #f8fafc;
            padding: 0.75rem;
        }
        .ql-container.ql-snow {
            border-bottom-left-radius: 0.75rem;
            border-bottom-right-radius: 0.75rem;
            border-color: #cbd5e1;
            font-family: inherit;
            font-size: 1rem;
        }
        .ql-editor {
            min-height: 400px;
            padding: 1.5rem;
        }
        .ql-editor p {
            margin-bottom: 1em;
        }
    </style>
    @endassets
</div>
