<?php

namespace App\Livewire;

use App\Models\Subscriber;
use Livewire\Component;

class SubscribeForm extends Component
{
    public $email = '';

    public $variant = 'page';

    public $subscribed = false;

    public $message = '';

    public function subscribe()
    {
        $this->validate([
            'email' => ['required', 'email'],
        ]);

        $subscriber = Subscriber::firstOrCreate(
            ['email' => $this->email],
            ['is_active' => true]
        );

        if (! $subscriber->is_active) {
            $subscriber->is_active = true;
            $subscriber->save();
        }

        $this->subscribed = true;
        $this->message = 'Subscribed successfully!';
        $this->email = '';
    }

    public function render()
    {
        return view('livewire.subscribe-form');
    }
}
