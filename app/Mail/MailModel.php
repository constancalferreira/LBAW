<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class MailModel extends Mailable
{
    use Queueable, SerializesModels;

    /** @var array<string, mixed> Dados para popular o email */
    public array $mailData;

    /**
     * @param array<string, mixed> $mailData
     */
    public function __construct(array $mailData)
    {
        $this->mailData = $mailData;
    }

    public function envelope(): Envelope
    {
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');

        $fromAddress = is_string($fromAddress) ? $fromAddress : '';
        $fromName = is_string($fromName) ? $fromName : '';

        return new Envelope(
            from: new Address($fromAddress, $fromName),
            subject: 'LBAW Tutorial 01 - Send Email',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'pages.recover.sent',
        );
    }
}
