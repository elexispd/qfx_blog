<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleView;
use App\Models\Category;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Spatie\RouteAttributes\Attributes\Get;

class PageController extends Controller
{
    #[Get('/', name: 'home')]
    public function home()
    {
        try {
            $articles = Article::where('is_published', true)
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->orderBy('published_at', 'desc')
                ->take(3)
                ->get();
        } catch (\Throwable) {
            $articles = collect();
        }

        return view('home', compact('articles'));
    }

    #[Get('/about', name: 'about')]
    public function about()
    {
        return view('about');
    }

    #[Get('/services', name: 'services')]
    public function services()
    {
        return view('services');
    }

    #[Get('/contact', name: 'contact')]
    public function contact()
    {
        return view('contact');
    }

    #[Get('/blog', name: 'blog')]
    public function blog(Request $request)
    {
        $categories = Category::query()
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));

        $postsQuery = Article::query()
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc');

        if ($search !== '') {
            $postsQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', '%'.$search.'%')
                    ->orWhere('content', 'like', '%'.$search.'%');
            });
        }

        if ($category !== '') {
            $postsQuery->whereHas('category', function ($query) use ($category) {
                $query->where('slug', $category);
            });
        }

        $posts = $postsQuery->paginate(6)->withQueryString();

        $randomPosts = Article::query()
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->inRandomOrder()
            ->limit(5)
            ->get(['id', 'title', 'slug', 'featured_image', 'published_at']);

        return view('blog', compact('posts', 'randomPosts', 'categories', 'search', 'category'));
    }

    #[Get('/blog/{slug}', name: 'post.show')]
    public function post(Request $request, string $slug)
    {
        $post = Article::where('slug', $slug)
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        // Unique view tracking by IP
        $ip = $request->ip();
        $viewed = ArticleView::where('article_id', $post->id)
            ->where('ip_address', $ip)
            ->exists();

        if (! $viewed) {
            $post->increment('reads_count');
            ArticleView::create([
                'article_id' => $post->id,
                'ip_address' => $ip,
            ]);
        }

        return view('post', compact('post'));
    }

    #[Get('/newsletter', name: 'newsletter')]
    public function newsletter()
    {
        return view('newsletter');
    }

    public function subscribeNewsletter(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $subscriber = Subscriber::firstOrCreate(
            ['email' => $validated['email']],
            ['is_active' => true]
        );

        if (! $subscriber->is_active) {
            $subscriber->is_active = true;
            $subscriber->save();
        }

        return back()->with('message', 'Subscribed successfully!');
    }

    public function unsubscribeNewsletter(Subscriber $subscriber)
    {
        if ($subscriber->is_active) {
            $subscriber->is_active = false;
            $subscriber->save();
        }

        return redirect()->route('newsletter')->with('message', 'You have been unsubscribed.');
    }

    #[Get('/login', name: 'login')]
    public function login()
    {
        return view('login');
    }

    public function admin()
    {
        return view('admin');
    }
}
