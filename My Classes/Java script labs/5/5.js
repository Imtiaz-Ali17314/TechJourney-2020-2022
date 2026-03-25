document.getElementById("btn").onclick = function()
{
    a = parseInt(document.getElementById("one").value);
    if(a%2==0)
    {
        document.getElementById("res").value = "even" ;
        alert(document.getElementById("res").value)
    }
    else
    {
        document.getElementById("res").value = "odd" ;
        alert(document.getElementById("res").value)
    }

   
    

}