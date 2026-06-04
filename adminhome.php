<?php
	session_start();
    if(!isset($_SESSION["uname"]))
    {
        header("location:admin.php");
        return;
    }
	include "connect.php";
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
    </head>
    <body class="grey">
        <div class="container" style="background-color:#222539;">
            <div class="left" style="width:80px;">
              <!-- <img src="images/NZZZ.png" style="width:100%;">-->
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
        <div class="sidebar" style="background-color:#222539; width:300px;">
            <?php include "quick.php"; ?>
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