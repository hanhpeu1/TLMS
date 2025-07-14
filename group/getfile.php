<?php
$filename = basename($_GET['f']);
$fullPath = "/var/www/html/tlms/subject/document/" . $filename;

if (file_exists($fullPath)) {
    header("Content-Type: application/vnd.openxmlformats-officedocument.presentationml.presentation");
    header("Content-Disposition: inline; filename=\"$filename\"");
    header("Accept-Ranges: bytes");
    readfile($fullPath);
    exit;
} else {
    http_response_code(404);
    echo "File not found";
}
