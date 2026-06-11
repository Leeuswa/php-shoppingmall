<?php
include "common.php";
include "main_top.php";

$find_text = $_POST["find_text"] ?? "";
$page = $_REQUEST["page"] ?? 1;
$page_line = 20;
$start = ($page - 1) * $page_line;

$find_text = mysqli_real_escape_string($db, $find_text);

// 전체 상품 수
$sql = "SELECT COUNT(*) FROM product WHERE name LIKE '%$find_text%'";
$result = mysqli_query($db, $sql);
$row = mysqli_fetch_row($result);
$total = $row[0];

// 검색된 상품 목록
$sql = "SELECT * FROM product WHERE name LIKE '%$find_text%' ORDER BY name LIMIT $start, $page_line";
$result = mysqli_query($db, $sql);

// 페이지바 생성
$page_last = ceil($total / $page_line);
$pagebar = "";
for ($i = 1; $i <= $page_last; $i++) {
    if ($i == $page)
        $pagebar .= "<span class='btn btn-sm btn-dark mx-1'>$i</span>";
    else
        $pagebar .= "<a href='product_search.php?page=$i&find_text=$find_text' class='btn btn-sm btn-outline-dark mx-1'>$i</a>";
}
?>

<!-- 스타일 추가 -->
<style>
    .search-table {
        width: 100%;
        font-size: 14px;
        background-color: white;
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    .search-table tr {
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        border-radius: 8px;
    }

    .search-table td {
        padding: 12px;
        vertical-align: middle;
    }

    .search-img {
        width: 60px;
        height: 70px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid #eee;
    }

    .search-name a {
        font-weight: 500;
        color: #111;
        text-decoration: none;
    }

    .search-name a:hover {
        color: #555;
    }

    .icon-set img {
        height: 14px;
    }

    .icon-set font {
        font-size: 13px;
        margin-left: 5px;
    }

    .price-del {
        color: #aaa;
        text-decoration: line-through;
    }

    .price-final {
        font-weight: bold;
        color: #e60023;
    }

    .pagebar-container {
        margin-top: 20px;
    }
</style>

<!-- 검색결과 출력 -->
<div class="row m-1 mt-4 mb-0">
    <div class="col" align="center">
        <h4 class="m-3">상품검색 결과</h4>
        <hr class="m-0">

        <table class="search-table mt-4">
            <tr style="background-color: #f8f9fa; font-weight: 500;">
                <td width="15%" align="center">이미지</td>
                <td width="45%" align="left">상품정보</td>
                <td width="20%" align="center">정가</td>
                <td width="20%" align="center">판매가</td>
            </tr>
            <?php while ($row = mysqli_fetch_array($result)) {
                $id = $row["id"];
                $name = $row["name"];
                $price = number_format($row["price"]);
                $discount = $row["discount"];
                $image = $row["image1"] ?: "nopic.png";
                $link = "product.php?id=$id";

                if ($row["icon_sale"]) {
                    $sale_price = round($row["price"] * (100 - $discount) / 100, -3);
                    $sale_price = number_format($sale_price);
                } else {
                    $sale_price = $price;
                }

                $icons = "";
                if ($row["icon_new"]) $icons .= "<img src='images/i_new.gif'> ";
                if ($row["icon_hit"]) $icons .= "<img src='images/i_hit.gif'> ";
                if ($row["icon_sale"]) $icons .= "<img src='images/i_sale.gif'> <font color='red'>{$discount}%</font>";
                ?>
                <tr>
                    <td align="center">
                        <a href="<?= $link ?>">
                            <img src="product/<?= $image ?>" class="search-img">
                        </a>
                    </td>
                    <td class="search-name">
                        <a href="<?= $link ?>"><?= $name ?></a><br>
                        <div class="icon-set mt-1"><?= $icons ?></div>
                    </td>
                    <td align="center">
                        <?= $row["icon_sale"] ? "<span class='price-del'>{$price} 원</span>" : "{$price} 원" ?>
                    </td>
                    <td align="center"><span class="price-final"><?= $sale_price ?> 원</span></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

<!-- 페이지네이션 -->
<div class="row mb-5 pagebar-container">
    <div class="col text-center">
        <?= $pagebar ?>
    </div>
</div>

<?php include "main_bottom.php"; ?>
