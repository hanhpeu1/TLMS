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

$link_file = $item['document_link'] != "" ? $item['document_link'] : ("../subject/document/" . $item['document_file']);
if ($item['is_convert'] == 1) {
    $link_file = ("../subject/document/" . $item['document_file']);
}
if ($item['is_convert'] == 2) {
    $link_file = ("../subject/document/" . $item['document_file_new']);
}

if (file_exists($link_file)) {
    // Thông báo trình duyệt tải file
    header('Content-Description: File Transfer');
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . basename($link_file) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($link_file));

    // Đọc file và gửi ra output
    readfile($link_file);
    exit;
} else {
    echo "<script>
        window.open('$link_file', '_blank');
    </script>";
    exit;
//    echo "File không tồn tại.";
}
?>
