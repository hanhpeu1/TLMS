<?php
function readDocxWithZip($filePath) {
    $zip = new ZipArchive;

    if ($zip->open($filePath) === true) {
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        $xml = str_replace('</w:r></w:p></w:tc><w:tc>', " ", $xml);
        $xml = str_replace('</w:r></w:p>', "\n", $xml);
        $text = strip_tags($xml);

        return nl2br(htmlspecialchars($text));
    } else {
        return '❌ Không thể mở file DOCX.';
    }
}

// Lấy id từ URL
//$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Đường dẫn file dựa theo id
$folderPath = __DIR__ . '/../subject/document/Bamboozle_account_for_Teachers.docx_1748428250.docx';
echo $folderPath; die;
$tempFile ='/var/www/html/tlms/subject/document/Bamboozle_account_for_Teachers.docx_1748428250.docx';
if (file_exists($tempFile)) {
//    echo "<h2>Nội dung file DOCX (ID: $id):</h2>";
    echo "<div style='white-space: pre-line; font-family: Arial, sans-serif;'>";
    echo readDocxWithZip('https://tlmsdev.scotsenglish.com/subject/document/Bamboozle_account_for_Teachers.docx_1748428250.docx');
    echo "</div>";
} else {
    echo "❌ File không tồn tại: document_.docx";
}
?>
