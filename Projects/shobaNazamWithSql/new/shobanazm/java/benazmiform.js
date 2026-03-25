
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
        

$("interface").addEventListener('click' , function (e)
{
    $("msgbox").style.display="none";
});


document.addEventListener('click' , function (a)
{
                             
    if(a.target.id == 'true')
    {
        $("form").submit();
    }
    if(a.target.id == 'false')
    {
        $("alert").style.display="none";
    }
                                    
});
sclass="";
checkclas="";
$("code").onkeyup = function()
{
    
    $("name").value ="";
    code = $("code").value;
    sdata = student.filter((e)=> e.code == code);
    sdata.forEach(e => {
        $("name").value = e.name;
        sclass = e.newclass;
        if(sclass == undefined)
        {
            sclass = "123";
            console.log(sclass);
        }
    });
    if(sclass == "123")
    {
        $("classerror").style.display="block";
    }
    if($("code").value == "")
    {
        $("classerror").style.display="none";
    }
}


$("save").onclick= function()
{
                                    
    if($("code").value=="")
    {
        $("code").focus();
        $("code").style.outlineColor="red";
    }
    else if($("benazmi").value=="")
    {
        $("benazmi").focus();
        $("benazmi").style.outlineColor="red";
    }
    else if($("detail").value=="")
    {
        $("detail").focus();
        $("detail").style.outlineColor="red";
    }
    else if($("date").value=="")
    {
        $("date").focus();
        $("date").style.outlineColor="red";
    }
    else if(sclass == "123")
    {
        $("classerror").style.display="block";
    }
    else
    {
        $("alert").style.display="block";
    }                             
}
$("classerror").addEventListener('click' , function (e)
{
    $("classerror").style.display="none";
});
                           
