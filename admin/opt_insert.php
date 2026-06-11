<?php
include "../common.php"; 

$name = $_REQUEST["name"];



$sql = "INSERT INTO opt (name) 
        VALUES('$name')";


$result = mysqli_query($db, $sql);
if (!$result) {
    die("쿼리 오류: " . mysqli_error($db)); 
}

echo "<script>location.href='opt.php'</script>";
?>
