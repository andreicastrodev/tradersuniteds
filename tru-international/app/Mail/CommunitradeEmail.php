<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CommunitradeEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $formData;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($formData)
    {
        $this->formData = $formData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $firstName = $this->formData['first_name'];
        $subject = "Welcome to CommuniTrade, {$firstName}! Let's Get You Connected 🎉";
        $preheader = "Discover reliable resources, support, and benefits to boost your trading experience!";

        return $this->subject($subject)
                    ->view('emails.communitrade_first_email')
                    ->with([
                        'formData' => $this->formData,
                        'preheader' => $preheader
                    ]);
    }
}
