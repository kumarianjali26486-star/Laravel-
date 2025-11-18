<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\welcomeEmail;

class MailController extends Controller
{
    //
    public function Mail(){
       $to="kumarianjali26486@gmail.com";
       $msg="Email Testing Code";
       $subject="code step by step";
     Mail::to($to)->send(new welcomeEmail( $msg ,$subject));
    }  
}
