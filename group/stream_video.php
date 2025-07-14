<?php
include("resource.inc");
$aut = getAuthorised();
// Kiểm tra REFERER để tránh người dùng mở tab mới
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';

//if (strpos($referer, 'scotsenglish') === false) {
//    http_response_code(403);
//    exit("Bạn không có quyền.");
//}
//if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
//    http_response_code(400);
//    exit("Invalid video ID.");
//}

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
$video = $database->excute_query_return_record($sql);
if (!$video || !isset($video['document_file']) || empty($video['document_file'])) {
    http_response_code(404);
    exit("Video not found.");
}

$encodedPath = implode('/', array_map('rawurlencode', explode('/', $video['document_file'])));
if($video['is_convert'] == 2) {
    $encodedPath = implode('/', array_map('rawurlencode', explode('/', $video['document_file_new'])));
}
$documentLink = 'https://tlms.scotsenglish.edu.vn/subject/document/' . $encodedPath;
echo $documentLink;
// Hàm gửi header và đọc file cho local file (có hỗ trợ Range)
function streamLocalFile($filePath) {
    $size = filesize($filePath);
    $length = $size;
    $start = 0;
    $end = $size - 1;

    header("Content-Type: video/mp4");
    header("Accept-Ranges: bytes");

    if (isset($_SERVER['HTTP_RANGE'])) {
        $range = $_SERVER['HTTP_RANGE'];
        list(, $range) = explode('=', $range, 2);
        if (strpos($range, ',') !== false) {
            http_response_code(416);
            header("Content-Range: bytes */$size");
            exit;
        }
        if ($range == '-') {
            $start = $size - substr($range, 1);
        } else {
            $range = explode('-', $range);
            $start = intval($range[0]);
            if (isset($range[1]) && is_numeric($range[1])) {
                $end = intval($range[1]);
            }
        }
        if ($start > $end || $start >= $size || $end >= $size) {
            http_response_code(416);
            header("Content-Range: bytes */$size");
            exit;
        }
        $length = $end - $start + 1;
        header("HTTP/1.1 206 Partial Content");
        header("Content-Range: bytes $start-$end/$size");
    } else {
        header("Content-Length: $size");
    }

    $fp = fopen($filePath, 'rb');
    fseek($fp, $start);
    $bufferSize = 8192;
    $bytesSent = 0;

    while (!feof($fp) && $bytesSent < $length) {
        $readLength = min($bufferSize, $length - $bytesSent);
        $buffer = fread($fp, $readLength);
        echo $buffer;
        flush();
        $bytesSent += $readLength;
    }
    fclose($fp);
    exit;
}

// Hàm stream video từ URL (remote) có hỗ trợ Range - cần tạo connection stream context
function streamRemoteFile($url) {
    $headers = [];
    $rangeHeader = null;

    if (isset($_SERVER['HTTP_RANGE'])) {
        $rangeHeader = $_SERVER['HTTP_RANGE'];
        $headers[] = "Range: $rangeHeader";
    }

    // Tạo context stream với header Range (nếu có)
    $opts = [
        "http" => [
            "method" => "GET",
            "header" => implode("\r\n", $headers),
            "ignore_errors" => true, // Để lấy header ngay cả khi lỗi HTTP (206 Partial Content)
        ]
    ];
    $context = stream_context_create($opts);

    $fp = @fopen($url, 'rb', false, $context);
    if (!$fp) {
        http_response_code(404);
        exit("Unable to open video stream.");
    }

    // Lấy header phản hồi từ server remote
    $meta = stream_get_meta_data($fp);
    if (isset($meta['wrapper_data'])) {
        foreach ($meta['wrapper_data'] as $header) {
            if (stripos($header, 'Content-Type:') === 0) {
                header($header);
            }
            if (stripos($header, 'Content-Length:') === 0) {
                header($header);
            }
            if (stripos($header, 'Content-Range:') === 0) {
                header($header);
                http_response_code(206);
            }
            if (stripos($header, 'Accept-Ranges:') === 0) {
                header($header);
            }
        }
    }

    while (!feof($fp)) {
        echo fread($fp, 8192);
        flush();
    }
    fclose($fp);
    exit;
}

// Xử lý
if (strpos($documentLink, 'http') !== 0) {
    $videoPath = $_SERVER['DOCUMENT_ROOT'] . $documentLink;

    if (!file_exists($videoPath)) {
        http_response_code(404);
        exit("Video file not found.");
    }

    streamLocalFile($videoPath);
} else {
    streamRemoteFile($documentLink);
}
?>
