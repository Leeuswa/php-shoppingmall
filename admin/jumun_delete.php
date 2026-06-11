<?php
include "../common.php";

$id = $_REQUEST['id'];

$query1 = "DELETE FROM jumuns WHERE jumun_id = '$id'";
$result1 = mysqli_query($db, $query1);
if (!$result1) exit("에러: $query1");

$query2 = "DELETE FROM jumun WHERE id = '$id'";
$result2 = mysqli_query($db, $query2);
if (!$result2) exit("에러: $query2");

echo("<script>location.href='jumun.php';</script>");
?>