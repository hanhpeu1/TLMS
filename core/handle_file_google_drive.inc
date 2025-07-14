<?php

function extractDriveFolderId($url)
{
    if (preg_match('/\/folders\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
        return $matches[1]; // Trả về folder ID
    }
    return null; // Không tìm thấy
}

function listFilesRecursively($folderId, $apiKey, $level = 0)
{
    $indent = str_repeat("&nbsp;&nbsp;&nbsp;", $level); // thụt lề theo cấp
    $q = urlencode("'$folderId' in parents and trashed = false");
    $url = "https://www.googleapis.com/drive/v3/files?q=$q&fields=files(id,name,mimeType)&supportsAllDrives=true&includeItemsFromAllDrives=true&key=$apiKey";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);
    if (isset($data['files'])) {
        foreach ($data['files'] as $item) {
            if ($item['mimeType'] === 'application/vnd.google-apps.folder') {
                echo $indent . "📁 " . $item['name'] . " (ID: " . $item['id'] . ")<br>";
                // gọi đệ quy để lấy tiếp trong folder con
                listFilesRecursively($item['id'], $apiKey, $level + 1);
            } else {
                echo $indent . "📄 " . $item['name'] . " (ID: " . $item['id'] . ")<br>";
            }
        }
    } else {
        echo $indent . "❌ Không lấy được dữ liệu cho folder ID: $folderId<br>";
    }
}

function getAllFilesWithPath($folderId, $apiKey, $currentPath = '', &$files = [])
{
    $q = urlencode("'$folderId' in parents and trashed = false");
    $url = "https://www.googleapis.com/drive/v3/files?q=$q&fields=files(id,name,mimeType)&supportsAllDrives=true&includeItemsFromAllDrives=true&key=$apiKey";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);

    if (isset($data['files'])) {
        foreach ($data['files'] as $item) {
            $itemName = preg_replace('/[\/\\\\]/', '_', $item['name']); // tránh lỗi đường dẫn
            if ($item['mimeType'] === 'application/vnd.google-apps.folder') {
                getAllFilesWithPath($item['id'], $apiKey, $currentPath . '/' . $itemName, $files);
            } else {
                $files[] = [
                    'id' => $item['id'],
                    'name' => $itemName,
                    'path' => ltrim($currentPath, '/')
                ];
            }
        }
    }
}

