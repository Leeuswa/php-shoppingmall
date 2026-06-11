<?php

include "../common.php";

$id = $_REQUEST["id"]; 
$uid = $_REQUEST["uid"];
$pwd = $_REQUEST["pwd"];  
$name = $_REQUEST["name"];
$zip = $_REQUEST["zip"];
$email = $_REQUEST["email"];  
$tel1 =  $_REQUEST["tel1"];
$tel2 =  $_REQUEST["tel2"];
$tel3 = $_REQUEST["tel3"];
$gubun = $_REQUEST["gubun"];
$birthday1 =  $_REQUEST["birthday1"];
$birthday2 =  $_REQUEST["birthday2"];
$birthday3 =  $_REQUEST["birthday3"];
$juso = $_REQUEST["juso"];


$tel = sprintf("%-3s%-4s%-4s",$tel1,$tel2,$tel3);
$birthday = sprintf("%04d-%02d-%02d",$birthday1,$birthday2,$birthday3);

// Update 쿼리 수정
$sql = "update member set pwd='$pwd',zip='$zip',email='$email', name='$name', tel='$tel',gubun=$gubun, birthday='$birthday', juso='$juso' WHERE id=$id";
$result = mysqli_query($db, $sql);
if (!$result) exit("에러: ".mysqli_error($db));



echo("<script>location.href='member.php'</script>");



?>
