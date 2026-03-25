document.getElementById("btn").onclick = function()
{
    a = parseInt(document.getElementById("one").value);
    b = parseInt(document.getElementById("two").value);
    c = parseInt(document.getElementById("three").value);
    d = parseInt(document.getElementById("four").value);
    e = parseInt(document.getElementById("five").value);
    f = parseInt(document.getElementById("six").value);
    sum = a+b+c+d+e+f;
    document.getElementById("res").value = sum/6 ;
    alert(document.getElementById("res").value)

}