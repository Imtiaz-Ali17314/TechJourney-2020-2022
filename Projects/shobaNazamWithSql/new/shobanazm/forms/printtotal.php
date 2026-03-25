<?php 

session_start();
if(!isset($_SESSION["user"]) )
{
    header("Location: loginform.php?error=Please sign in yor account first");
}


$jsnsres = $_POST["jsnsres"];
$jsnbenz= $_POST["jsnbenz"];

if($jsnsres =="" || $jsnsres == null)
{
    $Sresult = json_decode($jsnbenz);
}
else{
    $Sresult = json_decode($jsnsres);
}


?>
<html dir="rtl">
    
    <head>
        <title>بے نظم طلاب کی فہرست</title>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="../css/css.css">
        <link rel="stylesheet" href="../css/printT.css">
        <link rel="stylesheet" href="../css/all.css">
        <link rel="stylesheet" href="https://fonts.googleapis.com/earlyaccess/notonastaliqurdudraft.css">
        
    </head>
    <body id="scroll" >
    
        <table cellspacing="0" id="table">
                        <thead id="thead">
                        
                            <tr id="">
                                
                                <td colspan="3">
                                    <p id="p">شعبہِ نظم و انضباط</p>
                                </td>
                                <td colspan="2"><img src="../images/logo-removebg-preview.png" id="Jlogo"></td>
                            </tr>
                            <tr class="thead">
                              
                                <td>نام</td>
                                <td>ولدیت</td>
                                <td>کوڈ</td>
                                <td>کلاس</td>
                                <td>کل بے نظمی</td>
                            </tr>
                        </thead>

                   
                                        <!-- Tbody -->

                        <tbody id="tbody">

                        <?php 
                           foreach($Sresult as $stu)
                            {
                        ?>
                            <tr>
                                <td><?php echo $stu->name; ?></td>
                                <td><?php echo $stu->fathername; ?></td>
                                <td><?php echo $stu->sid; ?></td>
                                <td><?php echo $stu->class; ?></td>
                                <td><?php echo $stu->total; ?></td>
                            </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                        
                    </table>
                   
    </body>
    
    <script src="../java/printtotal.js"> </script>
    <script src="../java/all.js"> </script>
    
    
</html>