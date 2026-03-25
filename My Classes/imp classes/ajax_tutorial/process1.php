


<?php


$dbserver="localhost";
	$dbuser="root";
$dbpass="";
$dbname="fanbookdb";

$con=new mysqli($dbserver,$dbuser,$dbpass,$dbname);

if($con->connect_error)
{
	echo"connection error";
}



$email=$_GET["nameString"];


		$sql="select uName,uPassword from user where uEmail='".$email."'";
	
		$result=$con->query($sql);
		
		if($result->num_rows!=0)
		{
			$row=$result->fetch_assoc();	
			
			
			echo $row["uName"];
			//echo $row["uPassword"];
			echo "#".$row["uPassword"];
			
		}
		
		





?>