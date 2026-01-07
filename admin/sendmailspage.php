<?php

$maillist = $_POST['maillist'];


foreach($maillist as $mailsend){

        
            $msg = "First line of text\nSecond line of text";

    
            $msg = "I am here";

        
            mail(".$mailsend.","My subject",$msg);

   
    

}




?>