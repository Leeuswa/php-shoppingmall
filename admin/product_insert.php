<?php
include "../common.php";

$menu     = $_POST["menu"];
$code     = $_POST["code"];
$name     = addslashes($_POST["name"]);
$coname   = addslashes($_POST["coname"]);
$price    = $_POST["price"];
$opt1     = $_POST["opt1"];
$opt2     = $_POST["opt2"];
$contents = addslashes($_POST["contents"]);
$status   = $_POST["status"];
$regday   = $_POST["regday"] ? $_POST["regday"] : date("Y-m-d");

$icon_new  = isset($_POST["icon_new"])  ? 1 : 0;
$icon_hit  = isset($_POST["icon_hit"])  ? 1 : 0;
$icon_sale = isset($_POST["icon_sale"]) ? 1 : 0;
$discount  = $_POST["discount"] ?? 0;

$image_names = [];
for ($i = 1; $i <= 3; $i++) {
    $img_field = "image$i"; 
    $image_names[$i] = "";
    if ($_FILES[$img_field]['error'] == 0) {
        $image_names[$i] = $_FILES[$img_field]['name'];
        if (!move_uploaded_file($_FILES[$img_field]['tmp_name'], "../product/" . $image_names[$i])) {
            exit("이미지 업로드 실패: $img_field");
        }
    }
}

$sql = "INSERT INTO product (menu, code, name, coname, price, opt1, opt2, contents, status, regday,
        icon_new, icon_hit, icon_sale, discount, image1, image2, image3)
        VALUES ('$menu', '$code', '$name', '$coname', '$price', '$opt1', '$opt2', '$contents', '$status', '$regday',
        '$icon_new', '$icon_hit', '$icon_sale', '$discount', '{$image_names[1]}', '{$image_names[2]}', '{$image_names[3]}')";

$result = mysqli_query($db, $sql);
if (!$result) exit("에러: $sql");

echo "<script>location.href='product.php';</script>";
?>
