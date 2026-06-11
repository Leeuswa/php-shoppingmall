<?php


if($admin_id == $admin_id && $admin_pw == $admin_pw)
    {
        setcookie("cookie_id", "yes");
        echo("<script>location.href='member.php'</script>");
    }
    else{
        setcookie("cookie_id", "");
        echo("<script>location.href='index.html'</script>");
    }
?>