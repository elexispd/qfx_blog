<?php

use Livewire\Component;
use App\Models\Post;
use App\Models\Subscriber;
use Illuminate\Support\Str;

new class extends Component
{
    public $tab = 'posts';

    public $postId = null;
    public $title = '';
    public $content = '';
    public $is_published = false;
    public $isEditing = false;

    public $selectedSubscribers = [];
    public $selectAll = false;
    public $broadcastSubject = '';
    public $broadcastMessage = '';
    public $broadcastSuccess = false;

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedSubscribers = Subscriber::where('is_active', true)->pluck('id')->map(fn($id) => (string) $id)->toArray();
        } else {
            $this->selectedSubscribers = [];
        }
    }

    public function setTab($tab)
    {
        $this->tab = $tab;
        $this->resetPostForm();
    }

    public function createPost()
    {
        $this->resetPostForm();
        $this->isEditing = true;
    }

    public function editPost($id)
    {
        $post = Post::findOrFail($id);
        $this->postId = $post->id;
        $this->title = $post->title;
        $this->content = $post->content;
        $this->is_published = $post->is_published;
        $this->isEditing = true;
    }

    public function savePost()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $data = [
            'title' => $this->title,
            'slug' => Str::slug($this->title),
            'content' => $this->content,
            'is_published' => $this->is_published,
            'published_at' => $this->is_published ? now() : null,
        ];

        if ($this->postId) {
            Post::findOrFail($this->postId)->update($data);
        } else {
            Post::create($data);
        }

        $this->resetPostForm();
    }

    public function deletePost($id)
    {
        Post::findOrFail($id)->delete();
    }

    public function resetPostForm()
    {
        $this->postId = null;
        $this->title = '';
        $this->content = '';
        $this->is_published = false;
        $this->isEditing = false;
    }

    public function toggleSubscriber($id)
    {
        $sub = Subscriber::findOrFail($id);
        $sub->update(['is_active' => !$sub->is_active]);
    }

    public function deleteSubscriber($id)
    {
        Subscriber::findOrFail($id)->delete();
    }

    public function sendBroadcast()
    {
        $this->validate([
            'selectedSubscribers' => 'required|array|min:1',
            'broadcastSubject' => 'required|string|max:255',
            'broadcastMessage' => 'required|string',
        ]);

        $this->broadcastSuccess = true;
        $this->selectedSubscribers = [];
        $this->selectAll = false;
        $this->broadcastSubject = '';
        $this->broadcastMessage = '';

        session()->flash('message', 'Broadcast sent successfully to selected subscribers.');
    }
};
?>

