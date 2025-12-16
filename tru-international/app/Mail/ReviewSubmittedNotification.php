<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReviewSubmittedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $companyName;
    public $reviewTitle;
    public $reviewBody;
    public $rating;
    public $reviewerName;
    public $reviewUrl;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($companyName, $reviewTitle, $reviewBody, $rating, $reviewerName, $reviewUrl)
    {
        $this->companyName = $companyName;
        $this->reviewTitle = $reviewTitle;
        $this->reviewBody = $reviewBody;
        $this->rating = $rating;
        $this->reviewerName = $reviewerName;
        $this->reviewUrl = $reviewUrl;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('New Review Submitted for ' . $this->companyName)
                    ->view('emails.review_submitted_notification')
                    ->with([
                        'companyName' => $this->companyName,
                        'reviewTitle' => $this->reviewTitle,
                        'reviewBody' => $this->reviewBody,
                        'rating' => $this->rating,
                        'reviewerName' => $this->reviewerName,
                        'reviewUrl' => $this->reviewUrl
                    ]);
    }
}

