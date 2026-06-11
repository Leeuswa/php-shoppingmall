<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

include "../common.php"; 

$opt_id = $_REQUEST["id"] ?? 0;
$name = mysqli_real_escape_string($db, $_REQUEST["name"] ?? "");



$sql = "INSERT INTO opts (opt_id, name) VALUES ($opt_id, '$name')";
$result = mysqli_query($db, $sql);

if (!$result) {
    exit("소옵션 등록 오류: " . mysqli_error($db));
}

echo "<script>location.href='opts.php?id=$opt_id';</script>";
?>