function downloadFileFromDrive($fileId, $apiKey, $folderPath, $id)
{
    // 1. Gọi API để lấy thông tin file
    $infoUrl = "https://www.googleapis.com/drive/v3/files/$fileId?fields=name&key=$apiKey";

    $infoResponse = file_get_contents($infoUrl);
    $infoData = json_decode($infoResponse, true);
    if (!isset($infoData['name'])) {
        return " Không lấy được tên file.";
    }

    $fileName = $infoData['name'];
    // Lấy extension
    $extension = pathinfo($fileName, PATHINFO_EXTENSION);
    $haystackPdfs = [
        '1VCCRdfylwK3DPMs0DpPOZcA5H8wba8mp', '1PhCPbwrpSWA-dD1AcBtNxpQCx-pxF8SG', '1dyxFdLbPQ7fAafVWXtQrhZZ7rP67ZszK', '15lGhuyWVAc3IzziMsrXMuzBLPC2xmdZS', '1RNdmztJ9aJdTy9T8VyDXTIq7rsG2oSyR', '1ThG2MlLJT-8FMQ0_coKnPmMaVng2c-r5', '1mgIN1oYvRY2DoQ3BCvgeEj6ViXB3WiVQ',
        '1YSv9gVhQEIZgyc9htSld4yqKN6AF0pUo', '175_n7jJl7ojYgrD8JFsjAiPW5yNJaA7L', '1hbke4ZWGFaYRQP4pFLMDonhynmG4OBNC', '1plES0PySdIE__f5QMwq60ldCH1dLARgV', '1i_ZyFmsnVuAe6EC955CFajb_6IgZr55-', '1-MP9sePpTpx4iEVdVV9bU1KJfH3MfWzJ', '16thpUv-eUET9Rwtfju_utYTqXbq_RjQL', '1Y-8tq0juzf6fFA3vU6X1TIOMtUh3MCZc', '1rysjS5IqH40T4UjYy1Dofey3vV0S_TQD',
        '1FGbRUc3oMwlvJ8q8hG0BgPP2RBJ0A6_j', '1WC9h7B1tHH-uP1AnGCcTE_CUckVMjx1P', '1GNlekKr0yGzvnFPzUkN9voEJ08JS-WQ8', '1QFzEo_tJEWPgFl7vJwDjPjlvoAE2dJlk', '19paPO4JrXvB1b6pqYy5hTCXhmLncxOKR', '1ZIGCZjCWIyjUFJoOPPEkV3XDsf425ov4', '1lYzWcielgbTfRs68w4yYbR4PU0P2CbFW', '1ARne0ytrLm1A7_es2vwxiFTtzBW4kYWI', '1699GEe8X6qwaNrUJju5MntxdYYY98myZ', '1ViOzcvOfXTUqhK_JT3MZpNwJQtKHjzWT', '1l1DSicAnCBeqWISNY5peHt99-SzFDP_t',
        '116inv2XIqok8iZ6TRjsf8kQJcHOlpD5r', '1uche25oJc8pUFRyZ1Y_hcNM9UsEJUfIQ', '1ufUriTCKLkuIaa5EcasK02yZ_CqTEPWt', '1yJNiCGgfUYqtzbcqsLrufHir94blkZJE', '1b-82gBZ0sX-Wq7xZvpY5r0thRx38xTJh',
    ]; // Mảng thiếu đuôi file pdf
    $haystackXlsx = []; //Mảng thiếu đuôi file xlsx
    if (in_array($fileId, $haystackPdfs)) {
        $extension = 'pdf';
        $fileName = $fileName . '.' . $extension;
    }
    if($extension === 'pdf' || $extension === 'mp4' || $extension === 'mp3' || $extension === 'jpg' || $extension === 'jpeg' || $extension === 'pptx' || $extension === 'doc' || $extension === 'docx' || $extension == 'xlsx' ) {
        $downloadUrl = "https://drive.google.com/uc?export=download&id=$fileId";
        $content = file_get_contents($downloadUrl);
        $baseSavePath = '/var/www/html/tlms';
        $savePath = $baseSavePath . "/subject/document/" . $folderPath;
        if (!is_dir($savePath)) {
            mkdir($savePath, 0777, true); // tạo thư mục nếu chưa có
        }
        if ($content !== false) {
            $fileName = str_replace(' ', '_', $id.'_'.$fileName);
            file_put_contents("$savePath/$fileName", $content);
            return $fileName;
        } else {
            return null;
        }
    }
    return null;

}

function isGoogleSlidesLink($url)
{
    // Kiểm tra xem URL có đúng định dạng Google Slides không
    return preg_match('/https?:\/\/docs\.google\.com\/presentation\/d\/([^\/]+)/', $url);
}

function getGoogleSlidesId($url)
{
    // Sử dụng Regular Expression để lấy ID
    if (preg_match('/\/d\/([^\/]+)/', $url, $matches)) {
        return $matches[1]; // Trả về ID
    }
    return null; // Nếu không tìm thấy ID
}
function downloadGoogleSheetAsXlsx($fileId, $savePath) {
    $downloadUrl = "https://docs.google.com/spreadsheets/d/{$fileId}/export?format=xlsx";

    $fp = fopen($savePath, 'w+');
    if (!$fp) {
        return "❌ Không thể mở đường dẫn để ghi file.";
    }

    $ch = curl_init($downloadUrl);
    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_exec($ch);

    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        fclose($fp);
        return "❌ Lỗi CURL: " . $error;
    }

    curl_close($ch);
    fclose($fp);
}
function downloadFilePptx($fileId, $savePath)
{
    $url = "https://docs.google.com/presentation/d/$fileId/export/pptx"; // Hoặc export/pptx

    $ch = curl_init($url);
    $fp = fopen($savePath, 'wb');

    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    curl_exec($ch);

    if (curl_errno($ch)) {
        echo 'Error: ' . curl_error($ch);
    }

    curl_close($ch);
    fclose($fp);
}

function extractDriveFileId($url)
{
    if (preg_match('/\/file\/d\/(.*?)\//', $url, $matches)) {
        return $matches[1];
    }
    return null;
}

