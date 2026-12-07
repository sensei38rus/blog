<?php

namespace App\Mail;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CommentModerated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Comment $comment, public bool $approved) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->approved
                ? 'Ваш комментарий опубликован'
                : 'Ваш комментарий отклонён',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            text: 'mail.comment-moderated',
        );
    }
}
