
<?php

session_start();
if(!isset($_SESSION["username"]))
{
    header("Location: loginform.php?msg= Please Login first");
}

?>