<?php 
 session_start();


if(!isset($_SESSION["user"]) )
{
    header("Location: login.php?msg=Login first");
}



include("include.php");




$sql ="select * from student ";
$result = $conn->query($sql);


if(isset($_GET["q"]))
{
$query= $_GET["q"];


$sql="select * from student where name like '%".$query."%' or roll='".$query."'
 or class ='".$query."'";

 $result2 = $conn->query($sql);

}
?>

<html>
    <head>
        <title> <?php  echo $_SESSION["user"] ; ?> </title>
    </head>
    <body>
     <H1><?php  echo "welcome  ".$_SESSION["user"] ; ?> </H1>

        <form id="form1" method="get"  action="folder/insertStudent.php" >

            <input   type="text" id="name" name="name" placeholder="Name" ><br><br>
            <input type="number" id="roll" name="roll" placeholder="RollNo"><br><br>
            <input type="class" id="class"  name="class" placeholder="Class"> <br><br>
            <input type="submit"  name="sub" value="add" id="sub">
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
        
        
        <?php 

           while($row = $result->fetch_assoc() )
           {
            ?>
            <tr>
                <td><?php echo $row["name"]; ?></td>
                <td><?php echo $row["roll"]; ?></td>
                <td><?php echo $row["class"]; ?></td>
           </tr>

        <?php
           }
           ?>


                
            </tbody>
        </table>
       
        <table border="1" cellspacing="0" style="margin-top :50px">
            <thead>
                <td>Name</td>
                <td>Roll</td>
                <td>class</td>

                <td>
                    <input type="text" name="search" id="search">
                    <input type="button" id="searchBtn" value="search" style="margin-top: 10px;" >
                </td>
            </thead>

            <tbody id="searchData">
            <?php
            if(isset($result2))
            {

                while($row = $result2->fetch_assoc())
                {
            ?>
                    <tr>
                        <td><?php echo $row["name"]; ?></td>
                        <td><?php echo $row["roll"]; ?></td>
                        <td><?php echo $row["class"]; ?></td>
                        <td>
                            <a href="<?php echo 'edit.php?roll='.$row['roll'] ?>">
                            <input type="button" id="edit" value="edit"    />
                            </a>
                            <a href="<?php echo 'folder/delete.php?roll='.$row['roll'] ?>">
                            <input type="button" id="del" value="Delete"  />
                            </a>
                        </td>
   
                    </tr>
         
            <?php
                }
            }
            ?>
            </tbody>
        </table><br><br>

        <form action="updatestudent.php" method="get">

            <input type="text" value="<?php echo $_GET["name"] ?>" name="name"  >
            <input type="hidden" value="<?php echo $_GET["roll"] ?>" name="roll" />
            <input type="Submit"  id="updateBtn" value="update" >
            <input type="hidden" id="hiddenRollNo">

        </form>

    </body>
   
   <script src="Array2.js"></script>

</html>
