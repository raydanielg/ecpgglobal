<?php

namespace App\Mail;

use App\Models\PartnershipEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PartnershipEnquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PartnershipEnquiry $enquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->enquiry->email, $this->enquiry->full_name)],
            subject: 'Partnership Enquiry — '.$this->enquiry->company_name.' ('.$this->enquiry->interest.')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.partnership-enquiry',
        );
    }
}
