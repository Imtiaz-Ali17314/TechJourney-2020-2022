function $(id) 
{
    return document.getElementById(id);    
}

student.forEach((e)=> {
    
    cs = stuclass.filter(m=> m.stucode==e.code )
    if(cs.length>0)
    {
        e.newclass=cs[0].stuclass;
    }


});





$("code").onkeyup = function()
{
    $("name").value ="";
    $("fathername").value =""; 
    $("adress").value ="";
    $("class").value ="";

    code = $("code").value;

    sdata = student.filter((e)=> e.code == code);
    
    sdata.forEach(e => {
        $("name").value = e.name;
        $("fathername").value = e.fathername;      
        $("adress").value = e.adress;
        $("class").value = e.newclass;
    });
}



$("ok").onclick=function()
{
    console.log($("class").value);
    sclass = $("class").value;
    console.log(sclass);
    if($("name").value == "" || $("code").value == "")
    {
        $("code").focus();
        $("code").style.outlineColor="red";
    }
    else if($("class").value == "")
    {
        $("class").focus();
        $("class").style.outlineColor="red";
    }
    else
    {
        window.location="../php/addstudent.php?code="+code+"&class="+sclass;
    }
}



