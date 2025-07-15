<?php
include("resource.inc");
$aut        = getAuthorised();
//$sql = "SELECT * FROM $db_common_database.syllabus_plan_document WHERE 1=1";
$sql = "SELECT * FROM $db_common_database.syllabus_plan_document where is_convert IS NULL AND document_file like '%.zip' LIMIT 200";
$listSyllabusDocument = $database->excute_query_return_array_list($sql);
//echo '<pre>'; print_r($listSyllabusDocument); echo '</pre>'; die;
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
