<?php
include "common.php";
include "main_top.php";

$menu = $_REQUEST["menu"];
$sort = $_REQUEST["sort"];

$page_line = 16;
$args = "menu=$menu&sort=$sort";

if ($sort == 1)        $sort_sql = "and icon_new=1 order by id desc";
elseif ($sort == 2)    $sort_sql = "and icon_hit=1 order by id desc";
elseif ($sort == 3)    $sort_sql = "order by name";
elseif ($sort == 4)    $sort_sql = "order by price desc";
else                   $sort_sql = "order by price";

$sql = "SELECT * FROM product WHERE menu=$menu AND status=1 $sort_sql";
$result = mypagination($sql, $args, $count, $pagebar);

$rows = [];
while ($row = mysqli_fetch_array($result)) {
    $rows[] = $row;
}
?>

<style>
.zoom_image img {
    transition: transform 0.3s ease;
}
.zoom_image:hover img {
    transform: scale(1.05);
}
.sort-link {
    display: inline-block;
    margin-right: 6px;
    padding: 6px 12px;
    border-radius: 20px;
    background: #f0f0f0;
    text-decoration: none;
    font-size: 14px;
    color: #555;
}
.sort-link.active {
    background: steelblue;
    color: white;
    font-weight: bold;
}
.card-title a {
    font-size: 16px;
    font-weight: bold;
    text-decoration: none;
    color: #222;
}
.card-title a:hover {
    color: steelblue;
}
.card-text {
    font-size: 15px;
    color: #e60023;
}
</style>

<div class="container mt-5">
    <div class="row mb-3">
        <div class="col text-center">
            <h2 class="fw-bold"><?= $a_menu[$menu] ?? "Menu" ?></h2>
        </div>
    </div>

    <div class="row mb-3 align-items-center">
        <div class="col-sm-4">
            총 <b><?= $count ?></b> 개의 상품이 있습니다.
        </div>
        <div class="col text-end">
            <?php
            $a_sort = ["신상품", "인기상품", "상품명", "높은가격", "낮은가격"];
            for ($i = 1; $i <= count($a_sort); $i++) {
                $class = ($i == $sort) ? "sort-link active" : "sort-link";
                echo "<a href='menu.php?menu=$menu&sort=$i' class='$class'>{$a_sort[$i-1]}</a>";
            }
            ?>
        </div>
    </div>

    <hr class="my-2">

    <div class="row">
        <?php foreach ($rows as $row): 
            $id = $row["id"];
            $name = htmlspecialchars($row["name"]);
            $price = number_format($row["price"]);
            $image = $row["image1"] ?: "nopic.png";
            $link = "product.php?id=$id";

            $discount = $row["discount"];
            $icons = "";
            if ($row["icon_hit"])  $icons .= "<img src='images/i_hit.gif'>&nbsp;";
            if ($row["icon_new"])  $icons .= "<img src='images/i_new.gif'>&nbsp;";
            if ($row["icon_sale"]) $icons .= "<img src='images/i_sale.gif'>&nbsp;<font size='2' color='red'>{$discount}%</font>";

            if ($row["icon_sale"]) {
                $sale_price = round($row["price"] * (100 - $discount) / 100, -3);
                $sale_price = number_format($sale_price);
                $price_str = "<small><strike>{$price} 원</strike></small>&nbsp;&nbsp;<b>{$sale_price} 원</b>";
            } else {
                $price_str = "<b>{$price} 원</b>";
            }
        ?>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="zoom_image text-center">
                    <a href="<?= $link ?>">
                        <img src="product/<?= $image ?>" class="card-img-top img-fluid" style="max-height: 320px; object-fit: contain;">
                    </a>
                </div>
                <div class="card-body bg-light text-center">
                    <div class="card-title">
                        <a href="<?= $link ?>"><?= $name ?></a><br>
                        <?= $icons ?>
                    </div>
                    <p class="card-text"><?= $price_str ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row my-4">
        <div class="col text-center">
            <?= $pagebar ?>
        </div>
    </div>
</div>

<?php include "main_bottom.php"; ?>
