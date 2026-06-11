<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "../common.php";

$id = $_REQUEST["id"];
$sql = "SELECT * FROM product WHERE id=$id";
$result = mysqli_query($db, $sql);
if (!$result) exit("에러: $sql");
$row = mysqli_fetch_array($result);
$regday = substr($row["regday"], 0, 10); 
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
   <script> document.write(admin_menu()); </script>

   <form name="form1" method="post" action="product_update.php" enctype="multipart/form-data">
   <input type="hidden" name="id" value="<?= $id ?>">
   <div class="row mx-1 justify-content-center">
      <div class="col" align="center">

         <h4 class="m-0 mb-3">제품</h4>

         <table class="table table-sm table-bordered myfs12 m-0">
            <tr>
               <td width="15%" class="bg-light">상품분류</td>
               <td align="left" class="ps-2">
                  <select name="menu" class="form-select form-select-sm bg-light myfs12" style="width:150px">
                     <?php
                     for ($i = 0; $i < $n_menu; $i++) {
                        $tmp = ($i == $row["menu"]) ? "selected" : "";
                        echo("<option value='$i' $tmp>$a_menu[$i]</option>");
                     }
                     ?>
                  </select>
               </td>
            </tr>
            <tr><td class="bg-light">상품코드</td><td align="left" class="ps-2"><input type="text" name="code" value="<?= $row["code"] ?>" class="form-control form-control-sm" style="width:200px"></td></tr>
            <tr><td class="bg-light">상품명</td><td align="left" class="ps-2"><input type="text" name="name" value="<?= $row["name"] ?>" class="form-control form-control-sm" style="width:400px"></td></tr>
            <tr><td class="bg-light">제조사</td><td align="left" class="ps-2"><input type="text" name="coname" value="<?= $row["coname"] ?>" class="form-control form-control-sm" style="width:200px"></td></tr>
            <tr><td class="bg-light">판매가</td><td align="left" class="ps-2"><div class="d-flex align-items-center"><input type="text" name="price" value="<?= $row["price"] ?>" class="form-control form-control-sm me-2" style="width:150px"><span>원</span></div></td></tr>

           
            <tr>
               <td class="bg-light">옵션</td>
               <td align="left" class="ps-2">
                  <div class="d-inline-flex">
                     <select name="opt1" class="form-select form-select-sm bg-light myfs12 me-2" style="width:100px">
                        <option value="0">옵션 선택</option>
                        <?php
                        $res1 = mysqli_query($db, "SELECT * FROM opt ORDER BY id");
                        while ($opt1 = mysqli_fetch_array($res1)) {
                           $sel = ($row["opt1"] == $opt1["id"]) ? "selected" : "";
                           echo "<option value='{$opt1['id']}' $sel>{$opt1['name']}</option>";
                        }
                        ?>
                     </select>
                     <select name="opt2" class="form-select form-select-sm bg-light myfs12 me-2" style="width:100px">
                        <option value="0">옵션 선택</option>
                        <?php
                        $res2 = mysqli_query($db, "SELECT * FROM opt ORDER BY id");
                        while ($opt2 = mysqli_fetch_array($res2)) {
                           $sel = ($row["opt2"] == $opt2["id"]) ? "selected" : "";
                           echo "<option value='{$opt2['id']}' $sel>{$opt2['name']}</option>";
                        }
                        ?>
                     </select>
                  </div>
               </td>
            </tr>

            <tr><td class="bg-light">제품설명</td><td align="left" class="ps-2"><textarea name="contents" rows="5" class="form-control form-control-sm myfs12" style="width:500px"><?= $row["contents"] ?></textarea></td></tr>
            <tr><td class="bg-light">상품상태</td><td align="left" class="ps-2">
               <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="status" value="1" <?= $row["status"]==1 ? "checked" : "" ?>><label class="form-check-label">판매중</label></div>
               <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="status" value="2" <?= $row["status"]==2 ? "checked" : "" ?>><label class="form-check-label">판매중지</label></div>
               <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="status" value="3" <?= $row["status"]==3 ? "checked" : "" ?>><label class="form-check-label">품절</label></div>
            </td></tr>
            <tr><td class="bg-light">아이콘</td><td align="left" class="ps-2">
               <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="icon_new" value="1" <?= $row["icon_new"] ? "checked" : "" ?>><label class="form-check-label">New</label></div>
               <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="icon_hit" value="1" <?= $row["icon_hit"] ? "checked" : "" ?>><label class="form-check-label">Hit</label></div>
               <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="icon_sale" value="1" <?= $row["icon_sale"] ? "checked" : "" ?>><label class="form-check-label">Sale</label></div>
               &nbsp;할인율: <input type="text" name="discount" value="<?= $row["discount"] ?>" class="form-control form-control-sm d-inline-block" style="width:50px"> %
            </td></tr>
            <tr><td class="bg-light">등록일</td><td align="left" class="ps-2"><input type="date" name="regday" value="<?= $regday ?>" class="form-control form-control-sm" style="width:150px"></td></tr>
            <tr>
               <td class="bg-light">이미지<br>(삭제할 그림 체크)</td>
               <td align="left" class="ps-2">
<?php
for ($i = 1; $i <= 3; $i++) {
   $img = $row["image$i"];
   echo "<div class='d-flex align-items-center mb-2'>";
   if ($img) echo "<img src='../product/$img' width='60' class='me-2'>";
   echo "<div><label class='form-check-label'>이미지$i: <input type='checkbox' name='checkno$i' value='1'> $img</label><br>";
   echo "<input type='file' name='image$i' class='form-control form-control-sm my-1' style='width:300px;'>";
   echo "<input type='hidden' name='imagename$i' value='$img'></div></div>";
}
?>
               </td>
            </tr>
         </table>

         <div class="mt-3">
            <a href="javascript:form1.submit();" class="btn btn-sm btn-dark text-white">&nbsp;저 장&nbsp;</a>&nbsp;
            <a href="javascript:history.back();" class="btn btn-sm btn-outline-dark">&nbsp;돌아가기&nbsp;</a>
         </div>

      </div>
   </div>
   </form>
</div>

</body>
</html>
