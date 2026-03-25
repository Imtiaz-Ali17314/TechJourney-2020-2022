<?php
session_start();
if(!isset($_SESSION["user"]) )
{
    header("Location: loginform.php?error=Please sign in yor account first");
}
?>

<html dir="rtl">
    
    <head>
        <title>بےنظمی فارم</title>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="../css/css.css">
        <link rel="stylesheet" href="../css/Bform.css">
        <link rel="stylesheet" href="https://fonts.googleapis.com/earlyaccess/notonastaliqurdudraft.css">
        <link rel="stylesheet" href="all.css">
    </head>


<?php
include("../php/include.php");
include("../php/includesql.php");

$tsql = "select * from VStudentInfo";  
$result = sqlsrv_query($connsql, $tsql);  

$students=array();
while( $row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC))  
{  
     
    $student =new stdClass();
    $student->code=$row[0];
    $student->name=$row[1];
    $student->fathername=$row[2]; 
    $student->class=$row[5]; 
    array_push($students,$student);   
}  
$jsonData = json_encode($students);

sqlsrv_free_stmt( $result);  
sqlsrv_close( $connsql);  
// Mysql queries

$sql= "SELECT * from student";
      
  
    $result= mysqli_query($conn, $sql);
    
    $Stuclass=array();
    while($row = $result->fetch_assoc())
    {  
        $stuclas =new stdClass();
        $stuclas->stuid=$row["id"];
        $stuclas->stuclass=$row["class"];
        $stuclas->stucode=$row["code"];     
        array_push($Stuclass,$stuclas);   
    } 
$jsonstuclas = json_encode($Stuclass);  


?>

<script>
    
    student = <?php echo $jsonData ?>; 
    console.log(student);
    stuclass = <?php echo $jsonstuclas ?>; 
    console.log(stuclass);
    srchcode = null;
</script>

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
                    <form method="get" action="../php/benazmi.php" id="form">

                                        <!-- Error Box -->

                        <?php
                            if(isset($_GET["error"]))
                            {
                        ?>
                                <span id="errorbox" class="magbox" style="display: block" >

                                    <img src="https://img.icons8.com/external-flatart-icons-flat-flatarticons/30/000000/external-alert-web-security-flatart-icons-flat-flatarticons.png"/>
                                    <p><?php echo  $_GET["error"]; ?></p>
                                </span>
                        
      
                        <?php
                            }
                        ?>
                                                                <!-- Class Error Box -->

                                                 
                      
                                <span id="classerror" class="magbox" style="display:none" >

                                    <img src="https://img.icons8.com/external-flatart-icons-flat-flatarticons/30/000000/external-alert-web-security-flatart-icons-flat-flatarticons.png"/>
                                    <p>اس طالب علم کی کلاس،'تصدیق کریں' میں درج کریں</p>
                                </span>
                        
                 
                                        
                                        <!-- Alert Form  -->


           
                                <span id="alert" class="magbox" style="display: none;" >

                                    <img src="https://img.icons8.com/external-flatart-icons-flat-flatarticons/30/000000/external-alert-web-security-flatart-icons-flat-flatarticons.png"/ >
                                    <p>کیا آپ معلومات محفوظ کرنا چاہتے ہیں؟</p>
    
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
                            طالب علم کی بےنظمی درج کریں
                        </div>
                        <div id="fd1">
                            <div class="a">
                                <ul type="none">
                                    <span> کوڈ :<br></span>
                                    <li><input type="text" name="code" id="code" ></li>
                                </ul>
      
                            </div>
                            <div class="b">
                                <ul type="none">
                                    <span> طالب علم :<br></span>
                                    <li><input type="reset" name="name" id="name" value="" ><br></li>
                                </ul>

                            </div>
                        </div>
                        <div id="fd2">
                            <div class="a">
                                <ul type="none">
                                    <span>بےنظمی :<br></span> 
                                    <li><input type="text" name="benazmi" id="benazmi"></li>
                                </ul>
                            </div>
                            <div  id="detaildiv">
                                <ul type="none">
                                    <span>تفصیل :<br></span>
                                    <li><textarea name="detail" id="detail"></textarea></li>
                                </ul>
                            </div>     
                        </div>
                        <div id="fd3">
                            <div class="a">
                                <ul type="none">
                                    <span>تاریخ :<br></span> 
                                    <li><input type="date" name="date" id="date"></li>
                                </ul>
                            </div>
                        </div>

                                        <!-- Submit Button -->

                            <div id="fd4">
                                <input type="button" name="save" id="save" class="savebtn" value="محفوظ کریں">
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
    <script>

    </script>

<script src="../java/benazmiform.js"></script>
<script src="all.js"></script>
   
</html>