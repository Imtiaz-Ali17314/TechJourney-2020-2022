<?php

    $arr= array();
    $obj= new \stdClass();
    $obj->name="ali";

    print_r($_GET["arr"]);
    $studentArr = json_decode($_GET["arr"]);
    echo "<pre>";

    print_r($studentArr);

    foreach($studentArr as $student)
    {
        $sql = "insert into student values(NULL,'$student->name','$student->roll','$student->class')";
        echo $sql."<br>";
    }


    




?>