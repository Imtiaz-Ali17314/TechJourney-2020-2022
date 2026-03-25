

for(a=1; a<=10; a++)
{
    for(b=1; b<=a; b++)
    {
        document.write("&nbsp");
    }
    for(c=10; c>=a; c--)
    {
        document.write("*");
    }
  
    document.write("<br>");
    
}