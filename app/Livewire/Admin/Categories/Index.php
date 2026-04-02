<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $showModal = false;

    public $categoryId = null;

    public $name = '';

    public $slug = '';

    public $description = '';

    public function updatedName()
    {
        $this->slug = Str::slug($this->name);
    }

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit($id)
    {
        $this->resetForm();
        $category = Category::findOrFail($id);
        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->description = $category->description;

        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|max:255',
            'slug' => 'required|unique:categories,slug,'.$this->categoryId,
            'description' => 'nullable',
        ]);

        Category::updateOrCreate(
            ['id' => $this->categoryId],
            [
                'name' => $this->name,
                'slug' => $this->slug,
                'description' => $this->description,
            ]
        );

        $this->showModal = false;
        $this->resetForm();
    }

    public $showDeleteModal = false;

    public $categoryToDelete = null;

    public function confirmDelete($id)
    {
        $this->categoryToDelete = $id;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        if ($this->categoryToDelete) {
            Category::findOrFail($this->categoryToDelete)->delete();
            $this->showDeleteModal = false;
            $this->categoryToDelete = null;
            session()->flash('message', 'Category deleted successfully.');
        }
    }

    public function resetForm()
    {
        $this->categoryId = null;
        $this->name = '';
        $this->slug = '';
        $this->description = '';
        $this->resetValidation();
    }

    public function render()
    {
        $categories = Category::withCount('articles')->latest()->paginate(10);

        return view('livewire.admin.categories.index', compact('categories'))
            ->layout('layouts.dashboard');
    }
}
