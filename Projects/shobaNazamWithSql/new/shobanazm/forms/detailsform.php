
<?php 

session_start();
if(!isset($_SESSION["user"]) )
{
    header("Location: loginform.php?error=Please sign in yor account first");
}


include("../php/include.php");
include("../php/includesql.php");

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

$sql= "SELECT b.btid,b.sid,b.date,bt.name,b.detail,b.id from benazmi b
      inner join btype bt on b.btid=bt.id order by b.date asc";
  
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
    console.log(stuclass);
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
                    <h4>بےنظمیوں کی تفصیلات</h4>
                    
                    <div id="searchbyalldiv">
                        <form method="get" action="Sresult.php" id="form">
                            <input type="text" name="byall" id="byall" placeholder="تلاش کریں" style="outline: none;">
                            <input type="button" name="searchbtn" id="searchbtn">
                        </form>
                    </div>        
                
                </div>

                             
                                        <!-- Body of Body -->

                <div id="scroll">
                    <table cellspacing="0" id="table">
                    <form method="get" action="Sbyone.php" id="form1">

                                        <!-- Thead -->

                        <thead>

                            <tr id="searchbox">

                                        <td>
                                            <input type="date"  name="fdate" id="fdate" placeholder="شروع کی تاریخ" style="outline: none;">
                                        </td>
                                        <td>
                                            <input type="text"  name="name" id="name" placeholder="نام تلاش کریں" style="outline: none;">
                                        </td>
                                        <td>
                                            <input type="text"  name="fathername" id="fathername" placeholder="ولدیت تلاش کریں" style="outline: none;">
                                        </td>
                                        <td>
                                           <input type="text"  name="code" id="code" placeholder="    کوڈ تلاش کریں" style="outline: none;"> 
                                        </td>

                                        <td>
                                            <select name="class" class='class' id="class"> 
                                                <option disabled selected>کلاس تلاش کریں</option>                                                        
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
                                        </td>

                                        <td>
                                            <input type="text" name="benazmi" id="benazmi" placeholder="بےنظمی تلاش کریں" style="outline: none;">
                                        </td>
                                 
                                        <td>
                                            <p id="sub" class="sub"> تلاش </p>

                                        </td>
                                        <td>
                                    <a href="#bottom" id="top" > 
                                        <div  style="width: 47PX; 
                                                height: 45px;
                                                border-radius: 50px;
                                                margin: 0 34% 0 0;
                                                background: #00ffff8f;
                                                box-shadow: rgb(0 0 0 / 21%) 0px -15px 25px 0px inset, 
                                                rgb(0 0 0 / 2%) 0px -36px 30px 0px inset, 
                                                rgb(0 0 0 / 10%) 0px -79px 40px 0px inset, 
                                                rgb(0 0 0 / 6%) 0px 2px 1px, rgb(0 0 0 / 9%) 0px 4px 2px, 
                                                rgb(0 0 0 / 0%) 0px 8px 4px, rgb(0 0 0 / 0%) 0px 16px 8px, 
                                                rgb(0 0 0 / 0%) 0px 2px 0px;">
                                            <i class="fa-solid fa-angles-down"
                                                style="/* width: 25; */
                                                        height: 70%;
                                                        color: magenta;
                                                        margin-top: 7px;"
                                            >
                                            </i>
                                        </div>
                                    </a>
                                </td>
                                              
                                               
                                        
                        
                            </tr>
                        
                            <tr class="thead">
                                <td>تاریخ</td>
                                <td>نام</td>
                                <td>ولدیت</td>
                                <td>کوڈ</td>
                                <td>کلاس</td>
                                <td>بےنظمی</td>
                                <td style="width: 300px;">تفصیل</td>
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
                                   
                        <tfoot>
                            <tr>
                                <td>  
                                    <input type="date" name="ldate" id="ldate" placeholder="آخری تاریخ" style="outline: none; width: 165px;">
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>
                                    <a href="#top" id="bottom" > 
                                        <div  style="width: 47PX;
                                                height: 45PX;
                                                border-radius: 50px;
                                                margin: 0 38% 0 0;
                                                background: #00ffff9e;
                                                box-shadow: rgb(0 0 0 / 21%) 0px -15px 25px 0px inset, 
                                                rgb(0 0 0 / 2%) 0px -36px 30px 0px inset, 
                                                rgb(0 0 0 / 10%) 0px -79px 40px 0px inset, 
                                                rgb(0 0 0 / 6%) 0px 2px 1px, rgb(0 0 0 / 9%) 0px 4px 2px, 
                                                rgb(0 0 0 / 0%) 0px 8px 4px, rgb(0 0 0 / 0%) 0px 16px 8px, 
                                                rgb(0 0 0 / 0%) 0px 2px 0px;">
                                            <i class="fa-solid fa-angles-up"
                                                style="/*width: 25*/;
                                                height: 70%;
                                                color: magenta;
                                                margin-top: 7px;">
                                            </i>
                                        </div>
                                    </a>
                                </td>
                            </tr>
                        </tfoot> 
                        </form>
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
    <script src="../java/detailsform.js"> </script>
    
    <?php  
    sqlsrv_free_stmt($Sresult);  
    sqlsrv_close( $connsql); 
    mysqli_close($conn);
    ?>    
</html>