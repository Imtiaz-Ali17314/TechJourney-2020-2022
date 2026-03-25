

studentArray=[
    {
        "name":"ali","roll":"56","class":"9th"
    },
    {
        "name":"akmal","roll":"57","class":"9th"
    },
    {
        "name":"waris","roll":"59","class":"9th"
    }
];
studentArray.forEach(e=>{
    $("addData").innerHTML = $("addData").innerHTML + "<td>"+e.name+"</td><td>"+e.roll+"</td><td>"+e.class+"</td>";
  
});

function $(id)
{
    return  document.getElementById(id);

}
//$("error").style.display ="none";


document.getElementById("sub").onclick =function(){


    student =[];
   if( $("name").value =="" ){

    $("error").style.display ="block";
    $("error2").style.display ="none";
    $("error3").style.display ="none";

   }else if(!isNaN($("name").value)){
    $("error2").style.display ="block";
    $("error").style.display ="none";
    $("error3").style.display ="none";
   }else if($("roll").value =="" )
   {
    $("error3").style.display ="block";
    $("error2").style.display ="none";
    $("error").style.display ="none";


   }else{
    $("error").style.display ="none";
    $("error2").style.display ="none";
    $("error3").style.display ="none";
    student.name = $("name").value;
    student.roll = $("roll").value;
    student.class = $("class").value;
 
    $("addData").innerHTML = $("addData").innerHTML + "<td>"+student.name+"</td><td>"+student.roll+"</td><td>"+student.class+"</td>";
    studentArray.push(student);
   }
    
   
}




$("search").onkeyup =function(){

    $("searchData").innerHTML ="";
    q = $("search").value;

   result =  studentArray.filter((e)=>e.name.indexOf(q) >=0 || e.roll ==q);

result.forEach(e => {

    $("searchData").innerHTML =  $("searchData").innerHTML + "<td>"+e.name+"</td><td>"+e.roll+"</td><td>"+e.class+"</td><td><input type='button' value='edit' id='edit'  name="+e.roll+"></td><td><input type='button' value='delete' id='delete'  name="+e.roll+"></td>";
    
});

document.addEventListener('click',function(e){
    if(e.target.id== 'edit'){
        studentArray.forEach(x=>{
            if(x.roll==e.target.name)
            {
                $("updateName").value = x.name;
                $("hiddenRollNo").value =x.roll; 
            }

        });
        

     }

    });



}
/*document.addEventListener('click',function(e){
    i=0;
    if(e.target.id== 'delete'){
    
        studentArray.forEach(x=>{
            if(x.roll==e.target.name)
            {
               delete studentArray[i];
            }
            i++;

        });
        

     }

    });*/




$("updateBtn").onclick = function(){

    studentArray.forEach(e=>{
        if(e.roll==$("hiddenRollNo").value)
        {
            e.name =$("updateName").value;
        }
    
       
    });

    $("updateName").value="";
    $("addData").innerHTML="";
    studentArray.forEach(e=>{
        $("addData").innerHTML = $("addData").innerHTML + "<td>"+e.name+"</td><td>"+e.roll+"</td><td>"+e.class+"</td>";
      
    });
    
}

