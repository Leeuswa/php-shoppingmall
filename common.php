<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set("display_errors", 1);

mysqli_report(MYSQLI_REPORT_OFF);

$db = mysqli_connect("localhost", "shop45", "1234", "shop45");
if (!$db) exit("DB에러");

$a_state = array("전체", "주문신청", "주문확인", "입금확인", "배송중", "주문완료", "주문취소");
$n_state = count($a_state);

$a_menu = array("분류선택", "OUTWEAR", "TOP", "BOTTOM", "ACC");
$n_menu = count($a_menu);

$a_icon = array("아이콘 선택", "New", "Hit", "Sale");
$n_icon = count($a_icon);

$a_text1 = array("", "제품이름", "제품번호");
$n_text1 = count($a_text1);

$a_status = array("메뉴선택", "판매중", "판매중지", "품절");
$n_status = count($a_status);

$baesongbi = 2500;           // 기본 배송비
$max_baesongbi = 100000;     // 무료 배송 기준 금액

// 카드 종류 배열
$a_card = array("", "국민카드", "신한카드", "우리카드", "하나카드");

// 은행 종류 배열
$a_bank = array("", "국민은행 111-00000-0000", "신한은행 222-00000-0000");

// 페이지네이션 관련 기본값
$page_line = 5;
$page_block = 5;

if (!function_exists("mypagination")) {
    function mypagination($query, $args, &$count, &$pagebar)
    {
        global $db, $page_line, $page_block;

        $page = $_REQUEST["page"] ? $_REQUEST["page"] : 1;
        $url = basename($_SERVER['PHP_SELF']) . "?" . $args;

        $sql = strtolower($query);
        $sql = "select count(*)" . substr($sql, strpos($sql, "from"));
        $result = mysqli_query($db, $sql);
        if (!$result) exit("에러:$sql");
        $row = mysqli_fetch_array($result);
        $count = $row[0];

        $first = ($page - 1) * $page_line;

        $sql = str_replace(";", "", $query);
        $sql .= " limit $first, $page_line";
        $result = mysqli_query($db, $sql);
        if (!$result) exit("에러: $sql");

        $pages = ceil($count / $page_line);
        $blocks = ceil($pages / $page_block);
        $block = ceil($page / $page_block);
        $page_s = $page_block * ($block - 1);
        $page_e = $page_block * $block;
        if ($blocks <= $block) $page_e = $pages;

        // ✨ 페이지바 디자인 - DISCREMENT 스타일
        $pagebar = "<div class='text-center my-4'>
            <div style='display:inline-block; font-size:14px;'>";

        if ($block > 1) {
            $pagebar .= "<a href='$url&page=$page_s' style='margin:0 6px; color:#555; text-decoration:none;'>Prev</a>";
        }

        for ($i = $page_s + 1; $i <= $page_e; $i++) {
            if ($page == $i) {
                $pagebar .= "<strong style='margin:0 6px; color:black;'>$i</strong>";
            } else {
                $pagebar .= "<a href='$url&page=$i' style='margin:0 6px; color:#555; text-decoration:none;'>$i</a>";
            }
        }

        if ($block < $blocks) {
            $pagebar .= "<a href='$url&page=" . ($page_e + 1) . "' style='margin:0 6px; color:#555; text-decoration:none;'>Next</a>";
        }

        $pagebar .= "</div></div>";

        return $result;
    }
}
?>
