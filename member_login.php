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
		}
		.login-wrapper {
			display: flex;
			justify-content: center;
			align-items: center;
			min-height: 70vh;
			background-color: #fff;
			padding-top: 40px;
			padding-bottom: 60px;
		}
		.login-box {
			background: #fff;
			padding: 40px 30px;
			border-radius: 10px;
			box-shadow: 0 0 20px rgba(0,0,0,0.05);
			width: 100%;
			max-width: 400px;
		}
		.login-title {
			font-size: 20px;
			font-weight: 600;
			text-align: center;
			margin-bottom: 30px;
			letter-spacing: 1px;
		}
		.btn-login {
			background-color: #000;
			color: #fff;
			width: 100%;
			font-size: 14px;
			padding: 10px;
			margin-top: 10px;
		}
		.btn-join {
			background-color: #f4f4f4;
			color: #000;
			width: 100%;
			font-size: 14px;
			padding: 10px;
			margin-top: 10px;
		}
		.extra-links {
			text-align: center;
			font-size: 12px;
			margin-top: 15px;
			color: #666;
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

	

	<!-- 로그인 폼 -->
	<div class="login-wrapper">
		<div class="login-box">
			<div class="login-title">LOGIN</div>
			<form name="form2" method="post" action="member_check.php">
				<div class="mb-3">
					<label for="uid" class="form-label">아이디</label>
					<input type="text" class="form-control" name="uid" id="uid" placeholder="아이디 입력">
				</div>
				<div class="mb-3">
					<label for="pwd" class="form-label">비밀번호</label>
					<input type="password" class="form-control" name="pwd" id="pwd" placeholder="비밀번호 입력">
				</div>
				<button type="button" class="btn btn-login" onclick="Check_Value()">로그인</button>
				<a href="member_join.php" class="btn btn-join">회원가입</a>
				<div class="extra-links">
					<a href="member_idpw.html">아이디 / 비밀번호 찾기</a>
				</div>
			</form>
		</div>
	</div>

</div>

<script>
	function Check_Value() {
		if (!form2.uid.value) {
			alert("아이디를 입력하세요.");
			form2.uid.focus();
			return;
		}
		if (!form2.pwd.value) {
			alert("비밀번호를 입력하세요.");
			form2.pwd.focus();
			return;
		}
		form2.submit();
	}
</script>

</body>
</html>
