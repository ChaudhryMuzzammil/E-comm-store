<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderConfirmed extends Mailable
{
    use Queueable, SerializesModels;
    public $invoice_no;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($invoice_no)
    {
        $this->data = $invoice_no;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $data = $this->data;
        return $this->from('chaudhrymuzzammil789@gmail.com')->view('mail.order_confirmed',compact('data'))->subject('Order confirmed');
    
    }
}
