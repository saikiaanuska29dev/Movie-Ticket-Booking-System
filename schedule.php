<?php
	session_start();
	include "connect.php";
    if(isset($_POST["submit"]))
	{
		$mid=$_POST["mid"];
        $screen=$_POST["screen"];
        $timing=$_POST["timing"];
		$rate1=$_POST["prate"];
		$rate2=$_POST["erate"];
		$rate3=$_POST["crate"];
		$rate4=$_POST["grate"];
        
        $str="Select * from schedule where screen='$screen' and timing='$timing'";
        $result=mysqli_query($con,$str);
        $n=mysqli_num_rows($result);
        if($n>0)
        {
            echo '<script>alert("Screen and Time Slot already alloted");</script>';
            echo '<script> window.location.href="schedule.php"; </script>';
            return;
        }
		
		$sql="insert into schedule values(null,'$mid','$screen','$timing','$rate1','$rate2','$rate3','$rate4')";
		$result=mysqli_query($con,$sql);
		if($result)
		{
			echo '<script> alert("Movie Slot Added"); </script>';
            echo '<script> window.location.href="schedule.php"; </script>';
		}
		else
		{
			echo mysqli_error($con);	
		}
	}
?>
<html>
    <head>
        <title>Nazira Bolchabi, Sivasagar</title>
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
					mid:{
						required: true,
						
					},
					screen:{
						required: true
					},
					timing:{
						required: true,
						
					},
					prate:{
						required: true
					},
                    erate:{
						required: true
					},
                    crate:{
						required: true
					},
                    grate:{
						required: true
					},
					password2:{
						equalTo: "#password"
					}
				},
				messages: {
					mid:{
						required: "Please select movie name",
						
					},
					screen:{
						required: "Please select screen"
					},
					timing:{
						required: "Please Enter time",
						
					},
					prate:{
						required: "Please Enter premier rate"
					},
                    erate:{
						required: "Please Enter executive rate"
					},
                    crate:{
						required: "Please Enter club rate"
					},
                    grate:{
						required: "Please Enter gold rate"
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
                <h3 align="center" class="text-white">CREATE NEW SCHEDULE</h3>
                <div class="container small">
                    <form name="form1" id="form1" method="post" action="schedule.php">
                        <p>
                            <select name="mid" id="mid" class="input border light-grey">
                                <option selected value="">--Select Movie--</option>
                                <?php
                                    $str="Select * from movies";
                                    $result=mysqli_query($con,$str);
                                    while($row=mysqli_fetch_array($result))
                                    {
                                        echo '<option value="'.$row[0].'">'.$row[1].'</option>';
                                    }
                                ?>
                            </select>
                        </p>
                        <p>
                            <select name="screen" id="screen" class="input border light-grey">
                                <option selected value="">--Select Screen--</option>
                                <?php
                                    $str="Select * from screens";
                                    $result=mysqli_query($con,$str);
                                    while($row=mysqli_fetch_array($result))
                                    {
                                        echo '<option value="'.$row[0].'">'.$row[0].'</option>';
                                    }
                                ?>
                            </select>
                        </p>
                        <p>
                            <input type="time" name="timing" id="timing" class="input border light-grey" placeholder="Time Slot">
                        </p>
                        <p>
                            <input type="text" name="prate" id="prate" class="input border light-grey" placeholder="Premier Rate">
                        </p>
                        <p>
                            <input type="text" name="erate" id="erate" class="input border light-grey" placeholder="Executive Rate">
                        </p>
                        <p>
                            <input type="text" name="crate" id="crate" class="input border light-grey" placeholder="Club Rate">
                        </p>
                        <p>
                            <input type="text" name="grate" id="grate" class="input border light-grey" placeholder="Gold Rate">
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