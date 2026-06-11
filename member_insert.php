<?php
include "common.php"; // DB 연결

// 입력값 가져오기 (SQL 인젝션 방지)
$name = $_REQUEST["name"];
$tel1 = mysqli_real_escape_string($db, $_REQUEST["tel1"]);
$tel2 = mysqli_real_escape_string($db, $_REQUEST["tel2"]);
$tel3 = mysqli_real_escape_string($db, $_REQUEST["tel3"]);
$uid = $_REQUEST["uid"];
$pwd = $_REQUEST["pwd"];
$zip = $_REQUEST["zip"];
$birthday1 = $_REQUEST["birthday1"];
$birthday2 = $_REQUEST["birthday2"];
$birthday3 = $_REQUEST["birthday3"];
$juso = $_REQUEST["juso"];
$email = $_REQUEST["email"];
$gubun = $_REQUEST["gubun"];

// 전화번호 합치기 (하이픈 없이 11자리)
$tel = sprintf("%-3s%-4s%-4s",$tel1,$tel2,$tel3);


// 전화번호 길이 검사 (정확히 11자)
if (strlen($tel) !== 11) {
    die("전화번호 형식 오류: " . $tel);
}

// 생일 합치기 (YYYY-MM-DD 형식)
if (checkdate($birthday2, $birthday3, $birthday1)) {
    $birthday = sprintf("%04d-%02d-%02d", $birthday1, $birthday2, $birthday3);
} else {
    die("유효하지 않은 생년월일입니다.");
}


// SQL 실행
$sql = "INSERT INTO member (uid, pwd, name, tel, zip, juso, email, birthday,gubun) 
        VALUES ('$uid', '$pwd', '$name', '$tel', '$zip', '$juso', '$email', '$birthday', 0)";

// 쿼리 실행 및 오류 메시지 출력
$result = mysqli_query($db, $sql);
if (!$result) {
    die("쿼리 오류: " . mysqli_error($db)); // SQL 오류 메시지 출력
}

// 성공 시 페이지 이동
echo "<script>location.href='member_joinend.php'</script>";
?>
