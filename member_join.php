<?php include "main_top_member.php"; ?>

<style>
body {
  background-color: #f8f8f8;
}
.join-box {
  width: 100%;
  max-width: 480px;
  margin: 60px auto;
  padding: 40px;
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 12px;
  box-shadow: 0 0 10px rgba(0,0,0,0.05);
  font-size: 14px;
}
.join-box h4 {
  font-weight: 600;
  margin-bottom: 30px;
  text-align: center;
}
.form-label {
  font-weight: 500;
  margin-bottom: 5px;
}
.btn-submit {
  background-color: #000;
  color: #fff;
  border-radius: 0;
  padding: 10px 30px;
}
.form-control-smaller {
  font-size: 13px;
  padding: 4px 8px;
  height: 32px;
}
</style>

<div class="join-box">
  <h4>회원 가입</h4>
  <form name="form2" method="post" action="member_insert.php">
    <input type="hidden" name="check_id" value="">

    <div class="mb-3">
      <label class="form-label">아이디 *</label>
      <div class="d-flex gap-2 align-items-center">
        <input type="text" name="uid" class="form-control form-control-smaller">
        <a href="#" onclick="check_id(); return false;" class="btn btn-sm btn-secondary text-white mb-1" style="font-size:12px">중복 아이디</a>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">비밀번호 *</label>
      <input type="password" name="pwd" class="form-control form-control-smaller" placeholder="영문자,숫자,밑줄만 이용">
    </div>
    <div class="mb-3">
      <label class="form-label">비밀번호 확인 *</label>
      <input type="password" name="pwd1" class="form-control form-control-smaller" placeholder="영문자,숫자,밑줄만 이용">
    </div>

    <div class="mb-3">
      <label class="form-label">이름 *</label>
      <input type="text" name="name" class="form-control form-control-smaller">
    </div>

    <div class="mb-3">
      <label class="form-label">휴대폰 *</label>
      <div class="d-flex gap-2">
        <input type="text" name="tel1" maxlength="3" value="010" class="form-control form-control-smaller">
        <input type="text" name="tel2" maxlength="4" class="form-control form-control-smaller">
        <input type="text" name="tel3" maxlength="4" class="form-control form-control-smaller">
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">우편번호 *</label>
      <div class="d-flex gap-2">
        <input type="text" name="zip" id="zip11" maxlength="5" class="form-control form-control-smaller">
        <button type="button" onclick="FindZip(0);" class="btn btn-outline-secondary btn-sm">우편번호 찾기</button>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">주소 *</label>
      <input type="text" name="juso" id="juso11" class="form-control form-control-smaller">
    </div>

    <div class="mb-3">
      <label class="form-label">E-Mail *</label>
      <input type="text" name="email" class="form-control form-control-smaller">
    </div>

    <div class="mb-3">
      <label class="form-label">생일 *</label>
      <div class="d-flex gap-2">
        <input type="text" name="birthday1" maxlength="4" placeholder="YYYY" class="form-control form-control-smaller">
        <input type="text" name="birthday2" maxlength="2" placeholder="MM" class="form-control form-control-smaller">
        <input type="text" name="birthday3" maxlength="2" placeholder="DD" class="form-control form-control-smaller">
      </div>
    </div>

    <div class="text-center mt-4">
      <button type="button" onclick="Check_Value();" class="btn btn-submit">회원가입</button>
    </div>
  </form>
</div>

<script>
function FindZip(zip_kind) {
  window.open("zipcode.php?zip_kind=" + zip_kind, "zip", "width=440,height=320,scrollbars=no");
}
function check_id() {
  const f = document.form2;
  if (!f.uid.value.trim()) {
    alert("ID를 입력하십시요.");
    f.uid.focus();
    return;
  }
  window.open("member_idcheck.php?uid=" + encodeURIComponent(f.uid.value), "chkid", "width=300,height=200,scrollbars=no");
}
function Check_Value() {
  const f = document.form2;
  if (!f.check_id.value) {
    alert("중복ID 조사를 먼저 하십시요.");
    f.uid.focus();
    return;
  }
  if (f.check_id.value !== "yes") {
    alert("이미 사용 중인 아이디입니다.");
    f.uid.focus();
    return;
  }
  if (!f.uid.value) {
    alert("아이디가 잘못되었습니다.");
    f.uid.focus();
    return;
  }
  if (!f.pwd.value) {
    alert("암호가 잘못되었습니다.");
    f.pwd.focus();
    return;
  }
  if (!f.pwd1.value) {
    alert("암호가 잘못되었습니다.");
    f.pwd1.focus();
    return;
  }
  if (f.pwd.value != f.pwd1.value) {
    alert("암호가 일치하지 않습니다.");
    f.pwd.focus();
    return;
  }
  if (!f.birthday1.value || !f.birthday2.value || !f.birthday3.value) {
    alert("생일이 잘못되었습니다.");
    f.birthday1.focus();
    return;
  }
  if (!f.tel1.value || !f.tel2.value || !f.tel3.value) {
    alert("핸드폰이 잘못되었습니다.");
    f.tel1.focus();
    return;
  }
  if (!f.zip.value) {
    alert("우편번호가 잘못되었습니다.");
    f.zip.focus();
    return;
  }
  if (!f.juso.value) {
    alert("주소가 잘못되었습니다.");
    f.juso.focus();
    return;
  }
  if (!f.email.value) {
    alert("이메일이 잘못되었습니다.");
    f.email.focus();
    return;
  }
  f.submit();
}
</script>

<?php include "main_bottom.php"; ?>