
<?php 
include("../php/include.php");

$sid = $_GET["sid"];
$fdate = $_GET["fdate"];
$ldate = $_GET["ldate"];

echo $fdate;
echo $ldate;

if ($fdate == "" && $ldate == "")
{
    $sql= "SELECT b.btid,b.sid, b.date,s.sname,s.fathername,s.code,s.class,bt.name,b.detail,b.id from student s
    inner join benazmi b on s.id=b.sid 
    inner join btype bt on b.btid=bt.id 
    where b.sid = '$sid' order by b.date asc";

    $result=$conn->query($sql);  
}
else if ($fdate == "" && $ldate != "")
{
    $sql= "SELECT b.btid,b.sid, b.date,s.sname,s.fathername,s.code,s.class,bt.name,b.detail,b.id from student s
    inner join benazmi b on s.id=b.sid 
    inner join btype bt on b.btid=bt.id 
    where b.sid = '$sid' and b.date <= '$ldate' order by b.date asc ";

    $result=$conn->query($sql);  
}
else if ($fdate != "" && $ldate == "")
{
    $sql= "SELECT b.btid,b.sid, b.date,s.sname,s.fathername,s.code,s.class,bt.name,b.detail,b.id from student s
    inner join benazmi b on s.id=b.sid 
    inner join btype bt on b.btid=bt.id 
    where b.sid = '$sid' and b.date >= '$fdate' order by b.date asc ";

    $result=$conn->query($sql);  
}
else
{
    $sql= "SELECT b.btid,b.sid, b.date,s.sname,s.fathername,s.code,s.class,bt.name,b.detail,b.id from student s
    inner join benazmi b on s.id=b.sid 
    inner join btype bt on b.btid=bt.id 
    where b.sid = '$sid' and b.date between '$fdate' and '$ldate' order by b.date asc ";

    $result=$conn->query($sql);  
}




?>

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
                    <h4>تفصیلاتی فارم</h4>
                </div>

                             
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
                            <?php 
                                while($row = $result->fetch_assoc())
                                {

                                
                            ?>
                            <tr>
                                
                                <td><?php echo $row["date"] ?></td>
                                <td><?php echo $row["sname"] ?></td>
                                <td><?php echo $row["fathername"] ?></td>
                                <td><?php echo $row["code"] ?></td>
                                <td><?php echo $row["class"] ?></td>
                                <td><?php echo $row["name"] ?></td>
                                <td><?php echo $row["detail"] ?>
                                </td>
                                <td>
                                    <a href="edit.php?btid=<?php echo $row['btid'] ?> && sid=<?php echo $row['sid'] ?>" >
                                    <i  class="far fa-edit" id="edit"
                                        style="height: 22px;
                                        float: right;
                                        color: #ff9000;
                                        margin: 7px 23px 0 0;" >
                                    </i>
                                    </a>
                                    <img src="../images/d1.PNG"  id="<?php echo "delete"."##".$row['btid']."##".$row['sid'] ?>"
                                        style="float: left;
                                        color: #f33d3d;
                                        margin: 0 0 0px 27px;">
                                    </i>
                                  
                                    
                            
                                </td>
                            </tr>
                            <?php 
                                }
                            ?>
                           
                 
                
                        </tbody>
               
                    </table>
                </div>
            </div>
        

                                        <!-- Side Bar -->
                                        <div id="sidebar">
                <ul type="none">
                    <li><a href="addstudentform.php" >صفحہ اصلی</a></li>
                    <li><a href="benazmiform.php" >بےنظمی فارم</a></li>
                    <li><a href="detailsform.php" style=" background-color: rgb(225 225 225 / 37%); box-shadow: rgb(0 0 0 / 15%) 0px -20px 40px 0px inset, rgb(0 0 0 / 0%) 0px -36px 30px 0px inset, rgb(0 0 0 / 0%) 0px -79px 40px 0px inset, rgb(0 0 0 / 0%) 0px 2px 1px, rgb(0 0 0 / 0%) 0px 4px 2px, rgb(0 0 0 / 0%) 0px 8px 4px, rgb(0 0 0 / 0%) 0px 16px 8px, rgb(0 0 0 / 0%) 0px 32px 16px;" >تفصیلاتی فارم</a></li>
                    <li><a href="studentlist.php" >طلاب فہرست</a></li>
                   
                   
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