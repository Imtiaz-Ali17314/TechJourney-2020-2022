class1 = [
    {"name":"sajid" , "roll":"25" , "class":"1"},
    {"name":"basit" , "roll":"48" , "class":"1"},
    {"name":"azhar", "roll":"36" , "class":"1"},
    {"name":"irfan shah", "roll":"2" , "class":"1"}
];

function refreshData(){
    $("addData").innerHTML="";
    class1.forEach(e => {
        $("addData").innerHTML= $("addData").innerHTML + "<tr><td>" + e.name + "</td><td>" + e.roll + "</td><td>" + e.class + "</td></tr>";
     });
}

refreshData();

function $(id)
{
    return document.getElementById(id);
}

$("add").onclick = function ()
{
  


    $("error").style.display = "none";
    $("error1").style.display = "none";
    $("error2").style.display = "none";


  

    classData = [];

    if ($("name").value == "")
    {
        $("error").style.display = "block";
        $("error1").style.display = "none";
        $("error2").style.display = "none";
    }

    else if (!isNaN($("name").value))
    {
        $("error1").style.display = "block";
        $("error").style.display = "none";
        $("error2").style.display = "none"; 
        
    }

    else if($("roll").value == "")
    {
        $("error2").style.display = "block";
        $("error").style.display = "none";
        $("erro1").style.display = "none";
       
    }

    else
    {
        classData.name = $("name").value;
        classData.roll = $("roll").value;
        classData.class = $("class").value;

        $("addData").innerHTML= $("addData").innerHTML + "<tr><td>" + classData.name + "</td><td>" + classData.roll + "</td><td>" + classData.class + "</td></tr>";
        class1.push(classData);

        $("name").value = "";
        $("roll").value = "";
        $("class").value = "";

    }
    
}

$("search").onkeyup = function ()
{
    $("searchData").innerHTML = "";
    a= $("search").value;
    r= class1.filter((e)=> e.name.indexOf(a) >= 0 || e.roll == a);

    r.forEach(e => {
        $("searchData").innerHTML = $("searchData").innerHTML +  "<td>" + e.name + "</td><td>" + e.roll + "</td><td>" + e.class + "</td><td><input type='button' id='edit' name="+e.roll+" value='edit'><input type='button' id='delete' name="+e.roll+" value='delete'></td>";
    });
}

$("searchData").addEventListener("click", function(e){
   if (e.target.id == "edit")
   {
         class1.forEach((x)=> {
             if(x.roll == e.target.name)
             {
                 $("editName").value = x.name; 
                 $("hidden").value = x.roll;
             }
         });
   } 
});

$("ok").onclick =function()
{  

    n=$("editName").value;
    class1.forEach((a)=> {
      if(a.roll == $("hidden").value)
      {
          a.name = n;
      }
    });

    refreshData();
    $("editName").value="";
}

$("searchData").addEventListener("click" , function(e){
    if (e.target.id == "delete")
    {
        for([key , value] of Object.entries(class1))
        {
            if (value.roll == e.target.name)
            {
                delete class1[key];
                refreshData();
            }
        }
    }
});