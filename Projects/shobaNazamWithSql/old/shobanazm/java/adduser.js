

function $(id) 
{
    return document.getElementById(id);    
}


username = $("email").value;
password = $("password").value;



$("sub").onclick=function()
{
    if($("name").value == "")
    {
        $("name").focus();
        $("name").style.outline="block";
        $("name").style.outlineColor="red";
    }
    else if($("code").value == "")
    {
        $("code").focus();
        $("code").style.outlineColor="red";
    }
    else if($("class").value == "")
    {
        $("class").focus();
        $("class").style.outlineColor="red";
    }
    else if($("email").value == "")
    {
        $("email").focus();
        $("email").style.outlineColor="red";
    }
    else if($("password").value == "")
    {
        $("password").focus();
        $("password").style.outlineColor="red";
    }
    else
    {
        username = $("email").value;
        password = $("password").value;
        check="";
        accounts.forEach(e => {
            if(e.username == username && e.password == password)
            {
               check = 1;
            }
        });
        console.log(check);
        if(check == 1)
        {
            $("error").style.display="block";
        }
        else
        {
            $("form").submit();
        }
    }
}

$("password").onclick=function()
{
    $("error").style.display="none";
}
$("email").onclick=function()
{
    $("error").style.display="none";
}
