<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\contactusmail;

class MailController extends Controller
{
    public function sendMail(){
        $to = "joshivandu05@gmail.com";
        $msg = "Hello, this is a test email.";
        $subject = "Test Email";
        Mail::to($to)->send(new contactusmail($msg, $subject));
    }

}
