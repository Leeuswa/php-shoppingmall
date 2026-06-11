<?php
include "common.php";
include "main_top.php";

$cart = $_COOKIE["cart"] ?? array();
$n_cart = $_COOKIE["n_cart"] ?? 0;
$total = 0;

$member_id = $_COOKIE["cookie_no"] ?? 0;
$o_name = $o_tel1 = $o_tel2 = $o_tel3 = $o_email = $o_zip = $o_juso = "";

if ($member_id) {
  $sql = "SELECT * FROM member WHERE id = $member_id";
  $result = mysqli_query($db, $sql);
  if ($result && $row = mysqli_fetch_array($result)) {
    $o_name = $row["name"] ?? "";
    $o_email = $row["email"] ?? "";
    $tel = preg_replace("/[^0-9]/", "", $row["tel"] ?? "");

    // 윤형태 스타일 번호 분리
    $o_tel1 = substr($tel, 0, 3);
    $remain = substr($tel, 3);
    $half = ceil(strlen($remain) / 2);
    $o_tel2 = substr($remain, 0, $half);
    $o_tel3 = substr($remain, $half);

    $o_zip = $row["zip"] ?? "";
    $o_juso = $row["juso"] ?? "";
  }
}
?>

<style>
body {
  background-color: #f8f8f8;
  font-family: 'Pretendard', 'Noto Sans KR', sans-serif;
}
.container-order {
  max-width: 1120px;
  margin: 40px auto;
  display: flex;
  gap: 32px;
}
.order-left, .order-right {
  background: #fff;
  padding: 32px;
  border-radius: 12px;
  box-shadow: 0 2px 12px rgba(0,0,0,0.05);
}
.order-left {
  flex: 2;
}
.order-right {
  flex: 1;
}
.section-title {
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 20px;
  border-bottom: 1px solid #ddd;
  padding-bottom: 10px;
}
.form-label {
  font-weight: 500;
}
.form-control, .form-select {
  font-size: 14px;
}
.btn-next {
  background-color: #111;
  color: #fff;
  padding: 12px 28px;
  font-weight: 600;
  border: none;
  border-radius: 4px;
}
.btn-next:hover {
  background-color: #333;
}
.order-summary p {
  margin: 6px 0;
  font-size: 14px;
}
.order-summary .total {
  color: #007bff;
  font-size: 16px;
  font-weight: bold;
}
</style>

<script>
function Check_Value() {
  const f = document.form2;
  if (!f.o_name.value || !f.o_tel1.value || !f.o_tel2.value || !f.o_tel3.value ||
      !f.o_email.value || !f.o_zip.value || !f.o_juso.value ||
      !f.r_name.value || !f.r_tel1.value || !f.r_tel2.value || !f.r_tel3.value ||
      !f.r_email.value || !f.r_zip.value || !f.r_juso.value) {
    alert("모든 필수 항목을 입력해 주세요.");
    return;
  }
  f.submit();
}

function FindZip(zip_kind) {
  window.open("zipcode.php?zip_kind=" + zip_kind, "", "scrollbars=no,width=500,height=250");
}

function SameCopy(str) {
  const f = document.form2;
  if (str == "Y") {
    f.r_name.value = f.o_name.value;
    f.r_zip.value = f.o_zip.value;
    f.r_juso.value = f.o_juso.value;
    f.r_tel1.value = f.o_tel1.value;
    f.r_tel2.value = f.o_tel2.value;
    f.r_tel3.value = f.o_tel3.value;
    f.r_email.value = f.o_email.value;
  } else {
    f.r_name.value = "";
    f.r_zip.value = "";
    f.r_juso.value = "";
    f.r_tel1.value = "";
    f.r_tel2.value = "";
    f.r_tel3.value = "";
    f.r_email.value = "";
  }
}
</script>

