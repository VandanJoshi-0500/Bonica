<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserNewsletterMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subscriber; // make it public to access in view

    public function __construct($subscriber)
    {
        $this->subscriber = $subscriber;
    }

    public function build()
    {
        return $this->subject('Welcome to Our Platform!')
                    ->view('frontend.emails.user_new_subscriber');
    }

}
