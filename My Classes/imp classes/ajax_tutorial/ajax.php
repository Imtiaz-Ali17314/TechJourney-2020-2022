<html>
<head>

<script>
/*function ajaxCall() 
{
	
  var xhttp = new XMLHttpRequest();
  
  xhttp.open("GET", "process.php", true);
  xhttp.send();
  
  xhttp.onreadystatechange = function() {
    if (xhttp.readyState == 4 && xhttp.status == 200) {
      //document.getElementById("abc").innerHTML = xhttp.responseText;
	
	  alert(xhttp.responseText);
    }
  };
  
  
}*/




</script>


</head>
<body>

<center>
<div style="margin-top:100">
	<table cellpadding="0" cellspacing="0" border="0">
		<tr>
        	<td>Name :</td>
            <td><input id="inputName" type="text"   /></td>
	
    	</tr>
        	<tr> 
            <td> </td>
            <td> </td>
            </tr>
        	
        <tr>
        <td></td>
        <td align="right"><input type="button" id="button1"  value="Click Me" /></td>
        </tr>

	</table>

</div>
<div style="margin-top:100">
	<table cellpadding="0" cellspacing="0" border="0">
		<tr>
        	<td>Name :</td>
            <td><input id="showName" type="text"   /></td>
	
    	</tr>
        	<tr> 
            <td> </td>
            <td> </td>
            </tr>
        	
        <tr>
        	<td>Password :</td>
            <td><input id="showPass" type="text"   /></td>
        </tr>

	</table>

</div>
</center>

</body>

<script>
  
document.getElementById("button1").onclick =function(){

	var email=document.getElementById("inputName").value;
	

  var xhttp = new XMLHttpRequest();
  
  xhttp.open("GET", "process1.php?nameString="+email, true);
  xhttp.send();
 
   xhttp.onreadystatechange = function() {
  
    if (xhttp.readyState == 4 && xhttp.status == 200) {
   
 
      var arr= xhttp.responseText;
	    var newArr= arr.split("#");
		
	  document.getElementById("showName").value= newArr[0];
  document.getElementById("showPass").value= newArr[1];
	  
	
	  
    }
  };
  
}
</script>

</html>