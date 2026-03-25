
<?php
$conn = new mysqli("localhost", "root", "", "phpcourse");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }
  
  echo "Connected successfully <br>";

  $name= $_POST["txt"];
  $pass= $_POST["pass"];

$sql ="select * from user where name='$name' and pass='$pass'  ";


$result = $conn->query($sql);

if($row = $result->fetch_assoc() )
{

  session_start();
    $_SESSION["user"] = $row["name"];
    header("Location: ../profile.php");
}
else{
   header("Location: ../login.php?msg=wrong user name or password");
}



?>
