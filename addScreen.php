<?php
	session_start();
	include "connect.php";
    if(isset($_POST["submit"]))
	{
		$sn=$_POST["sn"];
		$seat1=$_POST["prem"];
		$seat2=$_POST["exec"];
		$seat3=$_POST["club"];
		$seat4=$_POST["gold"];
        
        $str="Select * from screens where sno='$sn'";
        $result=mysqli_query($con,$str);
        $n=mysqli_num_rows($result);
        if($n>0)
        {
            echo '<script>alert("Duplicate Screen Number");</script>';
            echo '<script> window.location.href="addScreen.php"; </script>';
            return;
        }
		
		$sql="insert into screens values('$sn','$seat1','$seat2','$seat3','$seat4')";
		$result=mysqli_query($con,$sql);
		if($result)
		{
			echo '<script> alert("Screen Added"); </script>';
            echo '<script> window.location.href="addScreen.php"; </script>';
		}
		else
		{
			echo mysqli_error($con);	
		}
	}
?>
<html>
    <head>
        <title>Nazira bolchabi, Sivasagar</title>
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
            a:link{
                text-decoration: none;
            }
		</style>
        <script>
		$(document).ready(function() {
						
			$("#form1").validate({
				rules: {
					sn:{
						required: true,
						email:true
					},
					prem:{
						required: true
					},
					exec:{
						required: true,
						digits:true
					},
					club:{
						required: true
					},
					gold:{
						required: true
					},
					password2:{
						equalTo: "#password"
					}
					
				},
				messages: {
					sn:{
						required: "Please Enter screen number",
						/email: "Please Enter valid Email"/
					},
					prem:{
						required: "Please Enter premier seats"
					},
					exec:{
						required: "Please Enter executive seats",
						digits: "Enter Digits Only"
					},
					club:{
						required: "Please Enter club seats"
					},
					gold:{
						required: "Please Enter gold seats"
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
                <!--<img src="images/NZZZ.png" style="width:100%;">-->
            </div>
            <div class="left text-white" style="padding-left:24px; padding-top:6px;">
                <strong><h3>Nazira Bolchabi, Sivasagar</h3></strong>
            </div>
            <div class="left" style="width:500px; padding-left:64px; padding-top:16px;">
                &nbsp;
            </div>
            <div class="right text-white" style="padding-top:16px;">
                Welcome Admin 
				<a href="logout.php" class="btn pink small"><i class="fa fa-sign-out"></i> Log Out</a>
            </div>
        </div>
        <div class="pink" style="height:2px;">&nbsp;</div>
        <div class="sidebar border-right border-pink" style="background-color:#222539; width:300px;">
            <?php include "quick.php"; ?>
        </div>
        <div class="container" style="margin-left:300px;">
            <div class="content card" style="max-width:60%; background-color:#222539; margin-top:32px;">
                <h3 align="center" class="text-white">ADD NEW SCREEN</h3>
                <div class="container small">
                    <form name="form1" id="form1" method="post" enctype="multipart/form-data" action="addScreen.php">
                        <p>
                            <input type="text" name="sn" id="sn" class="input border light-grey" placeholder="Screen Number">
                        </p>
                        
                        <p>
                            <input type="text" name="prem" id="prem" class="input border light-grey" placeholder="Premier Seats">
                        </p>
                        <p>
                            <input type="text" name="exec" id="exec" class="input border light-grey" placeholder="Executive Seats">
                        </p>
                        <p>
                            <input type="text" name="club" id="club" class="input border light-grey" placeholder="Club Seats">
                        </p>
                        <p>
                            <input type="text" name="gold" id="gold" class="input border light-grey" placeholder="Gold Seats">
                        </p>
                        <p>
                            <input type="submit" name="submit" class="btn block pink" value="Submit">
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