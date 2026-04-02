<?php

namespace App\Jobs;

use App\Mail\NewsletterCampaign;
use App\Models\Newsletter;
use App\Models\Subscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendNewsletterCampaignToSubscribers implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $newsletterId;

    public function __construct(int $newsletterId)
    {
        $this->newsletterId = $newsletterId;
    }

    public function handle(): void
    {
        $newsletter = Newsletter::find($this->newsletterId);

        if (! $newsletter) {
            return;
        }

        Subscriber::where('is_active', true)
            ->orderBy('id')
            ->chunkById(200, function ($subscribers) use ($newsletter) {
                foreach ($subscribers as $subscriber) {
                    Mail::to($subscriber->email)->queue(new NewsletterCampaign($newsletter, $subscriber));
                }
            });
    }
}
