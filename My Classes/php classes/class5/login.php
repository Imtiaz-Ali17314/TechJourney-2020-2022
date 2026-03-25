<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>


<body>
</body>
</html>
<form name="frmreg" method="post" action="folder/authenticate.php" >
  <h3 style="color:red"><?php echo $_GET["msg"] ?></h3>
<table width="200" border="1" cellspacing="0">
  <tr>
    <td>User name</td>
    <td><input type="text" name="txt" required/></td>
  </tr>
  <tr>
    <td>password</td>
    <td><input type="password" name="pass" required/></td>
  </tr>
  <tr>
    <td colspan="2"><input type="submit" value="Add User" /></td>
  </tr>
  </form>
</table>
</body>
</html>

