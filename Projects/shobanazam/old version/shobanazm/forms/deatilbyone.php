
<?php 
include("../php/include.php");

$id = $_GET["id"];

$sql= "SELECT b.id, b.date,s.sname,s.fathername,s.code,s.class,bt.name,b.detail,b.id from student s
      inner join benazmi b on s.id=b.sid 
      inner join btype bt on b.btid=bt.id 
      where b.id = '$id' ";

  
  $result=$conn->query($sql);



?>
<script>
    function $(id) 
    {
        return document.getElementById(id);    
    }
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
                    <h4>تفصیلاتی فارم</h4>
                    
                    <div id="searchbyalldiv">
                        <form method="get" action="Sresult.php" id="form">
                            <input type="text" name="byall" id="byall" placeholder="تلاش کریں" style="outline: none;">
                            <input type="button" name="searchbtn" id="searchbtn">
                            <script>
                                $("searchbtn").onclick = function()
                                {
                                    if($("byall").value == "")
                                    {
                                        $("byall").focus();
                                        
                                    }
                                    else
                                    {
                                        $("form").submit();
                                    }
                                }
                            </script>

                        </form>
                    </div>        
                
                </div>

                             
                                        <!-- Body of Body -->

                <div id="scroll">
                    <table cellspacing="0" id="table">

                                        <!-- Thead -->

                        <thead>

                            <tr id="searchbox">
                                <form method="get" action="Sbyone.php" id="form1">
                    
                                        <td>  
                                            <input type="text" name="date" id="date" placeholder=" تاریخ تلاش کریں" style="outline: none;">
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
                                                <select  class="classlist" name="class" id="class" style="outline: none;">
                                                    <option></option>
                                                    <option>تمہیدیہ</option>
                                                    <option>جماعت ششم</option>
                                                    <option>جماعت ہفتم</option>
                                                    <option>جماعت ہشتم</option>
                                                    <option>جماعت نہم</option>
                                                    <option>جماعت دہم</option>
                                                    <option>سال اول</option>
                                                    <option>سال دوم</option>
                                                    <option>سال سوم</option>
                                                    <option>سال چہارم</option>
                                                    <option>سال پنجم</option>
                                                   
                                                </select>
                                        </td>

                                        <td>
                                            <input type="text" name="benazmi" id="benazmi" placeholder="بےنظمی تلاش کریں" style="outline: none;">
                                        </td>
                                 
                                        <td>
                                            <p id="sub" class="sub"> تلاش </p>
                                     
                                        <script>
                                            $("sub").onclick = function()
                                            {
                                            
                                                if($("date").value=="" && $("name").value=="" && $("fathername").value=="" && $("code").value=="" && $("class").value=="" && $("benazmi").value=="" )
                                                {
                                                    
                                                    $("date").focus();
                                               
                                                }
                                                else
                                                {
                                                    
                                                    $("form1").submit();
                                                }                  
                                            }
                                        </script>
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


           
                                         <span id="alert" class="magbox" style="display: none;" >

                                            <img src="https://img.icons8.com/external-flatart-icons-flat-flatarticons/30/000000/external-alert-web-security-flatart-icons-flat-flatarticons.png"/ >
                                <p>کیا آپ معلومات میں تبدیلی کرنا چاہتے ہیں؟</p>
            
                                <div id="alertbuttons">
                                    
                                    <input type="button" id="true" class="true" value="جی ہاں">
                                    <input type="button" id="false" class="false" value="نہیں">
                                </div>
                                <script>
                                document.addEventListener('click' , function (a)
                                        {
                                         
                                            if(a.target.id == 'true')
                                            {
                                               $("edform").submit();
                                            }
                                            if(a.target.id == 'false')
                                            {
                                                $("alert").style.display="none";
                                            }
                                           
                                                
                                        });
                                </script>
            
                                </span>
                  
                                        <!-- Tbody -->

                        <tbody>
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
                                    <a href="edit.php?id=<?php echo $row['id'] ?>" >
                                    <i  class="far fa-edit" id="edit"  style=" height: 20px; color:  #ff9000;
                                    margin: 0 0 0 10;" ></i></a>
                                    <a href="delete.php?id=<?php echo $row['id'] ?>" >
                                    <i class="far fa-trash-alt" id="delete" style="height: 20px; color: #f33d3d;
                                    margin: 0 10 0 0;"></i></a>
                                
                                  
                                    <script>
                                        document.addEventListener('click', function(e)
                                        {
                                            if(e.target.id == "edit")
                                            {
                                                $("alert").style.display='block';
                                           
                                            }
                                            if(e.target.id == "delete")
                                            {
                                                $("alert").style.display='block';
                                           
                                            }
                                            
                                        });
                                     
                                     
                                    </script>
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
            </div>
                                        <!-- Footer -->

            <div id="footer">
                جامعہ عروۃ الوثقیٰ لاہور
            </div>
        </div>
    </body>
    <script src="../java/java.js"> </script>
    <script src="../java/all.js"> </script>
</html>