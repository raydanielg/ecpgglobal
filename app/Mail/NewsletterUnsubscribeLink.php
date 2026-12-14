<?php

namespace App\Mail;

use App\Http\Controllers\NewsletterController;
use App\Models\NewsletterSubscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewsletterUnsubscribeLink extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public NewsletterSubscriber $subscriber) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'ECPG GLOBAL — Unsubscribe Request',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.newsletter-unsubscribe-link',
            with: [
                'unsubscribeUrl' => NewsletterController::signedUnsubscribeUrl($this->subscriber),
            ],
        );
    }
}