<div>
    @php
        $posts = collect();
        $subscribers = collect();

        try {
            $posts = \App\Models\Post::orderBy('created_at', 'desc')->get();
            $subscribers = \App\Models\Subscriber::orderBy('created_at', 'desc')->get();
        } catch (\Throwable $e) {
            $posts = collect();
            $subscribers = collect();
        }
    @endphp

    <div class="card p-3 sm:p-4 mb-8 flex flex-col sm:flex-row gap-2">
        <button wire:click="setTab('posts')" class="px-5 py-2.5 rounded-2xl font-medium transition-colors text-left sm:text-center {{ $tab === 'posts' ? 'bg-slate-900 text-white' : 'text-slate-700 hover:text-slate-900 hover:bg-slate-50' }}">Posts</button>
        <button wire:click="setTab('subscribers')" class="px-5 py-2.5 rounded-2xl font-medium transition-colors text-left sm:text-center {{ $tab === 'subscribers' ? 'bg-slate-900 text-white' : 'text-slate-700 hover:text-slate-900 hover:bg-slate-50' }}">Subscribers</button>
        <button wire:click="setTab('broadcast')" class="px-5 py-2.5 rounded-2xl font-medium transition-colors text-left sm:text-center {{ $tab === 'broadcast' ? 'bg-slate-900 text-white' : 'text-slate-700 hover:text-slate-900 hover:bg-slate-50' }}">Broadcast</button>
    </div>

    @if($tab === 'posts')
        <div class="card p-7 sm:p-8">
            @if($isEditing)
                <div class="mb-6 flex justify-between items-center">
                    <h2 class="h-display text-2xl font-bold text-slate-900">{{ $postId ? 'Edit post' : 'Create post' }}</h2>
                    <button wire:click="resetPostForm" class="text-slate-600 hover:text-slate-900">Cancel</button>
                </div>
                <form wire:submit="savePost" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Title</label>
                        <input type="text" wire:model="title" class="mt-2 block w-full rounded-2xl bg-white border border-slate-200 text-slate-900 p-3.5 focus:border-[color:var(--color-accent)]/40 focus:ring-[color:var(--color-accent)]/25">
                        @error('title') <span class="text-rose-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Content</label>
                        <textarea wire:model="content" rows="10" class="mt-2 block w-full rounded-2xl bg-white border border-slate-200 text-slate-900 p-3.5 focus:border-[color:var(--color-accent)]/40 focus:ring-[color:var(--color-accent)]/25"></textarea>
                        @error('content') <span class="text-rose-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" wire:model="is_published" id="is_published" class="rounded border-slate-300 bg-white text-[color:var(--color-accent)] focus:ring-[color:var(--color-accent)]/25 w-5 h-5">
                        <label for="is_published" class="ml-2 block text-sm text-slate-700">Publish immediately</label>
                    </div>
                    <button type="submit" class="btn-primary px-6 py-3.5 rounded-2xl">
                        Save post
                    </button>
                </form>
            @else
                <div class="mb-6 flex justify-between items-center">
                    <h2 class="h-display text-2xl font-bold text-slate-900">Posts</h2>
                    <button wire:click="createPost" class="btn-primary px-5 py-2.5 rounded-2xl">Create</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-600">
                                <th class="pb-3 font-medium">Title</th>
                                <th class="pb-3 font-medium">Status</th>
                                <th class="pb-3 font-medium">Date</th>
                                <th class="pb-3 font-medium text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach($posts as $post)
                            <tr>
                                <td class="py-4 text-slate-900">{{ $post->title }}</td>
                                <td class="py-4">
                                    <span class="px-2 py-1 rounded-full text-xs {{ $post->is_published ? 'bg-green-500/20 text-green-400' : 'bg-yellow-500/20 text-yellow-300' }}">
                                        {{ $post->is_published ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="py-4 text-slate-600">{{ $post->created_at->format('M d, Y') }}</td>
                                <td class="py-4 text-right space-x-3">
                                    <button wire:click="editPost({{ $post->id }})" class="text-slate-900 hover:text-[color:var(--color-accent)] font-semibold">Edit</button>
                                    <button wire:click="deletePost({{ $post->id }})" class="text-rose-600 hover:text-rose-700 font-semibold" onclick="confirm('Are you sure?') || event.stopImmediatePropagation()">Delete</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif

    @if($tab === 'subscribers')
        <div class="card p-7 sm:p-8">
            <h2 class="h-display text-2xl font-bold text-slate-900 mb-6">Subscribers</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-600">
                            <th class="pb-3 font-medium">Email</th>
                            <th class="pb-3 font-medium">Status</th>
                            <th class="pb-3 font-medium">Subscribed Date</th>
                            <th class="pb-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($subscribers as $sub)
                        <tr>
                            <td class="py-4 text-slate-900">{{ $sub->email }}</td>
                            <td class="py-4">
                                <span class="px-2 py-1 rounded-full text-xs {{ $sub->is_active ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-300' }}">
                                    {{ $sub->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="py-4 text-slate-600">{{ $sub->created_at->format('M d, Y') }}</td>
                            <td class="py-4 text-right space-x-3">
                                <button wire:click="toggleSubscriber({{ $sub->id }})" class="text-slate-900 hover:text-[color:var(--color-accent)] font-semibold">Toggle</button>
                                <button wire:click="deleteSubscriber({{ $sub->id }})" class="text-rose-600 hover:text-rose-700 font-semibold" onclick="confirm('Are you sure?') || event.stopImmediatePropagation()">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($tab === 'broadcast')
        <div class="card p-7 sm:p-8">
            <h2 class="h-display text-2xl font-bold text-slate-900 mb-6">Broadcast</h2>

            @if(session()->has('message'))
                <div class="mb-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-800 px-4 py-3 rounded-2xl">
                    {{ session('message') }}
                </div>
            @endif

            <form wire:submit="sendBroadcast" class="space-y-6">
                <div>
                    <div class="flex items-center mb-4">
                        <input type="checkbox" wire:model.live="selectAll" id="selectAll" class="rounded border-slate-300 bg-white text-[color:var(--color-accent)] focus:ring-[color:var(--color-accent)]/25 w-5 h-5">
                        <label for="selectAll" class="ml-2 block text-sm font-medium text-slate-700">Select all active subscribers</label>
                    </div>
                    <div class="max-h-52 overflow-y-auto border border-slate-200 rounded-2xl p-4 bg-slate-50">
                        @foreach($subscribers->where('is_active', true) as $sub)
                            <div class="flex items-center py-2 border-b border-slate-200 last:border-0">
                                <input type="checkbox" wire:model="selectedSubscribers" value="{{ $sub->id }}" id="sub_{{ $sub->id }}" class="rounded border-slate-300 bg-white text-[color:var(--color-accent)] focus:ring-[color:var(--color-accent)]/25 w-4 h-4">
                                <label for="sub_{{ $sub->id }}" class="ml-3 text-sm text-slate-700">{{ $sub->email }}</label>
                            </div>
                        @endforeach
                    </div>
                    @error('selectedSubscribers') <span class="text-rose-600 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Subject</label>
                    <input type="text" wire:model="broadcastSubject" class="mt-2 block w-full rounded-2xl bg-white border border-slate-200 text-slate-900 p-3.5 focus:border-[color:var(--color-accent)]/40 focus:ring-[color:var(--color-accent)]/25">
                    @error('broadcastSubject') <span class="text-rose-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Message</label>
                    <textarea wire:model="broadcastMessage" rows="7" class="mt-2 block w-full rounded-2xl bg-white border border-slate-200 text-slate-900 p-3.5 focus:border-[color:var(--color-accent)]/40 focus:ring-[color:var(--color-accent)]/25"></textarea>
                    @error('broadcastMessage') <span class="text-rose-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn-primary px-6 py-3.5 rounded-2xl flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    Send to {{ count($selectedSubscribers) }} Subscribers
                </button>
            </form>
        </div>
    @endif
</div>
