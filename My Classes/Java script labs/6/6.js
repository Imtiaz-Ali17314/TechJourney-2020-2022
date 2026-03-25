document.getElementById("btn").onclick = function()
{
    a = parseInt(document.getElementById("one").value);
    b = parseInt(document.getElementById("two").value);
    c = parseInt(document.getElementById("three").value);
    document.getElementById("res").value;
    if(a>b)
    {
        if(a>c)
        {
            
        document.getElementById("res").value = "a" ;
        alert(document.getElementById("res").value)
        }
    }
    if(b>a)
    {
        if(b>c)
        {

            document.getElementById("res").value = "b" ;
            alert(document.getElementById("res").value)
        }
    }
    if(c>a)
    {
        if(c>b)
        {

            document.getElementById("res").value = "c" ;
            alert(document.getElementById("res").value)
        }
    }

   
    

}