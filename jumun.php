<?php
include "common.php";
include "main_top.php";

$cookie_id = $_COOKIE["cookie_id"] ?? "";
$name = $_REQUEST["name"] ?? "";
$email = $_REQUEST["email"] ?? "";

$page = $_REQUEST["page"] ?? 1;
$args = "";

$cookie_no = $_COOKIE["cookie_no"] ?? 0;

if ($cookie_no) {
    $sql = "SELECT * FROM jumun WHERE member_id=$cookie_no ORDER BY id DESC";
    $args = "page=$page";
} elseif ($name && $email) {
    $sql = "SELECT * FROM jumun WHERE o_name='$name' AND o_email='$email' ORDER BY id DESC";
    $args = "name=$name&email=$email&page=$page";
} else {
    echo "<script>location.href='jumun_login.php';</script>";
    exit;
}

$result = mypagination($sql, $args, $count, $pagebar);
?>

<div class="row m-1 mt-4 mb-0">
    <div class="col" align="center">
        <h4 class="m-3">주문조회</h4>
        <hr class="m-0">
        <table class="table table-sm mb-4">
            <tr height="40" class="bg-light">
                <td width="15%">주문일</td>
                <td width="15%">주문번호</td>
                <td width="35%">제품정보</td>
                <td width="15%" align="right">결제금액</td>
                <td width="20%">주문상태</td>
            </tr>
            <?php
            while ($row = mysqli_fetch_array($result)) {
                $id = $row["id"];
                $jumunday = $row["jumunday"];
                $product_names = $row["product_names"];
                $totalprice = number_format($row["totalprice"]);
                $state = $row["state"];

                $color = "black";
                if ($state == 5) $color = "blue";
                if ($state == 6) $color = "red";

                echo("
                <tr height='40'>
                    <td>$jumunday</td>
                    <td class='mywordwrap'>
                        <a href='jumun_info.php?id=$id' style='font-size:14px;color:#0066CC'>$id</a>
                    </td>
                    <td align='left'>$product_names</td>
                    <td align='right' style='font-size:14px;'>$totalprice</td>
                    <td><font color='$color'>$a_state[$state]</font></td>
                </tr>
                ");
            }
            ?>
        </table>
    </div>
</div>

<!--  Pagination -->
<div class="row mb-4">
    <div class="col">
        <?= $pagebar ?>
    </div>
</div>

<?php include "main_bottom.php"; ?>
