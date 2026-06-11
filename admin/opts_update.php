<?php
include "../common.php";

// 데이터 받기
$name = $_REQUEST["name"];      // 변경할 소옵션 이름
$id1 = $_REQUEST["id1"];        // 수정할 소옵션의 id (opts 테이블의 PK)
$id = $_REQUEST["id"];          // 부모 옵션 id (opt 테이블의 id)

// 쿼리 실행
$sql = "UPDATE opts SET name='$name' WHERE id=$id1";
$result = mysqli_query($db, $sql);

// 오류 처리
if (!$result) exit("에러: $sql");

// 수정 후 소옵션 리스트 페이지로 이동
echo("<script>location.href='opts.php?id=$id'</script>");
?>
