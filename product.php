<?php
include "common.php";
include "main_top.php";

$id = $_REQUEST["id"];
$sql = "SELECT * FROM product WHERE id=$id";
$result = mysqli_query($db, $sql);
if (!$result) exit("에러: $sql");
$row = mysqli_fetch_array($result);

$name = $row["name"];
$image1 = $row["image1"] ?: "nopic.png";
$image2 = $row["image2"] ?: "nopic.png";
$image3 = $row["image3"];
$price = $row["price"];
$price_display = number_format($price);
$discount = $row["discount"];
$sale_price = $discount ? round($price * (100 - $discount) / 100, -3) : 0;
$sale_price_display = $discount ? number_format($sale_price) : "";
$icon = "";
if ($row["icon_new"]) $icon .= "<img src='images/i_new.gif'> ";
if ($row["icon_hit"]) $icon .= "<img src='images/i_hit.gif'> ";
if ($row["icon_sale"]) $icon .= "<img src='images/i_sale.gif'> <font color='red' size='3'>{$discount}%</font>";

$opt1_name = "옵션1";
$opt2_name = "옵션2";

if ($row['opt1']) {
    $res = mysqli_query($db, "SELECT name FROM opt WHERE id={$row['opt1']}");
    if ($res && $tmp = mysqli_fetch_array($res)) $opt1_name = $tmp['name'];
}
if ($row['opt2']) {
    $res = mysqli_query($db, "SELECT name FROM opt WHERE id={$row['opt2']}");
    if ($res && $tmp = mysqli_fetch_array($res)) $opt2_name = $tmp['name'];
}

$opt_sql1 = "SELECT * FROM opts WHERE opt_id={$row['opt1']} ORDER BY name";
$res1 = mysqli_query($db, $opt_sql1);
$opt_sql2 = "SELECT * FROM opts WHERE opt_id={$row['opt2']} ORDER BY name";
$res2 = mysqli_query($db, $opt_sql2);
?>

<style>
.detail-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 60px;
    margin: 60px 0;
    padding: 0 20px;
}
.detail-image {
    flex: 1 1 45%;
    text-align: center;
}
.detail-image img {
    width: 100%;
    max-width: 500px;
    border-radius: 8px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    cursor: zoom-in;
}
.detail-info {
    flex: 1 1 45%;
    font-size: 14px;
    color: #111;
    background: #f9f9f9;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}
.detail-info h2 {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 10px;
}
.detail-info .price-area {
    margin: 15px 0;
    font-size: 16px;
}
.detail-info .price-area strike {
    color: #aaa;
    margin-right: 10px;
}
.detail-info .price-area b {
    color: #e60023;
    font-weight: bold;
    font-size: 18px;
}
.detail-info select,
.detail-info input[type="text"] {
    margin-top: 4px;
    margin-bottom: 15px;
    font-size: 13px;
}
.detail-info .btn-wrap {
    margin-top: 20px;
    display: flex;
    gap: 10px;
}
.detail-info .btn-wrap a {
    flex: 1;
    padding: 10px;
    text-align: center;
    border-radius: 4px;
    font-weight: 500;
    border: 1px solid #111;
}
.detail-info .btn-buy {
    background: #111;
    color: white;
}
.detail-info .btn-cart {
    background: white;
    color: #111;
}
.detail-desc {
    margin: 60px auto;
    padding: 30px;
    background: #f8f8f8;
    border-radius: 8px;
    font-size: 15px;
    line-height: 1.7em;
    color: #333;
    max-width: 960px;
}
.detail-bottom {
    margin: 80px 0;
    text-align: center;
}
.detail-bottom img {
    max-width: 90%;
}
</style>

<script>
function cal_price() {
    const price = parseInt(document.form2.price.value);
    const num = parseInt(document.form2.num.value);
    const total = price * num;
    document.form2.prices.value = total.toLocaleString();
}
function check_form2(str) {
    if (form2.opts1.value == 0) {
        alert("<?= $opt1_name ?>을(를) 선택하십시요.");
        form2.opts1.focus();
        return;
    }
    if (form2.opts2.value == 0) {
        alert("<?= $opt2_name ?>을(를) 선택하십시요.");
        form2.opts2.focus();
        return;
    }
    if (!form2.num.value) {
        alert("수량을 입력하십시요.");
        form2.num.focus();
        return;
    }
    if (str == "D") {
        form2.action = "cart_edit.php";
        form2.kind.value = "order";
        form2.submit();
    } else {
        form2.action = "cart_edit.php";
        form2.submit();
    }
}
</script>

<form name="form2" method="post">
<input type="hidden" name="price" value="<?= $sale_price ?: $price ?>">
<input type="hidden" name="id" value="<?= $id ?>">
<input type="hidden" name="kind" value="insert">

<div class="detail-wrap">
    <div class="detail-image">
        <img src="product/<?= $image2 ?>" alt="<?= $name ?>" data-bs-toggle="modal" data-bs-target="#zoomModal">
    </div>
    <div class="detail-info">
        <h2><?= $name ?></h2>
        <div><?= $icon ?></div>
        <div class="price-area">
            <?php if ($sale_price): ?>
                <strike><?= $price_display ?> 원</strike>
                <b><?= $sale_price_display ?> 원</b>
            <?php else: ?>
                <b><?= $price_display ?> 원</b>
            <?php endif; ?>
        </div>

        <div><?= $opt1_name ?><br>
            <select name="opts1" class="form-select">
                <option value="0">선택하세요</option>
                <?php while ($opt = mysqli_fetch_array($res1)) {
                    echo "<option value='{$opt['id']}'>{$opt['name']}</option>";
                } ?>
            </select>
        </div>
        <div><?= $opt2_name ?><br>
            <select name="opts2" class="form-select">
                <option value="0">선택하세요</option>
                <?php while ($opt = mysqli_fetch_array($res2)) {
                    echo "<option value='{$opt['id']}'>{$opt['name']}</option>";
                } ?>
            </select>
        </div>
        <div>수량<br>
            <input type="text" name="num" value="1" class="form-control" style="width:120px;" onChange="cal_price()">
        </div>
        <div>금액<br>
            <input type="text" name="prices" value="<?= $sale_price_display ?: $price_display ?>" class="form-control" readonly style="border:0;background:#f9f9f9;font-weight:bold;width:150px">
        </div>
        <div class="btn-wrap">
            <a href="javascript:check_form2('D')" class="btn-buy">BUY NOW</a>
            <a href="javascript:check_form2('C')" class="btn-cart">ADD TO CART</a>
        </div>
    </div>
</div>
</form>

<!-- 제품 설명 추가 -->
<div class="detail-desc">
    <h4 class="mb-3">제품 설명</h4>
    <p><?= nl2br($row["contents"]) ?></p>
</div>

<!-- 상세 이미지 출력 -->
<div class="detail-bottom">
    <h4 class="mb-4">제품 상세정보</h4>
    <?php if ($image3) echo "<img src='product/$image3'>"; ?>
</div>

<!-- 확대 이미지 모달 -->
<div class="modal fade" id="zoomModal" tabindex="-1" aria-labelledby="zoomModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header bg-light">
        <h5 class="modal-title"><?= $name ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="닫기"></button>
      </div>
      <div align="center" class="modal-body">
        <img src="product/<?= $image2 ?>" class="img-thumbnail">
      </div>
    </div>
  </div>
</div>

<?php include "main_bottom.php"; ?>
