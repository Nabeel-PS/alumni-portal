<?php

namespace App\Mail;

use App\Profile;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class Registration extends Mailable
{
    use Queueable, SerializesModels;

    protected $registration;
    protected $mailSubject;
    protected $mailView;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Profile $registration,$subject,$view)
    {
        $this->registration = $registration;
        $this->mailSubject = $subject;
        $this->mailView = $view;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $registration = $this->registration;
        return $this->view($this->mailView, compact('registration'))->subject($this->mailSubject);
    }
}
