<?php

namespace App\Livewire\Admin;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Subscriber;
use Illuminate\Support\Collection;
use Livewire\Component;

class Dashboard extends Component
{
    public int $postsCount = 0;

    public int $publishedPostsCount = 0;

    public int $subscribersCount = 0;

    public int $activeSubscribersCount = 0;

    public int $contactMessagesCount = 0;

    public Collection $recentPosts;

    public Collection $recentSubscribers;

    public Collection $recentContactMessages;

    public function mount(): void
    {
        $this->hydrateData();
    }

    public function refreshData(): void
    {
        $this->hydrateData();
    }

    private function hydrateData(): void
    {
        $this->postsCount = Article::count();
        $this->publishedPostsCount = Article::where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->count();

        $this->subscribersCount = Subscriber::count();
        $this->activeSubscribersCount = Subscriber::where('is_active', true)->count();

        $this->contactMessagesCount = ContactMessage::count();

        $this->recentPosts = Article::query()
            ->latest()
            ->limit(6)
            ->get(['id', 'title', 'slug', 'is_published', 'published_at', 'created_at']);

        $this->recentSubscribers = Subscriber::query()
            ->latest()
            ->limit(8)
            ->get(['id', 'email', 'is_active', 'created_at']);

        $this->recentContactMessages = ContactMessage::query()
            ->latest()
            ->limit(6)
            ->get(['id', 'first_name', 'last_name', 'email', 'message', 'created_at']);
    }

    public function render()
    {
        return view('livewire.admin.dashboard');
    }
}
