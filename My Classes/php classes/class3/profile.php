<?php 
 session_start();

if(!isset($_SESSION["user"]) )
{
    header("Location: login.php?msg=Login first");
}


?>

<html>
    <head>
        <title> <?php  echo $_SESSION["user"] ; ?> </title>
    </head>
    <body>
     <H1><?php  echo "welcome  ".$_SESSION["user"] ; ?> </H1>

        <form id="form1" action="web2.php" >

            <input   type="text" id="name" placeholder="Name" ><br><br>
            <input type="number" id="roll" placeholder="RollNo"><br><br>
            <input type="class" id="class" placeholder="Class"> <br><br>
            <input type="button" name="sub" value="add" id="sub">
        </form>
        <p id="error" style="display:none;color:red" >Please Enter Name</p>
        <p id="error2" style="display:none;color:red" >wrong input in name field</p>
        <p id="error3" style="display:none;color:red" >Please Ente Roll No</p>
       
       
        <table border="1" cellspacing="0">
            <thead>
                <td>Name</td>
                <td>Roll</td>
                <td>class</td>

            </thead>
           
            <tbody id="addData">
           
                
            </tbody>
        </table>
       
        <table border="1" cellspacing="0" style="margin-top :50px">
            <thead>
                <td>Name</td>
                <td>Roll</td>
                <td>class</td>

                <td><input type="text" id="search"></td>
            </thead>

            <tbody id="searchData">
           
                
          
            </tbody>
        </table><br><br>
  
        <input type="text" id="updateName" >
        <input type="button"  id="updateBtn" value="update" >
  
        <input type="hidden" id="hiddenRollNo"> 
   
    </body>
   
   <script src="Array2.js"></script>

</html>
