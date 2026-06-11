<?php
 
 

 $name =$_REQUEST["name"];

 setcookie("cookie_value",$name);

 echo("<script>location.herf='cookie_view.php'</script>");




?>