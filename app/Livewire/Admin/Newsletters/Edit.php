<?php

namespace App\Livewire\Admin\Newsletters;

use App\Models\Newsletter;
use Livewire\Component;

class Edit extends Component
{
    public Newsletter $newsletter;

    public $subject;

    public $content;

    public $status = 'draft';

    public function mount(Newsletter $newsletter)
    {
        $this->newsletter = $newsletter;
        $this->subject = $newsletter->subject;
        $this->content = $newsletter->content;
        $this->status = $newsletter->status;
    }

    public function save()
    {
        $this->validate([
            'subject' => 'required|max:255',
            'content' => 'required',
            'status' => 'required|in:draft,sent',
        ]);

        $this->newsletter->update([
            'subject' => $this->subject,
            'content' => $this->content,
            'status' => $this->status,
            'sent_at' => $this->status === 'sent' && ! $this->newsletter->sent_at ? now() : $this->newsletter->sent_at,
        ]);

        session()->flash('message', 'Newsletter successfully updated.');
    }

    public function render()
    {
        return view('livewire.admin.newsletters.edit')
            ->layout('layouts.dashboard');
    }
}
