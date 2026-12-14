<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PageReadyForIndexing extends Notification
{
    use Queueable;

    public function __construct(
        private readonly ?string $label = null,
        private readonly ?string $url = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('ECPG GLOBAL — page ready for indexing')
            ->greeting('SEO Administrator')
            ->line('A public page on the ECPG GLOBAL website has passed its SEO checks and is ready for indexing.')
            ->line('Review it in the Website Launch & Google Indexing Center, then use URL Inspection in Google Search Console to request indexing.');

        if ($this->url) {
            $mail->line(($this->label ?? 'Page').': '.$this->url);
        }

        return $mail->action('Open Launch Center', route('dashboard.launch.index'));
    }
}
