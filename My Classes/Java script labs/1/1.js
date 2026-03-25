document.getElementById("btn").onclick = function()
{
    one = parseInt(document.getElementById("one").value);
    two = parseInt(document.getElementById("two").value);
    choice = document.getElementById("choice").value;
    if(choice=="+")
    {
        result = document.getElementById("res").value = one + two;
        alert(document.getElementById("res").value);
    }
    if(choice=="-")
    {
        result = document.getElementById("res").value = one - two;
        alert(document.getElementById("res").value);

    }
    if(choice=="*")
    {
        result = document.getElementById("res").value = one * two;
        alert(document.getElementById("res").value);
    }
    if(choice=="/")
    {
        result = document.getElementById("res").value = one / two;
        alert(document.getElementById("res").value);
    }
}