<?php
include("resource.inc");
$aut = getAuthorised();
// Kiểm tra REFERER để tránh người dùng mở tab mới
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
if (strpos($referer, 'scotsenglish') === false) {
    http_response_code(403);
    exit("Bạn không có quyền.");
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    http_response_code(400);
    exit("Invalid ID.");
}

$id = intval($_GET['id']);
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
$audio = $database->excute_query_return_record($sql);

if (!$audio) {
    http_response_code(404);
    exit("Audio not found.");
}

$filepath = 'https://tlms.scotsenglish.edu.vn/subject/document/' . $audio['document_file'];
if($audio['is_convert'] == 2) {
    $filepath = 'https://tlms.scotsenglish.edu.vn/subject/document/' . $audio['document_file_new'];
}

if (!file_exists($filepath)) {
    http_response_code(404);
    exit("File not found.");
}

$size = filesize($filepath);
$start = 0;
$length = $size;
$end = $size - 1;

// Xử lý range request để cho phép tua
if (isset($_SERVER['HTTP_RANGE'])) {
    header('HTTP/1.1 206 Partial Content');
    preg_match('/bytes=(\d+)-(\d*)/', $_SERVER['HTTP_RANGE'], $matches);
    $start = intval($matches[1]);
    if (!empty($matches[2])) {
        $end = intval($matches[2]);
    }
    $length = $end - $start + 1;

    header("Content-Range: bytes $start-$end/$size");
}

header('Content-Type: audio/mpeg');
header('Content-Length: ' . $length);
header('Accept-Ranges: bytes');
header('Content-Disposition: inline; filename="' . basename($filepath) . '"');

// Đọc file theo byte để stream
$fp = fopen($filepath, 'rb');
fseek($fp, $start);
$buffer = 1024 * 8;
while (!feof($fp) && ($pos = ftell($fp)) <= $end) {
    if ($pos + $buffer > $end) {
        $buffer = $end - $pos + 1;
    }
    echo fread($fp, $buffer);
    flush();
}
fclose($fp);
exit;
