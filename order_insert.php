<?php
include "common.php";

// 회원 확인
$member_id = 0;
if (isset($_COOKIE["cookie_no"])) {
    $member_id = $_COOKIE["cookie_no"];
} elseif (isset($_COOKIE["cookie_id"])) {
    $tmp_id = $_COOKIE["cookie_id"];
    $sqlm = "SELECT no FROM member WHERE id='$tmp_id'";
    $resm = mysqli_query($db, $sqlm);
    if ($resm) {
        $rowm = mysqli_fetch_array($resm);
        $member_id = $rowm["no"];
    }
}

$o_name     = $_REQUEST["o_name"];
$o_tel1     = $_REQUEST["o_tel1"];
$o_tel2     = $_REQUEST["o_tel2"];
$o_tel3     = $_REQUEST["o_tel3"];
$o_tel      = "$o_tel1-$o_tel2-$o_tel3";
$o_email    = $_REQUEST["o_email"];
$o_zip      = $_REQUEST["o_zip"];
$o_juso     = $_REQUEST["o_juso"];
$r_name     = $_REQUEST["r_name"];
$r_tel1     = $_REQUEST["r_tel1"];
$r_tel2     = $_REQUEST["r_tel2"];
$r_tel3     = $_REQUEST["r_tel3"];
$r_tel      = "$r_tel1-$r_tel2-$r_tel3";
$r_email    = $_REQUEST["r_email"];
$r_zip      = $_REQUEST["r_zip"];
$r_juso     = $_REQUEST["r_juso"];
$memo       = $_REQUEST["memo"] ?? "";
$pay_kind   = $_REQUEST["pay_kind"] ?? 0;
$card_halbu  = $_REQUEST["card_halbu"] ?? 0;
$card_kind   = $_REQUEST["card_kind"] ?? 0;
$bank_kind   = $_REQUEST["bank_kind"] ?? 0;
$bank_sender = $_REQUEST["bank_sender"] ?? "";
$card_okno   = ($pay_kind == 0) ? "12345678" : "";

// 주문날짜 및 주문번호 생성
$jumunday = date("Y-m-d");
$today = date("ymd");
$sql = "SELECT id FROM jumun WHERE jumunday='$jumunday' ORDER BY id DESC LIMIT 1";
$result = mysqli_query($db, $sql);
if (!$result) exit("에러: jumun 테이블 조회 실패 - $sql");

if (mysqli_num_rows($result)) {
    $row = mysqli_fetch_array($result);
    $last_no = substr($row["id"], -4);
    $jumun_no = $today . sprintf("%04d", $last_no + 1);
} else {
    $jumun_no = $today . "0001";
}

// 장바구니 처리
$cart = $_COOKIE['cart'];
$n_cart = $_COOKIE["n_cart"] ?? 0;
$total = 0;
$product_names = "";
$product_nums = 0;

for ($i = 1; $i <= $n_cart; $i++) {
    if (!isset($cart[$i])) continue;
    list($product_id, $num, $opts_id1, $opts_id2) = explode("^", $cart[$i]);

    $sql = "SELECT * FROM product WHERE id = $product_id";
    $result = mysqli_query($db, $sql);
    if (!$result || mysqli_num_rows($result) == 0) continue;

    $row = mysqli_fetch_array($result);
    $product_name = $row["name"] ?? "상품이름없음";

    $price = $row["price"];
    $discount = $row["discount"];
    $real_price = ($discount > 0) ? round($price * (100 - $discount) / 100, -3) : $price;
    $sum = $real_price * $num;
    $total += $sum;

    $sql2 = "INSERT INTO jumuns (jumun_id, product_id, num, price, prices, discount, opts_id1, opts_id2)
            VALUES ('$jumun_no', $product_id, $num, $price, $real_price, $discount, $opts_id1, $opts_id2)";
    mysqli_query($db, $sql2);

    $product_nums++;
    if ($product_nums == 1) {
        $product_names = $product_name;
    }
}
if ($product_nums > 1) {
    $product_names .= " 외 " . ($product_nums - 1) . "건";
}
if ($product_names == "") {
    $product_names = "상품정보 없음";
}

// 배송비 계산
$baesongbi = ($total < $max_baesongbi) ? $baesongbi : 0;
$totalprice = $total + $baesongbi;

$sql3 = "INSERT INTO jumuns (jumun_id, product_id, num, price, prices, discount, opts_id1, opts_id2)
         VALUES ('$jumun_no', 0, 1, $baesongbi, $baesongbi, 0, NULL, NULL)";
mysqli_query($db, $sql3);

$state = 1;

// 주문서 저장
$sql = "
    INSERT INTO jumun (
        id, member_id, jumunday, product_names, product_nums,
        o_name, o_tel, o_email, o_zip, o_juso,
        r_name, r_tel, r_email, r_zip, r_juso,
        memo, pay_kind, card_okno, card_halbu, card_kind,
        bank_kind, bank_sender, totalprice, state
    ) VALUES (
        '$jumun_no', $member_id, '$jumunday', '$product_names', $product_nums,
        '$o_name', '$o_tel', '$o_email', '$o_zip', '$o_juso',
        '$r_name', '$r_tel', '$r_email', '$r_zip', '$r_juso',
        '$memo', $pay_kind, '$card_okno', $card_halbu, $card_kind,
        $bank_kind, '$bank_sender', $totalprice, $state
    )
";
$result = mysqli_query($db, $sql);
if (!$result) {
    echo "에러: jumun INSERT 실패<br>";
    echo mysqli_error($db);
    echo "<br>SQL: $sql";
    exit;
}

// 장바구니 삭제
for ($i = 1; $i <= $n_cart; $i++) {
    setcookie("cart[$i]", "", time() - 3600, "/");
}
setcookie("n_cart", "", time() - 3600, "/");

echo("<script>location.href='order_ok.php';</script>");
?>
