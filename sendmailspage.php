<?php

$maillist = $_POST['maillist'];


foreach($maillist as $mailsend){

        
$to = "$mailsend";

         $subject = "This is subject";
         
         $message = "<b>This is HTML message.</b>";
         $message .= "<h1>This is headline.</h1>";
         
         $header = "From:shahil@houseofmusa.com \r\n";
        
         $header .= "MIME-Version: 1.0\r\n";
         $header .= "Content-type: text/html\r\n";
         
         mail($to,$subject,$message,$header);


echo $to;

   
    

}




?>