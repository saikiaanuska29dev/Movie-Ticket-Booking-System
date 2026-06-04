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
                <h3 align="center">Movie Schedule</h3>
                <table class="table-all small" id="myTable" style="width:100%;">
                    <thead>
                        <tr>
                            <td><b>Movie</b></td>
                            <td><b>Screen No</b></td>
                            <td><b>Timing</b></td>
                            <td><b>Premier Rate</b></td>
                            <td><b>Executive Rate</b></td>
                            <td><b>Club Rate</b></td>
                            <td><b>Gold Rate</b></td>
                            <td align="center">&nbsp;</td>
                        </tr>
                    </thead>
                    <?php

                        $sql="Select A.*,B.name from schedule as A,movies as B where A.mid=B.mid";
                        $result=mysqli_query($con,$sql);
                        while($row=mysqli_fetch_array($result))
                        {
                            echo '<tr>';
                            echo '<td>'.$row["name"].'</td>';
                            echo '<td>'.$row[2].'</td>';
                            echo '<td>'.$row[3].'</td>';
                            echo '<td>'.$row[4].'</td>';
                            echo '<td>'.$row[5].'</td>';
                            echo '<td>'.$row[6].'</td>';
                            echo '<td>'.$row[7].'</td>';
                            /*echo '<td align="center"><a href="viewschedule.php?id='.$row[0].'" onclick="return condel();" class="btn tiny red"><i class="fa fa-trash small"></i>Delete</a></td>';
                            echo '</tr>';	*/
                        }
                    ?>
                </table>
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