<?php
include "group.processor.php";
include("resource.inc");
$aut        = getAuthorised();
$menu_array = array("../index.php", "../group/group_showlist.php");
if ($aut[0] == 2) {
    $menu_array = array("../index.php", "../index.php");
}
print_header(array($title_scots, $title_class, $title_add), 'sortable', $aut[1]);
if ($_SESSION['UserName'] == 'Coverteacher@scotsenglish.vn') {
    header("Location: ../access_denied.php");
}
$id = $_REQUEST['id'];
$t = $_REQUEST['t'];
if ($t === 'spd') {
    $name_table = 'syllabus_plan_document';
} elseif ($t === 'sd') {
    $name_table = 'syllabus_document';
} else {
    http_response_code(404);
    echo "404 Not Found";
    exit;
}
$sql = "SELECT * FROM $db_common_database.$name_table WHERE id = $id";
$item = $database->excute_query_return_record($sql);
$link_file = $item['document_link'] != "" ? $item['document_link'] : ("../subject/document/" . $item['document_file']);

//$objPHPExcel = PHPExcel_IOFactory::load($link_file);
//echo'<pre>'; print_r($link_file); echo '</pre>';

?>


<iframe
        src="https://scotsenglishaus-my.sharepoint.com/:x:/g/personal/duyld_scotsenglish_com/EQDx8KKzhpFUGo8o6lMcuBoBfNPJkPwNPEZ3NfonK6_q2g?e=laIKHH"
        width="100%"
        height="750px"
        frameborder="0"
        onload="iframeLoaded()">
</iframe>




<!--<script>-->
<!--    // Ngăn chặn nhấp chuột phải-->
<!--    document.addEventListener('contextmenu', function(e) {-->
<!--        e.preventDefault();-->
<!--    });-->
<!---->
<!--    // Ngăn chặn phím tắt-->
<!--    document.addEventListener('keydown', function(e) {-->
<!--        if (e.key === 'F12' || (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J')) || (e.ctrlKey && e.key === 'U')) {-->
<!--            e.preventDefault();-->
<!--        }-->
<!--    });-->
<!--</script>-->
<!---->
