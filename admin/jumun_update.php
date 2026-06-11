<?php
include "../common.php";

$id = $_REQUEST['id'];
$state = $_REQUEST['state'];
$page = $_REQUEST['page'] ?? 1;
$sel1 = $_REQUEST['sel1'] ?? "";
$sel2 = $_REQUEST['sel2'] ?? "";
$text1 = $_REQUEST['text1'] ?? "";
$day1 = $_REQUEST['day1'] ?? "";
$day2 = $_REQUEST['day2'] ?? "";

$query = "UPDATE jumun SET state=$state WHERE id='$id'";
$result = mysqli_query($db, $query);
if (!$result) exit("에러: $query");

// 검색 조건 및 페이지 유지한 채로 다시 돌아감
echo "<script>location.href='jumun.php?page=$page&sel1=$sel1&sel2=$sel2&text1=$text1&day1=$day1&day2=$day2';</script>";
?>