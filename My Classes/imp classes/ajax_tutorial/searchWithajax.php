<html>
<head>
<?php 
$dbserver="localhost";
$dbuser="root";
$dbpass="";
$dbname="fanbookdb";
$con=new mysqli($dbserver,$dbuser,$dbpass,$dbname);
if($con->connect_error)
{
	echo"connection error";
}
$sql="select uName from user ";
$result=$con->query($sql);
?>
<script>
function ajaxCall() 
{
	var name=document.getElementById("inputName").value;
	var xhttp = new XMLHttpRequest();   
	xhttp.open("GET", "searchProcessWithAjax.php?inputName="+name, true);
   xhttp.send();
  xhttp.onreadystatechange = function() {
	  if (xhttp.readyState == 4 && xhttp.status == 200) {
		 
		alert(xhttp.responseText);
		document.getElementById("divT").innerHTML="";
		  document.getElementById("divT").innerHTML=xhttp.responseText;
		}
  };
  }
</script>
</head>
<body>
<center>
<div style="margin-top:100">
	<form method="get" action="searchProcess.php" >
    <table cellpadding="0" cellspacing="0" border="0">
		<tr>
        	<td>Name :</td>
              <td><input style="height:30px; width:300px; font-weight:bold; font-size:24px"
             id="inputName" name="inputName" type="text" onKeyUp="ajaxCall()"   /></td>
   
    </form>

</div>
<div style="margin-top:100" >
	<table cellpadding="0" cellspacing="0" border="1"  id="divT">
		<tr>
         <th>Name Of User</th>
   		 </tr>
        <?php
        	if($result->num_rows!=0)
		{
			while($row=$result->fetch_assoc())
			{?>
                <tr>
               <td style="font-weight:bold; font-size:24px"><?php echo $row["uName"]; ?></td>
                </tr>
                <?php
                }
			}
		?>
        </table>
</div>
</center>
</body>
</html>