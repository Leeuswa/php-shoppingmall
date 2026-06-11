<?php
include "common.php";
include "main_top.php";

$id = $_REQUEST['id'];

// 주문 정보
$sql = "SELECT * FROM jumun WHERE id='$id'";
$result = mysqli_query($db, $sql);
$row = mysqli_fetch_array($result);

$o_name = $row['o_name'];
$o_tel = $row['o_tel'];
$o_email = $row['o_email'];
$r_name = $row['r_name'];
$r_tel = $row['r_tel'];
$r_zip = $row['r_zip'];
$r_juso = $row['r_juso'];
$memo = $row['memo'];
$pay_kind = $row['pay_kind'];
$card_okno = $row['card_okno'];
$card_halbu = $row['card_halbu'];
$card_kind = $row['card_kind'];
$bank_kind = $row['bank_kind'];
$bank_sender = $row['bank_sender'];
$totalprice = $row['totalprice'];
$jumunday = $row['jumunday'];

// 배송비 계산
$baesongbi = ($totalprice < $max_baesongbi) ? $baesongbi : 0;

// 제품 상세 목록
$sql = "
SELECT 
    jumuns.*, 
    product.name as product_name, product.image1, 
    opts1.name as opt1_name, 
    opts2.name as opt2_name 
FROM jumuns
LEFT JOIN opts as opts1 ON jumuns.opts_id1 = opts1.id
LEFT JOIN opts as opts2 ON jumuns.opts_id2 = opts2.id
LEFT JOIN product ON jumuns.product_id = product.id
WHERE jumuns.jumun_id = '$id'
";
$result = mysqli_query($db, $sql);

$total = 0;
?>

<div class="row m-1 mt-4 mb-0">
	<div class="col" align="center">
		<h4 class="m-3">주문상품내역</h4>
		<hr class="m-0">
		<table class="table table-sm mb-4">
			<tr height="30" class="bg-light">
				<td width="15%">이미지</td>
				<td width="35%">상품정보</td>
				<td width="15%">판매가</td>
				<td width="20%">수량</td>
				<td width="15%">금액</td>
			</tr>
			<?php while ($row2 = mysqli_fetch_array($result)) {
				$image = $row2["image1"] ?: "nopic.png";
				$name = $row2["product_name"];
				$opt1 = $row2["opt1_name"];
				$opt2 = $row2["opt2_name"];
				$price = number_format($row2["prices"]);
				$num = $row2["num"];
				$sum = $row2["prices"] * $num;
				$total += $sum;
			?>
			<tr height="85" style="font-size:14px;">
				<td><img src="product/<?= $image ?>" width="60" height="70"></td>
				<td align="left" valign="middle">
					<font color="#0066CC"><?= $name ?></font><br>
					<small><b>[옵션]</b> <?= $opt1 ?>&nbsp;<?= $opt2 ?></small>
				</td>
				<td><?= $price ?> 원</td>
				<td><?= $num ?></td>
				<td><?= number_format($sum) ?> 원</td>
			</tr>
			<?php } ?>
			<tr height="85" style="font-size:14px;">
				<td><img src="product/nopic.png" width="60" height="70"></td>
				<td align="left" valign="middle" style="color:#0066CC">택배비</td>
				<td><?= number_format($baesongbi) ?> 원</td>
				<td>1</td>
				<td><?= number_format($baesongbi) ?> 원</td>
			</tr>
			<tr height="30" align="right" class="bg-light" style="font-size:14px;">
				<td colspan="5" class="pe-2">
					<font color="#0066CC">결제금액</font> : <font style="font-size:16px"><b><?= number_format($total + $baesongbi) ?>원</b></font>
				</td>
			</tr>
		</table>
	</div>
</div>

<div class="row m-1">
	<div class="col" align="center">
		<h4 class="m-0"><font size="4" color="#B90319">결제내역</font></h4>
		<hr class="m-2">
		<table class="table table-sm table-borderless">
			<tr height="30">
				<td width="20%"><b>주문번호 :</b></td><td width="30%"><?= $id ?></td>
				<td width="20%"><b>결제금액 :</b></td><td width="30%"><?= number_format($totalprice) ?> 원</td>
			</tr>
			<?php if ($pay_kind == 0) { ?>
			<tr height="30"><td><b>결제방식 :</b></td><td>카드</td><td><b>승인번호 :</b></td><td><?= $card_okno ?></td></tr>
			<tr height="30"><td><b>카드종류 :</b></td><td><?= $a_card[$card_kind] ?></td><td><b>할부 :</b></td><td><?= $card_halbu == 0 ? "일시불" : $card_halbu . " 개월" ?></td></tr>
			<?php } else { ?>
			<tr height="30"><td><b>결제방식 :</b></td><td>무통장</td><td><b>입금자 :</b></td><td><?= $bank_sender ?></td></tr>
			<tr height="30"><td><b>입금계좌 :</b></td><td colspan="3"><?= $a_bank[$bank_kind] ?></td></tr>
			<?php } ?>
		</table>
	</div>
</div>

<div class="row m-1">
	<div class="col" align="center">
		<h4 class="m-0"><font size="4" color="#B90319">주문자</font></h4>
		<hr class="m-2">
		<table class="table table-sm table-borderless">
			<tr height="30"><td width="20%"><b>주문자 :</b></td><td width="30%"><?= $o_name ?></td><td width="20%"><b>핸드폰 :</b></td><td width="30%"><?= $o_tel ?></td></tr>
			<tr height="30"><td><b>이메일 :</b></td><td colspan="3" align="left"><?= $o_email ?></td></tr>
		</table>
	</div>
</div>

<div class="row m-1">
	<div class="col" align="center">
		<h4 class="m-0"><font size="4" color="#B90319">배송내역</font></h4>
		<hr class="m-2">
		<table class="table table-sm table-borderless">
			<tr height="30"><td width="20%"><b>수취인 :</b></td><td width="30%"><?= $r_name ?></td><td width="20%"><b>핸드폰 :</b></td><td width="30%"><?= $r_tel ?></td></tr>
			<tr height="30"><td><b>주소 :</b></td><td colspan="3" align="left">[<?= $r_zip ?>] <?= $r_juso ?></td></tr>
			<tr height="30"><td><b>메모 :</b></td><td colspan="3" align="left"><?= $memo ?></td></tr>
		</table>
	</div>
</div>

<br>
<div class="row">
	<div class="col" align="center">
		<a href="javascript:history.back();" class="btn btn-sm btn-dark text-white">&nbsp;돌아가기&nbsp;</a>
	</div>
</div>

<br><br>
<?php include "main_bottom.php"; ?>
