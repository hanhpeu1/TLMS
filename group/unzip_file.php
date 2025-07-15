<?php
include("resource.inc");
$aut        = getAuthorised();
$ids = $_GET['ids'];
$queryCondition = '';
if (!preg_match('/^[0-9,]+$/', $ids)) {
    echo "Chuỗi KHÔNG hợp lệ (có ký tự khác)."; die;
}

$ids = explode(',', $ids);
// Bước 2: Duyệt mảng và tạo chuỗi điều kiện
$conditions = array_map(function($id) {
    return "id = " . intval($id);
}, $ids);

// Bước 3: Nối lại bằng " OR "
$queryCondition = '(' . implode(' OR ', $conditions) . ')';


$sql = "SELECT * FROM $db_common_database.syllabus_plan_document WHERE 1=1";

// Thêm điều kiện id nếu có
if (!empty($queryCondition)) {
    $sql .= " AND $queryCondition";
}

// Thêm điều kiện zip
$sql .= " AND document_file LIKE '%.zip'";

$listSyllabusDocument = $database->excute_query_return_array_list($sql);

$destinationFolder = '/var/www/html/tlms/subject/document/';
$extractTo = '';
foreach ($listSyllabusDocument as $item) {
    $zipFilePath = '../subject/document/' . $item->document_file;
    $folderName = str_replace(' ', '_', trim($item->document_name)). '_' . $item->id;
    $extractTo = $destinationFolder . $folderName;
    $zip = new ZipArchive();
    if ($zip->open($zipFilePath) === true) {
        // Tạo thư mục đích nếu chưa có
        if (!is_dir($extractTo)) {
            mkdir($extractTo, 0777, true);
        }

        $zip->extractTo($extractTo);
        $zip->close();
        $macosxDir = $extractTo . '/__MACOSX';
        if (is_dir($macosxDir)) {
            exec("rm -rf " . escapeshellarg($macosxDir));
        }
        $fileLists = listFilesInDirectory($extractTo);
        $checkInsert = 0;
        foreach ($fileLists as $key => $file) {
            $oldPath = $folderName . '/' . $file;
            if (basename($file) === '.DS_Store') {
                $dsStorePath = '../subject/document/'.$folderName . '/' . $file;
                if (file_exists($dsStorePath)) {
                    unlink($dsStorePath); // Xoá file .DS_Store
                }
                continue; // Bỏ qua vòng lặp này
            }

            $fileName = pathinfo(basename($file), PATHINFO_FILENAME);
            $pathFile = $folderName .'/'. $file;
            if(!$checkInsert){
                $sql = "UPDATE syllabus_plan_document sy SET sy.document_file_new = '{$pathFile}' , sy.document_link = '', sy.is_convert = 2, sy.document_name_new = '{$fileName}'  WHERE sy.id = " . intval($item->id);
                $database->excute_non_query($sql);
                $checkInsert = true;
            }else{
                $created_by = isset($aut[0]) && $aut[0] ? $aut[0] : $item->create_by;
                $fileName = $fileName . '_' .$key ;
                $document_order = isset($item->document_order) && $item->document_order !== ''
                    ? intval($item->document_order)
                    : "NULL"; // Không dùng dấu nháy
                $sql = "INSERT INTO `syllabus_plan_document` 
                        (`subject_id`, `group_id`, `syllabus_id`, `syllabus_code`, `syllabus_plan_id`, `document_name`, `document_link`, `document_order`, `document_file`, `is_ho`,  `folder_ebook`, `is_ebook`, `document_type`, `create_by`, `document_status`, `is_convert`, `document_file_old`,  `parent_id`, `document_file_new`, `document_name_new`)
                        VALUES
                        ('$item->subject_id', '$item->group_id', '$item->syllabus_id', '$item->syllabus_code', '$item->syllabus_plan_id', '$fileName', '$item->document_link', $document_order, '', '$item->is_ho', '$item->folder_ebook', '$item->is_ebook', '$item->document_type', '$created_by', '$item->document_status', '2', '', " . intval($item->id) . ", '$pathFile', '$fileName');";
                $database->excute_non_query($sql);
            }
        }
    }
}
echo 'Thành công';
?>
