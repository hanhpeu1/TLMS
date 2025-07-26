<?php
    include "group.processor.php";
    include("resource.inc");
    $aut = getAuthorised();
    $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
    if (strpos($referer, 'scotsenglish') === false) {
        http_response_code(403);
        exit("Bạn không có quyền.");
    }
$encodedId = $_GET['id']; // hoặc biến truyền vào

// Tự động thêm lại padding nếu thiếu
//$mod4 = strlen($encodedId) % 4;
//if ($mod4 > 0) {
//    $encodedId .= str_repeat('=', 4 - $mod4);
//}
//
$id = $encodedId; //base64_decode($encodedId);

// Kiểm tra kết quả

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

    $basePath = "../subject/is_pring/spd/";
    $targetUrl = $basePath . $id . "/index.html";
    if($item['document_file'] && getFileExtension($item['document_file']) === 'html'){
        $targetUrl = '../subject/document/'.$item['document_file'];
    }
    header("Location: $targetUrl");
    exit;
?>
