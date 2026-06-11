<?php include "main_top.php"; ?>
<?php
include "common.php";

$cart = $_COOKIE["cart"] ?? array();
$n_cart = $_COOKIE["n_cart"] ?? 0;
$total = 0;
?>

<style>
body {
  background-color: #f8f8f8;
}
.cart-box {
  width: 100%;
  max-width: 960px;
  margin: 60px auto;
  background: #fff;
  border: 1px solid #ddd;
  padding: 40px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.06);
  font-size: 14px;
}
.cart-box h4 {
  font-weight: 700;
  text-align: left;
  margin-bottom: 30px;
  font-size: 22px;
  color: #333;
}
.table th, .table td {
  vertical-align: middle;
  text-align: center;
}
.table th {
  background-color: #f0f0f0;
  color: #555;
  font-weight: 600;
}
.total-box {
  border-top: 1px solid #eee;
  margin-top: 30px;
  padding-top: 20px;
  font-size: 15px;
  text-align: right;
  color: #333;
}
.total-box p {
  margin: 6px 0;
}
.total-box strong {
  color: #111;
}
.cart-actions .btn {
  padding: 10px 24px;
  font-size: 14px;
  border-radius: 4px;
  margin: 0 6px;
}
.btn-dark {
  background-color: #000;
  border: none;
}
</style>

<div class="cart-box">
  <h4>My Shopping Cart</h4>
  <form name="form2" method="post" action="">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Image</th>
          <th>Product Info</th>
          <th>Unit Price</th>
          <th>Quantity</th>
          <th>Total</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php
      if ($n_cart > 0) {
        for ($i = 1; $i <= $n_cart; $i++) {
          if (!isset($_COOKIE["cart"][$i]) || !$_COOKIE["cart"][$i]) continue;

          list($id, $num, $opts1, $opts2) = explode("^", $cart[$i]);

          $sql = "SELECT * FROM product WHERE id=$id";
          $result = mysqli_query($db, $sql);
          $row = mysqli_fetch_array($result);

          $name = $row["name"];
          $image = $row["image1"] ?: "nopic.png";
          $price = $row["price"];
          $discount = $row["discount"];

          $opts1_name = $opts2_name = "";
          if ($opts1) {
            $res1 = mysqli_query($db, "SELECT * FROM opts WHERE id=$opts1");
            if ($res1) $opts1_name = mysqli_fetch_array($res1)["name"];
          }
          if ($opts2) {
            $res2 = mysqli_query($db, "SELECT * FROM opts WHERE id=$opts2");
            if ($res2) $opts2_name = mysqli_fetch_array($res2)["name"];
          }

          $sale_price = ($discount) ? round($price * (100 - $discount) / 100, -3) : $price;
          $sum = $sale_price * $num;
          $total += $sum;
      ?>
        <tr>
          <td><img src="product/<?= $image ?>" width="60"></td>
          <td class="text-start">
            <b><?= $name ?></b><br>
            <small><span class="text-muted">Options:</span> <?= $opts1_name ?> <?= $opts2_name ?></small>
          </td>
          <td><?= number_format($sale_price) ?>₩</td>
          <td>
            <input type="text" name="num<?= $i ?>" value="<?= $num ?>" size="2" class="form-control form-control-sm d-inline w-50">
            <a href="javascript:cart_edit('update','<?= $i ?>')" class="btn btn-sm btn-outline-primary">Update</a>
          </td>
          <td><?= number_format($sum) ?>₩</td>
          <td><a href="javascript:cart_edit('delete','<?= $i ?>')" class="btn btn-sm btn-outline-danger">Remove</a></td>
        </tr>
      <?php }} ?>
      </tbody>
    </table>

    <div class="total-box">
      <?php $baseongbi = ($total < $max_baesongbi) ? $baesongbi : 0; ?>
      <p>Product Total: <strong><?= number_format($total) ?>₩</strong></p>
      <p>Shipping Fee: <strong><?= number_format($baseongbi) ?>₩</strong></p>
      <p><b>Grand Total: <strong style="font-size: 17px; color:#000;"><?= number_format($total + $baseongbi) ?>₩</strong></b></p>
    </div>

    <div class="text-center mt-4 cart-actions">
      <a href="index.html" class="btn btn-outline-secondary">Continue Shopping</a>
      <a href="javascript:cart_edit('deleteall',0)" class="btn btn-outline-secondary">Clear Cart</a>
      <a href="order.php" class="btn btn-dark">Checkout</a>
    </div>
  </form>
</div>

<script>
function cart_edit(kind,pos) 
{
  if (kind=="deleteall") 
    location.href = "cart_edit.php?kind=deleteall";
  else if (kind=="edit") 
    location.href = "cart_edit.php?kind=edit"; 
  else if (kind=="delete")
    location.href = "cart_edit.php?kind=delete&pos="+pos;
  else if (kind=="insert")	{
    var num=eval("form2.num"+pos).value;
    location.href = "cart_edit.php?kind=insert&pos="+pos+"&num="+num;
  }
  else if (kind=="update")	{
    var num=eval("form2.num"+pos).value;
    location.href = "cart_edit.php?kind=update&pos="+pos+"&num="+num;
  }
}
</script>

<?php include "main_bottom.php"; ?>
