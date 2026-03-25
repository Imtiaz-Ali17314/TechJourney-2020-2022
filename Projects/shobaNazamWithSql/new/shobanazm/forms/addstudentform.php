
<?php
    session_start();
    if(!isset($_SESSION["user"]) )
    {
        header("Location: loginform.php?error=Please sign in yor account first");
    }
?>
<html dir="rtl">
        
        <head>
            <meta charset="utf-8"/>
            <title>صفحہ اصلی</title>
    
            <link rel="stylesheet" href="https://fonts.googleapis.com/earlyaccess/notonastaliqurdudraft.css">
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
            <link rel="stylesheet" href="../css/css.css">
    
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
    $student->adress=$row[3]; 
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
</script>

    <body id="interface" >
        <div id="wreaper">

                <!-- Body header  -->

           <div id="header">
                <h1>شعبہِ نظم</h1>
            </div>


            <!-- Body of Body -->

            <div id="body">
          
                <div id="d">
        
                
                        <div id="d0">
                        طالب علم کی معلومات کی تصدیق کریں                           
                        </div>

                        <!-- Form body -->

                        <div  id="d1">
                            <ul type="none">
                            <span> طالب علم :<br></span>
                                <li><input type="reset" name="name" id="name" value="" ><br></li>
                                <span> کلاس: <br></span>
                                <div>
                                    <li> 
                                        <select name="class" class='class' id="class"> 
                                                                                               
                                            <option id="class1"></option>
                                            <option >تمہیدیہ</option>
                                            <option >کلاس ششم</option>
                                            <option >کلاس ہفتم</option>
                                            <option >کلاس ہشتم</option>
                                            <option >کلاس نہم سائنس</option>
                                            <option >کلاس نہم آرٹس</option>
                                            <option >کلاس دہم سائنس</option>
                                            <option >کلاس دہم آرٹس</option>
                                            <option >سال اول</option>
                                            <option >سال دوم</option>
                                            <option >سال سوم</option>
                                            <option >سال چہارم</option>
                                            <option >سال پہجم</option>
                                        </select>
                                    </li>
                                </div>                          
                            </ul>
                        </div>
                        <div id="d2">

                            <ul type="none">    
                                <span> کوڈ :<br></span>
                                <li><input type="text" name="code" id="code"><br></li>
                                <span> ولدیت: <br></span>
                                <li><input type="reset" name="fathername" id="fathername" value=""><br></li>
                            </ul> 
    
                      
                        </div>
                        <div id="d21"><span>علاقہ: <br></span>
                            <input type="reset" name="adress" id="adress" value="">
                        </div>

                            <!-- Submit Button -->

                        <div id="d3">
                            <input type="button" name="ok" id="ok" value="تصدیق کریں">
                        </div>
                   
                
                </div>   
            </div>

                <!-- Side Bar -->

            <div id="sidebar">
                <ul type="none">
                    <li><a href="addstudentform.php" style=" background-color: rgb(225 225 225 / 37%); box-shadow: rgb(0 0 0 / 15%) 0px -20px 40px 0px inset, rgb(0 0 0 / 0%) 0px -36px 30px 0px inset, rgb(0 0 0 / 0%) 0px -79px 40px 0px inset, rgb(0 0 0 / 0%) 0px 2px 1px, rgb(0 0 0 / 0%) 0px 4px 2px, rgb(0 0 0 / 0%) 0px 8px 4px, rgb(0 0 0 / 0%) 0px 16px 8px, rgb(0 0 0 / 0%) 0px 32px 16px;" >تصدیق کریں</a></li>
                    <li><a href="benazmiform.php" >بےنظمی فارم</a></li>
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
    
   
    <script src="../java/addstudentform.js"> </script>
</html>