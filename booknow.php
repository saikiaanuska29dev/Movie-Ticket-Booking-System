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

    $schid=$_GET["sid"];
    $str="Select * from schedule where id='$schid'";
    $result=mysqli_query($con,$str);
    $row=mysqli_fetch_array($result);
    $screen=$row["screen"];
    $time=$row["timing"];
    $rate1=$row["rate1"];
    $rate2=$row["rate2"];
    $rate3=$row["rate3"];
    $rate4=$row["rate4"];
    $mtime=date('h:i a',strtotime($time));
    $mdate=$_GET["mdate"];

    $str="Select * from screens where sno='$screen'";
    $result=mysqli_query($con,$str);
    $row=mysqli_fetch_array($result);
    $seat1=$row["seat1"];
    $seat2=$row["seat2"];
    $seat3=$row["seat3"];
    $seat4=$row["seat4"];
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
            .seat{
                cursor: grab;
            }
		</style>
    </head>
    <body class="grey">
        <div class="container" style="background-color:#222539;">
            <div class="left" style="width:80px;">
                <!--<img src="images/nz1.jpg" style="width:100%;">-->
            </div>
            <div class="left text-white" style="padding-left:24px; padding-top:6px;">
                <strong><h3>Nazira Bolchobi, Sivasagar</h3></strong>
            </div>
            <div class="left" style="width:500px; padding-left:64px; padding-top:16px;">
                <form name="form1" method="get" action="">
                    <table cellspacing="0">
                       <!-- <tr>
                            <td><input type="text" name="search" class="input border small" placeholder="Search Movies" style="width:350px; height:33px;"></td>
                            <td><input type="submit" name="go" value="Go" class="btn pink small" style="height:33px;"></td>
                        </tr>-->
                    </table>
                </form>
            </div>
            <div class="right text-white" style="padding-top:16px;">
                <?php
					if(isset($_SESSION["mobile"]))
					{
					 $mobile=$_SESSION["mobile"];
					 $result=mysqli_query($con,"Select name from registration where mobile='$mobile'");
					 $r=mysqli_fetch_array($result);
					 $name=$r[0];
					 echo 'Welcome '.$name;	
					 echo '&nbsp;&nbsp;<a href="logout.php" class="btn pink small"><i class="fa fa-sign-out"></i> 										Logout</a>';
					}
					else
					{
				?>
				 <!--   <a href="#" class="btn pink small" onclick="document.getElementById('id01').style.display='block'"><i class="fa fa-sign-in"></i> Log In</a>
                    <a href="#" class="btn pink small" onclick="document.getElementById('id02').style.display='block'"><i class="fa fa-user-circle-o"></i> Register</a>-->
                <?php
					}
				?>
            </div>
        </div>
        <div class="pink" style="height:2px;">&nbsp;</div>
        <img src="images/nz%20logo.png" style="width:100%">
        
        <div class="container padding-16" style="background-color:#222539;">
            <div class="content" style="max-width:90%;">
                <div class="container border-bottom border-pink" style="padding-bottom:16px;">
                    <div class="left text-white">
                        <span class="xlarge os">SELECT SEATS</span>
                    </div>
                    <div class="left small" style="width:200px; padding-left:12px;">
                        
                    </div>
                    

                    <div class="right text-white">
                        <span class="xlarge os"><?php echo $movie; ?></span>&nbsp;
                        <span class="small os"><?php echo $genre; ?>, <?php echo $lang; ?>,</span>&nbsp;
                        <span class="small os"><?php echo $mtime; ?>, <?php echo $screen; ?></span>
                    </div>
                </div>
                
                <div class="row-padding">
                    <div class="threequarter">
                        <div class="container padding-16 text-white">
                            <div class="content" style="max-width:100%;">
                                <div class="row-padding">
                                    <center><span class="medium sb">Gold Class (Rs. <?php echo $rate4; ?>)</span></center>
                                    <?php
                                        $seats=array();
                                        $str2="Select * from booking where sid='$schid' and date='$mdate' and cat='Gold'";
                                        $rec2=mysqli_query($con,$str2);
                                        $n2=mysqli_num_rows($rec2);
                                        if($n2>0)
                                        {
                                            $row2=mysqli_fetch_array($rec2);
                                            $seats=explode(',',$row2["seats"]);
                                        }
                                        $c=count($seats);
                                        $i=$seat4;
                                        $n=1;
                                        //$x=$nos-2;
                                        while($i>=1)
                                        {
                                            $match=0;
                                            for($j=0;$j<$c;$j++)
                                            {
                                                if($i==$seats[$j])
                                                {
                                                    $match=1;
                                                }
                                            }
                                            if($match==0)
                                            {
                                    ?>
                                        <div class="col tiny" style="width:5%; margin-top:8px;">
                                            <div class="white center border seat" id="snog<?php echo $i; ?>" onclick="selseatg(<?php echo $i; ?>);" style="padding:4px;">
                                                    <?php echo $i; ?>
                                            </div>
                                        </div>
                                    <?php
                                            }
                                            else
                                            {
                                    ?>
                                        <div class="col tiny" style="width:5%; margin-top:8px;">
                                            <div class="red center border seat" id="snog<?php echo $i; ?>" style="padding:4px;">
                                                    <?php echo $i; ?>
                                            </div>
                                        </div>
                                    <?php
                                            }
                                            $i--;
                                        }
                                    ?>
                                </div>
                                <div class="container">
                                    
                                </div>
                                <div class="row-padding" style="margin-top:16px;">
                                    <center><span class="medium sb">Club Class (Rs. <?php echo $rate3; ?>)</span></center>
                                    <?php
                                        $seats=array();
                                        $str2="Select * from booking where sid='$schid' and date='$mdate' and cat='Club'";
                                        $rec2=mysqli_query($con,$str2);
                                        $n2=mysqli_num_rows($rec2);
                                        if($n2>0)
                                        {
                                            $row2=mysqli_fetch_array($rec2);
                                            $seats=explode(',',$row2["seats"]);
                                        }
                                        $c=count($seats);
                                        $i=$seat3;
                                        $n=1;
                                        //$x=$nos-2;
                                        while($i>=1)
                                        {
                                            $match=0;
                                            for($j=0;$j<$c;$j++)
                                            {
                                                if($i==$seats[$j])
                                                {
                                                    $match=1;
                                                }
                                            }
                                            if($match==0)
                                            {
                                    ?>
                                        <div class="col tiny" style="width:5%; margin-top:8px;">
                                            <div class="white center border seat" id="snoc<?php echo $i; ?>" onclick="selseatc(<?php echo $i; ?>);" style="padding:4px;">
                                                    <?php echo $i; ?>
                                            </div>
                                        </div>
                                    <?php
                                            }
                                            else
                                            {
                                    ?>
                                        <div class="col tiny" style="width:5%; margin-top:8px;">
                                            <div class="red center border seat" id="snoc<?php echo $i; ?>" style="padding:4px;">
                                                    <?php echo $i; ?>
                                            </div>
                                        </div>
                                    <?php
                                            }
                                            $i--;
                                        }
                                    ?>
                                </div>

                                <div class="row-padding" style="margin-top:16px;">
                                    <center><span class="medium sb">Executive Class (Rs. <?php echo $rate2; ?>)</span></center>
                                    <?php
                                        $seats=array();
                                        $str2="Select * from booking where sid='$schid' and date='$mdate' and cat='Executive'";
                                        $rec2=mysqli_query($con,$str2);
                                        $n2=mysqli_num_rows($rec2);
                                        if($n2>0)
                                        {
                                            $row2=mysqli_fetch_array($rec2);
                                            $seats=explode(',',$row2["seats"]);
                                        }
                                        $c=count($seats);
                                        $i=$seat2;
                                        $n=1;
                                        //$x=$nos-2;
                                        while($i>=1)
                                        {
                                            $match=0;
                                            for($j=0;$j<$c;$j++)
                                            {
                                                if($i==$seats[$j])
                                                {
                                                    $match=1;
                                                }
                                            }
                                            if($match==0)
                                            {
                                    ?>
                                        <div class="col tiny" style="width:5%; margin-top:8px;">
                                            <div class="white center border seat" id="snoe<?php echo $i; ?>" onclick="selseate(<?php echo $i; ?>);" style="padding:4px;">
                                                    <?php echo $i; ?>
                                            </div>
                                        </div>
                                    <?php
                                            }
                                            else
                                            {
                                    ?>
                                        <div class="col tiny" style="width:5%; margin-top:8px;">
                                            <div class="red center border seat" id="snoe<?php echo $i; ?>" style="padding:4px;">
                                                    <?php echo $i; ?>
                                            </div>
                                        </div>
                                    <?php
                                            }
                                            $i--;
                                        }
                                    ?>
                                </div>


                                <div class="row-padding" style="margin-top:16px;">
                                    <center><span class="medium sb">Premier Class (Rs. <?php echo $rate1; ?>)</span></center>
                                    <?php
                                        $seats=array();
                                        $str2="Select * from booking where sid='$schid' and date='$mdate' and cat='Premier'";
                                        $rec2=mysqli_query($con,$str2);
                                        $n2=mysqli_num_rows($rec2);
                                        if($n2>0)
                                        {
                                            $row2=mysqli_fetch_array($rec2);
                                            $seats=explode(',',$row2["seats"]);
                                        }
                                        $c=count($seats);
                                        $i=$seat1;
                                        $n=1;
                                        //$x=$nos-2;
                                        while($i>=1)
                                        {
                                            $match=0;
                                            for($j=0;$j<$c;$j++)
                                            {
                                                if($i==$seats[$j])
                                                {
                                                    $match=1;
                                                }
                                            }
                                            if($match==0)
                                            {
                                    ?>
                                        <div class="col tiny" style="width:5%; margin-top:8px;">
                                            <div class="white center border seat" id="snop<?php echo $i; ?>" onclick="selseatp(<?php echo $i; ?>);" style="padding:4px;">
                                                    <?php echo $i; ?>
                                            </div>
                                        </div>
                                    <?php
                                            }
                                            else
                                            {
                                    ?>
                                        <div class="col tiny" style="width:5%; margin-top:8px;">
                                            <div class="red center border seat" id="snop<?php echo $i; ?>" style="padding:4px;">
                                                    <?php echo $i; ?>
                                            </div>
                                        </div>
                                    <?php
                                            }
                                            $i--;
                                        }
                                    ?>
                                </div>
                                <div class="container padding-16 center">
                                    -----Display Screen This Way------
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <div class="quarter">
                        <div class="container center" id="confirm" style="margin-top:48px; display:none;">
                            <span class="sb medium pink padding round-medium" id="amount"></span>
                            <form name="form2" id="form2" method="post" action="confirm.php">
                                <input type="hidden" name="seats1" id="seats1" required readonly>
                                <input type="hidden" name="nop1" id="nop1">
                                <input type="hidden" name="tot1" id="tot1">
                                <input type="hidden" name="rate1" id="rate1" value="<?php echo $rate4; ?>">
                                <input type="hidden" name="rate2" id="rate2" value="<?php echo $rate3; ?>">
                                <input type="hidden" name="rate3" id="rate3" value="<?php echo $rate2; ?>">
                                <input type="hidden" name="rate4" id="rate4" value="<?php echo $rate1; ?>">
                                <input type="hidden" name="cat" id="cat">
                                <input type="hidden" name="md" id="md" value="<?php echo $_GET["mdate"]; ?>">
                                <input type="hidden" name="sid" id="sid" value="<?php echo $_GET["sid"]; ?>">
                                <div class="container border padding-16">
                                    <p>
                                        <input type="text" name="phone" id="phone" class="input border round-medium" placeholder="Enter Your Whatsapp No." required>
                                    </p>
                                    <p>
                                        <input type="submit" name="submit" class="btn block deep-orange round-medium" value="Confirm Booking">
                                    </p>
                                </div>
                            </form>
                        </div>
                        <div class="container left-align" style="margin-top:24px;">
                            <img src="images/seatcolor.png" style="width:130px;">
                        </div>
                    </div>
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
<script>
    const seatsg=[];
    const seatsc=[];
    const seatse=[];
    const seatsp=[];
    
    //Function for GOLD Class
    function selseatg(x)
    {
        var csize=seatsc.length;
        if(csize>0)
        {
            var j=0;
            for(j=0;j<csize;j++)
            {
                var m=seatsc[j];
                document.getElementById("snoc"+m).classList.replace('indigo','white');
            }
            seatsc.length=0;
        }
        
        var esize=seatse.length;
        if(esize>0)
        {
            var j=0;
            for(j=0;j<esize;j++)
            {
                var m=seatse[j];
                document.getElementById("snoe"+m).classList.replace('indigo','white');
            }
            seatse.length=0;
        }
        
        var psize=seatsp.length;
        if(psize>0)
        {
            var j=0;
            for(j=0;j<psize;j++)
            {
                var m=seatsp[j];
                document.getElementById("snop"+m).classList.replace('indigo','white');
            }
            seatsp.length=0;
        }
        
        var flag=0;
        var sn=x;
        var size=seatsg.length;
        var i=0;
        for(i=0;i<size;i++){
            if(seatsg[i]==x)
                {
                    seatsg.splice(i,1);
                    document.getElementById("snog"+x).classList.replace('indigo','white');
                    flag=1;
                }
        }
        
        if(flag==0){
            seatsg.push(x);
            var tbv=document.getElementById("seats1").value;
            
            document.getElementById("snog"+x).classList.replace('white','indigo');
        }
        var size=seatsg.length;
        document.getElementById("seats1").value=seatsg;
        document.getElementById("nop1").value=size;
        var rate=document.getElementById("rate1").value;
        var amount=size*rate;
        document.getElementById("amount").innerHTML = "Total amount: Rs. "+amount+".00";
        document.getElementById("tot1").value=amount;
        document.getElementById("confirm").style.display='block';
        document.getElementById("cat").value="Gold";
    }
    
    
    //Function for CLUB Class
    function selseatc(x)
    {
        var gsize=seatsg.length;
        if(gsize>0)
        {
            var j=0;
            for(j=0;j<gsize;j++)
            {
                var m=seatsg[j];
                document.getElementById("snog"+m).classList.replace('indigo','white');
            }
            seatsg.length=0;
        }
        
        var esize=seatse.length;
        if(esize>0)
        {
            var j=0;
            for(j=0;j<esize;j++)
            {
                var m=seatse[j];
                document.getElementById("snoe"+m).classList.replace('indigo','white');
            }
            seatse.length=0;
        }
        
        var psize=seatsp.length;
        if(psize>0)
        {
            var j=0;
            for(j=0;j<psize;j++)
            {
                var m=seatsp[j];
                document.getElementById("snop"+m).classList.replace('indigo','white');
            }
            seatsp.length=0;
        }
        
        var flag=0;
        var sn=x;
        var size=seatsc.length;
        var i=0;
        for(i=0;i<size;i++){
            if(seatsc[i]==x)
                {
                    seatsc.splice(i,1);
                    document.getElementById("snoc"+x).classList.replace('indigo','white');
                    flag=1;
                }
        }
        
        if(flag==0){
            seatsc.push(x);
            var tbv=document.getElementById("seats1").value;
            
            document.getElementById("snoc"+x).classList.replace('white','indigo');
        }
        var size=seatsc.length;
        document.getElementById("seats1").value=seatsc;
        document.getElementById("nop1").value=size;
        var rate=document.getElementById("rate2").value;
        var amount=size*rate;
        document.getElementById("amount").innerHTML = "Total amount: Rs. "+amount+".00";
        document.getElementById("tot1").value=amount;
        document.getElementById("confirm").style.display='block';
        document.getElementById("cat").value="Club";
    }
    
    //Function for EXECUTIVE Class
    function selseate(x)
    {
        var gsize=seatsg.length;
        if(gsize>0)
        {
            var j=0;
            for(j=0;j<gsize;j++)
            {
                var m=seatsg[j];
                document.getElementById("snog"+m).classList.replace('indigo','white');
            }
            seatsg.length=0;
        }
        
        var csize=seatsc.length;
        if(csize>0)
        {
            var j=0;
            for(j=0;j<csize;j++)
            {
                var m=seatsc[j];
                document.getElementById("snoc"+m).classList.replace('indigo','white');
            }
            seatsc.length=0;
        }
        
        var psize=seatsp.length;
        if(psize>0)
        {
            var j=0;
            for(j=0;j<psize;j++)
            {
                var m=seatsp[j];
                document.getElementById("snop"+m).classList.replace('indigo','white');
            }
            seatsp.length=0;
        }
        
        var flag=0;
        var sn=x;
        var size=seatse.length;
        var i=0;
        for(i=0;i<size;i++){
            if(seatse[i]==x)
                {
                    seatse.splice(i,1);
                    document.getElementById("snoe"+x).classList.replace('indigo','white');
                    flag=1;
                }
        }
        
        if(flag==0){
            seatse.push(x);
            var tbv=document.getElementById("seats1").value;
            
            document.getElementById("snoe"+x).classList.replace('white','indigo');
        }
        var size=seatse.length;
        document.getElementById("seats1").value=seatse;
        document.getElementById("nop1").value=size;
        var rate=document.getElementById("rate3").value;
        var amount=size*rate;
        document.getElementById("amount").innerHTML = "Total amount: Rs. "+amount+".00";
        document.getElementById("tot1").value=amount;
        document.getElementById("confirm").style.display='block';
        document.getElementById("cat").value="Executive";
    }
    
    
    //Function for Premier Class
    function selseatp(x)
    {
        var gsize=seatsg.length;
        if(gsize>0)
        {
            var j=0;
            for(j=0;j<gsize;j++)
            {
                var m=seatsg[j];
                document.getElementById("snog"+m).classList.replace('indigo','white');
            }
            seatsg.length=0;
        }
        
        var csize=seatsc.length;
        if(csize>0)
        {
            var j=0;
            for(j=0;j<csize;j++)
            {
                var m=seatsc[j];
                document.getElementById("snoc"+m).classList.replace('indigo','white');
            }
            seatsc.length=0;
        }
        
        var esize=seatse.length;
        if(esize>0)
        {
            var j=0;
            for(j=0;j<esize;j++)
            {
                var m=seatse[j];
                document.getElementById("snoe"+m).classList.replace('indigo','white');
            }
            seatse.length=0;
        }
        
        var flag=0;
        var sn=x;
        var size=seatsp.length;
        var i=0;
        for(i=0;i<size;i++){
            if(seatsp[i]==x)
                {
                    seatsp.splice(i,1);
                    document.getElementById("snop"+x).classList.replace('indigo','white');
                    flag=1;
                }
        }
        
        if(flag==0){
            seatsp.push(x);
            var tbv=document.getElementById("seats1").value;
            
            document.getElementById("snop"+x).classList.replace('white','indigo');
        }
        var size=seatsp.length;
        document.getElementById("seats1").value=seatsp;
        document.getElementById("nop1").value=size;
        var rate=document.getElementById("rate3").value;
        var amount=size*rate;
        document.getElementById("amount").innerHTML = "Total amount: Rs. "+amount+".00";
        document.getElementById("tot1").value=amount;
        document.getElementById("confirm").style.display='block';
        document.getElementById("cat").value="Premier";
    }
    
</script>