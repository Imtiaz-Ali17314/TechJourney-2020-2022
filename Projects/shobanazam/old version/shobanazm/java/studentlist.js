

    function $(id) 
    {
        return document.getElementById(id);    
    }

    benazmi = <?php echo $jsonbenz ?>;

    $("searchbtn").onclick = function()
    {
        if($("byall").value == "")
        {
            $("byall").focus();                          
        }
        else
        {
            $("form").submit();
        }
    }

    $("sub").onclick = function()
    {
        if($("fdate").value=="" && $("ldate").value=="" && $("name").value=="" && $("fathername").value=="" && $("code").value=="" && $("class").value=="" )
        {                                   
            $("fdate").focus();                                
        }
        else
        {
            $("form1").submit();
        }                  
    }

    document.addEventListener('click' , function (a)
    {        
        if(a.target.id == 'true')
        {
            window.location="../php/deletestu.php?btid="+fullId[1]+"&& sid="+fullId[2];
        }
        if(a.target.id == 'false')
        {
            $("alert").style.display="none";
        }                            
    });