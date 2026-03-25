


 person = {firstName:"John", lastName:"Doe", age:46,height:5.7};



 student = [
    {
      "name": "ali",
      "fathername": "aslam",
      "roll": 7
    },
    {
        "name": "akmal",
        "fathername": "murad",
        "roll": 71
      },
      {
        "name": "ali",
        "fathername": "murad",
        "roll": 71
      }
    
    
    ];


    student.forEach(e => {
        if(e.name=="ali")
        {
            console.log(e.name + " " + e.fathername + " " +e.roll );

        }
    });



console.log(student[1].name);

newStudent =[];
newStudent2 =[];
newStudent["name"] =  " farhan";
newStudent["fathername"] = "salman";
newStudent["roll"] = "89";

newStudent2.name ="awais";
newStudent2.fathername ="ismaiel";
newStudent2.roll ="102";



student.push(newStudent);  
student.push(newStudent2);

student4 =[];
student4.name = "abbas"
student4.fathername = "Hassan"
student4.roll = "45"


student.push(student4);






student.forEach(e => {
  if(e.name == "abbas")
  {
    console.log(e.name + " " + e.fathername + " " + e.roll );
  }
    
  
   
});



studentData =  JSON.stringify( student ) ;