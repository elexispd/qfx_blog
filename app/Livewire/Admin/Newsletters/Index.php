<?php

namespace App\Livewire\Admin\Newsletters;

use App\Models\Newsletter;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $showDeleteModal = false;

    public $newsletterToDelete = null;

    public function confirmDelete($id)
    {
        $this->newsletterToDelete = $id;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        if ($this->newsletterToDelete) {
            Newsletter::find($this->newsletterToDelete)?->delete();
            $this->showDeleteModal = false;
            $this->newsletterToDelete = null;
            session()->flash('message', 'Newsletter deleted successfully.');
        }
    }

    public function render()
    {
        $newsletters = Newsletter::latest()->paginate(10);

        return view('livewire.admin.newsletters.index', compact('newsletters'))
            ->layout('layouts.dashboard');
    }
}
