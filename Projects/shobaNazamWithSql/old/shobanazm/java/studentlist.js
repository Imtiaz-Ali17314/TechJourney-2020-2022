

    function $(id) 
    {
        return document.getElementById(id);    
    }
   
    //      Add new Class in Student Array
        students.forEach((e)=> {
    
        cs = stuclass.filter(m=> m.stucode==e.code )
        if(cs.length>0)
        {
            e.newclass=cs[0].stuclass;
        }

    }); 


    
   //  Both Tables benazmi and student, are connected

benazmi.forEach((e)=> {
    
    cs = students.filter(m=> m.code==e.sid )
    if(cs.length>0)
    {
        e.name=cs[0].name;
        e.fathername=cs[0].fathername;
        e.class=cs[0].newclass;
    }


});


// Insert HTML

htmlData="";
$("tbody").innerHTML ="";
benazmi.forEach((a)=> {
    if(a.fdate == "" || a.fdate==null)
    {
        a.fdate = "-";
    }
    if(a.ldate == "" || a.ldate==null)
    {
        a.ldate = "-";
    }
    if(a.name == "" || a.name==null)
    {
        a.name = "-";
    }
    if(a.fathername == "" || a.fathername==null)
    {
        a.fathername = "-" ;
    }
    if(a.sid == "" || a.sid==null)
    {
        a.sid = "-";

    }
    if(a.class == "" || a.class==null)
    {
        a.class = "-";
    }
    if(a.total == "" || a.total==null)
    {
        a.total = "-";
    }


    htmlData = htmlData + "<tr><td>"+ a.fdate +"/"+a.ldate+ "</td><td>" + a.name + "</td><td>" + a.fathername +"</td><td>" + a.sid +"</td><td>" + a.class +"</td><td>" + a.total +"</td><td><a href='detailbyone.php?sid="+a.sid+"&name="+a.name+"&class="+a.class+"&total="+a.total+"'><button type='button'>تفصیل</button></a></td</tr>";
    
});

$("tbody").innerHTML =htmlData;
Sresult ="";
jsnSres ="";
// search data by all

$("searchbtn").onclick= function()
{
    $("name").value ="" ;
    $("fathername").value = "";
    $("code").value = "";
    $("class").value ="";
    $("fdate").value ="";
    $("ldate").value ="";
    if( $("byall").value=="" )
    {
        $("tbody").innerHTML =htmlData;
    }

    htmlbyall = "";
    Sbyall = $("byall").value;
    Sresult =  benazmi.filter((e)=> e.name.indexOf(Sbyall) >= 0 || e.sid == Sbyall || e.fathername.indexOf(Sbyall) >= 0|| e.class.indexOf(Sbyall) >= 0  );
    Sresult.forEach(e => {
    htmlbyall= htmlbyall +"<tr><td>"+ e.fdate +"/"+e.ldate+ "</td><td>" + e.name + "</td><td>" + e.fathername +"</td><td>" + e.sid +"</td><td>" + e.class +"</td><td>" + e.total +"</td><td><a href='detailbyone.php?sid="+e.sid+"&name="+e.name+"&class="+e.class+"&total="+e.total+"'><button type='button'>تفصیل</button></a></td</tr>";

       
    });
    $("tbody").innerHTML =htmlbyall;

   
}


// search data by one
srhresult="";
jsnsres="";
$("sub").onclick = function()
{
    $("byall").value="";
    if( $("name").value=="" && $("fathername").value=="" && $("code").value=="" && $("class").value==""&& $("fdate").value==""&& $("ldate").value=="" )
    {
        $("tbody").innerHTML =htmlData;
    }
    else
    {
        
        htmlbyone="";
        htmlbyall="";
        sname = $("name").value ;
        sfathername =$("fathername").value;
        scode= $("code").value;
        sclass= $("class").value;
        sfdate= $("fdate").value;
        sldate= $("ldate").value;
        if (sfdate =="")
        {
            sfdate = '1900-04-01';
        }
        if (sldate =="")
        {
            sldate = '3030-04-01';
            
        }
        srhresult = benazmi.filter((e)=> e.name.indexOf(sname) >= 0 && e.fathername.indexOf(sfathername) >= 0 && e.class.indexOf(sclass) >= 0 && e.sid.indexOf(scode) >= 0 && e.date >= sfdate && e.date <= sldate);
        srhresult.forEach(e => {
            htmlbyone= htmlbyone +"<tr><td>"+ e.fdate +"/"+e.ldate+ "</td><td>" + e.name + "</td><td>" + e.fathername +"</td><td>" + e.sid +"</td><td>" + e.class +"</td><td>" + e.total +"</td><td><a href='detailbyone.php?sid="+e.sid+"&name="+e.name+"&class="+e.class+"&total="+e.total+"'><button type='button'>تفصیل</button></a></td</tr>";

        });
        $("tbody").innerHTML= htmlbyone;
    }  
    jsnsres = JSON.stringify(srhresult);
    $("jsnsres").value = jsnsres;
             
}
jsnbenz = JSON.stringify(benazmi);
$("jsnbenz").value = jsnbenz;

$("print").onclick = function()
{
     $("prform").submit();
}