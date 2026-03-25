
<?php

include("../php/include.php");

$sql="select * from user";
$result = $conn->query($sql);

$accounts=array();
while($row = $result->fetch_assoc())
{  
    $account =new stdClass();
    $account->username=$row["username"];
    $account->password=$row["password"];
    $account->name=$row["name"];
    $account->code=$row["code"];
    $account->class=$row["class"];

    array_push($accounts,$account);   
} 
$jsonaccount = json_encode($accounts); 

?>
<script>
   accounts = <?php echo $jsonaccount ?>; 
   console.log(accounts);
</script>

<html dir="ltr">
    <head>
        <title>My First Project</title>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="../css/adduser.css">
    </head>
    <body class="body">
        <div id="interface">
            <div id="tittle">
                <span id="addtittletext">Create Your Account</span>
            </div>
            <div id="body">
                <form id="form" method="get" action="../php/adduser.php" id="form">    
                <div id="userdata">
                    <div id="namecode">
                        <input type="text" name="name" id="name" placeholder="Name" required>
                        <input type="text" name="code" id="code" placeholder="code" required><br>
                    </div>
                    <div id="classdiv">     
                        <input type="text" name="class" id="class" placeholder="class" required><br> 
                    </div>
                </div>

                <div>
                    <input type="text" name="email" id="email" placeholder="UserName" required>
                    <input type="password" name="password" id="password" placeholder="Password" required><br>
                    
                    <div id="subbtn">
                        <input type="button" name="sub" id="sub" class="submit" value="ok"><br>
                        
                    </div>
                    <a href="loginform.php"><span id="sign">sign in</span></a>
                    <p id="error">This account is already exist. Please sign in your account </p>
                </div>      
                </form>
            </div>    
        </div>
    </body>
    <script src="../java/adduser.js"></script>
</html>




