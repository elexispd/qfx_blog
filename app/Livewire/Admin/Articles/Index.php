<?php

namespace App\Livewire\Admin\Articles;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $showDeleteModal = false;

    public $articleToDelete = null;

    public function confirmDelete($id)
    {
        $this->articleToDelete = $id;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        if ($this->articleToDelete) {
            Article::find($this->articleToDelete)?->delete();
            $this->showDeleteModal = false;
            $this->articleToDelete = null;
            session()->flash('message', 'Article deleted successfully.');
        }
    }

    public function render()
    {
        $articles = Article::with('category')->latest()->paginate(10);

        return view('livewire.admin.articles.index', compact('articles'))
            ->layout('layouts.dashboard');
    }
}
