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

$link_file = $item['document_link'] != "" ? $item['document_link'] : ("https://tlmsdev.scotsenglish.com/subject/document/" . $item['document_file']);
if ($item['is_convert'] == 1) {
    $link_file = ("https://tlmsdev.scotsenglish.com/subject/document/" . $item['document_file']);
}
if ($item['is_convert'] == 2) {
    $link_file = ("https://tlmsdev.scotsenglish.com/subject/document/" . $item['document_file_new']);
}

$filename = basename($link_file);

$ch = curl_init($link_file);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 200 && $data) {
    header('Content-Description: File Transfer');
    header('Content-Type: audio/mpeg');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . strlen($data));

    echo $data;
    exit;
} else {
    echo "Không thể tải file audio.";
}
?>