function extractDriveId($url)
{
    // Kiểm tra file
    if (preg_match('/\/file\/d\/([^\/]+)/', $url, $matches)) {
        return $matches[1];
    }

    // Kiểm tra folder
    if (preg_match('/\/folders\/([^\/\?]+)/', $url, $matches)) {
        return $matches[1];
    }

    return null;
}
function checkDriveLinkType($fileId, $apiKey) {
    $url = "https://www.googleapis.com/drive/v3/files/$fileId?fields=mimeType,name&key=$apiKey";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);

    if (isset($data['mimeType'])) {
        if ($data['mimeType'] === 'application/vnd.google-apps.folder') {
            return 'folder';
        } else {
            return 'file';
        }
    } else {
        return '';
    }
}
function isGoogleDrivePdf($fileId, $apiKey)
{
    $url = "https://www.googleapis.com/drive/v3/files/" . $fileId . "?fields=name,mimeType&key=" . $apiKey;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Tắt SSL kiểm tra nếu server cũ
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $response = curl_exec($ch);
    curl_close($ch);

    if ($response) {
        echo '<pre>';
        print_r($response);
        echo '</pre>';
        $data = json_decode($response, true);
        if (isset($data['mimeType'])) {
            if ($data['mimeType'] == 'application/pdf') {
                return 'pdf';
            } else {
                return false;
            }
        }
    }
    return false;
}

function getFileExtensionFromDrive($fileId, $apiKey)
{
    $url = "https://www.googleapis.com/drive/v3/files/$fileId?fields=name&key=$apiKey";
    echo $url . "<br>";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    curl_close($ch);

    if ($response) {
        echo '<pre>';
        print_r($response);
        echo '</pre>';
        $data = json_decode($response, true);
        echo '<pre>';
        print_r($data['mimeType']);
        echo '</pre>';
        if (isset($data['name'])) {
            $fileName = $data['name'];
            $ext = pathinfo($fileName, PATHINFO_EXTENSION);
            return $ext;
        }
    }
    return null;
}

function isGoogleSheetExcel($fileId, $apiKey)
{
    $url = "https://www.googleapis.com/drive/v3/files/$fileId?fields=name,mimeType&key=$apiKey";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    $data = json_decode($response, true);
//    echo '<pre>'; print_r($data); echo '</pre>';die;
    if (isset($data['mimeType'])) {
        // Nếu là Google Sheet thì mimeType sẽ là:
        if ($data['mimeType'] == 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
            return 'xlsx';
        } else if ($data['mimeType'] == 'application/vnd.openxmlformats-officedocument.presentationml.presentation') {
            return 'pptx';
        } else if ($data['mimeType'] == 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') {
            return 'docx';
        }else if ($data['mimeType'] == 'application/vnd.google-apps.spreadsheet') {
            return 'google-apps.spreadsheet';
        } else {
            return '';
        }
    } else {
        return '';
    }
}
function downloadPublicGoogleSheetAsXlsx($fileId, $savePath) {
    $exportUrl = "https://docs.google.com/spreadsheets/d/$fileId/export?format=xlsx";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $exportUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Theo dõi redirect
    $data = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode == 200 && $data) {
        file_put_contents($savePath, $data);
        return true;
    } else {
        return false;
    }
}
function listFilesInDirectory($directory) {
    $directory = realpath($directory);
    $result = [];

    if (!is_dir($directory)) {
        return $result;
    }

    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS)
    );

    foreach ($files as $file) {
        if ($file->isFile()) {
            // Lấy đường dẫn tương đối so với thư mục gốc
            $relativePath = substr($file->getPathname(), strlen($directory) + 1);
            $result[] = $relativePath;
        }
    }

    return $result;
}
function base64UrlEncode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function jwt_encode_custom($payload, $secret) {
    $header = ['alg' => 'HS256', 'typ' => 'JWT'];

    $base64UrlHeader = base64UrlEncode(json_encode($header));
    $base64UrlPayload = base64UrlEncode(json_encode($payload));
    $signature = hash_hmac('sha256', "$base64UrlHeader.$base64UrlPayload", $secret, true);
    $base64UrlSignature = base64UrlEncode($signature);

    return "$base64UrlHeader.$base64UrlPayload.$base64UrlSignature";
}
?>
