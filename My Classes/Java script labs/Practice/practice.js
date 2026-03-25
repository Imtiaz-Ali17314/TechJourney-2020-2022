

student  = [
    {
        name:"ali" , fathername: "aslam" , roll: 12
    },
    {
        name:"farhan" , fathername: "akmal" , roll: 12
    }
];



student1 = [


    {
    "name" : "wajid" , 
    "fathername" : "alam" , 
    "roll" : 45
    },
    {
        "name" : "hamza" , 
        "fathername" : "shahid" , 
        "roll" : 62
    },
    {
        "name" : "wajid" , 
        "fathername" : "rasheed" , 
        "roll" : 87
    }
];




student2 = [];
student3 = [];
student4 = [];



student2.name = "wajid";
student2.fathername = "baqir";
student2.roll = "56";



student3.name = "wajid";
student3.fathername = "jaffar";
student3.roll = "23";




student4.name = "naeem";
student4.fathername = "hassan";
student4.roll = "95";



student1.push(student2);
student1.push(student3);
student1.push(student4);

student1.forEach(e => {

    if(e.roll == 56)
    {
        e.name = "hamid";
    }
});

student1.forEach(e => {
    if(e.name == "wajid")

    console.log( e.name + " " + e.fathername + " " + e.roll );
    
});