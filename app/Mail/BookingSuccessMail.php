<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingSuccessMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    protected $sMsg  ;
    protected $sOwner ;
    protected $sUrl ;
    public function __construct($sMsg ,$sUrl='' , $sOwner = false )
    {
        $this->sMsg = $sMsg  ;
        $this->sOwner = $sOwner  ;
        $this->sUrl = $sUrl  ;
    }

    public function build(){

        if($this->sOwner){
            return $this->view('Email.booking_scucees_owner_user')
            ->subject('Booking Successful...')
            ->with(array('bookingSuccessfull' => $this->sMsg)) ;
        }else{
            return $this->view('Email.booking_success_template')
            ->subject('Booking Successful...')
            ->with(array('bookingSuccessfull' => $this->sMsg ,'url'=> $this->sUrl)) ;
        }
    }

    /**
     * Get the message envelope.
     */
    // public function envelope(): Envelope
    // {
    //     return new Envelope(
    //         subject: 'Booking Success Mail',
    //     );
    // }

    /**
     * Get the message content definition.
     */
    // public function content(): Content
    // {
    //     return new Content(
    //         view: 'view.name',
    //     );
    // }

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