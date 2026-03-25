<?php

include("../include.php");

$name= $_GET["name"];
$roll= $_GET["roll"];
$class= $_GET["class"];



$sql="insert into student  values(NULL,'$name','$roll','$class')";
if( $conn->query($sql))
{
header("Location: ../profile.php?msg=data inserted successfully");
}


?>