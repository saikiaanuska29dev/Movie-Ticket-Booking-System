<?php
	session_start();
	include "connect.php";
?>
<html>
    <head>
        <title>Nazira Bulchobi, Sivsagar</title>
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
        <script>
		$(document).ready(function() {
			$("#form1").validate({
				rules: {
					email:{
						required: true
					},
					password:{
						required: true
					}
				},
				messages: {
					email:{
						required: "Please Enter valid Email"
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
            <div class="left" style="width:300px;">
                <!--<img src="images/TM-logo.png" style="width:100%;">-->
            </div>
           <!-- <div class="left text-white" style="padding-left:24px; padding-top:6px;">
                <strong><h3>ELEYE MULTIPLEX, Jorhat</h3></strong>
            </div>-->
            <div class="left" style="width:500px; padding-left:64px; padding-top:16px;">
                
            </div>
            <div class="right text-white" style="padding-top:20px;">
               <form name="form1" method="get" action="movies.php">
                    <table cellspacing="0">
                        <!--<tr>
                            <td><input type="text" name="search" class="input border small" placeholder="Search Movies" style="width:350px; height:33px;"></td>
                            <td><input type="submit" name="go" value="Go" class="btn pink small" style="height:33px;"></td>
                        </tr>-->
                    </table>
                </form>
            </div>
        </div>
            
        <div class="pink" style="height:2px;">&nbsp;</div>
        <img src="images/nz%20logo.png" style="width:100%">
        
        <div class="container padding-16" style="background-color:#222539;">
            <div class="content" style="max-width:85%;">
            <?php
                $mid=$_GET["mid"];
                $str="Select * from movies where mid='$mid'";
                $result=mysqli_query($con,$str);
                while($row=mysqli_fetch_array($result))
                {
            ?>
                <div class="row-padding text-white">
                    <div class="third">
                        <div class="container">
                            <img src="<?php echo $row["poster"]; ?>" class="card" style="width:100%;">
                        </div>
                    </div>
                    <div class="twothird">
                        <strong><h1><?php echo $row["name"]; ?></h1></strong>
                        <h3><?php echo $row["genre"]; ?>, <?php echo $row["language"]; ?></h3>
                        <h4><?php echo $row["length"]; ?></h4>
                        <h4><strong>Cast:</strong></h4>
                        <h5><?php echo $row["cast"]; ?></h5>
                        <h4><strong>About the movie:</strong></h4>
                        <h5><?php echo $row["about"]; ?></h5>
                        <br>
                        <a href="movieslots.php?mid=<?php echo $row["mid"]; ?>" class="btn xlarge round-large pink">Book Ticket</a>
                    </div>
                </div>
            <?php
                }
            ?>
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