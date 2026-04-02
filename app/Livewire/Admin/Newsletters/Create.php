<?php

namespace App\Livewire\Admin\Newsletters;

use App\Jobs\SendNewsletterCampaignToSubscribers;
use App\Models\Newsletter;
use Livewire\Component;

class Create extends Component
{
    public $subject;

    public $content;

    public $status = 'draft';

    public function save()
    {
        $this->validate([
            'subject' => 'required|max:255',
            'content' => 'required',
            'status' => 'required|in:draft,sent',
        ]);

        $newsletter = Newsletter::create([
            'subject' => $this->subject,
            'content' => $this->content,
            'status' => $this->status,
            'sent_at' => $this->status === 'sent' ? now() : null,
        ]);

        if ($this->status === 'sent') {
            SendNewsletterCampaignToSubscribers::dispatch($newsletter->id);
            session()->flash('message', 'Campaign saved. Emails are being sent to active subscribers.');
        } else {
            session()->flash('message', 'Campaign successfully saved.');
        }
    }

    public function render()
    {
        return view('livewire.admin.newsletters.create')
            ->layout('layouts.dashboard');
    }
}
