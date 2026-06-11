<!---------------------------------------------------------------------------------------------
   member_update.php
---------------------------------------------------------------------------------------------->
<?
    include "common.php";
    
    $id = $_COOKIE["cookie_id"] ?? ""; 
    $name = $_REQUEST["name"];
    $tel = sprintf("%-3s%-4s%-4s", $_REQUEST["tel1"], $_REQUEST["tel2"], $_REQUEST["tel3"]);
    $zip = $_REQUEST["zip"];
    $juso = $_REQUEST["juso"];
    $email = $_REQUEST["email"];
    $birthday = sprintf("%04d-%02d-%02d", $_REQUEST["birthday1"], $_REQUEST["birthday2"], $_REQUEST["birthday3"]);
    $pwd1 = $_REQUEST["pwd1"]; // 새로운 비밀번호

    if (!empty($pwd1)) {
        $sql = "UPDATE member SET 
                    pwd='$pwd1', 
                    name='$name', 
                    tel='$tel', 
                    zip='$zip', 
                    juso='$juso', 
                    email='$email', 
                    birthday='$birthday' 
                WHERE id=$id";
    } else {
        $sql = "UPDATE member SET 
                    name='$name', 
                    tel='$tel', 
                    zip='$zip', 
                    juso='$juso', 
                    email='$email', 
                    birthday='$birthday' 
                WHERE id=$id";
    }

    $result = mysqli_query($db, $sql);
    if (!$result) exit("에러: $sql");

    echo("<script>location.href='index.html'</script>");
?>
