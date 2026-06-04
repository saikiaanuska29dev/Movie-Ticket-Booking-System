<?php
	session_start();
	include "connect.php";
    if(isset($_GET["mid"]))
    {
        $mid=$_GET["mid"];
        mysqli_query($con,"delete from movies where mid='$mid'");
        mysqli_query($con,"delete from schedule where mid='$mid'");
        echo '<script> alert("Movie Deleted"); </script>';
        echo '<script> window.location.href="viewMovies.php"; </script>';
    }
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
        <script>
            function condel()
            {
                return confirm("Are You Sure?");
            }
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
            <div class="content card" style="max-width:98%; background-color:#222539; margin-top:16px;">
                <div class="row text-white">
                    <?php
                        $str="select * from movies order by mid desc";
                        $result=mysqli_query($con,$str);
                        while($row=mysqli_fetch_array($result))
                        {
                    ?>
                        
                            <div class="half">
                                <div class="container padding-16">
                                    <div class="left" style="width:40%;">
                                        <img src="<?php echo $row["poster"]; ?>" style="width:100%;">
                                    </div>
                                    <div class="left" style="padding-left:16px; width:55%;">
                                        <span class="xlarge bar"><strong><?php echo $row["name"]; ?></strong></span>
                                        <span class="medium abel"><?php echo $row["genre"]; ?>, <?php echo $row["language"]; ?> [<?php echo $row["length"]; ?>]</span>
                                        <div style="padding-top:8px;">
                                            <span class="medium bar">Cast</span>
                                            <span class="small abel"><?php echo $row["cast"]; ?></span>
                                        </div>
                                        <div style="padding-top:8px;">
                                            <span class="medium bar">About Movie</span>
                                            <span class="small abel"><?php echo $row["about"]; ?></span>
                                        </div><br>
                                        <a href="viewMovies.php?mid=<?php echo $row["mid"]; ?>" onclick="return condel();" class="btn small abel red">Delete Movie</a>
                                    </div>
                                </div>
                            </div>
                        
                    <?php
                        }
                    ?>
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