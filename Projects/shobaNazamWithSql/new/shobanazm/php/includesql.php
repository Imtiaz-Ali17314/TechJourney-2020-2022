<?php

$serverName = "192.168.14.8\SQLEXPRESS,1433"; 
$uid = "itread";   
$pwd = "@dmin123";  
$databaseName = "Jamia_SMS"; 



$connectionInfo = array( "UID"=>$uid,                            
                         "PWD"=>$pwd,                            
                         "Database"=>$databaseName,"CharacterSet" => "UTF-8"); 

/* Connect using SQL Server Authentication. */  
$connsql = sqlsrv_connect($serverName, $connectionInfo);  

?>