studenArray = [
    {
        "name": "kamran" , "roll" : "45" , "class" : "9th"
    },
    {
        "name": "mujtaba" , "roll" : "46" , "class" : "9th"
    },
    {
        "name": "arif" , "roll" : "47" , "class" : "7th"
    }
];

function   refreshData(){
        
    studenArray.forEach( e=> {
            $("addData").innerHTML =  $('addData').innerHTML + "<tr><td>"+e.name+ "</td><td>" +e.roll +"</td><td>"+ e.class +"</td></tr>";   
        });

}

refreshData();


function $(id)
{
    return document.getElementById(id);
}

$("sub").onclick = function ()
{
    
    student = [];

  

    if ( $("name").value == "" )
    {
        $("error").style.display = "block"; 
        $("error1").style.display = "none";
        $("error2").style.display = "none";
    }
    else if(! isNaN ($ ("name").value))
    {
        $("error").style.display = "none";
        $("error1").style.display = "block";
        $("error2").style.display = "none";  
    }
    else if ($ ("roll").value == "")
    {
        $("error").style.display = "none";
        $("error1").style.display = "none";  
        $("error2").style.display = "block";  
    }
    else
    {
        $("error").style.display = "none";


        student.name = $("name").value;
        student.roll = $("roll").value;
        student.class = $("class").value;


        $("addData").innerHTML = $("addData").innerHTML + "<td>"+ student.name+ "</td><td>" +student.roll +"</td><td>"+ student.class +"</td>";
        studenArray.push(student);
        $("name").value ="";
        $("roll").value ="";
        $("class").value ="";

 
    
    }
  
}

$("search").onkeyup = function ()
{
    $("searchData").innerHTML="";
    query = $("search").value;
   result = studenArray.filter( (e)=> e.name.indexOf(query) >=0 || e.roll == query );

   console.log(result);

  // studenArray.filter( (e)=> e.name.indexOf(query) >= 0 || e.roll == query);

    result.forEach(e=> {
        $("searchData").innerHTML =  $("searchData").innerHTML + "<td >"+e.name+ "</td><td>" +e.roll +"</td><td>"+ e.class +"</td><td><input type = 'button' value = 'edit' id= 'edit' name ="+e.roll+"></td>";   
    });

    

    document.getElementById("searchData").addEventListener("click",function(e){
        if(e.target.id=="edit")
        {
            studenArray.forEach((c)=>{
                if(c.roll==e.target.name)
                {
                   $("updateName").value= c.name;
                   $("hidName").value= c.roll;

                }
            });
        }
        
    });
    $("update").onclick = function (){

                       newName=  $("updateName").value;
                       studenArray.forEach(e=>{
                            if(e.roll== $("hidName").value){
                                e.name=newName;
                            }
                       });
                       $("addData").innerHTML="";
                       refreshData();

                       
    }
    document.addEventListener('click' , function(e){
        if (e.target.id == "delete")
        {
            for ( [key, value] of Object.entries(studentArray)) {
                if( value.roll == e.target.name)
                {
                    delete studentArray[key];
                    refreshData();
                }
              }
    
             
           
        }
    });
    
  


}
