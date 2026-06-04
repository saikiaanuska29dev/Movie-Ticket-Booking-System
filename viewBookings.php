<?php
	session_start();
	include "connect.php";
?>
<html>
    <head>
        <title>Nazira Bolchabi, Sivasagar</title>
        <link href="css/style.css" type="text/css" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Abel&family=Barlow:wght@700&display=swap" rel="stylesheet">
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
            .abel{
                font-family: 'Abel', sans-serif;
            }
            .bar{
                font-family: 'Barlow', sans-serif;
            }
		</style>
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
            <div class="content container white card padding-16" style="max-width:98%; margin-top:16px;">
                <h3 align="center">BOOKING RECORDS</h3>
                <div class="container small">
                    <form method="post" action="viewBookings.php">
                        <div class="left">
                            <p>
                                <label>Select Movie</label>
                                <select name="mid" class="select border">
                                    <option selected value="">Select Movie</option>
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
                        </div>
                        <div class="left" style="margin-left:8px;">
                            <p>
                                <label>Select Date</label>
                                <input type="date" name="mdate" class="input border">
                            </p>
                        </div>
                        <div class="left" style="margin-left:8px;">
                            <p>
                                <label class="text-white">Submit</label><br>
                                <input type="submit" name="submit" class="btn pink" value="Search">
                            </p>
                        </div>
                    </form>
                </div>
                <div class="container">
                    <table class="table-all small" id="myTable" style="width:100%;">
                        <thead>
                            <tr>
                                <td><b>Movie</b></td>
                                <td><b>Screen No</b></td>
                                <td><b>Date</b></td>
                                <td><b>Timing</b></td>
                                <td><b>Category</b></td>
                                <td><b>No of Tickets</b></td>
                                <td><b>Seat Nos</b></td>
                                <td><b>Phone</b></td>
                                <!--<td align="center">&nbsp;</td>-->
                            </tr>
                        </thead>
                        <?php
                            if(isset($_POST["submit"]))
                            {
                                $mid=$_POST["mid"];
                                $mdate=$_POST["mdate"];
                                $sql="Select A.*,B.*,C.name from booking as A,schedule as B,movies as C where B.mid='$mid' and A.date='$mdate' and A.sid=B.id and B.mid=C.mid";
                            }
                            else
                            {
                                $sql="Select A.*,B.*,C.name from booking as A,schedule as B,movies as C where A.sid=B.id and B.mid=C.mid";
                            }
                            $result=mysqli_query($con,$sql);
                            while($row=mysqli_fetch_array($result))
                            {
                                echo '<tr>';
                                echo '<td>'.$row["name"].'</td>';
                                echo '<td>'.$row["screen"].'</td>';
                                echo '<td>'.$row["date"].'</td>';
                                echo '<td>'.$row["timing"].'</td>';
                                echo '<td>'.$row["cat"].'</td>';
                                echo '<td>'.$row["nop"].'</td>';
                                echo '<td>'.$row["seats"].'</td>';
                                echo '<td>'.$row["phone"].'</td>';
                                /*echo '<td align="center"><a href="viewschedule.php?id='.$row[0].'" onclick="return condel();" class="btn tiny red"><i class="fa fa-trash small"></i> Delete</a></td>';*/
                                echo '</tr>';	
                            }
                        ?>
                    </table>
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