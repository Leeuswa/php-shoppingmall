<?php
include "../common.php";

$id = $_REQUEST["id"] ?? "";
if (!$id) exit("주문번호가 없습니다.");

// 주문 정보
$sql = "SELECT * FROM jumun WHERE id='$id'";
$result = mysqli_query($db, $sql);
$row = mysqli_fetch_array($result);

$state = $row["state"];
$jumunday = $row["jumunday"];
$o_name = $row["o_name"];
$o_tel = $row["o_tel"];
$o_email = $row["o_email"];
$o_zip = $row["o_zip"];
$o_juso = $row["o_juso"];
$r_name = $row["r_name"];
$r_tel = $row["r_tel"];
$r_email = $row["r_email"];
$r_zip = $row["r_zip"];
$r_juso = $row["r_juso"];
$memo = $row["memo"];
$pay_kind = $row["pay_kind"];
$card_kind = $row["card_kind"];
$card_okno = $row["card_okno"];
$card_halbu = $row["card_halbu"];
$bank_kind = $row["bank_kind"];
$bank_sender = $row["bank_sender"];
$totalprice = number_format($row["totalprice"]);

$pay_method = ($pay_kind == 1) ? "카드" : "무통장";
$card_name = $a_card[$card_kind];
$halbu = ($card_halbu == 0) ? "일시불" : "$card_halbu 개월";
$bank = $a_bank[$bank_kind];
?>
<!--------------------------------------------------------------------------------------------->
<!doctype html>
<html lang="kr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>INDUK Mall</title>
	<link href="../css/bootstrap.min.css" rel="stylesheet">
	<link href="../css/my.css" rel="stylesheet">
	<script src="../js/jquery-3.7.1.min.js"></script>
	<script src="../js/bootstrap.bundle.min.js"></script>
	<script src="../js/my.js"></script>
</head>
<body>
<div class="container">
<script> document.write(admin_menu());</script>

<div class="row mx-1 justify-content-center">
	<div class="col-sm-10" align="center">

	<h4 class="m-0 mb-3">주문 ( <b><?= $id ?></b> )</h4>

	<table class="table table-sm table-bordered mb-3">
		<tr>
			<td width="15%" class="bg-light">상태</td>
			<td width="35%"><?= $a_state[$state] ?></td>
			<td width="15%" class="bg-light">주문일</td>
			<td width="35%"><?= $jumunday ?></td>
		</tr>
	</table>

	<table class="table table-sm table-bordered mb-2">
		<tr>
			<td width="15%" class="bg-light"><b>주문자</b></td>
			<td width="35%"><?= $o_name ?></td>
			<td width="15%" class="bg-light">구분</td>
			<td width="35%"><?= ($row["member_id"] == 0) ? "비회원" : "회원" ?></td>
		</tr>
		<tr>
			<td class="bg-light">전화</td><td><?= $o_tel ?></td>
			<td class="bg-light">E-Mail</td><td><?= $o_email ?></td>
		</tr>
		<tr>
			<td class="bg-light">주소</td>
			<td align="left" colspan="3">&nbsp;(<?= $o_zip ?>) <?= $o_juso ?></td>
		</tr>
	</table>

	<table class="table table-sm table-bordered mb-3">
		<tr>
			<td width="15%" class="bg-light"><b>수신자</b></td>
			<td width="35%"><?= $r_name ?></td>
			<td width="15%" class="bg-light"></td>
			<td></td>
		</tr>
		<tr>
			<td class="bg-light">전화</td>
			<td><?= $r_tel ?></td>
			<td class="bg-light">E-Mail</td>
			<td><?= $r_email ?></td>
		</tr>
		<tr>
			<td class="bg-light">주소</td>
			<td align="left" colspan="3">&nbsp;(<?= $r_zip ?>) <?= $r_juso ?></td>
		</tr>
		<tr height="50">
			<td class="bg-light">메모</td>
			<td align="left" valign="top" colspan="3">&nbsp;<?= $memo ?></td>
		</tr>
	</table>

	<table class="table table-sm table-bordered mb-3">
		<tr>
			<td width="15%" class="bg-light"><b>카드</b></td>
			<td width="35%"><?= $card_name ?></td>
			<td width="15%" class="bg-light">승인</td>
			<td width="35%"><?= $card_okno ?></td>
		</tr>
		<tr>
			<td class="bg-light">할부</td><td><?= $halbu ?></td>
			<td class="bg-light"></td><td></td>
		</tr>
		<tr>
			<td class="bg-light"><b>무통장</b></td><td><?= $bank ?></td>
			<td class="bg-light">입금자</td><td><?= $bank_sender ?></td>
		</tr>
	</table>

	<table class="table table-sm table-bordered mb-3">
		<tr class="bg-light">
			<td>제품명</td>
			<td width="10%">수량</td>
			<td width="10%">단가</td>
			<td width="10%">금액</td>
			<td width="10%">할인</td>
			<td width="20%">옵션</td>
		</tr>
		<?php
		$sql = "
		SELECT p.name as pname, j.num, j.price, j.prices, j.discount, 
			   o1.name as opt1_name, o2.name as opt2_name, j.product_id
		FROM jumuns j
		LEFT JOIN product p ON j.product_id = p.id
		LEFT JOIN opts o1 ON j.opts_id1 = o1.id
		LEFT JOIN opts o2 ON j.opts_id2 = o2.id
		WHERE j.jumun_id = '$id'";
		$result = mysqli_query($db, $sql);

		while ($row = mysqli_fetch_array($result)) {
	if ($row["product_id"] == 0) {
		$price = number_format($row["price"]);
		$prices = number_format($row["prices"]);
		echo "<tr>
			<td align='left'>택배비</td>
			<td>1</td>
			<td align='right'>{$price}</td>
			<td align='right'>{$prices}</td>
			<td></td>
			<td></td>
		</tr>";
	} else {
		$name = $row["pname"];
		$num = $row["num"];
		$price = number_format($row["price"]);
		$prices = number_format($row["prices"]);
		$discount = $row["discount"] ? $row["discount"] . "%" : "";
		$opt = $row["opt1_name"] . "/" . $row["opt2_name"];
		echo "<tr>
			<td align='left'>$name</td>
			<td>$num</td>
			<td align='right'>$price</td>
			<td align='right'>$prices</td>
			<td>$discount</td>
			<td>$opt</td>
		</tr>";
	}
}
		?>
	</table>

	<table class="table table-sm table-bordered mb-3 p-2">
		<tr>
			<td width="15%" class="bg-light">총금액</td>
			<td width="85%" align="right" style="font-size:18px"><b><?= $totalprice ?> 원</b>&nbsp;</td>
		</tr>
	</table>

	<a href="javascript:print();" class="btn btn-sm btn-dark text-white my-2">&nbsp;프린트&nbsp;</a>&nbsp;
	<a href="javascript:history.back();" class="btn btn-sm btn-outline-dark my-2">&nbsp;돌아가기&nbsp;</a>

	</div>
</div>
</div>
</body>
</html>
