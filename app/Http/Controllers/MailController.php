<?php

namespace App\Http\Controllers;

use Mail;

use Illuminate\Http\Request;

class MailController extends Controller
{
    public function basic_email() {
        $data = array('name'=>"Virat Gandhi");
     
        Mail::send('mail', $data, function($message) {
           $message->to(' contact@dehmin.org', 'Tutorials Point')->subject
              ('Laravel Basic Testing Mail');
        });
        echo "Basic Email Sent. Check your inbox.";
     }

     public function mail_contact(Request $req) {
        $input = $req->all();
        
        Mail::send('mail.mail_contact', $input, function($message) {
         $message->to('contact@dehmin.org', 'Contact Dehmin')->subject
            ('Un nouveau message est arrivé');
         });
         $resp['code'] = 'success';
         return $resp;
     }
     
     public function mail_dons_libres(Request $req) {
        $input = $req->all();
        
        Mail::send('mail.mail_dons_libres', $input, function($message) {
         $message->to('contact@dehmin.org', 'Dons Dehmin')->subject
            ('Un nouveau don libre est arrivé');
         });

        return view('dons_libres', ['email_sent'=>'ok']);
     }
}
