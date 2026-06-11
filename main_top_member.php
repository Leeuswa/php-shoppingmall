<?php include_once "common.php"; ?>
<!doctype html>
<html lang="kr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>DISCERNMENT</title>
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard/dist/web/static/pretendard.css" rel="stylesheet">
	<link href="css/my.css" rel="stylesheet">
	<script src="js/jquery-3.7.1.min.js"></script>
	<script src="js/bootstrap.bundle.min.js"></script>
	<style>
		body {
			font-family: 'Pretendard', 'Noto Sans KR', sans-serif;
			background-color: #fff;
			color: #111;
			margin: 0;
			padding: 0;
		}
		a {
			text-decoration: none;
			color: #111;
			transition: 0.2s ease;
		}
		a:hover {
			color: #888;
		}
		.topbar {
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding: 30px 40px 10px;
			flex-wrap: wrap;
		}
		.topbar .logo {
			font-size: 28px;
			font-weight: 800;
			letter-spacing: 2px;
			text-transform: uppercase;
		}
		.topbar .nav-menu {
			display: flex;
			gap: 20px;
			font-size: 13px;
			letter-spacing: 1px;
			font-weight: 500;
		}
		.carousel img {
			height: 480px;
			object-fit: cover;
			border-radius: 0;
		}
		.category-bar {
			display: flex;
			justify-content: center;
			align-items: center;
			gap: 25px;
			padding: 20px 0;
			border-top: 1px solid #eee;
			border-bottom: 1px solid #eee;
			font-size: 14px;
			font-weight: 500;
			letter-spacing: 0.5px;
		}
		.category-bar a {
			text-transform: uppercase;
			position: relative;
		}
		.category-bar a::after {
			content: "";
			position: absolute;
			bottom: -4px;
			left: 0;
			width: 0;
			height: 1px;
			background: #111;
			transition: width 0.3s;
		}
		.category-bar a:hover::after {
			width: 100%;
		}
		.search-bar {
			display: flex;
			justify-content: center;
			padding: 15px 0;
			margin-bottom: 30px;
		}
		.search-bar input {
			border: none;
			border-bottom: 1px solid #ccc;
			outline: none;
			font-size: 13px;
			padding: 4px 8px;
			width: 180px;
			background: transparent;
			margin-right: 10px;
		}
		.search-bar button {
			border: none;
			background: #000;
			color: #fff;
			padding: 5px 12px;
			font-size: 12px;
			border-radius: 3px;
			cursor: pointer;
		}
	</style>
</head>
<body>
<div class="container-fluid px-4">

	<!-- 상단 로고 & 메뉴 -->
	<div class="topbar">
		<div class="logo"><a href="index.html">DISCERNMENT</a></div>

		<?php $cookie_id = $_COOKIE["cookie_id"] ?? ""; ?>
		<div class="nav-menu">
			<a href="index.html">HOME</a>
			<?php if (!$cookie_id): ?>
				<a href="member_login.php">LOGIN</a>
				<a href="member_join.php">JOIN</a>
			<?php else: ?>
				<a href="member_logout.php">LOGOUT</a>
				<a href="member_edit.php">MY PAGE</a>
			<?php endif; ?>
			<a href="cart.php">BAG</a>
			<?php if (!$cookie_id): ?>
				<a href="jumun_login.php">ORDERS</a>
			<?php else: ?>
				<a href="jumun.php">ORDERS</a>
			<?php endif; ?>
			<a href="qa.html">CONTACT</a>
			<a href="faq.html">HELP</a>
		</div>
	</div>

	
</div>
</body>
</html>
