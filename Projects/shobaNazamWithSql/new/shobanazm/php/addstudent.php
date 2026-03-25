<?php

    include("include.php");
 

 
    $code = $_GET["code"];
    $class = $_GET["class"];
    

    $stucode ="";
    $stuclass ="";
    $query="select * from student where code='$code'";
    $result = $conn->query($query);
    while($row = $result->fetch_assoc())
    {
        $stucode = $row["code"] ;
        echo $stucode;
        $stuclass = $row["class"] ;
        echo $stuclass;
    }
    if ( $stucode == "" || null)
    {
        $sql="insert into student values(Null,'$code','$class')";
        if($conn->query($sql))
        {
            header("Location: ../forms/benazmiform.php");
        }
    }
    else
    {
        $sql1="update student set class='$class' where code='$code'";
        if($conn->query($sql1))
        {
            header("Location: ../forms/benazmiform.php");
        }
    }


  

?>