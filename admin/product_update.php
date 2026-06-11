<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
include "../common.php";

$id       = $_POST["id"];
$menu     = $_POST["menu"];
$code     = mysqli_real_escape_string($db, $_POST["code"]);
$name     = mysqli_real_escape_string($db, $_POST["name"]);
$coname   = mysqli_real_escape_string($db, $_POST["coname"]);
$price    = $_POST["price"];
$opt1     = $_POST["opt1"];
$opt2     = $_POST["opt2"];
$contents = mysqli_real_escape_string($db, $_POST["contents"]);
$status   = $_POST["status"];
$regday   = $_POST["regday"];

$icon_new  = isset($_POST["icon_new"])  ? 1 : 0;
$icon_hit  = isset($_POST["icon_hit"])  ? 1 : 0;
$icon_sale = isset($_POST["icon_sale"]) ? 1 : 0;
$discount  = $_POST["discount"] ?? 0;

$images = [];
for ($i = 1; $i <= 3; $i++) {
    $image_key = "image$i";
    $check_key = "checkno$i";
    $old_name  = $_POST["imagename$i"];

    if (isset($_POST[$check_key]) && file_exists("../product/$old_name")) {
        unlink("../product/$old_name");
        $images[$i] = "";
    }
    elseif ($_FILES[$image_key]["name"]) {
        $src = $_FILES[$image_key]["tmp_name"];
        $dst = $_FILES[$image_key]["name"];
        move_uploaded_file($src, "../product/$dst");
        $images[$i] = $dst;
    }
    else {
        $images[$i] = $old_name;
    }
}

$sql = "
    UPDATE product SET
        menu = '$menu',
        code = '$code',
        name = '$name',
        coname = '$coname',
        price = '$price',
        opt1 = '$opt1',
        opt2 = '$opt2',
        contents = '$contents',
        status = '$status',
        icon_new = '$icon_new',
        icon_hit = '$icon_hit',
        icon_sale = '$icon_sale',
        discount = '$discount',
        regday = '$regday',
        image1 = '{$images[1]}',
        image2 = '{$images[2]}',
        image3 = '{$images[3]}'
    WHERE id = $id
";

$result = mysqli_query($db, $sql);
if (!$result) {
    exit("쿼리 에러: $sql");
}

echo "<script>location.href='product.php'</script>";
?>
