
<?php





$conn = new mysqli("localhost", "root", "", "phpcourse");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }
  
  echo "Connected successfully <br>";



  $name= $_POST["txt"];
  $pass= $_POST["pass"];
  $sql="insert into users  values(NULL,'$name','$pass')";
 if( $conn->query($sql))
 {
  header("Location: ../login.php?msg=User is created.Kindly login with your credentials");
 }



        


        

?>



