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

    /**
     * @var mixed[]
     */
    public $mailData;
    private $customSubject;
    private $customView;
    private $customReplyTo;
    private $customFrom;

    public function __construct(array $mailData, $subject = null, $view = null, $replyTo = null, $from = null) {
        $this->mailData = $mailData;
        $this->customSubject = $subject ?? 'Recover Password';
        $this->customView = $view ?? 'pages.recover.sent';
        $this->customReplyTo = $replyTo;
        $this->customFrom = $from;
    }

    public function envelope(): Envelope
    {
        $fromAddress = $this->customFrom 
            ? new Address($this->customFrom['email'], $this->customFrom['name'])
            : new Address(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));

        if ($this->customReplyTo) {
            return new Envelope(
                from: $fromAddress,
                replyTo: [new Address($this->customReplyTo)],
                subject: $this->customSubject,
            );
        }

        return new Envelope(
            from: $fromAddress,
            subject: $this->customSubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: $this->customView,
        );
    }
}