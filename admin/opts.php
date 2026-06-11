<?php
include "../common.php";

$id = $_REQUEST["id"] ?? 0;
$id = (int)$id; 

$sql1 = "SELECT * FROM opt WHERE id = $id";
$result1 = mysqli_query($db, $sql1);
$row1 = mysqli_fetch_array($result1);


$sql2 = "SELECT * FROM opts WHERE opt_id = $id ORDER BY id ASC";
$result2 = mysqli_query($db, $sql2);
$count = mysqli_num_rows($result2);
?>

<!doctype html>
<html lang="kr">
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>INDUK Mall</title>
   <link href="../css/bootstrap.min.css" rel="stylesheet">
   <link href="../css/admin-style.css" rel="stylesheet">
   <link href="../css/my.css" rel="stylesheet">
   <script src="../js/jquery-3.7.1.min.js"></script>
   <script src="../js/bootstrap.bundle.min.js"></script>
   <script src="../js/my.js"></script>
</head>
<body>

<div class="container">
<script>document.write(admin_menu());</script>

<form name="form1">
<input type="hidden" name="id" value="<?= $id ?>">

<div class="row mx-1 justify-content-center">
   <div class="col-sm-10" align="center">

   <h4 class="m-0">소옵션</h4>

   <div class="row myfs13">
      <div class="col" align="left" style="padding-top:8px">
         &nbsp;옵션명 : <font color="red"><?= htmlspecialchars($row1["name"]) ?></font>
      </div>
      <div class="col" align="right">
         <a href="opts_new.php?id=<?= $id ?>" class="btn btn-sm mycolor1 myfs12">소옵션 추가</a>&nbsp;
      </div>
   </div>

   <table class="table table-sm table-bordered table-hover my-1">
      <tr class="bg-light">
         <td width="25%">소옵션 번호</td>
         <td>소옵션명</td>
         <td width="25%">수정 / 삭제</td>
      </tr>

      <?php if ($count > 0) {
         while ($row2 = mysqli_fetch_array($result2)) { ?>
            <tr>
               <td><?= $row2["id"] ?></td>
               <td><?= htmlspecialchars($row2["name"]) ?></td>
               <td>
                  <a href="opts_edit.php?id=<?= $id ?>&id1=<?= $row2["id"] ?>" class="btn btn-sm mybutton-blue">수정</a>
                  <a href="opts_delete.php?id=<?= $id ?>&id1=<?= $row2["id"] ?>" class="btn btn-sm mybutton-red"
                     onclick="return confirm('삭제할까요 ?');">삭제</a>
               </td>
            </tr>
      <?php }
      } else { ?>
         <tr><td colspan="3" class="text-center">등록된 소옵션이 없습니다.</td></tr>
      <?php } ?>
   </table>

   <a href="opt.php" class="btn btn-sm btn-outline-dark my-2">돌아가기</a>

   </div>
</div>
</div>

</body>
</html>
