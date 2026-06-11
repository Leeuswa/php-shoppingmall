<?php
include "common.php";
include "main_top.php";

$o_name = $_REQUEST['o_name'];
$o_tel = $_REQUEST['o_tel'];
$o_email = $_REQUEST['o_email'];
$o_zip = $_REQUEST['o_zip'];
$o_juso = $_REQUEST['o_juso'];
$r_name = $_REQUEST['r_name'];
$r_tel = $_REQUEST['r_tel'];
$r_email = $_REQUEST['r_email'];
$r_zip = $_REQUEST['r_zip'];
$r_juso = $_REQUEST['r_juso'];
$memo = $_REQUEST['memo'];
$pay_kind = $_REQUEST['pay_kind'];
$card_kind = $_REQUEST['card_kind'];
$card_halbu = $_REQUEST['card_halbu'];
$bank_kind = $_REQUEST['bank_kind'];
$bank_sender = $_REQUEST['bank_sender'];

$jumunday = date("Y-m-d");

$query = "select * from jumun where jumunday='$jumunday' order by id desc limit 1";
$result = mysqli_query($db, $query);
$row = mysqli_fetch_array($result);

if ($row && isset($row['jumun_no'])) {
  $last_no = substr($row['jumun_no'], 6, 4);
  $jumun_no = sprintf("%04d", $last_no + 1);
} else {
  $jumun_no = "0001";
}

$today = date("ymd");
$jumun_no = $today . $jumun_no;

$cart = $_COOKIE['cart'] ?? array();
$n_cart = $_COOKIE['n_cart'] ?? 0;

$total = 0;
$product_nums = 0;
$product_names = "";

for ($i = 1; $i <= $n_cart; $i++) {
  if (!$cart[$i]) continue;
  list($no, $num, $opts1, $opts2) = explode("^", $cart[$i]);

  $query = "select * from product where id=$no";
  $result = mysqli_query($db, $query);
  $row = mysqli_fetch_array($result);

  $price = $row['price'];
  $discount = $row['discount'];
  $saleprice = ($discount) ? round($price * (100 - $discount) / 100, -3) : $price;
  $sum = $saleprice * $num;
  $total += $sum;

  $query = "insert into jumuns (jumun_no, product_no, num, price, discount, opts1, opts2) values
            ('$jumun_no', $no, $num, $price, $discount, '$opts1', '$opts2')";
  mysqli_query($db, $query);

  setcookie("cart[$i]", "", time() - 3600);
  $product_nums++;
  if ($product_nums == 1) {
    $product_names = $row['name'];
  }
}

if ($product_nums > 1) {
  $product_names .= " 외 " . ($product_nums - 1);
}

$baesongbi = ($total < $max_baesongbi) ? $baesongbi : 0;
$member_no = isset($_COOKIE['cookie_no']) ? $_COOKIE['cookie_no'] : 0;
$totalprice = $total + $baesongbi;

$query = "insert into jumun (jumun_no, member_id, jumunday, product_names, product_nums,
  o_name, o_tel, o_email, o_zip, o_juso,
  r_name, r_tel, r_email, r_zip, r_juso, memo,
  pay_kind, card_kind, card_halbu, bank_kind, bank_sender, totalprice, state)
  values ('$jumun_no', $member_no, '$jumunday', '$product_names', $product_nums,
  '$o_name', '$o_tel', '$o_email', '$o_zip', '$o_juso',
  '$r_name', '$r_tel', '$r_email', '$r_zip', '$r_juso', '$memo',
  $pay_kind, $card_kind, $card_halbu, $bank_kind, '$bank_sender', $totalprice, 1)";
mysqli_query($db, $query);
?>

<!-- 주문 완료 HTML 시작 -->
<div class="row m-5 mb-0">
	<div class="col" align="center">
		<h4>주문(완료)</h4>
	</div>	
</div> 

<hr size="4px" class="m-0 mx-5">

<div class="row m-3">
	<div class="col align-items-center justify-content-center" align="center">
		<br><br><br>
		<h3><b>Thank You !!!</b></h3>
		<br>
		저희 쇼핑몰의 상품을 주문해주셔서 대단히 감사합니다.<br>
		빠른 배송이 되도록 노력하겠습니다.<br><br>
		저희 쇼핑몰은 항상 최선을 다할 것을 약속 드립니다.<br><br><br>
		즐거운 쇼핑이 되시길 바랍니다.<br><br><br><br>
		<a href="index.html" class="btn btn-sm btn-dark text-white">&nbsp;돌아가기&nbsp;</a>
	</div>
</div>
<br><br><br><br><br><br>
<?php include "main_bottom.php"; ?>
