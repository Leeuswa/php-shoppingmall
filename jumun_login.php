<?php include "common.php"; ?>
<?php include "main_top.php"; ?>

<?php
$name = $_REQUEST["name"] ?? "";
$email = $_REQUEST["email"] ?? "";

if ($name && $email) {
    setcookie("cookie_name", $name);
    setcookie("cookie_email", $email);
    echo("<script>location.href='jumun.php';</script>");
    exit;
}
?>

<style>
    .login-card {
        max-width: 420px;
        margin: 80px auto;
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        background-color: #ffffff;
    }

    .login-card .card-body {
        padding: 40px;
    }

    .login-card h3 {
        font-weight: 600;
        font-size: 1.8rem;
        margin-bottom: 30px;
    }

    .login-card .form-label {
        font-size: 0.95rem;
        margin-bottom: 6px;
    }

    .login-card .form-control {
        height: 45px;
        font-size: 0.95rem;
        border-radius: 10px;
    }

    .login-card .btn-login {
        background-color: #111;
        color: white;
        padding: 12px;
        border-radius: 10px;
        font-size: 1rem;
        transition: background-color 0.2s ease;
    }

    .login-card .btn-login:hover {
        background-color: #444;
    }

    .login-card .card-footer {
        background-color: #f9f9f9;
        border-top: none;
        border-radius: 0 0 20px 20px;
    }

    .login-card small {
        color: #666;
    }
</style>

<script>
function NoMember_Check() {
    if (!form2.name.value) {
        alert("이름을 입력해 주십시오.");
        form2.name.focus();
        return;
    }
    if (!form2.email.value) {
        alert("E-Mail을 입력해 주십시오.");
        form2.email.focus();
        return;
    }
    form2.submit();
}
</script>

<div class="card login-card">
    <div class="card-body">
        <h3 class="text-center">비회원 주문조회</h3>
        <form name="form2" method="post" action="jumun.php">
            <div class="mb-3">
                <label for="name" class="form-label">이름</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="이름을 입력하세요">
            </div>
            <div class="mb-4">
                <label for="email" class="form-label">이메일</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="이메일 주소를 입력하세요">
            </div>
            <div class="d-grid">
                <a href="javascript:NoMember_Check();" class="btn btn-login">비회원 로그인</a>
            </div>
        </form>
    </div>
    <div class="card-footer text-center py-3">
        <small>※ 회원님은 로그인 후, 이용하세요.</small>
    </div>
</div>

<?php include "main_bottom.php"; ?>
