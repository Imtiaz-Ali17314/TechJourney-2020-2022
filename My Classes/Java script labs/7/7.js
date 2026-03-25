
document.getElementById("btn").onclick = function()
{
    a = document.getElementById("one").value;
    if(a=="a" || a=="e" || a=="i" || a=="o" || a=="u")
    {
        document.getElementById("res").value="vovel";
    }
    else
    {
        document.getElementById("res").value="not vovel";
    }

}