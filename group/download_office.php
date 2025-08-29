<?php
include("resource.inc");
$id = $_GET['id'];
$t = $_GET['t'];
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

$link_file = $item['document_link'] != "" ? $item['document_link'] : ("https://tlms.scotsenglish.edu.vn/subject/document/" . $item['document_file']);
if ($item['is_convert'] == 1) {
    $link_file = ("https://tlms.scotsenglish.edu.vn/subject/document/" . $item['document_file']);
}
if ($item['is_convert'] == 2) {
    $link_file = ("https://tlms.scotsenglish.edu.vn/subject/document/" . $item['document_file_new']);
}
if (!empty($link_file)) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    header('Content-Disposition: attachment; filename="' . basename($link_file) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');

    // Đọc file từ URL
    readfile($link_file);
    exit;
} else {
    echo "Không tìm thấy link file";
}
?>
