<?php

namespace App\Livewire\Admin\Articles;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public $title;

    public $slug;

    public $category_id;

    public $content;

    public $featured_image;

    public $featured_image_file;

    public $is_published = false;

    public function updatedTitle()
    {
        $this->slug = Str::slug($this->title);
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:articles,slug',
            'content' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'featured_image' => 'nullable|url|max:2048',
            'featured_image_file' => 'nullable|image|max:2048',
        ]);

        $imageUrl = null;
        if ($this->featured_image_file) {
            $path = $this->featured_image_file->store('articles', 'public');
            $imageUrl = Storage::url($path);
        } else {
            $imageUrl = $this->featured_image;
        }

        Article::create([
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
            'category_id' => $this->category_id,
            'featured_image' => $imageUrl,
            'is_published' => $this->is_published,
            'published_at' => $this->is_published ? now() : null,
            'author_id' => auth()->id() ?? 1, // Fallback if no auth
        ]);

        session()->flash('message', 'Article successfully saved.');
    }

    public function render()
    {
        $categories = Category::all();

        return view('livewire.admin.articles.create', compact('categories'))
            ->layout('layouts.dashboard');
    }
}
