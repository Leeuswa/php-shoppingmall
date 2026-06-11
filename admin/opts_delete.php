<?php

include "../common.php";

$id1 = $_REQUEST["id1"];  
$id = $_REQUEST["id"];    


$sql = "DELETE FROM opts WHERE id = $id1";
$result = mysqli_query($db, $sql);

if (!$result) exit("에러: $sql");

echo("<script>location.href='opts.php?id=$id'</script>");

?>
