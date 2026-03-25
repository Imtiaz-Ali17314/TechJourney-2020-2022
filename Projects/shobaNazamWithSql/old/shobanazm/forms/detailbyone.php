<?php 

session_start();
if(!isset($_SESSION["user"]) )
{
    header("Location: loginform.php?error=Please sign in yor account first");
}

include("../php/include.php");
include("../php/includesql.php");

$sid = $_GET["sid"];
$prname = $_GET["name"];
$prclass = $_GET["class"];
$prtotal = $_GET["total"];
// Sql queries
$tsql = "select * from VStudentInfo";  
$Sresult = sqlsrv_query($connsql, $tsql);
$students=array();

while( $row = sqlsrv_fetch_array( $Sresult, SQLSRV_FETCH_NUMERIC))  
{  
        
    $student =new stdClass();
    $student->code=$row[0];
    $student->name=$row[1];
    $student->fathername=$row[2]; 
    $student->class=$row[5];
    $student->adress=$row[3];  
    array_push($students,$student);   
} 
$jsonstudent = json_encode($students);  

// Mysql queries

$sql= "SELECT b.btid,b.sid, b.date,bt.name,b.detail,b.id from benazmi b 
        inner join btype bt on b.btid=bt.id 
        where b.sid = '$sid' order by b.date asc";
  
    $result= mysqli_query($conn, $sql);
    
    $benazmis=array();
    while($row = $result->fetch_assoc())
    {  
        $benazmi =new stdClass();
        $benazmi->btid=$row["btid"];
        $benazmi->sid=$row["sid"];
        $benazmi->date=$row["date"]; 
        $benazmi->bname=$row["name"];
        $benazmi->detail=$row["detail"];
        $benazmi->bid=$row["id"];    
        array_push($benazmis,$benazmi);   
    } 
$jsonbenazmi = json_encode($benazmis);  


        // For New Class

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
    students = <?php echo $jsonstudent ?>;
    console.log(students);
    benazmi = <?php echo $jsonbenazmi ?>;
    console.log(benazmi);
    stuclass = <?php echo $jsonstuclas ?>; 
</script>


<html dir="rtl">
    
    <head>
        <title>تفصیلاتی فارم</title>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="../css/css.css">
        <link rel="stylesheet" href="../css/detailsform.css">
        <link rel="stylesheet" href="../css/all.css">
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
                
                <div id="head">
                    <h4>فردی تفصیل</h4>
                </div>

                        <form action="prbyone.php" method="post" id="prform">
                            <input type="hidden" name="jsnsres" id="jsnsres" >
                            <input type="hidden" name="jsnbenz" id="jsnbenz">
                            <input type="hidden" name="name" value="<?php echo $prname?>">
                            <input type="hidden" name="code" value="<?php echo $sid?>">
                            <input type="hidden" name="class" value="<?php echo $prclass?>">
                            <input type="hidden" name="total" id="total" value="<?php echo $prtotal?>">

                        </form>
                             
                                        <!-- Body of Body -->

                <div id="scroll">
                    <table cellspacing="0" id="table">

                                        <!-- Thead -->

                        <thead>

                            <tr id="searchbox">
                                <form method="get" action="Sbyone.php" id="form1">
                    
                                        <td colspan="2">  
                                            <input type="date" name="fdate" id="fdate" placeholder="شروع کی تاریخ"  style="outline: none;width: 200px; margin-left: 20px;">
                                        </td>

                                        <td colspan="2">
                                            <input type="date"  name="ldate" id="ldate" placeholder="آخری تاریخ" style="outline: none;width: 200px; margin-left: 20px;">
                                        </td>
                                      
                                        <td>
                                            <p id="sub" class="sub" style="margin: 0;"> تلاش </p>
                                            <input type="hidden" name="hidsid" id="hidsid" value="<?php echo $sid ?>"> 
                                        </td>
                                        <td><img src="../images/8396426_printer_print_machine_office_business_icon.png" id="print" ></td>
                                </form>
                        
                            </tr>
                        
                            <tr class="thead">
                                <td>تاریخ</td>
                                <td>نام</td>
                                <td>ولدیت</td>
                                <td>کوڈ</td>
                                <td>کلاس</td>
                                <td>بےنظمی</td>
                                <td>تفصیل</td>
                                <td>اقدامات</td>
                              
                            </tr>
                   
                        </thead>
                                         <!-- Alert Form  -->


           
                                         <span id="alert" class="msgbox" style="display: none;" >

                                            <img src="https://img.icons8.com/external-flatart-icons-flat-flatarticons/30/000000/external-alert-web-security-flatart-icons-flat-flatarticons.png"/ >
                                <p>کیا آپ معلومات مٹانا چاہتے ہیں؟</p>
            
                                <div id="alertbuttons">
                                    
                                    <input type="button" id="true" class="true" value="جی ہاں">
                                    <input type="button" id="false" class="false" value="نہیں">
                                </div>
  
                                </span>
                  
                                        <!-- Tbody -->

                        <tbody id="tbody">

                        </tbody>
               
                    </table>
                </div>
            </div>
        

                                        <!-- Side Bar -->
                                        <div id="sidebar">
                <ul type="none">
                    <li><a href="addstudentform.php" >تصدیق کریں</a></li>
                    <li><a href="benazmiform.php" >بےنظمی فارم</a></li>
                    <li><a href="detailsform.php" style=" background-color: rgb(225 225 225 / 37%); box-shadow: rgb(0 0 0 / 15%) 0px -20px 40px 0px inset, rgb(0 0 0 / 0%) 0px -36px 30px 0px inset, rgb(0 0 0 / 0%) 0px -79px 40px 0px inset, rgb(0 0 0 / 0%) 0px 2px 1px, rgb(0 0 0 / 0%) 0px 4px 2px, rgb(0 0 0 / 0%) 0px 8px 4px, rgb(0 0 0 / 0%) 0px 16px 8px, rgb(0 0 0 / 0%) 0px 32px 16px;" >تفصیلاتی فارم</a></li>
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

    <script src="../java/all.js"> </script>
    <script src="../java/detailbyone.js"> </script>
</html>