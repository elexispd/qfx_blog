<div class="px-4 sm:px-6 lg:px-10 py-8">
    <div class="mb-8">
        <a href="{{ route('admin.articles.index') }}" wire:navigate class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors mb-4">
            <svg class="w-4 h-4 mr-1" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M19 12H5M12 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Back to Articles
        </a>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Article</h1>
    </div>

    <form wire:submit="save" class="max-w-6xl mx-auto flex flex-col lg:flex-row gap-8">
        <!-- Main Content Column -->
        <div class="flex-1 space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
                <div class="space-y-6">
                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-semibold text-slate-900 mb-2">Title</label>
                        <input type="text" id="title" wire:model.live.debounce.500ms="title" class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500 text-sm py-2.5 px-3" placeholder="Enter article title...">
                        @error('title') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Slug -->
                    <div>
                        <label for="slug" class="block text-sm font-semibold text-slate-900 mb-2">Slug</label>
                        <input type="text" id="slug" wire:model="slug" class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500 text-sm py-2.5 px-3 bg-slate-50 text-slate-500" placeholder="article-url-slug">
                        @error('slug') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Rich Text Content -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Content</label>
                        <div wire:ignore>
                            <div x-data="{ content: @entangle('content') }"
                                 x-init="
                                    let quill = new Quill($refs.editor, {
                                        theme: 'snow',
                                        placeholder: 'Write your world-class article here...',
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
                <h3 class="text-sm font-bold text-slate-900 mb-4 uppercase tracking-wider">Publishing</h3>

                <div class="space-y-5">
                    <!-- Category -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-slate-700 mb-2">Category</label>
                        <select id="category_id" wire:model="category_id" class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500 text-sm py-2.5 px-3">
                            <option value="">Select a category...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Reads Count -->
                    <div>
                        <label for="reads_count" class="block text-sm font-medium text-slate-700 mb-2">Manual Read Count</label>
                        <input type="number" id="reads_count" wire:model="reads_count" min="0" class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500 text-sm py-2.5 px-3" placeholder="0">
                        @error('reads_count') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Manual Date -->
                    <div>
                        <label for="custom_date" class="block text-sm font-medium text-slate-700 mb-2">Article Date</label>
                        <input type="datetime-local" id="custom_date" wire:model="custom_date" class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500 text-sm py-2.5 px-3">
                        <p class="mt-1 text-[10px] text-slate-500 italic">This date will be used for creation, updates, and publication.</p>
                        @error('custom_date') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Publish Status -->
                    <div class="pt-4 border-t border-slate-100">
                        <label class="block text-sm font-bold text-slate-900 mb-3 uppercase tracking-wider">Featured Image</label>
                        <div class="space-y-3 mb-4">
                            <div>
                                <label for="featured_image" class="block text-sm font-medium text-slate-700 mb-1">Image URL</label>
                                <input type="url" id="featured_image" wire:model="featured_image" placeholder="https://example.com/image.jpg" class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500 text-sm py-2.5 px-3">
                                @error('featured_image') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="featured_image_file" class="block text-sm font-medium text-slate-700 mb-1">Upload from device</label>
                                <input type="file" id="featured_image_file" wire:model="featured_image_file" accept="image/*" class="block w-full text-sm">
                                @error('featured_image_file') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                            @if($featured_image_file)
                                <div class="rounded-xl overflow-hidden border border-slate-200">
                                    <img src="{{ $featured_image_file->temporaryUrl() }}" alt="Featured preview" class="w-full h-40 object-cover">
                                </div>
                            @elseif($featured_image)
                                <div class="rounded-xl overflow-hidden border border-slate-200">
                                    <img src="{{ $featured_image }}" alt="Featured preview" class="w-full h-40 object-cover">
                                </div>
                            @endif
                        </div>
                        <label class="block text-sm font-bold text-slate-900 mb-3 uppercase tracking-wider">Featured Video</label>
                        <div class="space-y-3 mb-4">
                            <div>
                                <label for="video_url" class="block text-sm font-medium text-slate-700 mb-1">Video URL</label>
                                <input type="url" id="video_url" wire:model="video_url" placeholder="https://example.com/video.mp4" class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500 text-sm py-2.5 px-3">
                                @error('video_url') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="video_file" class="block text-sm font-medium text-slate-700 mb-1">Upload from device (MP4/WebM/Ogg)</label>
                                <input type="file" id="video_file" wire:model="video_file" accept="video/mp4,video/webm,video/ogg" class="block w-full text-sm">
                                @error('video_file') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                            @if($video_file)
                                <div class="rounded-xl overflow-hidden border border-slate-200">
                                    <video src="{{ $video_file->temporaryUrl() }}" class="w-full h-40 object-cover" muted autoplay loop playsinline></video>
                                </div>
                            @elseif($video_url)
                                <div class="rounded-xl overflow-hidden border border-slate-200">
                                    <video src="{{ $video_url }}" class="w-full h-40 object-cover" muted autoplay loop playsinline></video>
                                </div>
                            @elseif($article->video_url)
                                <div class="rounded-xl overflow-hidden border border-slate-200">
                                    <video src="{{ $article->video_url }}" class="w-full h-40 object-cover" muted autoplay loop playsinline></video>
                                </div>
                            @endif
                        </div>
                        <label class="flex items-center cursor-pointer group">
                            <div class="relative flex items-center">
                                <input type="checkbox" wire:model="is_published" class="peer sr-only">
                                <div class="w-10 h-5 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-fuchsia-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-fuchsia-600"></div>
                            </div>
                            <span class="ml-3 text-sm font-medium text-slate-900 group-hover:text-fuchsia-600 transition-colors">Publish immediately</span>
                        </label>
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
                    <span wire:loading.remove wire:target="save">Update Article</span>
                    <span wire:loading wire:target="save">Updating...</span>
                </button>
                <button type="button" wire:navigate href="{{ route('admin.articles.index') }}" class="w-full px-5 py-3 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition-colors shadow-sm text-center">
                    Back to Articles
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
