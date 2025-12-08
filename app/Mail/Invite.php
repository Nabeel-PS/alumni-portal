<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class Invite extends Mailable
{
    use Queueable, SerializesModels;

    protected $content;
    protected $mailSubject;
    protected $mailView;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($content,$subject,$view)
    {
        $this->content = $content;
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
        $content = $this->content;
        return $this->view($this->mailView, compact('content'))->subject($this->mailSubject);
    }
}
