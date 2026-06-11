<?php
include "common.php";
include "main_top.php";

$cart = $_COOKIE["cart"] ?? array();
$n_cart = $_COOKIE["n_cart"] ?? 0;
$total = 0;
$o_name = $_REQUEST["o_name"];
$o_tel1 = $_REQUEST["o_tel1"] ?? "";
$o_tel2 = $_REQUEST["o_tel2"] ?? "";
$o_tel3 = $_REQUEST["o_tel3"] ?? "";
$o_tel = "$o_tel1-$o_tel2-$o_tel3";
$o_email = $_REQUEST["o_email"];
$o_zip = $_REQUEST["o_zip"];
$o_juso = $_REQUEST["o_juso"];
$r_name = $_REQUEST["r_name"];
$r_tel1 = $_REQUEST["r_tel1"] ?? "";
$r_tel2 = $_REQUEST["r_tel2"] ?? "";
$r_tel3 = $_REQUEST["r_tel3"] ?? "";
$r_tel = "$r_tel1-$r_tel2-$r_tel3";
$r_email = $_REQUEST["r_email"];
$r_zip = $_REQUEST["r_zip"];
$r_juso = $_REQUEST["r_juso"];
$memo = $_REQUEST["memo"];
?>

<script>
function Check_Value() {
	if (form2.pay_kind[0].checked) {
		if (form2.card_kind.value == 0) { alert("카드종류를 선택하세요."); form2.card_kind.focus(); return; }
		if (!form2.card_no1.value || !form2.card_no2.value || !form2.card_no3.value || !form2.card_no4.value) { alert("카드번호를 모두 입력하세요."); return; }
		if (!form2.card_month.value || !form2.card_year.value) { alert("카드 유효기간을 입력하세요."); return; }
		if (!form2.card_pw.value) { alert("카드 비밀번호를 입력하세요."); form2.card_pw.focus(); return; }
	} else {
		if (form2.bank_kind.value == 0) { alert("은행을 선택하세요."); form2.bank_kind.focus(); return; }
		if (!form2.bank_sender.value) { alert("입금자 이름을 입력하세요."); form2.bank_sender.focus(); return; }
	}
	form2.submit();
}
function PaySel(n) {
	const isCard = n == 0;
	form2.card_kind.disabled = !isCard;
	form2.card_no1.disabled = !isCard;
	form2.card_no2.disabled = !isCard;
	form2.card_no3.disabled = !isCard;
	form2.card_no4.disabled = !isCard;
	form2.card_year.disabled = !isCard;
	form2.card_month.disabled = !isCard;
	form2.card_pw.disabled = !isCard;
	form2.card_halbu.disabled = !isCard;
	form2.bank_kind.disabled = isCard;
	form2.bank_sender.disabled = isCard;
}
</script>

<style>
body {
	background-color: #f8f9fa;
	font-family: 'Pretendard', 'Noto Sans KR', sans-serif;
}
.order-wrapper {
	max-width: 1000px;
	margin: 30px auto;
	background: #ffffff;
	border-radius: 16px;
	box-shadow: 0 8px 20px rgba(0,0,0,0.08);
	padding: 40px;
}
.order-title {
	font-size: 28px;
	font-weight: bold;
	text-align: center;
	margin-bottom: 30px;
	color: #B90319;
}
.order-section-title {
	font-size: 20px;
	font-weight: bold;
	color: #333;
	margin-top: 40px;
	margin-bottom: 10px;
	border-bottom: 2px solid #eee;
	padding-bottom: 5px;
}
table.table th, table.table td {
	vertical-align: middle;
}
.summary-box {
	background-color: #f1f3f5;
	border-radius: 10px;
	padding: 20px;
	font-size: 15px;
}
.btn-submit {
	background-color: #212529;
	color: #fff;
	font-size: 16px;
	padding: 10px 30px;
	border-radius: 8px;
	border: none;
	transition: 0.3s;
}
.btn-submit:hover {
	background-color: #495057;
}
.form-label {
	font-size: 13px;
	margin-bottom: 4px;
	font-weight: 500;
	color: #555;
	display: block;
}
</style>

