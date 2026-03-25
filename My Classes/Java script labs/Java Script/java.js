function $(id)
{
    return document.getElementById(id);
}

StudentArray = [
    {"name":"Ali" , "roll":"15" , "class":"7th"},
    {"name":"Basit" , "roll":"22" , "class":"9th"},
    {"name":"Arif" , "roll":"2" , "class":"6th"}
];
StudentArray.forEach(e => {
    $("addData").innerHTML = $("addData").innerHTML+ "<td>"+e.name+"</td><td>"+e.roll+"</td><td>"+e.class+"</td>";
    
});


$("sub").onclick = function ()
{
    student = [];
    if ( $("name").value=="" )
    {
        $("error1").style.display ="block";
        $("error2").style.display ="none";
        $("error3").style.display ="none";
    }
    else if ( !isNaN ( $("name").value ) )
    {
        $("error1").style.display ="none";
        $("error2").style.display ="block";
        $("error3").style.display ="none";
    }
    else if ( $("roll").value =="")
    {
        $("error1").style.display ="none";
        $("error2").style.display ="none";
        $("error3").style.display ="block";
    }
    else
    {
        $("error1").style.display ="none";
        $("error2").style.display ="none";
        $("error3").style.display ="none";



        student.name = $("name").value;
        student.roll = $("roll").value;
        student.class =$("class").value;

        $("addData").innerHTML = $("addData").innerHTML +  "<td>"+student.name+"</td><td>"+student.roll+"</td><td>"+student.class+"</td>";
        StudentArray.push(student);
    }
 
    
}
