<?php  
$serverName = "192.168.14.8\SQLEXPRESS,1433"; 
$uid = "itread";   
$pwd = "@dmin123";  
$databaseName = "Jamia_SMS"; 

echo "<pre>";

$connectionInfo = array( "UID"=>$uid,                            
                         "PWD"=>$pwd,                            
                         "Database"=>$databaseName,"CharacterSet" => "UTF-8"); 

/* Connect using SQL Server Authentication. */  
$conn = sqlsrv_connect($serverName, $connectionInfo);  



$tsql = "select * from VStudentInfo where StdCode='16-435' ";  

/* Execute the query. */  

$Sresult = sqlsrv_query($conn, $tsql);  

if ( $Sresult )  
{  
     echo "Statement executed.<br>\n";  
}   
else   
{  
     echo "Error in statement execution.\n";  
     die( print_r( sqlsrv_errors(), true));  
}  

/* Iterate through the result set printing a row of data upon each iteration.*/  

while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_NUMERIC))  
{  
     
    print_r( $row);
}  

/* Free statement and connection resources. */  
sqlsrv_free_stmt( $stmt);  
sqlsrv_close( $conn);  
?>  