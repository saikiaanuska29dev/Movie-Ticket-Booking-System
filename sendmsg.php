<?php
    //require_once ('vendor/autoload.php'); // if you use Composer
    require_once('class/ultramsg.class.php'); // if you download ultramsg.class.php

    $ultramsg_token="5z48cgmihxcnytn7"; // Ultramsg.com token
    $instance_id="instance48473"; // Ultramsg.com instance id
    $client = new UltraMsg\WhatsAppApi($ultramsg_token,$instance_id);

    /*$to="+918404020189"; 
    $body="This is a message sent using php"; 
    $api=$client->sendChatMessage($to,$body);
    //print_r($api);
    if($api["sent"]==true)
    {
        header("location:index.php?sent=1");
    }*/

?>