<div class="order-wrapper">
	<div class="order-title">주문 / 결제 정보</div>
	<div class="order-section-title">장바구니 상품</div>
	<form name="form2" method="post" action="order_insert.php">
	<?php foreach (["o_name", "o_tel1", "o_tel2", "o_tel3", "o_email", "o_zip", "o_juso", "r_name", "r_tel1", "r_tel2", "r_tel3", "r_email", "r_zip", "r_juso", "memo"] as $field): ?>
		<input type="hidden" name="<?= $field ?>" value="<?= $$field ?>">
	<?php endforeach; ?>

	<?php if ($n_cart > 0): ?>
	<table class="table table-bordered table-hover">
		<thead class="table-light">
			<tr><th>이미지</th><th>상품정보</th><th>판매가</th><th>수량</th><th>금액</th></tr>
		</thead>
		<tbody>
		<?php
		for ($i = 1; $i <= $n_cart; $i++) {
			if (!$cart[$i]) continue;
			list($no, $num, $opts1, $opts2) = explode("^", $cart[$i]);
			$row = mysqli_fetch_array(mysqli_query($db, "SELECT * FROM product WHERE id=$no"));
			$sale = $row["discount"] ? round($row["price"] * (100 - $row["discount"]) / 100, -3) : $row["price"];
			$sum = $sale * $num;
			$total += $sum;
			echo "<tr><td><img src='product/{$row['image1']}' width='60'></td><td>{$row['name']}<br><small>[옵션] ";
			echo mysqli_fetch_array(mysqli_query($db, "SELECT name FROM opts WHERE id=$opts1"))["name"] ?? "";
			echo " ";
			echo mysqli_fetch_array(mysqli_query($db, "SELECT name FROM opts WHERE id=$opts2"))["name"] ?? "";
			echo "</small></td><td>".number_format($sale)."원</td><td>$num</td><td>".number_format($sum)."원</td></tr>";
		}
		$baseongbi = ($total < $max_baesongbi) ? $baesongbi : 0;
		?>
		</tbody>
	</table>
	<div class="summary-box mt-3">
		총 상품금액: <b><?=number_format($total)?></b>원 + 배송비: <b><?=number_format($baseongbi)?></b>원<br>
		<b>총 결제금액: <?=number_format($total + $baseongbi)?>원</b>
	</div>
	<?php else: ?>
	<div class="text-center text-muted">장바구니에 담긴 상품이 없습니다.</div>
	<?php endif; ?>

	<div class="order-section-title">결제 수단</div>
	<div class="mb-4">
		<label class="form-label">결제 방식 선택</label>
		<label><input type="radio" name="pay_kind" value="0" onclick="PaySel(0);" checked> 카드</label>
		&nbsp;
		<label><input type="radio" name="pay_kind" value="1" onclick="PaySel(1);"> 무통장 입금</label>
	</div>

	<div class="row g-2 mb-2">
		<label class="form-label">카드종류</label>
		<div class="col-md-4">
			<select name="card_kind" class="form-select form-select-sm">
				<option value="0">카드종류 선택</option>
				<?php for ($i=1; $i<count($a_card); $i++) echo "<option value='$i'>$a_card[$i]</option>"; ?>
			</select>
		</div>
	</div>
	<label class="form-label">카드번호</label>
	<div class="row g-2 mb-2">
		<div class="col-md-3"><input type="text" name="card_no1" maxlength="4" class="form-control"></div>
		<div class="col-md-3"><input type="text" name="card_no2" maxlength="4" class="form-control"></div>
		<div class="col-md-3"><input type="text" name="card_no3" maxlength="4" class="form-control"></div>
		<div class="col-md-3"><input type="text" name="card_no4" maxlength="4" class="form-control"></div>
	</div>
	<label class="form-label">카드 유효기간 (월 / 년) & 비밀번호 뒷2자리</label>
	<div class="row g-2 mb-4">
		<div class="col-md-2"><input type="text" name="card_month" maxlength="2" class="form-control form-control-sm" placeholder="MM"></div>
		<div class="col-md-2"><input type="text" name="card_year" maxlength="2" class="form-control form-control-sm" placeholder="YY"></div>
		<div class="col-md-2"><input type="password" name="card_pw" maxlength="2" class="form-control form-control-sm" placeholder="PW"></div>
		<div class="col-md-6">
			<select name="card_halbu" class="form-select form-select-sm">
				<option value="0">일시불</option>
				<option value="3">3개월</option>
				<option value="6">6개월</option>
				<option value="9">9개월</option>
				<option value="12">12개월</option>
			</select>
		</div>
	</div>

	<label class="form-label">무통장 입금 정보</label>
	<div class="row g-2 mb-4">
		<div class="col-md-6">
			<select name="bank_kind" class="form-select form-select-sm" disabled>
				<?php for ($i=0; $i<count($a_bank); $i++) echo "<option value='$i'>$a_bank[$i]</option>"; ?>
			</select>
		</div>
		<div class="col-md-6">
			<input type="text" name="bank_sender" class="form-control form-control-sm" placeholder="입금자명" disabled>
		</div>
	</div>
	<div class="text-center">
		<button type="button" class="btn btn-submit" onclick="Check_Value()">결제하기</button>
	</div>
	</form>
</div>

<?php include "main_bottom.php"; ?>