<?php

namespace App\Livewire\Admin\Newsletters;

use App\Mail\NewsletterBroadcast;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Broadcast extends Component
{
    public $subject = '';

    public $content = '';

    public $mode = 'all'; // 'all' or 'selected'

    public $selected = [];

    public function send()
    {
        $this->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'mode' => 'required|in:all,selected',
            'selected' => 'array',
        ]);

        $recipients = collect();
        if ($this->mode === 'all') {
            $recipients = Subscriber::where('is_active', true)->orderBy('id')->get(['id', 'email']);
        } else {
            if (empty($this->selected)) {
                $this->addError('selected', 'Please choose at least one subscriber.');

                return;
            }
            $recipients = Subscriber::whereIn('id', $this->selected)->where('is_active', true)->orderBy('id')->get(['id', 'email']);
        }

        foreach ($recipients as $subscriber) {
            try {
                Mail::to($subscriber->email)->queue(new NewsletterBroadcast($this->subject, $this->content, $subscriber));
            } catch (\Throwable $e) {
                // swallow errors per recipient to proceed
            }
        }

        session()->flash('message', 'Broadcast queued to '.$recipients->count().' recipients.');

        $this->reset(['subject', 'content', 'mode', 'selected']);
    }

    public function render()
    {
        $subscribers = Subscriber::where('is_active', true)->orderBy('email')->get(['id', 'email']);

        return view('livewire.admin.newsletters.broadcast', compact('subscribers'))
            ->layout('layouts.dashboard');
    }
}
