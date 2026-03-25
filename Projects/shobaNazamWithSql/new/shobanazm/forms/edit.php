<?php

session_start();
if(!isset($_SESSION["user"]) )
{
    header("Location: loginform.php?error=Please sign in yor account first");
}


include("../php/includesql.php");
include("../php/include.php");

$btid = $_GET["btid"];
$sid = $_GET["sid"];

// Sql queries
$tsql = "select * from VStudentInfo where StdCode='$sid'";
$Sresult = sqlsrv_query($connsql, $tsql);

$students=array();
while( $row = sqlsrv_fetch_array( $Sresult, SQLSRV_FETCH_NUMERIC))  
{  
    $student =new stdClass();
    $student->code=$row[0];
    $student->name=$row[1];
  
    array_push($students,$student);   
} 
$jsonstudent = json_encode($students);  

// Mysql queries

$sql= "SELECT b.date,bt.name,b.detail from benazmi b
      inner join btype bt on b.btid=bt.id where b.btid='$btid'";
  
    $result= mysqli_query($conn, $sql);
    
    $benazmis=array();
    while($row = $result->fetch_assoc())
    {  
        $benazmi =new stdClass();
        $benazmi->date=$row["date"]; 
        $benazmi->bname=$row["name"];
        $benazmi->detail=$row["detail"];    
        array_push($benazmis,$benazmi);   
    } 
$jsonbenazmi = json_encode($benazmis);  

?>
<script>
    students = <?php echo $jsonstudent ?>;
    console.log(students);
    benazmi = <?php echo $jsonbenazmi ?>;
    console.log(benazmi);
</script>

<html dir="rtl">
    
    <head>
        <title>بےنظمی فارم</title>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="../css/css.css">
        <link rel="stylesheet" href="../css/Bform.css">
        <link rel="stylesheet" href="https://fonts.googleapis.com/earlyaccess/notonastaliqurdudraft.css">
        
    </head>
    <body id="interface" >
        <div id="wreaper">

                                        <!-- Body header  -->

            <div id="header">
                <h1>شعبہِ نظم</h1>
            </div>

   

                                        <!-- Body of Body -->

            <div id="body">

                                        <!-- Form -->
                
                <div id="d">
                    <form method="get" action="../php/update.php" id="form">

                                        <!-- Error Box -->

                        <?php
                            if(isset($_GET["error"]))
                            {
                        ?>
                                <span id="msgbox" class="magbox" style="display: block" >

                                    <img src="https://img.icons8.com/external-flatart-icons-flat-flatarticons/30/000000/external-alert-web-security-flatart-icons-flat-flatarticons.png"/>
                                    <p><?php echo  $_GET["error"]; ?></p>
                                </span>    
                        <?php
                            }
                        ?>
                 
                                        
                                        <!-- Alert Form  -->


           
                                <span id="alert" class="magbox" style="display: none;" >

                                    <img src="https://img.icons8.com/external-flatart-icons-flat-flatarticons/30/000000/external-alert-web-security-flatart-icons-flat-flatarticons.png"/ >
                        <p>کیا آپ ترمیم کو محفوظ کرنا چاہتے ہیں؟</p>
    
                        <div id="alertbuttons">
                            
                            <input type="button" id="true" class="true" value="جی ہاں">
                            <input type="button" id="false" class="false" value="نہیں">
                        </div>
                    </span>
                     
                        
                            
                                        <!-- Message Box -->

                        <?php
                        if(isset($_GET["msg"]))
                        {
                    ?>
                            <span id="msgbox" class="magbox" style="display: block" >
                                <img src="../images/email.png" >
                                <p><?php echo  $_GET["msg"]; ?></p>
                            </span>     
                    <?php
                        }
                    ?>
   
                                        <!-- Form Header  -->

                        <div id="fheader">
                            بےنظمی میں ترمیم
                        </div>
                        <div id="fd1">
                            <div class="a">
                                <ul type="none">
                                    <span> کوڈ :<br></span>
                                    <li><input type="reset" name="code" id="code" value="<?php echo $student->code ?>" style="text-align: right;"></li>
                                </ul>
                           
                            </div>
                            <div class="b">
                                <ul type="none">
                                    <span> طالب علم :<br></span>
                                    <li><input type="reset" name="name" id="name" value="<?php echo $student->name ?>"style="text-align: right;"><br></li>
                                </ul>
                       
                            </div>
                        </div>
                        <div id="fd2">
                            <div class="a">
                                <ul type="none">
                                    <span>بےنظمی :<br></span> 
                                    <li><input type="text" name="benazmi" id="benazmi" value="<?php echo $benazmi->bname ?>"></li>
                                </ul>
                            </div>
                            <div  id="detaildiv">
                                <ul type="none">
                                    <span>تفصیل :<br></span>
                                    <li><textarea name="detail" id="detail" ><?php echo $benazmi->detail ?></textarea></li>
                                </ul>
                            </div>     
                        </div>
                        <div id="fd3">
                            <div class="a">
                                <ul type="none">
                                    <span>تاریخ :<br></span> 
                                    <li><input type="date" name="date" id="date" value="<?php echo $benazmi->date ?>"></li>
                                </ul>
                            </div>
                        </div>

                                        <!-- Submit Button -->

                            <div id="fd4">
                                <input type="button" name="save" id="save" value="محفوظ کریں">
                                <input type="hidden" name="btid" value="<?php echo $btid ?>">
                                <input type="hidden" name="sid" value="123">
                     
                            </div>
                
                    </form>
                
                </div>   
            </div>

                                        <!-- Side Bar -->

            <div id="sidebar">
                <ul type="none">
                    <li><a href="addstudentform.php" >تصدیق کریں</a></li>
                    <li><a href="benazmiform.php" style=" background-color: rgb(225 225 225 / 37%); box-shadow: rgb(0 0 0 / 15%) 0px -20px 40px 0px inset, rgb(0 0 0 / 0%) 0px -36px 30px 0px inset, rgb(0 0 0 / 0%) 0px -79px 40px 0px inset, rgb(0 0 0 / 0%) 0px 2px 1px, rgb(0 0 0 / 0%) 0px 4px 2px, rgb(0 0 0 / 0%) 0px 8px 4px, rgb(0 0 0 / 0%) 0px 16px 8px, rgb(0 0 0 / 0%) 0px 32px 16px;" >بےنظمی فارم</a></li>
                    <li><a href="detailsform.php" >تفصیلاتی فارم</a></li>
                    <li><a href="studentlist.php" >کل بےنظمیاں</a></li>
                    <li><a href="studata.php" >طلاب فہرست</a></li>      
                </ul>
                <img src="../images/logo-removebg-preview.png" id="Jlogo">
            </div>
                                        <!-- Footer -->

            <div id="footer">
                جامعہ عروۃ الوثقیٰ لاہور
            </div>
        </div>
    </body>
    
    <script src="../java/java.js"> </script>
    <script src="../java/edit.js"> </script>

    
</html>
