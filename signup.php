<?php
    session_start();
    include "connect.php";
	$mno =trim($_POST["mobile"]);
    $name =trim($_POST["name"]);
        
	$sql="SELECT * from registration where mobile='$mno' and verified='Yes'";
	$result=mysqli_query($con,$sql);
	$n=mysqli_num_rows($result);
	if($n>0)
	{
		echo '<script> alert("This mobile no is already registered"); </script>';
        echo '<script> window.location.href="index.php"; </script>';
        return;
	}
	else
	{
        $str="insert into registration values('$mno','$name','No')";
        $result=mysqli_query($con,$str);
        
        if($result)
        {
            $otp=rand(1000,9999);  
            $sql="SELECT mobile from otp where mobile='$mno'";
            $result=mysqli_query($con,$sql);
            $n=mysqli_num_rows($result);
            if($n>0)
            {
                $str="update otp set password='$otp' where mobile='$mno'";
                mysqli_query($con,$str);
            }
            else
            {
                $str="insert into otp(mobile,password) values('$mno','$otp')";
                mysqli_query($con,$str);
            }

            require_once('class/ultramsg.class.php'); // if you download ultramsg.class.php

            $ultramsg_token="5z48cgmihxcnytn7"; // Ultramsg.com token
            $instance_id="instance48473"; // Ultramsg.com instance id
            $client = new UltraMsg\WhatsAppApi($ultramsg_token,$instance_id);

            $to="+91".$mno; 
            $body=$otp." is the otp to verify your mobile number.\n\nEleye Multiplex, Jorhat"; 
            $api=$client->sendChatMessage($to,$body);
            //print_r($api);
            /*if($api["sent"]==true)
            {
                header("location:index.php?sent=1");
            }*/
            header("location:verify.php?mno=".$mno);
        }
        
	}
?>