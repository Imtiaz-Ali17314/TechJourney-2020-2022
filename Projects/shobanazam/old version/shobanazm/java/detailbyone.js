
function $(id) 
{
    return document.getElementById(id);    
}

arr=0;

$("sub").onclick = function()
{
        var sid = $("hidsid").value;
        var fdate = $("fdate").value;
        var ldate = $("ldate").value;
        var xhttp = new XMLHttpRequest();
        //location.href ="../php/searchwithajax.php?fdate="+fdate+"&ldate="+ldate+"& sid="+sid;
        xhttp.open("GET", "../php/searchwithajax.php?fdate="+fdate+"&ldate="+ldate+"& sid="+sid, true);
        xhttp.send();
        xhttp.onreadystatechange = function()
        {
            if(xhttp.readyState == 4 && xhttp.status == 200 )
            {
                arr = JSON.parse(xhttp.responseText);
                $("tbody").innerHTML = "";
                str="";
                arr.forEach(e => 
                {
                    str  += "<tr><td>"+e.date+"</td><td>"+e.name+"</td><td>"+e.fathername+"</td><td>"+e.code+"</td><td>"+e.class+"</td><td>"+e.benazmi+"</td><td>"+e.detail+"</td><td><i class='far fa-edit' id='edit##"+e.btid+"##"+e.sid+"' style='height:20px; color:#ff9000; margin:0 10 0 0;'></i><i class='far fa-trash-alt' id='delete##"+e.btid+"##"+e.sid+"' style='height:20px; color:#f33d3d; margin:0 10 0 0;'></i></td></tr>";
                });
                $("tbody").innerHTML =str;
            }
        }
    
}



fullId="";
btid="";
sid="";


$("tbody").addEventListener("click", function(e){
    fullId = e.target.id.split("##") ;
        if(fullId[0] == 'edit')
        {  
            location.href="edit.php?btid="+fullId[1]+"&sid="+fullId[2];
        }
        if(fullId[0] == 'delete')
        {
            $("alert").style.display='block';
            btid=fullId[1];
            sid=fullId[2];
        }
        });
        
        
        
document.addEventListener('click' , function (a)
{
                                     
    if(a.target.id == 'true')
    {
        window.location="../php/delete.php?btid="+fullId[1]+"&sid="+fullId[2];
    }
    if(a.target.id == 'false')
    {
        $("alert").style.display="none";
    }
                                       
                                            
});