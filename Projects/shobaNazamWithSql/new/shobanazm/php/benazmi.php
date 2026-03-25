<?php

include("include.php");
include("includesql.php");

$code= $_GET["code"];
$benazmi= $_GET["benazmi"];
$detail= $_GET["detail"];
$date= $_GET["date"];

// Sql queries
$tsql = "select * from VStudentInfo  where StdCode='$code'";  
$result = sqlsrv_query($connsql, $tsql);

if( $row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC))  
{
    $sid = $row[0];
  
    $sql2 = "insert into btype values(Null , '$benazmi')";
   
    if(mysqli_query($conn, $sql2))
    {

        $btid = $conn->insert_id;
  
        $sql3= "insert into benazmi values(Null , '$sid' , '$btid', '$detail' , '$date')";
     
       if(mysqli_query($conn, $sql3))
       {
       
        header("Location: ../forms/benazmiform.php?msg= آپ کا ڈیٹا محفوظ ہو گیا ہے۔");
        
       }
        else
       {
        header("Location: ../forms/benazmiform.php?error= معذرت! ڈیٹا کے اندراج میں کوئی غلطی آرہی ہے جس کے باعث آپ کا ڈیٹا درج نہیں ہو سکتا۔");
        
       }
    }
    else
    {
        header("Location: ../forms/benazmiform.php?error= معذرت! ڈیٹا کے اندراج میں کوئی غلطی آرہی ہے ۔"); 
    }
  
}
else
{
    header("Location:../forms/benazmiform.php?error=معذرت!اس طالب علم کی معلومات پہلے درج کریں۔");
}

sqlsrv_free_stmt( $result);  
sqlsrv_close( $connsql); 
mysqli_close($conn);







?>