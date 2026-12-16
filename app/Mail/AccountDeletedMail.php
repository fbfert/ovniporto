<?php

namespace App\Mail;

use App\Mail\Support\LocalizedMailView;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class AccountDeletedMail extends Mailable implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $nickname) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('Sua conta no OVNIPORTO foi excluída'));
    }

    public function content(): Content
    {
        return new Content(view: LocalizedMailView::for('mail.account-deleted'));
    }
}
