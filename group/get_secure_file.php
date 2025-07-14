<?php
// Thư mục chứa file thật (đường dẫn nội bộ)
$baseDir = '/var/www/html/tlms/subject/document/';

// Giới hạn chỉ cho phép file trong thư mục này
$allowedExtensions = ['pptx', 'pdf', 'docx', 'xlsx'];

// Kiểm tra tham số
if (!isset($_GET['file'])) {
    http_response_code(400);
    exit("Thiếu tham số file.");
}
$filename = isset($_GET['file']) ? basename($_GET['file']) : '';
$token = isset($_GET['token']) ? $_GET['token'] : '';
$expires = isset($_GET['expires']) ? (int)$_GET['expires'] : 0;
$filepath = realpath($baseDir . $filename);
// Kiểm tra thời gian hết hạn
if (time() > $expires) {
    http_response_code(403);
    exit("Token đã hết hạn.");
}
// Kiểm tra file tồn tại & đúng thư mục
if (!$filepath || strpos($filepath, realpath($baseDir)) !== 0 || !file_exists($filepath)) {
    http_response_code(404);
    exit("File không tồn tại.");
}

// Kiểm tra phần mở rộng hợp lệ
$extension = strtolower(pathinfo($filepath, PATHINFO_EXTENSION));
if (!in_array($extension, $allowedExtensions)) {
    http_response_code(403);
    exit("Không được phép truy cập định dạng này.");
}

// Set header để browser hiển thị hoặc tải
header("Content-Type: application/octet-stream");
header("Content-Disposition: inline; filename=\"" . $filename . "\"");
header("Content-Length: " . filesize($filepath));

// Đọc và xuất file
readfile($filepath);
exit;
?>
