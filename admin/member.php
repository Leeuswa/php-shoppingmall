<?php
	error_reporting(E_ALL);
	ini_set("display_errors", 1);
	include "../common.php";

	$text1 = $_REQUEST["text1"] ?? "";
	$sel1 = $_REQUEST["sel1"] ?? 1;

	if ($sel1 == 1)
		$sql = "SELECT * FROM member WHERE name LIKE '%$text1%' ORDER BY name;";
	else
		$sql = "SELECT * FROM member WHERE id LIKE '%$text1%' ORDER BY id;";

	$args = "text1=$text1&sel1=$sel1";
	$result = mypagination($sql, $args, $count, $pagebar);

	$count = mysqli_num_rows($result);
	$sql_count = "SELECT COUNT(*) AS total FROM member";
	$result_count = mysqli_query($db, $sql_count);
	$row_count = mysqli_fetch_assoc($result_count);
	$total_members = $row_count['total'];
?>
<!doctype html>
<html lang="kr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>INDUK Mall 관리자</title>
	<link href="../css/bootstrap.min.css" rel="stylesheet">
	<link href="../css/admin-style.css" rel="stylesheet"> <!-- 새 관리자 CSS -->
	<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR&display=swap" rel="stylesheet">
	<script src="../js/jquery-3.7.1.min.js"></script>
	<script src="../js/bootstrap.bundle.min.js"></script>
	<script src="../js/my.js"></script>
</head>
<body>

<div class="container my-4">
	<script> document.write(admin_menu());</script>

	<div class="row mx-1 justify-content-center">
		<div class="col">

			<h4 class="text-center">회원 관리</h4>

			<form name="form1" method="post" action="member.php">
				<div class="card mb-3 shadow-sm">
					<div class="card-body py-2">
						<div class="row align-items-center justify-content-between">
							<div class="col-auto">
								<span class="ms-2">총 회원수: <b class="text-danger"><?= $count ?></b></span>
							</div>
							<div class="col-md-auto">
								<div class="input-group input-group-sm">
									<select name="sel1" class="form-select form-select-sm">
										<option value="1" <?= ($sel1 == 1) ? "selected" : "" ?>>이름</option>
										<option value="2" <?= ($sel1 == 2) ? "selected" : "" ?>>아이디</option>
									</select>
									<input type="text" name="text1" value="<?= $text1 ?>" class="form-control" placeholder="검색어 입력"
										onKeydown="if (event.keyCode == 13) { form1.submit(); }">
									<button class="btn mycolor1" type="submit">검색</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</form>

			<div class="table-responsive">
				<table class="table table-bordered table-hover text-center align-middle">
					<thead class="table-light">
						<tr>
							<th>아이디</th>
							<th>이름</th>
							<th>핸드폰</th>
							<th>E-Mail</th>
							<th>구분</th>
							<th>관리</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($result as $row): 
							$gubun = ($row["gubun"] == 0) ? "회원" : "탈퇴";
							$tel = substr($row["tel"], 0, 3) . "-" . substr($row["tel"], 3, 4) . "-" . substr($row["tel"], 7, 4);
						?>
						<tr>
							<td><?= $row["id"] ?></td>
							<td><?= $row["name"] ?></td>
							<td><?= $tel ?></td>
							<td align="left" class="px-2"><?= $row["email"] ?></td>
							<td>
								<span class="badge bg-<?= ($row["gubun"] == 0) ? 'success' : 'danger' ?>">
									<?= $gubun ?>
								</span>
							</td>
							<td>
								<a href="member_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary mybutton-blue">수정</a>
								<a href="member_delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger mybutton-red"
								   onclick="return confirm('삭제할까요?');">삭제</a>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>

			<div class="pagebar">
				<?= $pagebar ?>
			</div>
		</div>
	</div>
</div>

</body>
</html>
