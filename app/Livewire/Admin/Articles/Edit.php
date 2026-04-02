<?php

namespace App\Livewire\Admin\Articles;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public Article $article;

    public $title;

    public $slug;

    public $category_id;

    public $content;

    public $featured_image;

    public $featured_image_file;

    public $is_published = false;

    public function mount(Article $article)
    {
        $this->article = $article;
        $this->title = $article->title;
        $this->slug = $article->slug;
        $this->category_id = $article->category_id;
        $this->content = $article->content;
        $this->featured_image = $article->featured_image;
        $this->is_published = $article->is_published;
    }

    public function updatedTitle()
    {
        $this->slug = Str::slug($this->title);
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:articles,slug,'.$this->article->id,
            'content' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'featured_image' => 'nullable|url|max:2048',
            'featured_image_file' => 'nullable|image|max:2048',
        ]);

        $imageUrl = $this->featured_image;
        if ($this->featured_image_file) {
            $path = $this->featured_image_file->store('articles', 'public');
            $imageUrl = Storage::url($path);
        }

        $this->article->update([
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
            'category_id' => $this->category_id,
            'featured_image' => $imageUrl,
            'is_published' => $this->is_published,
            'published_at' => $this->is_published && ! $this->article->published_at ? now() : $this->article->published_at,
        ]);

        session()->flash('message', 'Article successfully updated.');
    }

    public function render()
    {
        $categories = Category::all();

        return view('livewire.admin.articles.edit', compact('categories'))
            ->layout('layouts.dashboard');
    }
}
