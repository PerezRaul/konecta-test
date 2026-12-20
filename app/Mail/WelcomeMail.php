<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Builds the welcome message sent after registration.
 */
final class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new mailable instance.
     *
     * @param  User  $user  The user greeted by the email.
     */
    public function __construct(public readonly User $user) {}

    /**
     * Define the email subject and sender.
     *
     * @return Envelope The message sender and subject configuration.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to '.config('app.name'),
        );
    }

    /**
     * Define the view and data used to render the email.
     *
     * @return Content The email view and its rendering data.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome',
            with: [
                'userName' => $this->user->name,
            ],
        );
    }
}
