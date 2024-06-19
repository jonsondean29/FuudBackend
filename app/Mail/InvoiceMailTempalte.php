<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceMailTempalte extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    protected $sMsg  ;

    public function __construct($sMsg )
    {
        $this->sMsg = $sMsg  ;
   
    }

    public function build(){

            return $this->view('Email.invoice_mail')
            ->subject('Invoice')
            ->with(array('invoiceData' => $this->sMsg)) ;
       
    }


}
