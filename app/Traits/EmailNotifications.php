<?php
namespace App\Traits;
use Mail;

trait EmailNotifications{
        
    // private $email_sender = 'connict.online@gmail.com';
    private $email_sender = 'support@connict.online';

    // sendEmail( $emailSubject, $emailContent, $emailTo, $senderName, $clientName = "Recipient" );
    protected function sendEmail( $emailSubject, $emailContent, $emailTo, $senderName, $clientName = "Recipient" )
    {
        if( $emailTo <> '' ){
            try{
                // Mail::raw($emailContent, function($message) use($emailSubject, $emailTo, $senderName, $clientName) {
                //     $message
                //         ->to( $emailTo, $clientName)
                //         ->subject( $emailSubject );
                //     $message->from($this->email_sender, $senderName);
                // });
            } catch (\Exception $e) {
                // $emailSubject = "Error - Library";
                // $emailContent = "email error - email: ".$emailTo.
                // " / sendername: ".$senderName;
                // $emailTo = "ravenjtudtud@gmail.com";
                
                // Mail::raw($emailContent, function($message) use($emailSubject, $emailTo, $senderName, $clientName) {
                //     $message
                //         ->to( $emailTo, $clientName)
                //         ->subject( $emailSubject );
                //     $message->from($this->email_sender, $senderName);
                // });
            }
        }
        return "email Sent";
    }
 
    // sendEmailwithAttach( $request->emailTitle, $request->message, $request->attachment, $request->usr_email, $request->sender);
    protected function sendEmailwithAttach( $emailSubject, $emailContent, $emailAttachment, $emailTo, $senderName )
    {
        // Mail::raw($emailContent, function($message) use($emailAttachment, $emailSubject, $emailTo, $senderName) {
        //     $message
        //         ->to( $emailTo, 'PIEP')
        //         ->subject( $emailSubject )
        //         ->attach( $emailAttachment->getPathname(), [
        //             'as' => $emailAttachment->getClientOriginalName(),
        //             'mime' => $emailAttachment->getmimeType(),
        //         ]);
        //     $message->from($this->$email_sender, $senderName);
        // });
        return "email Sent attachment";
    }
}