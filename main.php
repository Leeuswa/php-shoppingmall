<?php include "main_top.php"; ?>
<?php include "common.php"; ?>

<style>
	.section-title {
		font-size: 20px;
		font-weight: 600;
		margin-top: 30px;
		margin-bottom: 20px;
		letter-spacing: 1px;
	}

	.product-scroll-wrapper {
		overflow-x: auto;
		overflow-y: hidden;
		padding: 0 10px;
	}

	.product-scroll-wrapper::-webkit-scrollbar {
		height: 8px;
		opacity: 0;
		transition: opacity 0.3s ease;
	}
	.product-scroll-wrapper:hover::-webkit-scrollbar {
		opacity: 1;
	}
	.product-scroll-wrapper::-webkit-scrollbar-thumb {
		background: #ccc;
		border-radius: 4px;
	}
	.product-scroll-wrapper::-webkit-scrollbar-track {
		background: transparent;
	}
	.product-scroll-wrapper {
		scrollbar-width: none;
	}
	.product-scroll-wrapper:hover {
		scrollbar-width: thin;
	}

	.product-grid {
		display: grid;
		grid-auto-flow: column;
		grid-auto-columns: 240px;
		gap: 50px 40px;
		margin-bottom: 60px;
	}

	.product-item {
		position: relative; /* 뱃지를 위한 기준점 */
		width: 240px;
		text-align: center;
		flex-shrink: 0;
	}

	.product-item img {
		width: 100%;
		height: 320px;
		object-fit: cover;
		transition: transform 0.3s ease, box-shadow 0.3s ease;
		border-radius: 8px;
		box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
		border: 1px solid #eee;
	}

	.product-item img:hover {
		transform: scale(1.03);
		box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
	}

	.product-name {
		font-size: 14px;
		font-weight: 400;
		margin-top: 10px;
		color: #111;
	}

	.product-price {
		font-size: 13px;
		color: #777;
		margin-top: 4px;
	}

	.product-badge {
		position: absolute;
		top: 10px;
		left: 10px;
		background-color: #e60023;
		color: white;
		font-size: 11px;
		font-weight: bold;
		padding: 4px 6px;
		border-radius: 4px;
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
		z-index: 2;
	}
</style>

<div class="container-fluid px-0">

<!-- THIS WEEK'S PICKS 섹션 -->
<?php
$sql = "SELECT * FROM product WHERE icon_new=1 AND status=1 ORDER BY rand() LIMIT 16";
$result = mysqli_query($db, $sql);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<div class="section-title text-center">THIS WEEK'S PICKS</div>

<div class="product-scroll-wrapper">
	<div class="product-grid">
	<?php foreach ($products as $row): 
		$id = $row["id"];
		$name = htmlspecialchars($row["name"]);
		$price = number_format($row["price"]);
		$image = $row["image1"] ?: "nopic.png";
		$link = "product.php?id=$id";

		$discount = $row["discount"];
		if ($row["icon_sale"]) {
			$sale_price = round($row["price"] * (100 - $discount) / 100, -3);
			$sale_price = number_format($sale_price);
			$price_str = "<span style='text-decoration:line-through; color:#ccc;'>{$price} 원</span><br><b style='color:#e60023'>{$sale_price} 원</b>";
		} else {
			$price_str = "<b>{$price} 원</b>";
		}
	?>
		<div class="product-item">
			<a href="<?= $link ?>">
				<?php if ($row["icon_hit"]): ?>
					<div class="product-badge">HIT</div>
				<?php endif; ?>
				<img src="product/<?= $image ?>" alt="<?= $name ?>">
				<div class="product-name"><?= $name ?></div>
				<div class="product-price"><?= $price_str ?></div>
			</a>
		</div>
	<?php endforeach; ?>
	</div>
</div>

<!-- 카테고리별 섹션 반복 출력 -->
<?php
for ($menu = 1; $menu < $n_menu; $menu++) {
	$sql = "SELECT * FROM product WHERE status=1 AND menu=$menu ORDER BY rand() LIMIT 5";
	$result = mysqli_query($db, $sql);
	$products = mysqli_fetch_all($result, MYSQLI_ASSOC);

	if (count($products) == 0) continue;
?>
	<div class="section-title d-flex justify-content-between align-items-center px-2">
		<span><?= strtoupper($a_menu[$menu]) ?></span>
		<a href="menu.php?menu=<?= $menu ?>" style="font-size:13px; color:#777;">VIEW MORE +</a>
	</div>

	<div class="product-scroll-wrapper">
		<div class="product-grid">
		<?php foreach ($products as $row): 
			$id = $row["id"];
			$name = htmlspecialchars($row["name"]);
			$price = number_format($row["price"]);
			$image = $row["image1"] ?: "nopic.png";
			$link = "product.php?id=$id";

			$discount = $row["discount"];
			if ($row["icon_sale"]) {
				$sale_price = round($row["price"] * (100 - $discount) / 100, -3);
				$sale_price = number_format($sale_price);
				$price_str = "<span style='text-decoration:line-through; color:#ccc;'>{$price} 원</span><br><b style='color:#e60023'>{$sale_price} 원</b>";
			} else {
				$price_str = "<b>{$price} 원</b>";
			}
		?>
			<div class="product-item">
				<a href="<?= $link ?>">
					<?php if ($row["icon_hit"]): ?>
						<div class="product-badge">HIT</div>
					<?php endif; ?>
					<img src="product/<?= $image ?>" alt="<?= $name ?>">
					<div class="product-name"><?= $name ?></div>
					<div class="product-price"><?= $price_str ?></div>
				</a>
			</div>
		<?php endforeach; ?>
		</div>
	</div>
<?php } ?>

</div> <!-- end container-fluid -->

<?php include "main_bottom.php"; ?>
