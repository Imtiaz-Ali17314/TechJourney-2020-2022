
<?php





$conn = new mysqli("localhost", "root", "", "phpcourse");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }
  
  echo "Connected successfully <br>";



  $name= $_POST["txt"];
  $pass= $_POST["pass"];
  $sql="insert into user  values(NULL,'$name','$pass')";
  $conn->query($sql);



        


        

?>



