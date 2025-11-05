<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PoVendorNotifyToBuyer extends Mailable
{
    use Queueable, SerializesModels;

    public $message;
    public $username;

    public function __construct($message, $username)
    {
        $this->message = $message;
        $this->username = $username;
    }

    public function build()
    {
        return $this->subject('PO Vendor Notify To Buyer')
            ->view('vendor.emails.povendornotifytobuyer');
    }
}