<form name="form2" method="post" action="order_pay.php">
<div class="container-order">
  <div class="order-left">
    <div class="section-title">배송 정보</div>
    <div class="mb-3"><label class="form-label">이름</label><input type="text" name="o_name" value="<?= $o_name ?>" class="form-control"></div>
    <div class="mb-3"><label class="form-label">휴대폰</label>
      <div class="d-flex align-items-center gap-2">
        <input type="text" name="o_tel1" value="<?= $o_tel1 ?>" class="form-control" style="max-width:80px;">
        <span>-</span>
        <input type="text" name="o_tel2" value="<?= $o_tel2 ?>" class="form-control" style="max-width:90px;">
        <span>-</span>
        <input type="text" name="o_tel3" value="<?= $o_tel3 ?>" class="form-control" style="max-width:90px;">
      </div>
    </div>
    <div class="mb-3"><label class="form-label">이메일</label><input type="text" name="o_email" value="<?= $o_email ?>" class="form-control"></div>
    <div class="mb-3">
      <label class="form-label">우편번호</label>
      <div class="input-group">
        <input type="text" name="o_zip" value="<?= $o_zip ?>" class="form-control" placeholder="우편번호">
        <button type="button" onclick="FindZip(1)" class="btn btn-zipsearch">검색</button>
      </div>
    </div>
    <div class="mb-3"><label class="form-label">주소</label><input type="text" name="o_juso" value="<?= $o_juso ?>" class="form-control"></div>

    <div class="section-title mt-5">배송지 복사</div>
    <div class="mb-3">
      <input type="radio" name="same_copy" onclick="SameCopy('Y')"> 주문자와 동일
      <input type="radio" name="same_copy" onclick="SameCopy('N')" checked> 직접 입력
    </div>

    <div class="mb-3"><label class="form-label">받는 분</label><input type="text" name="r_name" class="form-control"></div>
    <div class="mb-3"><label class="form-label">휴대폰</label>
      <div class="d-flex align-items-center gap-2">
        <input type="text" name="r_tel1" value="010" class="form-control" style="max-width:80px;">
        <span>-</span>
        <input type="text" name="r_tel2" class="form-control" style="max-width:90px;">
        <span>-</span>
        <input type="text" name="r_tel3" class="form-control" style="max-width:90px;">
      </div>
    </div>
    <div class="mb-3"><label class="form-label">이메일</label><input type="text" name="r_email" class="form-control"></div>
    <div class="mb-3">
      <label class="form-label">우편번호</label>
      <div class="input-group">
        <input type="text" name="r_zip" class="form-control" placeholder="우편번호">
        <button type="button" onclick="FindZip(2)" class="btn btn-zipsearch">검색</button>
      </div>
    </div>
    <div class="mb-3"><label class="form-label">주소</label><input type="text" name="r_juso" class="form-control"></div>
    <div class="mb-3"><label class="form-label">요청사항</label><textarea name="memo" rows="3" class="form-control"></textarea></div>

    <div class="text-center mt-4">
      <button type="button" class="btn-next" onclick="Check_Value()">다 음</button>
    </div>
  </div>

  <div class="order-right">
    <div class="section-title">결제 요약</div>
    <?php
    for ($i = 1; $i <= $n_cart; $i++) {
      if (!$cart[$i]) continue;
      list($id, $num, $opt1, $opt2) = explode("^", $cart[$i]);
      $res = mysqli_query($db, "SELECT * FROM product WHERE id=$id");
      $row = mysqli_fetch_array($res);
      $img = $row["image1"] ?: "nopic.png";
      $name = $row["name"];
      $price = $row["price"];
      $discount = $row["discount"];
      $sale = $discount ? round($price * (100 - $discount) / 100, -3) : $price;
      $sum = $sale * $num;
      $total += $sum;
      echo "<div class='d-flex align-items-center mb-3'>";
      echo "<img src='product/$img' width='50' class='me-3 rounded'>";
      echo "<div><div><strong>$name</strong></div><small>" . number_format($sale) . "₩ × $num</small></div></div>";
    }
    $shipping = ($total < $max_baesongbi) ? $baesongbi : 0;
    ?>
    <hr>
    <div class="order-summary">
      <p>상품합계: <strong><?= number_format($total) ?>₩</strong></p>
      <p>배송비: <strong><?= number_format($shipping) ?>₩</strong></p>
      <p class="total">총 결제금액: <?= number_format($total + $shipping) ?>₩</p>
    </div>
  </div>
</div>
</form>

<?php include "main_bottom.php"; ?>
