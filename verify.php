<?php
	session_start();
    if(!(isset($_GET["mno"])))
    {
        header("location:index.php");
    }
	include "connect.php";
    $mno=$_GET["mno"];
    $verification="Pending";
    if(isset($_POST['submit'])) 
    {
        $mno =trim($_POST["mno"]);
        $pass =trim($_POST["otp"]);
        
        $str="SELECT password from otp where mobile='$mno'";
        $result=mysqli_query($con,$str);
        $row=mysqli_fetch_array($result);
        $password=$row["password"];
        
        if($pass==$password)
        {
            $str="update registration set verified='Yes' where mobile='$mno'";
            mysqli_query($con,$str);
            $verification="Done";
            $_SESSION["mobile"]=$mno;
            
            require_once('class/ultramsg.class.php'); // if you download ultramsg.class.php

            $ultramsg_token="5z48cgmihxcnytn7"; // Ultramsg.com token
            $instance_id="instance48473"; // Ultramsg.com instance id
            $client = new UltraMsg\WhatsAppApi($ultramsg_token,$instance_id);

            $to="+91".$mno; 
            $body="Congratulations!!! Your mobile number is successfully verified.\n\nEleye Multiplex, Jorhat"; 
            $api=$client->sendChatMessage($to,$body);
            $_SESSION["mobile"]=$mno;
            header("location:index.php");
        }
        else
        {
            $verification="Pending";
        }
    }
?>
<html>
    <head>
        <title>Mov, Jorhat</title>
        <link href="css/style.css" type="text/css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <script src="jQueryAssets/jquery-1.8.3.min.js" type="text/javascript"></script>
		<script src="js/jquery.validate.js" type="text/javascript"></script>
        <style>
			body{
				font-family: 'Montserrat', sans-serif;
			}
			h1,h2,h3,h4,h5{
				font-family: 'Montserrat', sans-serif;
			}
			label.error{
				color:#F00;	
				font-size:x-small;
			}
			.menu-icon{
				width:30px;
			}
		</style>
        
    </head>
    <body class="grey">
        <div class="container" style="background-color:#222539;">
            <div class="left" style="width:80px;">
                <a href="index.php"><img src="images/Eleye.png" style="width:100%;"></a>
            </div>
            <div class="left text-white" style="padding-left:24px; padding-top:6px;">
                <strong><h3>ELEYE MULTIPLEX, Jorhat</h3></strong>
            </div>
            <div class="left" style="width:500px; padding-left:64px; padding-top:16px;">
                <form name="form1" method="get" action="">
                    <table cellspacing="0">
                        <tr>
                            <td><input type="text" name="search" class="input border small" placeholder="Search Movies" style="width:350px; height:33px;"></td>
                            <td><input type="submit" name="go" value="Go" class="btn pink small" style="height:33px;"></td>
                        </tr>
                    </table>
                </form>
            </div>
            
        </div>
        <div class="pink" style="height:2px;">&nbsp;</div>
        <img src="images/banner.jpg" style="width:100%">
        
        <div class="content card-2 opacity-min center" style="max-width:600px; margin-top:16px; padding-top:8px; padding-bottom:8px; background-color:#222539;">
            <div class="container center padding-8 border-bottom medium text-white border-indigo">
                VERIFY OTP
            </div>
            <div class="container white left-align small" style="width:80%; margin: 12px auto;">
                <p align="center" class="small text-red">
                    <?php
                        if($verification=="Pending")
                        {
                            //$x=4-$c; //echo 'x='.$x.', c='.$c;
                            */echo '<span class="animate-blank">Incorrect OTP. Try again!</span>';
                        }
                        else
                        {
                            echo 'An OTP has been sent to your mobile no. Verify your mobile no. by entering the OTP in the box below';*/
                        }
                    ?>

                </p>
                <form name="form1" id="form1" method="post" action="verify.php">
                    <!--If isset GET-->
                    <p>
                        <input type="text" name="otp" id="otp" class="input border hover-border-blue" placeholder="Enter OTP here" required>
                    </p>
                    
                    <input type="hidden" name="mno" value="<?php echo $mno; ?>">
                    <p align="right">
                        <input type="submit" name="submit" class="btn red" value="Click to Verify">
                    </p>
                </form>
            </div>
            </div>
    </body>
</html>
<script>
	function showmenu()
	{
		document.getElementById('mright').style.display='block';
		document.getElementById('mbtn').style.display='none';
	}
	function hidemenu()
	{
		document.getElementById('mright').style.display='none';
		document.getElementById('mbtn').style.display='block';
	}
</script>
<?php
	if(isset($_GET["save"]))
	{
		echo '<script> alert("Registration Completed");</script>'; 	
	}
	if(isset($_GET["err"]))
	{
		echo '<script> alert("Invalid UserName or Password"); </script>'; 	
	}
	if(isset($_GET["dupli"]))
	{
		echo '<script> alert("Please select a different username");</script>'; 	
	}
	if(isset($_GET["log"]))
	{
		echo '<script> alert("You need to login first");</script>'; 	
	}
	if(isset($_GET["oid"]))
	{
		$oid=$_GET["oid"];
		echo '<script> alert("Thank you for your order. Your order id is '.$oid.'");</script>'; 	
	}
?>