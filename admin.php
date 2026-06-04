<?php
	session_start();
	include "connect.php";
    if(isset($_POST["login"]))
	{
		$username=$_POST["username"];
		$pass=$_POST["password"];
		$pwd="";
		$sql="Select * from login where username='$username'";
		$result=mysqli_query($con,$sql);
		$n=mysqli_num_rows($result);
		if($n==0)
		{
			echo '<script> alert("Incorrect Username"); </script>';
            echo '<script> window.location.href="admin.php"; </script>';
			return;	
		}
		else
		{
			$row=mysqli_fetch_array($result);
			$pwd=$row["password"];
			if($pass==$pwd)
			{
				$_SESSION["uname"]=$username;
				$_SESSION["status"]=true;
                header("location:adminhome.php"); 
			}
			else
			{
				echo '<script> alert("Incorrect Password"); </script>';
                echo '<script> window.location.href="admin.php"; </script>';
				return;
			}
		}
	}
?>
<html>
    <head>
        <title>Nazira Bolchobi, Sivasagar</title>
        <link href="css/style.css" type="text/css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <script src="jQueryAssets/jquery-1.8.3.min.js" type="text/javascript"></script>
		<script src="js/jquery.validate.js" type="text/javascript"></script>
        <style>
			body{
				font-family: 'Montserrat', sans-serif;
                /*background-image: url(images/b.jpg);*/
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
            a:link{
                text-decoration: none;
            }
		</style>
        <script>
		$(document).ready(function() {
			$("#form1").validate({
				rules: {
					username:{
						required: true
					},
					password:{
						required: true
					}
				},
				messages: {
					username:{
						required: "Please Enter username"
					},
					password:{
						required: "Please Enter Password"
					}
					
				}
			});
			
			$("#form2").validate({
				rules: {
					email:{
						required: true,
						email:true
					},
					name:{
						required: true
					},
					phone:{
						required: true,
						digits:true
					},
					password:{
						required: true
					},
					password2:{
						equalTo: "#password"
					}
				},
				messages: {
					email:{
						required: "Please Enter Email",
						email: "Please Enter valid Email"
					},
					name:{
						required: "Please Enter Name"
					},
					phone:{
						required: "Please Enter Phone Number",
						digits: "Enter Digits Only"
					},
					password:{
						required: "Please Enter Password"
					},
					password2:{
						equalTo: "Passwords not matching"
					}
				}
			});
		});
		</script>
    </head>
    <body class="grey">
        <div class="container" style="background-color:#222539;">
            <div class="left" style="width:80px;">
               <!-- <img src="images/NZZZ.png" style="width:100%;">-->
            </div>
            <div class="left text-white" style="padding-left:570px; padding-top:6px;">
                <strong><h3>ℕ𝔸ℤ𝕀ℝ𝔸 𝔹𝕆𝕃ℂℍ𝔸𝔹𝕀,𝕊𝕀𝕍𝔸𝕊𝔸𝔾𝔸ℝ</h3></strong>
            </div>
            <div class="left" style="width:400px; padding-left:64px; padding-top:16px;">
                &nbsp;
            </div>
            <div class="right text-white" style="padding-top:16px;">
                
            </div>
        </div>
        <div class="pink" style="height:2px;">&nbsp;</div>
        <div class="container">
            <div class="content card" style="margin-top:128px; max-width:450px; background-color:#222539;">
                <div class="container left-align">
                    <h5 class="bottombar text-white">Admin Login</h5>
                </div>
                <div class="container small">
                    <form name="form1" id="form1" method="post" action="admin.php">
                        <p>
                            <input type="text" name="username" class="input border round-medium" placeholder="Username">
                        </p>
                        <p>
                            <input type="password" name="password" class="input border round-medium" placeholder="Enter Password">
                        </p>
                        <p>
                            <input type="submit" name="login" class="btn block red round" value="Login">
                        </p>
                    </form>
                </div>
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