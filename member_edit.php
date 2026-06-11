<?php include "main_top_member.php"; ?>
<?php include "common.php"; 

$cookie_no = intval($_COOKIE["cookie_no"]);
$sql = "SELECT * FROM member WHERE id = $cookie_no";
$result = mysqli_query($db, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    exit("회원 정보를 찾을 수 없습니다. (ID: $cookie_no)");
}
$row = mysqli_fetch_array($result);

$tel = $row['tel'] ?? "";
$tel1 = $tel2 = $tel3 = "";
if ($tel && strlen($tel) >= 10) {
    $tel1 = substr($tel, 0, 3);
    $tel2 = substr($tel, 3, 4);
    $tel3 = substr($tel, 7);
}

$birthday = $row['birthday'] ?? "";
$birthday1 = $birthday2 = $birthday3 = "";
if ($birthday && strpos($birthday, '-') !== false) {
    list($birthday1, $birthday2, $birthday3) = explode("-", $birthday);
}
?>

<style>
body {
	background-color: #f8f8f8;
}
.form-box {
	width: 100%;
	max-width: 520px;
	min-width: 360px;
	margin: 60px auto;
	padding: 40px;
	background-color: #fff;
	border: 1px solid #ddd;
	border-radius: 12px;
	box-shadow: 0 0 10px rgba(0,0,0,0.05);
	font-size: 15px;
}
.form-box h4 {
	font-weight: 600;
	margin-bottom: 30px;
	text-align: center;
}
.form-label {
	font-weight: 500;
	text-align: right;
}
.form-control {
	border-radius: 0;
}
.btn-submit {
	background-color: #000;
	color: #fff;
	border-radius: 0;
	padding: 10px 30px;
}
</style>

<script>
function FindZip(zip_kind) {
	window.open("zipcode.php?zip_kind=" + zip_kind, "", "scrollbars=no,width=490,height=320");
}

function Check_Value() {
	if (form2.pwd.value != form2.pwd1.value) {
		alert("암호가 일치하지 않습니다."); form2.pwd.focus(); return;
	}
	if (!form2.name.value) {
		alert("이름이 잘못되었습니다."); form2.name.focus(); return;
	}
	if (!form2.birthday1.value || !form2.birthday2.value || !form2.birthday3.value) {
		alert("생일이 잘못되었습니다."); form2.birthday1.focus(); return;
	}
	if (!form2.tel1.value || !form2.tel2.value || !form2.tel3.value) {
		alert("핸드폰이 잘못되었습니다."); form2.tel1.focus(); return;
	}
	if (!form2.zip.value) {
		alert("우편번호가 잘못되었습니다."); form2.zip.focus(); return;
	}
	if (!form2.juso.value) {
		alert("주소가 잘못되었습니다."); form2.juso.focus(); return;
	}
	if (!form2.email.value) {
		alert("이메일이 잘못되었습니다."); form2.email.focus(); return;
	}
	form2.submit();
}
</script>

<div class="container">
	<div class="form-box">
		<h4>회원 정보 수정</h4>
		<form name="form2" method="post" action="member_update.php">
			<div class="row mb-3">
				<label class="col-sm-3 col-form-label form-label">아이디</label>
				<div class="col-sm-9 pt-2"><?=$row["uid"]?></div>
			</div>

			<div class="row mb-3">
				<label class="col-sm-3 col-form-label form-label">새 비밀번호</label>
				<div class="col-sm-9">
					<input type="password" name="pwd" class="form-control">
					<small class="text-muted">※ 비밀번호 변경할 때만 입력.</small>
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-sm-3 col-form-label form-label">비밀번호 확인</label>
				<div class="col-sm-9">
					<input type="password" name="pwd1" class="form-control">
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-sm-3 col-form-label form-label">이름</label>
				<div class="col-sm-9">
					<input type="text" name="name" value="<?=$row["name"]?>" class="form-control">
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-sm-3 col-form-label form-label">휴대폰</label>
				<div class="col-sm-9 d-flex gap-2">
					<input type="text" name="tel1" maxlength="3" value="<?=$tel1?>" class="form-control">
					<input type="text" name="tel2" maxlength="4" value="<?=$tel2?>" class="form-control">
					<input type="text" name="tel3" maxlength="4" value="<?=$tel3?>" class="form-control">
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-sm-3 col-form-label form-label">우편번호</label>
				<div class="col-sm-9 d-flex gap-2">
					<input type="text" name="zip" value="<?=$row["zip"]?>" class="form-control" maxlength="5">
					<a href="javascript:FindZip(0);" class="btn btn-outline-secondary">우편번호 찾기</a>
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-sm-3 col-form-label form-label">주소</label>
				<div class="col-sm-9">
					<input type="text" name="juso" value="<?=$row["juso"]?>" class="form-control">
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-sm-3 col-form-label form-label">E-Mail</label>
				<div class="col-sm-9">
					<input type="text" name="email" value="<?=$row["email"]?>" class="form-control">
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-sm-3 col-form-label form-label">생일</label>
				<div class="col-sm-9 d-flex gap-2">
					<input type="text" name="birthday1" maxlength="4" value="<?=$birthday1?>" class="form-control">
					<input type="text" name="birthday2" maxlength="2" value="<?=$birthday2?>" class="form-control">
					<input type="text" name="birthday3" maxlength="2" value="<?=$birthday3?>" class="form-control">
				</div>
			</div>

			<div class="text-center mt-4">
				<a href="javascript:Check_Value();" class="btn btn-submit">회원정보 수정</a>
			</div>
		</form>
	</div>
</div>

<?php include "main_bottom.php"; ?>