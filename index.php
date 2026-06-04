<?php
	session_start();
	include "connect.php";
?>
<html>
    <head>
        <title>Nazira Bolchobi,Sivasagar</title>
        <link href="css/style.css" type="text/css" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@700&display=swap" rel="stylesheet">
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
            .os{
                font-family: 'Oswald', sans-serif;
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
               <a href="admin.php"> <img src="images/Ticket%20nazra.png" style="width:65%;"></a>
            </div>
            <div class="left text-white" style="padding-left:24px; padding-top:6px;">
                <!--<strong><h3>Nazira Bolchabi, Sivsagar</h3></strong>-->
            </div>
            <div class="left" style="width:500px; padding-left:64px; padding-top:16px;">
                
            </div>
            <div class="right text-white" style="padding-top:30px;">
               <form name="form1" method="get" action="movies.php">
                    <table cellspacing="0">
                        <tr>
                            <td><input type="text" name="search" class="input border small" placeholder="Search Movies" style="width:450px; height:53px;"></td>
                            <td><input type="submit" name="go" value="Go" class="btn pink small" style="height:53px;"></td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
        
        <div class="pink" style="height:2px;">&nbsp;</div>
        <img src="images/nz%20logo.png" style="width:100%">
        
        
        
        <div class="container content white card padding-16" style="max-width:90%; margin-top:26px; margin-bottom:26px;">
            <h3 align="center" class="os">NOW SHOWING</h3>
            <div class="row-padding">
                <?php
                    $str="Select * from movies order by mid desc";
                    $result=mysqli_query($con,$str);
                    while($row=mysqli_fetch_array($result))
                    {
                ?>
                    <div class="quarter">
                        <div class="container">
                            <a href="moviedetail.php?mid=<?php echo $row["mid"]; ?>"><img src="<?php echo $row["poster"]; ?>" class="card" style="width:100%;"></a><br>
                            <span class="xlarge"><?php echo $row["name"]; ?></span><br>
                            <span class="medium"><?php echo $row["genre"]; ?></span>
                        </div>
                    </div>
                <?php
                    }
                ?>
            </div>
        </div>
        <div class="container content white card padding-16" style="max-width:90%; margin-top:26px; margin-bottom:26px;">
            <div class="row-padding">
                <div class="half">
                    <div class="container padding-16 border" style="height:316px;">
                        <span class="large os">Steps to book tickets</span>
                        <ol>
                            <li>Log on to TicketMaster Portal</li>
                            <li>Look for the movie/theatre you intend to watch. Click on the movie/theatre.</li>
                            <li>Click on the ‘Book Tickets’ option.</li>
                            <li>Select  the date you want to book tickets for along with the movie/theatre of your choice.</li>
                            <li>Select the timing of the show and then select the number of seats you want to book.</li>
                            <li>Select the class and click on the seats you want to book.</li>
                            <li>Click Confirm Booking.</li>
                            <li>Make Payment and you are done.</li>
                            <!--<li>You are done</li>-->
                        </ol>     
                    </div>
                </div>
                <div class="half">
                    <div class="container padding-16 border" style="height:316px;">
                        <img src="images/hall.jpeg" class="card" style="width:100%; height: 290px;">
                    </div>
                </div>
            </div>
        </div>
        <!--div class="container content white card padding-16" style="max-width:90%; margin-top:26px; margin-bottom:26px;">
            <h3 align="center" class="os">NOW SHOWING</h3>
            <div class="row-padding">
                <?php
                    $str="Select * from movies order by mid desc";
                    $result=mysqli_query($con,$str);
                    while($row=mysqli_fetch_array($result))
                    {
                ?>
                    <div class="quarter">
                        <div class="container">
                            <a href="moviedetail.php?mid=<?php echo $row["mid"]; ?>"><img src="<?php echo $row["poster"]; ?>" class="card" style="width:100%;"></a><br>
                            <span class="xlarge"><?php echo $row["name"]; ?></span><br>
                            <span class="medium"><?php echo $row["genre"]; ?></span>
                        </div>
                    </div>
                <?php
                    }
                ?>
            </div>
        </div>-->
    
    
    
        <!-- Login Modal -->
        <div id="id01" class="modal animate-opacity">
          <div class="modal-content" style="width:450px;">
            <div class=" card pale-yellow">
              <span onclick="document.getElementById('id01').style.display='none'" 
              class="button display-topright">&times;</span>
              <div class="container center padding-16">
                    <img src="images/login.png" style="width:15%;"/>
                    <span class="large"><strong>Log in</strong></span>
              </div>
              <div class="container">
                  <form name="form1" id="form1" method="post" action="login.php">
                    <p>
                        <input type="text" name="email" class="input border round-medium" placeholder="Enter Email ID">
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
        </div>   
    
        <!-- Sign up Modal -->
        <div id="id02" class="modal animate-opacity">
          <div class="modal-content" style="width:450px;">
            <div class="card">
              <span onclick="document.getElementById('id02').style.display='none'" 
              class="button display-topright">&times;</span>
              <div class="container center padding-16">
                  <span class="large"><strong>Register Your Account</strong></span><br><br>
                  <img src="images/WhatsApp.png" style="width:30%;"><br>
                  Enter Your Whatsapp No.
              </div>
              <div class="container">
                  <form name="form2" id="form2" method="post" action="signup.php">
                    <p>
                        <input type="text" name="mobile" class="input border-bottom" placeholder="Your Whatsapp Number">
                    </p>
                    <p>
                        <input type="text" name="name" class="input border-bottom" placeholder="Your Name">
                    </p>

                    <p>
                        <input type="submit" name="register" class="btn block green round" value="Register">
                    </p>
                  </form>
              </div>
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