document.getElementById("btn").onclick = function()
{
    a = parseInt(document.getElementById("one").value);

   
    document.getElementById("res").value = 3.14*a*a ;
    alert(document.getElementById("res").value)

}