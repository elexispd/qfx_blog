<?php

namespace App\Livewire\Admin\Contacts;

use App\Models\ContactMessage;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public bool $showViewModal = false;

    public ?int $contactMessageId = null;

    public function viewMessage(int $id): void
    {
        $this->contactMessageId = $id;
        $this->showViewModal = true;
    }

    public function closeModal(): void
    {
        $this->showViewModal = false;
        $this->contactMessageId = null;
    }

    public function render()
    {
        $messages = ContactMessage::query()->latest()->paginate(12);

        $selectedMessage = null;
        if ($this->contactMessageId) {
            $selectedMessage = ContactMessage::query()->find($this->contactMessageId);
        }

        return view('livewire.admin.contacts.index', compact('messages', 'selectedMessage'))
            ->layout('layouts.dashboard');
    }
}
