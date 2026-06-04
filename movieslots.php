<?php
    date_default_timezone_set("Asia/Kolkata");
	session_start();
	include "connect.php";
    $mid=$_GET["mid"];
    $str="Select * from movies where mid='$mid'";
    $result=mysqli_query($con,$str);
    $row=mysqli_fetch_array($result);
    $movie=$row["name"];
    $genre=$row["genre"];
    $lang=$row["language"];
?>
<html>
    <head>
        <title>Nazira Bolchobi, Sivasagar</title>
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
            .mc{
                cursor: pointer;
            }
            a:link{
                text-decoration: none;
            }
		</style>
    </head>
    <body class="grey">
    <div class="container" style="background-color:#222539;">
            <div class="left" style="width:300px;">
               <!-- <img src="images/ngll.png" style="width:60%;">-->
            </div>
           <!-- <div class="left text-white" style="padding-left:24px; padding-top:6px;">
                <strong><h3>Nazira bolchabi,sivasagar</h3></strong>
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
                <div class="container border-bottom border-pink" style="padding-bottom:16px;">
                    <form name="form1" id="form1" method="get" action="movieslots.php">
                        <div class="left text-white">
                            Choose Date: 
                        </div>
                        <div class="left small" style="width:200px; padding-left:12px;">
                            <input type="date" name="mdate" id="mdate" class="input border" style="width:200px; height:35px;">
                            <input type="hidden" name="mid" id="mid" value="<?php echo $_GET["mid"]; ?>">
                        </div>
                        <div class="left small" style="width:120px; padding-left:8px;">
                            <label>&nbsp;</label>
                            <input type="submit" name="submit" class="btn pink" value="View Slots" style="height:35px;">
                        </div>
                        
                        <div class="right text-white">
                            <span class="xlarge os"><?php echo $movie; ?></span>&nbsp;
                            <span class="small os"><?php echo $genre; ?>, <?php echo $lang; ?></span>
                        </div>
                    </form>
                </div>
                
                <div class="container padding-16 text-white">
                    <?php
                        if(isset($_GET["submit"]))
                        {
                            $cdate=$_GET["mdate"];
                            $date=strtotime($_GET["mdate"]);
                            $mdate=date("d-m-Y",$date);
                            $date2=strtotime(date("Y-m-d"));
                           /* $cdate=date("d-m-Y",$date2);*/
                        
                    ?>
                    <center><span class="large os">Choosen Date: <?php echo $mdate; ?></span></center><br><br>
                    <?php
                        //}
                        //if(isset($_GET["submit"]))
                        //{
                            $mid=$_GET["mid"];
                            //$mdate=strtotime($_GET["mdate"]);
                            $str="Select * from schedule where mid='$mid' group by screen";
                            $result=mysqli_query($con,$str);
                            while($row=mysqli_fetch_array($result))
                            {
                    ?>
                            <span class="large os"><?php echo $row["screen"]; ?></span>
                            <div class="row-padding padding-16 border-bottom">
                    <?php
                                $sno=$row["screen"];
                                $s="Select * from schedule where mid='$mid' and screen='$sno'";
                                $rs=mysqli_query($con,$s);
                                while($r=mysqli_fetch_array($rs))
                                {
                                    $time=$r["timing"];
                                    $time2=$r["timing"];
                                    $mtime=date('h:i a',strtotime($time));
                                    /*echo date('h:i a',time());*/
                    ?>
                                    <div class="col s2">
                                        <?php
                                            if($date==$date2)
                                            {
                                                if(time() >= strtotime($time2)) 
                                                {
                                        ?>
                                                <div class="border border-red center grey" style="padding:8px;">
                                                    <?php echo $mtime; ?>
                                                </div>
                                        <?php
                                                }
                                                else
                                                {
                                        ?>
                                                <div class="border center mc" style="padding:8px;">
                                                    <a href="booknow.php?mid=<?php echo $mid; ?>&sid=<?php echo $r["id"]; ?>&mdate=<?php echo $cdate; ?>">
                                                        <?php echo $mtime; ?>
                                                    </a>
                                                </div>
                                        <?php
                                                }
                                            }
                                            else
                                            {
                                        ?>
                                                <div class="border center mc" style="padding:8px;">
                                                    <a href="booknow.php?mid=<?php echo $mid; ?>&sid=<?php echo $r["id"]; ?>&mdate=<?php echo $cdate; ?>">
                                                        <?php echo $mtime; ?>
                                                    </a>
                                                </div>
                                        <?php
                                            }
                                        ?>
                                    </div>
                    <?php
                                }
                    ?>
                            </div>
                    <?php
                            }
                        }
                    ?>
                </div>
            </div>
        </div>
    </body>
</html>
<script type="text/javascript">
    $(function(){
        var dtToday = new Date();
        var month = dtToday.getMonth()+1;
        var day1 = dtToday.getDate();
        var day = dtToday.getDate()+1;
        var year = dtToday.getFullYear();
        if(month < 10)
            month = '0' + month.toString();
        if(day < 10)
         day = '0' + day.toString();
        if(day1 < 10)
         day1 = '0' + day1.toString();
        var minDate = year + '-' + month + '-' + day;
        var maxDate= year + '-' + month + '-' + day1;
        
        $('#mdate').attr('max', minDate);
        $('#mdate').attr('min', maxDate);
    });
</script>