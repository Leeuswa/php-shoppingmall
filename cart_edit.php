<?php
include "common.php";

$kind = $_REQUEST["kind"] ?? "";
$cart = $_COOKIE["cart"] ?? array();
$n_cart = $_COOKIE["n_cart"] ?? 0;

if (!$n_cart) $n_cart = 0;

switch ($kind) {
    case "insert":
    case "order":
        $pos = $n_cart + 1; // 1부터 시작
        $n_cart++;

        $id = $_REQUEST["id"];
        $num = $_REQUEST["num"];
        $opts1_id = $_REQUEST["opts1"];
        $opts2_id = $_REQUEST["opts2"];

        $temp = implode("^", array($id, $num, $opts1_id, $opts2_id));
        setcookie("cart[$pos]", $temp, time() + 3600, "/");
        setcookie("n_cart", $n_cart, time() + 3600, "/");
        break;

    case "delete":
        $pos = $_REQUEST["pos"];
        setcookie("cart[$pos]", "", time() - 3600, "/");
        break;

    case "update":
        $pos = $_REQUEST["pos"];
        $num = $_REQUEST["num"];
        if (isset($_COOKIE["cart"][$pos])) {
            list($id, $tmp_num, $opts1_id, $opts2_id) = explode("^", $_COOKIE["cart"][$pos]);
            $temp = implode("^", array($id, $num, $opts1_id, $opts2_id));
            setcookie("cart[$pos]", $temp, time() + 3600, "/");
        }
        break;

    case "deleteall":
        if (isset($_COOKIE["cart"])) {
            foreach ($_COOKIE["cart"] as $key => $val) {
                setcookie("cart[$key]", "", time() - 3600, "/");
            }
        }
        setcookie("n_cart", "", time() - 3600, "/");
        break;
}

// 삭제 후 새 페이지에서 쿠키 반영되도록 강제 새로고침
if ($kind == "order") {
    echo "<script>location.href='order.php';</script>";
} else {
    echo "<script>location.href='cart.php';</script>";
    exit;
}
