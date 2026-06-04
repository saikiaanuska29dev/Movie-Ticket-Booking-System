<?php
	session_start();
	include "connect.php";
    if(isset($_POST["submit"]))
	{
		$seats=$_POST["seats1"];
		$nop=$_POST["nop1"];
		$tot=$_POST["tot1"];
		$cat=$_POST["cat"];
		$mdate=$_POST["md"];
		$sid=$_POST["sid"];
        $phone=$_POST["phone"];
		
		$sql="insert into booking values(null,'$sid','$mdate','$cat','$nop','$seats','$phone','No')";
		$result=mysqli_query($con,$sql);
		if($result)
		{
            $bid=$con->insert_id;
            header("location:payment.php?bid=".$bid);
		}
		else
		{
			echo mysqli_error($con);	
		}
	}
?>