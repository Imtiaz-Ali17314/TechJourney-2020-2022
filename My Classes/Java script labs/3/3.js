document.getElementById("btn").onclick = function()
{
    a = parseInt(document.getElementById("one").value);
    b = parseInt(document.getElementById("two").value);

   
    document.getElementById("res").value = a%b ;
    alert(document.getElementById("res").value)

}