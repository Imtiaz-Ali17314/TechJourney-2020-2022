
myClass = [
    {"name": "ali" , "roll" : "15" , "class" : "1"},
    {"name": "asad" , "roll" : "14" , "class" : "1"},
    {"name": "jabir" , "roll" : "13" , "class" : "1"},
    {"name": "kumail" , "roll" : "17" , "class" : "1"},
    {"name": "raza" , "roll" : "12" , "class" : "1"}
];


 function $(id)
{
    return document.getElementById(id);
}

function refreshData()
{
    $("addData").innerHTML = "";
    myClass.forEach(e => {
        $("addData").innerHTML = $("addData").innerHTML + "<td>"+e.name+"</td><td>"+e.roll+"</td><td>"+e.class+"</td>"; 
    })   
}

refreshData();

$("add").onclick = function()
{
    fellos =[];

    if($("name").value == "")
    {
        $("error").style.display = "block";
        $("error1").style.display = "none";
        $("error2").style.display = "none";
    }
    else if(!isNaN($("name").value))
    {
        $("error1").style.display = "block";
        $("error").style.display = "none";
        $("error2").style.display = "none";
    }
    else if($("roll").value == "")
    {
        $("error2").style.display = "block";
        $("error").style.display = "none";
        $("error1").style.display = "none";
    }
    else
    {
        $("error").style.display = "none";
        $("error1").style.display = "none";
        $("error2").style.display = "none";


        fellos.name = $("name").value;
        fellos.roll = $("roll").value;
        fellos.class = $("class").value;
    
        $("addData").innerHTML = $("addData").innerHTML + "<td>"+fellos.name+"</td><td>"+fellos.roll+"</td><td>"+fellos.class+"</td>";
        myClass.push(fellos);

        $("name").value="";
        $("roll").value="";
        $("class").value="";
    }
       
}

$("search").onkeyup = function(){
    
    $("searchData").innerHTML = "";
    search = $("search").value;
    result = myClass.filter((e)=> e.name.indexOf(search)>=0 || e.roll == search)
    
    result.forEach(e => {
        $("searchData").innerHTML = $("searchData").innerHTML + "<td>"+e.name+"</td><td>"+e.roll+"</td><td>"+e.class+"</td><td><input type='button' id='edit' name="+e.roll+" value = 'edit'><input type='button' id='delete' name="+e.roll+" value = 'delete'></td>"; 
    
    });
}

$("searchData").addEventListener("click" , function(e){
    if (e.target.id == "edit")
    {
        myClass.forEach((x) => {
            if(x.roll == e.target.name)
            {
                $("eidtName").value = x.name;
                $("hidData").value = x.roll;
            }
        });
    }

});

$("ok").onclick = function()
{
    myClass.forEach((e) => {
        if(e.roll == $("hidData").value)
        {
            if($("eidtName").value == "")
            {
                $("error3").style.display = "block";
            }
            else
            {
                $("error3").style.display = "none";
                e.name = $("eidtName").value;
                refreshData();
                
            }
           
        }
    });

}

$("searchData").addEventListener("click" , function(e){
    if (e.target.id == "delete")
    {
        for ([key , value] of Object.entries(myClass))
        {
            if (value.roll == e.target.name)
            {
                delete myClass[key];
                refreshData();
            }
        }
    }

});



