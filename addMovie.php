<?php
	session_start();
	include "connect.php";
    if(isset($_POST["submit"]))
	{
		$name=$_POST["name"];
		$genre=$_POST["genre"];
		$lang=$_POST["lang"];
		$cast=$_POST["cast"];
		$length=$_POST["length"];
		$abt=$_POST["abt"];
		$img="";
		
        $target_dir = "Movies/";
		$file = $target_dir . basename($_FILES["file1"]["name"]);
		$uploadOk = 1;
		$fileData = pathinfo(basename($_FILES["file1"]["name"]));
		$FileType=$fileData['extension'];
		
		$fileName = uniqid() . '.' . $fileData['extension'];
		$target_path = "Movies/" . $fileName;
		
		while(file_exists($target_path))
		{
			$fileName = uniqid() . '.' . $fileData['extension'];
			$target_path = "Movies/" . $fileName;
		}
		
		move_uploaded_file($_FILES["file1"]["tmp_name"], $target_path);
        $img = "Movies/".$fileName;
		
		$sql="insert into movies values(null,'$name','$genre','$lang','$cast','$length','$abt','$img')";
		$result=mysqli_query($con,$sql);
		if($result)
		{
			echo '<script> alert("Movie Added"); </script>';
            echo '<script> window.location.href="addMovie.php"; </script>';
		}
		else
		{
			echo mysqli_error($con);	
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
					name:{
						required: true
					},
					genre:{
						required: true
					},
					lang:{
						required: true
					},
					cast:{
						required: true
					},
					length:{
						required: true
					},
					abt:{
						required: true
					},
					file1:{
						required: true
					},
				},
				messages: {
					name:{
						required: "Please Enter name "
					},
					genre:{
						required: "Please select genre"
					},
					lang:{
						required: "Please select language"
					},
					cast:{
						required: "Please select cast"
					},
					length:{
						required: "Please enter length"
					},
					abt:{
						required: "Please enter about"
					},
					file1:{
						required: "Please enter file"
					},
				}
			});
			
			$("#form2").validate({
				rules: {
					name:{
						required: true,
						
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
					name:{
						required: "Please Enter name",
						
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
                <h3 align="center" class="text-white">ADD MOVIES</h3>
                <div class="container small">
                    <form name="form1" id="form1" method="post" enctype="multipart/form-data" action="addMovie.php">
                        <p>
                            <input type="text" name="name" id="name" class="input border light-grey" placeholder="Movie Name">
                        </p>
                        <p>
                            <select name="genre" id="genre" class="input border light-grey">
                                <option selected value="">Select Genre</option>
                                <option>Drama</option>                     
                                <option>Action</option>
                                <option>Action-Thriller</option>
                                <option>Suspense Thriller</option>
                                <option>Sci Fi</option>
                                <option>Comedy</option>
                                <option>Horror/Mystery</option>
                            </select>
                        </p>
                        <p>
                            <select name="lang" id="lang" class="input border light-grey">
                                <option selected value="">Select Language</option>
                                <option>Assamese</option>
                                <option>Hindi</option>
                                <option>English</option>
                                <option>Tamil</option>
                                <option>Telegu</option>
                                <option>Malayalam</option>
                                <option>Others</option>
                            </select>
                        </p>
                        <p>
                            <input type="text" name="cast" id="cast" class="input border light-grey" placeholder="Movie Cast">
                        </p>
                        <p>
                            <input type="text" name="length" id="length" class="input border light-grey" placeholder="Length">
                        </p>
                        <p>
                            <textarea name="abt" id="abt" class="input border light-grey" placeholder="About the Movie"></textarea>
                        </p>
                        <p>
                            <input type="file" name="file1" id="file1" class="input border light-grey">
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