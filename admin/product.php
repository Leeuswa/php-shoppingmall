<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
include "../common.php";

// 초기화
$sel1 = $_REQUEST["sel1"] ?? 0;
$sel2 = $_REQUEST["sel2"] ?? 0;
$sel3 = $_REQUEST["sel3"] ?? 0;
$sel4 = $_REQUEST["sel4"] ?? 1;
$text1 = $_REQUEST["text1"] ?? "";

$s = [];
$k = 0;
if ($sel1 != 0) $s[$k++] = "status=$sel1";
if ($sel2 == 1) $s[$k++] = "icon_new=1";
if ($sel2 == 2) $s[$k++] = "icon_hit=1";
if ($sel2 == 3) $s[$k++] = "icon_sale=1";
if ($sel3 != 0) $s[$k++] = "menu=$sel3";
if ($text1) {
    if ($sel4 == 1) $s[$k++] = "name like '%$text1%'";
    if ($sel4 == 2) $s[$k++] = "code like '%$text1%'";
}

$tmp = ($k > 0) ? " where " . implode(" and ", $s) : "";
$sql = "select * from product $tmp order by name";
$args = "sel1=$sel1&sel2=$sel2&sel3=$sel3&sel4=$sel4&text1=$text1";

// 페이징
$result = mypagination($sql, $args, $count, $pagebar);
?>

<!doctype html>
<html lang="kr">
<head>
    <meta charset="utf-8">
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

<script>
function search_clear() {
    form1.sel1.value = "0";
    form1.sel2.value = "0";
    form1.sel3.value = "0";
    form1.sel4.value = "1";
    form1.text1.value = "";
}
</script>

<div class="row mx-1 justify-content-center">
<div class="col" align="center">
<h4 class="m-0 mb-3">제품</h4>

<form name="form1" method="post" action="product.php">
<table class="table table-sm table-borderless m-0 p-0">
<tr>
    <td width="20%" align="left" style="padding-top:8px">
        제품수: <font color="red"><?= $count ?></font>
    </td>
    <td align="right">
        <div class="d-inline-flex">
            <!-- 상태 -->
            <select name="sel1" class="form-select form-select-sm bg-light myfs12" style="width:100px">
            <?php for ($i=0; $i<$n_status; $i++) {
                $tmp = ($i == $sel1) ? "selected" : "";
                echo "<option value='$i' $tmp>$a_status[$i]</option>";
            } ?>
            </select>&nbsp;

            <!-- 아이콘 -->
            <select name="sel2" class="form-select form-select-sm bg-light myfs12" style="width:100px">
            <?php for ($i=0; $i<$n_icon; $i++) {
                $tmp = ($i == $sel2) ? "selected" : "";
                echo "<option value='$i' $tmp>$a_icon[$i]</option>";
            } ?>
            </select>&nbsp;

            <!-- 분류 -->
            <select name="sel3" class="form-select form-select-sm bg-light myfs12" style="width:100px">
            <?php for ($i=0; $i<$n_menu; $i++) {
                $tmp = ($i == $sel3) ? "selected" : "";
                echo "<option value='$i' $tmp>$a_menu[$i]</option>";
            } ?>
            </select>&nbsp;

            <!-- 검색조건 -->
            <select name="sel4" class="form-select form-select-sm bg-light myfs12" style="width:100px">
            <?php for ($i=1; $i<$n_text1; $i++) {
                $tmp = ($i == $sel4) ? "selected" : "";
                echo "<option value='$i' $tmp>$a_text1[$i]</option>";
            } ?>
            </select>&nbsp;
        </div>

        <div class="d-inline-flex">
            <div class="input-group input-group-sm">
                <input type="text" name="text1" value="<?= htmlspecialchars($text1) ?>" class="form-control myfs12" onkeydown="if(event.keyCode==13) form1.submit();">
                <button class="btn mycolor1 myfs12" type="submit">검색</button>
            </div>
        </div>

        <div class="d-inline-flex">
            <a href="javascript:search_clear()" class="btn btn-sm mycolor1 myfs12">초기화</a>&nbsp;&nbsp;&nbsp;
            <a href="product_new.php" class="btn btn-sm mycolor1 myfs12">추가</a>
        </div>
    </td>
</tr>
</table>
</form>

<table class="table table-sm table-bordered table-hover mb-1">
<tr class="bg-light">
    <td width="10%">분류</td>
    <td width="10%">코드</td>
    <td width="35%">제품명</td>
    <td width="10%">판매가</td>
    <td width="10%">상태</td>
    <td width="15%">이벤트</td>
    <td width="10%">수정/삭제</td>
</tr>
<?php while ($row = mysqli_fetch_array($result)) { ?>
<tr>
    <td><?= htmlspecialchars($a_menu[$row["menu"]] ?? '') ?></td>
    <td><?= htmlspecialchars($row["code"] ?? '') ?></td>
    <td><?= htmlspecialchars($row["name"] ?? '') ?></td>
    <td align="right"><?= number_format($row["price"] ?? 0) ?></td>
    <td><?= htmlspecialchars($a_status[$row["status"]] ?? '') ?></td>
    <td>
        <?php
        $events = [];
        $icon_fields = ['icon_new', 'icon_hit', 'icon_sale'];
        for ($i = 1; $i <= count($icon_fields); $i++) {
            $field = $icon_fields[$i-1];
            if ($row[$field] == 1) {
                $events[] = ($field == 'icon_sale')
                    ? $a_icon[$i] . "(" . intval($row['discount']) . "%)"
                    : $a_icon[$i];
            }
        }
        echo implode(" ", $events);
        ?>
    </td>
    <td>
        <a href="product_edit.php?id=<?= $row['id'] ?>&<?= $args ?>&page=1" class="btn btn-sm btn-outline-info mybutton-blue">수정</a>
        <a href="product_delete.php?id=<?= $row['id'] ?>&<?= $args ?>&page=1" class="btn btn-sm btn-outline-danger mybutton-red" onclick="return confirm('삭제할까요?')">삭제</a>
    </td>
</tr>
<?php } ?>
</table>

<?= $pagebar ?>

</div>
</div>
</div>
</body>
</html>
