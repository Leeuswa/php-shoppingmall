<?php
// 쿠키 삭제 (유효 기간을 과거로 설정)
setcookie("cookie_no", "", time() - 3600, "/");
setcookie("cookie_id", "", time() - 3600, "/");

// index.html로 이동
echo "<script>location.href='index.html';</script>";
exit;
?>
