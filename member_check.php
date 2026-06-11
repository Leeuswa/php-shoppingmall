<?php
include "common.php";

$uid = $_REQUEST["uid"];
$pwd = $_REQUEST["pwd"];

$sql = "SELECT * FROM member WHERE uid='$uid' AND pwd='$pwd'";
$result = mysqli_query($db, $sql);
$count = mysqli_num_rows($result);

if ($count > 0) {
    $row = mysqli_fetch_array($result);

    setcookie("cookie_id", $row["uid"], time() + 3600, "/");  // 로그인 이름용
setcookie("cookie_no", $row["id"], time() + 3600, "/");   // DB 저장용

    echo("<script>location.href='index.html';</script>");
    exit;
}

// 로그인 실패 시
echo("<script>location.href='member_login.php';</script>");
exit;
?>
