<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Notificationmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    protected $sMsg  ;
    protected $sTitle ;
    public function __construct($sMsg  , $sTitle ='')
    {
        $this->sMsg = $sMsg  ;
        $this->sTitle =  $sTitle ;
    }

    public function build(){
        $sGetTitle = $this->sTitle != '' ?  $this->sTitle  : 'Notification' ;

        return $this->view('Email.push_notification_users')
        ->subject($sGetTitle)
        ->with(array('notification' => $this->sMsg )) ;
    }


    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    // public function attachments(): array
    // {
    //     return [];
    // }
}
