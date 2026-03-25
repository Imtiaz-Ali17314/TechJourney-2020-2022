<?php

$servername ="localhost";
$username ="root";
$password ="";
$database ="shobanazam";

$conn = mysqli_connect($servername ,$username ,$password,$database);

mysqli_set_charset ($conn, 'utf8');

if ($conn->connect_error)
{
    die ("connection faild :".$conn->connect_arror);
}



?>