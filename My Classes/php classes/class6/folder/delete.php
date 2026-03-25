<?php
include("auth.php");
include("../include.php");



$roll=$_GET["roll"];


$sql="delete from student where roll=$roll";
if($conn->query($sql))
{
    header("Location: ../profile.php?msg=record deleted");
}




?>