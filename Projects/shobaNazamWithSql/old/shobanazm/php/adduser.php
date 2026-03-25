<?php

include("include.php");

$name= $_GET["name"];
$code= $_GET["code"];
$class= $_GET["class"];
$username= $_GET["email"];
$password= $_GET["password"];

$sql="insert into user values(Null , '$name' , '$password' , '$code' , '$class' , '$username')";

if($conn->query($sql))
{
    header("Location: ../forms/loginform.php?msg=Account is created successfully");
}
else
(
    header("Location: ../forms/adduserform.php?msg=Your account is not created")
)

?>