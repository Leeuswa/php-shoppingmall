<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
include "../common.php";

// 1. ID 받아오기
$id = $_REQUEST["id"] ?? 0;
if (!$id) {
    echo "<script>alert('삭제할 상품 ID가 없습니다.'); history.back();</script>";
    exit;
}

// 2. 기존 이미지 파일 정보 조회
$sql = "SELECT image1, image2, image3 FROM product WHERE id = $id";
$result = mysqli_query($db, $sql);
if (!$result) exit("쿼리 오류: $sql");

$row = mysqli_fetch_array($result);

// 3. 이미지 파일 삭제
for ($i = 1; $i <= 3; $i++) {
    $filename = $row["image$i"];
    if ($filename && file_exists("../product/$filename")) {
        unlink("../product/$filename");
    }
}

// 4. DB에서 상품 삭제
$sql = "DELETE FROM product WHERE id = $id";
$result = mysqli_query($db, $sql);
if (!$result) exit("삭제 오류: $sql");

// 5. 완료 후 목록으로 이동
echo "<script>location.href='product.php';</script>";
?>
