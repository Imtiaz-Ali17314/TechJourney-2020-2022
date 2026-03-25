
<?php 
session_start();
if(!isset($_SESSION["user"]) )
{
    header("Location: loginform.php?error=Please sign in yor account first");
}

include("../php/includesql.php");

$tsql = "select * from VStudentInfo ORDER BY StdCode ASC";  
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

?>
<script>     
     student = <?php echo $jsonData ?>; 
    console.log(student);
 </script>

<html dir="rtl">
    
    <head>
        <title> طلاب کی فہرست</title>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="../css/css.css">
        <link rel="stylesheet" href="../css/studata.css">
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
                    <h4> طلاب کی فہرست</h4>
                    
                    <div id="searchbyalldiv">
                        <form method="get" action="stubyall.php" id="form">
                            <input type="text" name="byall" id="byall" placeholder="تلاش کریں" style="outline: none;">
                            <input type="button" name="searchbtn" id="searchbtn">
                        </form>
                    </div>        
                
                </div>

                                        <!-- Body of Body -->

                <div id="scroll">
                    <table cellspacing="0" id="table">
                        <form method="get" action="studatabyone.php" id="form1">

                                       <!-- Thead -->

                        <thead>

                                <tr id="searchbox">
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
                                            <input type="text"  name="class" id="class" placeholder="    کلاس تلاش کریں" style="outline: none;"> 
                                        </td>
                                        <td>
                                        <p id="sub" class="sub"> تلاش </p>
                                       
                                
                                    <a href="#bottom" id="top" > 
                                        <div style="width: 35;
                                                height: 35;
                                                float: left;
                                                border-radius: 50px;
                                                background: #00ffff8f;
                                                box-shadow: rgb(0 0 0 / 21%) 0px -15px 25px 0px inset, 
                                                rgb(0 0 0 / 2%) 0px -36px 30px 0px inset, 
                                                rgb(0 0 0 / 10%) 0px -79px 40px 0px inset, 
                                                rgb(0 0 0 / 6%) 0px 2px 1px, rgb(0 0 0 / 9%) 0px 4px 2px, 
                                                rgb(0 0 0 / 0%) 0px 8px 4px, rgb(0 0 0 / 0%) 0px 16px 8px, 
                                                rgb(0 0 0 / 0%) 0px 2px 0px;">
                                            <i class="fa-solid fa-angles-down"
                                                style="width: 25;
                                                height: 25;
                                                color: magenta;
                                                margin-top: 7px;">
                                            </i>
                                        </div>
                                    </a>
                                </td>

                            </tr>
                        
                            <tr class="thead">
                        
                                <td>نام</td>
                                <td>ولدیت</td>
                                <td>کوڈ</td>
                                <td>کلاس</td>
                                <td>علاقہ</td>

                            </tr>
                   
                        </thead>

                   
                                        <!-- Tbody -->

                        <tbody id="tbody">
  
                        </tbody>
                        <tfoot>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                               
                                <td>
                               
                                    <a href="#top" id="bottom" > 
                                        <div style="width: 35;
                                                height: 35;
                                                border-radius: 50px;
                                                float: left;
                                                background: #00ffff9e;
                                                box-shadow: rgb(0 0 0 / 21%) 0px -15px 25px 0px inset, 
                                                rgb(0 0 0 / 2%) 0px -36px 30px 0px inset, 
                                                rgb(0 0 0 / 10%) 0px -79px 40px 0px inset, 
                                                rgb(0 0 0 / 6%) 0px 2px 1px, rgb(0 0 0 / 9%) 0px 4px 2px, 
                                                rgb(0 0 0 / 0%) 0px 8px 4px, rgb(0 0 0 / 0%) 0px 16px 8px, 
                                                rgb(0 0 0 / 0%) 0px 2px 0px;">
                                            <i class="fa-solid fa-angles-up"
                                                style="width: 25;
                                                height: 25;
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
                    <li><a href="detailsform.php" >تفصیلاتی فارم</a></li>
                    <li><a href="studentlist.php" >کل بےنظمیاں</a></li>
                    <li><a href="studata.php" style=" background-color: rgb(225 225 225 / 37%); box-shadow: rgb(0 0 0 / 15%) 0px -20px 40px 0px inset, rgb(0 0 0 / 0%) 0px -36px 30px 0px inset, rgb(0 0 0 / 0%) 0px -79px 40px 0px inset, rgb(0 0 0 / 0%) 0px 2px 1px, rgb(0 0 0 / 0%) 0px 4px 2px, rgb(0 0 0 / 0%) 0px 8px 4px, rgb(0 0 0 / 0%) 0px 16px 8px, rgb(0 0 0 / 0%) 0px 32px 16px;">طلاب فہرست</a></li>
                    
                </ul>
                <img src="../images/logo-removebg-preview.png" id="Jlogo">
            </div>
                                        <!-- Footer -->

            <div id="footer">
                جامعہ عروۃ الوثقیٰ لاہور
            </div>
        </div>
    </body>
    
    <script src="../java/studata.js"> </script>
    <script src="../java/all.js"> </script>
    
    
</html>