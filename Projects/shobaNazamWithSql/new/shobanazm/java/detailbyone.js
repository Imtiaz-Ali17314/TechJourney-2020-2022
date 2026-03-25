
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
        console.log(cs);
        e.name=cs[0].name;
        e.fathername=cs[0].fathername;
        e.class=cs[0].newclass;
    }


});


// Insert HTML

htmlData="";
$("tbody").innerHTML ="";
benazmi.forEach((a)=> {
    if(a.date == "" || a.date==null)
    {
        a.date = "-";
    }

    htmlData = htmlData + "<tr><td>"+ a.date + "</td><td>" + a.name + "</td><td>" + a.fathername +"</td><td>" + a.sid +"</td><td>" + a.class +"</td><td>" + a.bname +"</td><td>" + a.detail +"</td><td><img src='../images/e1.PNG' id='edit' name="+a.btid+ "><img src='../images/d1.PNG' id='delete' name="+a.btid+ "></td</tr>";
    
});
$("tbody").innerHTML =htmlData;

// search data by one
srhresult="";
jsnsres="";
count = 0;
$("sub").onclick = function()
{
    $("total").value ="";

    if($("fdate").value=="" && $("ldate").value=="" )
    {
        $("tbody").innerHTML =htmlData;
    }
    else
    {   
        htmlbyone="";
        fdate= $("fdate").value;
        ldate= $("ldate").value;
        if (fdate =="")
        {
            fdate = '1900-04-01';
        }
        if (ldate =="")
        {
            ldate = '3030-04-01';
            
        }
        srhresult = benazmi.filter((e)=>  e.date >= fdate && e.date <= ldate );

        
        srhresult.forEach(e => {
            count += 1;
            htmlbyone= htmlbyone +"<tr><td>"+ e.date + "</td><td>" + e.name + "</td><td>" + e.fathername +"</td><td>" + e.sid +"</td><td>" + e.class +"</td><td>" + e.bname +"</td><td>" + e.detail +"</td><td><img src='../images/e1.PNG' id='edit' name="+e.btid+ "><img src='../images/d1.PNG' id='delete' name="+e.btid+ "></td</tr>";
            
        });
        console.log(count);
        $("total").value = count;
        $("tbody").innerHTML= htmlbyone;
    } 

            //print

    jsnsres = JSON.stringify(srhresult);
    $("jsnsres").value =  jsnsres; 
        
}
   
    jsnbenz = JSON.stringify(benazmi);
    $("jsnbenz").value = jsnbenz;

    $("print").onclick = function()
    {
        
        $("prform").submit();
    }

        //  Edit

$("tbody").addEventListener('click', function(x){
    if(x.target.id == "edit")
    {
     
        benazmi.forEach((b)=>{
           
            if(b.btid == x.target.name)
            {
               window.location="../forms/editDFBO.php?btid="+b.btid+"&& sid="+b.sid;
            }
        });
    }
});

        //  Delete

$("tbody").addEventListener('click', function(x){
    if(x.target.id == "delete")
    {
        scode=x.target.name;
        $("alert").style.display='block';  

    }
});

document.addEventListener('click' , function (a)
{                                 
    if(a.target.id == 'true')
    {

        benazmi.forEach((b)=>{
           
            if(b.btid == scode)
            {
               window.location="../php/delete.php?btid="+b.btid+"&& sid="+b.sid;
            }
        });
    }
    if(a.target.id == 'false')
    {
        $("alert").style.display="none";
    }                                         
});