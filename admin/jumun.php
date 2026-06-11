<!---------------------------------------------------------------------------------------------
	제목 : 내 손으로 만드는 PHP 쇼핑몰 (실습용 디자인 HTML)
---------------------------------------------------------------------------------------------->
<!doctype html>
<html lang="kr">
<head>
	
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>INDUK Mall</title>
	<link  href="../css/bootstrap.min.css" rel="stylesheet">
	<link href="../css/admin-style.css" rel="stylesheet">
	<link  href="../css/my.css" rel="stylesheet">
	<script src="../js/jquery-3.7.1.min.js"></script>
	<script src="../js/bootstrap.bundle.min.js"></script>
	<script src="../js/my.js"></script>

	<script>
function changeSelectColor(selectEl) {
    const selectedVal = parseInt(selectEl.value);
    let color = "black";
    if (selectedVal === 5) color = "blue";
    else if (selectedVal === 6) color = "red";
    selectEl.style.color = color;
}
</script>
</head>
<body>

<div class="container">
<?php
include "../common.php";

$day1 = $_REQUEST["day1"] ?? date("Y-m-d", strtotime("-1 month"));
$day2 = $_REQUEST["day2"] ?? date("Y-m-d");
$sel1 = $_REQUEST["sel1"] ?? "";
$sel2 = $_REQUEST["sel2"] ?? "";
$text1 = $_REQUEST["text1"] ?? "";
$page = $_REQUEST["page"] ?? 1;

$arg = "day1=$day1&day2=$day2&sel1=$sel1&sel2=$sel2&text1=$text1";

$query = "SELECT * FROM jumun WHERE jumunday >= '$day1' AND jumunday <= '$day2'";

if ($sel1 && $sel1 != "0") $query .= " AND state=$sel1";

if ($sel2 && $text1) {
    $cols = array("", "id", "o_name", "product_names");
    if (isset($cols[$sel2])) {
        $colname = $cols[$sel2];
        $query .= " AND $colname LIKE '%$text1%'";
    }
}

$query .= " ORDER BY jumunday DESC, id DESC";
if ($sel2 && $text1) {
    $cols = array("", "id", "o_name", "product_names");
    if (isset($cols[$sel2])) {
        $colname = $cols[$sel2];
        $query .= " AND $colname LIKE '%$text1%'";
    }
}

$pagebar = "";
$result = mypagination($query, $arg, $count, $pagebar);
?>

<script>
function go_update(id,pos)
{
	state=form1.state[pos].value;
	location.href="jumun_update.php?id="+id+"&state="+state+"&page="+form1.page.value+
		"&sel1="+form1.sel1.value+"&sel2="+form1.sel2.value+"&text1="+form1.text1.value+
		"&day1="+form1.day1.value+"&day2="+form1.day2.value;
}
</script>

<script> document.write(admin_menu());</script>

<div class="row mx-1 justify-content-center">
	<div class="col" align="center">
		<h4 class="m-0 mb-3">주문</h4>
		<form name="form1" method="post" action="jumun.php">
			<table class="table table-sm table-borderless m-0 p-0">
				<tr>
					<td width="20%" align="left" style="padding-top:8px">
						주문수 : <font color="red"><?= $count ?></font>
					</td>
					<td align="right">
						기간:
						<div class="d-inline-flex">
							<input type="date" name="day1" value="<?= $day1 ?>" class="form-control form-control-sm" style="width:120px">~
							<input type="date" name="day2" value="<?= $day2 ?>" class="form-control form-control-sm" style="width:120px">
						</div>
						<div class="d-inline-flex">
							<select name="sel1" class="form-select form-select-sm bg-light myfs12" style="width:100px">
								<option value="0">전체</option>
								<?php for ($i=1; $i<$n_state; $i++) {
									$sel = ($sel1 == $i) ? "selected" : "";
									echo "<option value='$i' $sel>$a_state[$i]</option>";
								} ?>
							</select>&nbsp;
							<select name="sel2" class="form-select bg-light myfs12" style="width:105px">
								<option value="1" <?= $sel2=="1"?"selected":"" ?>>주문번호</option>
								<option value="2" <?= $sel2=="2"?"selected":"" ?>>고객명</option>
								<option value="3" <?= $sel2=="3"?"selected":"" ?>>상품명</option>
							</select>
						</div>
						<div class="d-inline-flex">
							<div class="input-group input-group-sm">
								<input type="text" name="text1" value="<?= $text1 ?>" class="form-control myfs12" style="width:100px" onKeydown="if (event.keyCode == 13) { form1.submit(); }">
								<button class="btn mycolor1 myfs12" type="submit">검색</button>
							</div>
						</div>
					</td>
				</tr>
			</table>

			<table class="table table-sm table-bordered table-hover my-1">
				<tr class="bg-light">
					<td>주문번호</td>
					<td>주문일</td>
					<td width="30%">제품명</td>
					<td width="5%">제품수</td>
					<td>금액</td>
					<td>주문자</td>
					<td width="5%">결제</td>
					<td width="20%">주문상태</td>
					<td width="5%">삭제</td>
				</tr>
				<?php
				$pos = 0;
				while ($row = mysqli_fetch_array($result)) {
					$id = $row['id'];
					$day = $row['jumunday'];
					$product = $row['product_names'];
					$totalprice = number_format($row['totalprice']);
					$o_name = $row['o_name'];
					$pay_kind = $row['pay_kind'];
					$state = $row['state'];

					$sql2 = "SELECT COUNT(*) AS cnt FROM jumuns WHERE jumun_id = '$id'";
					$result2 = mysqli_query($db, $sql2);
					$row2 = mysqli_fetch_array($result2);
					$prod_cnt = $row2['cnt'];

			$select_html = "<select name='state' class='form-select form-select-sm myfs12 me-1' onchange='changeSelectColor(this)'";

// 선택된 옵션 값에 따라 초기 색상 지정
$color = ($state == 5) ? "blue" : (($state == 6) ? "red" : "black");
$select_html .= " style='color:$color;'>";

for ($i=1; $i<$n_state; $i++) {
    $sel = ($state == $i) ? "selected" : "";
    $opt_color = ($i == 5) ? "color:blue;" : (($i == 6) ? "color:red;" : "color:black;");
    $select_html .= "<option value='$i' style='$opt_color' $sel>$a_state[$i]</option>";
}

$select_html .= "</select>";
					echo("<tr>
						<td class='mywordwrap'><a href='jumun_info.php?id=$id' style='color:#0085dd'>$id</a></td>
						<td>$day</td>
						<td align='left' class='mywordwrap'>$product</td>
						<td>$prod_cnt</td>
						<td align='right' class='mywordwrap'>$totalprice</td>
						<td>$o_name</td>
						<td>" . ($pay_kind==0?"카드":"무통장") . "</td>
						<td>
							<div class='d-sm-inline-flex'>
								$select_html
								<a href=\"javascript:go_update('$id', $pos);\" class='btn btn-sm mybutton-blue' style='width:50px;'>수정</a>
							</div>
						</td>
						<td><a href='jumun_delete.php?id=$id' class='btn btn-sm mybutton-red' onclick=\"javascript:return confirm('삭제할까요 ?');\">삭제</a></td>
					</tr>");
					$pos++;
				}
				?>
		</table>
		<input type="hidden" name="page" value="<?= $page ?>">
		</form>
		<?= $pagebar ?>
	</div>
</div>

</body>
</html>