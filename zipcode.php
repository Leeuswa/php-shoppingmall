<!doctype html>
<html lang="kr" style="overflow:hidden">
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>INDUK Mall</title>
   <link href="css/bootstrap.min.css" rel="stylesheet">
   <link href="css/my.css" rel="stylesheet">
   <script src="js/jquery-3.7.1.min.js"></script>
   <script src="js/bootstrap.bundle.min.js"></script>
</head>
<body>

<?php
$db = mysqli_connect("localhost", "zip", "zips", "zip");
if (!$db) exit("DB연결에러");

$zip_kind = $_REQUEST["zip_kind"] ?? "0";
$sel = $_REQUEST["sel"] ?? 1;
$text1 = $_REQUEST["text1"] ?? "";
?>

<script>
function SearchZip() {
   if (!form.text1.value) {
      alert("검색어를 입력하세요.");
      form.text1.focus();
      return;
   }
   form.submit();
}

function SendZip(zip_kind) {
   if (!form1.jusor.value) {
      alert("나머지 주소를 입력해 주세요.");
      form1.jusor.focus();
      return;
   }
   var str = form1.post_no.value;
   var zip = "", juso = "";
   if (str.includes("^^")) {
      let temp = str.split("^^");
      zip = temp[0];
      juso = temp[1];
   }
   juso += " " + form1.jusor.value;

   if (zip_kind == 1) {
      opener.form2.o_zip.value = zip;
      opener.form2.o_juso.value = juso;
   } else if (zip_kind == 2) {
      opener.form2.r_zip.value = zip;
      opener.form2.r_juso.value = juso;
   } else {
      opener.form2.zip.value = zip;
      opener.form2.juso.value = juso;
   }
   self.close();
}
</script>

<div class="container mt-4" style="max-width:500px;">
   <h4 class="text-center mb-4">우편번호 (Zipcode)</h4>

   <form name="form" method="post" action="zipcode.php">
      <input type="hidden" name="zip_kind" value="<?= $zip_kind ?>">
      <div class="mb-3">
         <label class="form-label text-muted">검색할 도로명이나 건물명 일부를 입력해 주세요</label>
         <div class="input-group input-group-sm">
            <select name="sel" class="form-select" style="max-width:90px;">
               <option value="1" <?= $sel==1 ? "selected" : "" ?>>서울</option>
               <option value="2" <?= $sel==2 ? "selected" : "" ?>>경기</option>
               <option value="3" <?= $sel==3 ? "selected" : "" ?>>인천</option>
               <option value="4" <?= $sel==4 ? "selected" : "" ?>>강원</option>
               <option value="5" <?= $sel==5 ? "selected" : "" ?>>충북</option>
               <option value="6" <?= $sel==6 ? "selected" : "" ?>>세종</option>
               <option value="7" <?= $sel==7 ? "selected" : "" ?>>충남</option>
               <option value="8" <?= $sel==8 ? "selected" : "" ?>>대전</option>
               <option value="9" <?= $sel==9 ? "selected" : "" ?>>경북</option>
               <option value="10" <?= $sel==10 ? "selected" : "" ?>>대구</option>
               <option value="11" <?= $sel==11 ? "selected" : "" ?>>울산</option>
               <option value="12" <?= $sel==12 ? "selected" : "" ?>>부산</option>
               <option value="13" <?= $sel==13 ? "selected" : "" ?>>경남</option>
               <option value="14" <?= $sel==14 ? "selected" : "" ?>>전북</option>
               <option value="15" <?= $sel==15 ? "selected" : "" ?>>전남</option>
               <option value="16" <?= $sel==16 ? "selected" : "" ?>>광주</option>
               <option value="17" <?= $sel==17 ? "selected" : "" ?>>제주</option>
            </select>
            <input type="text" name="text1" class="form-control" value="<?= $text1 ?>" placeholder="검색어를 입력하세요">
            <button type="button" class="btn btn-outline-secondary" onclick="SearchZip()">검색</button>
         </div>
      </div>
   </form>

   <form name="form1">
      <div class="mb-2">
         <select name="post_no" class="form-select form-select-sm">
            <?php
            if ($text1) {
               $sql = "SELECT * FROM zip$sel WHERE juso4 LIKE '%$text1%' OR juso7 LIKE '%$text1%'";
               $result = mysqli_query($db, $sql);
               if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_array($result)) {
                     $zip = $row["zip"];
                     $A = $row["juso1"] . " " . $row["juso2"] . " " . $row["juso3"] . " " . $row["juso4"];
                     if ($row["juso5"]) $A .= $row["juso5"];
                     if ($row["juso6"] != "0") $A .= "-" . $row["juso6"];
                     if ($row["juso7"]) $A .= " " . $row["juso7"];
                     echo "<option value='$zip^^$A'>[$zip] $A</option>";
                  }
               } else {
                  echo "<option value=''>검색 결과 없음</option>";
               }
            } else {
               echo "<option value=''>검색어를 입력하세요</option>";
            }
            ?>
         </select>
      </div>

      <div class="mb-2">
         <input type="text" name="jusor" id="jusor" class="form-control form-control-sm" placeholder="나머지 주소를 입력해 주세요">
      </div>
   </form>

   <div class="text-center mt-3">
      <a href="javascript:SendZip(<?= $zip_kind ?>);" class="btn btn-dark px-4">확 인</a>
   </div>
</div>

</body>
</html>
