<?php
include("resource.inc");
$sql                  = "SELECT * FROM $db_common_database.syllabus_plan_document where document_link IS NOT NULL AND document_link != '' AND document_file ='' LIMIT 10";
$listSyllabusDocument = $database->excute_query_return_array_list($sql);
//echo '<pre>'; print_r($listSyllabusDocument); echo '</pre>'; die;
$apiKey = 'AIzaSyCwOi9Kiob6VhRgCJdk9gIhnei19w_gIGQ';
foreach ($listSyllabusDocument as $key => $item){
    //  Xử lý file trên doc.google
    $file = $item->document_link;

    $getGoogleFileId = getGoogleSlidesId($file);
//
//    $getExtensionDocGoogle = isGoogleSheetExcel($getGoogleFileId, $apiKey);
//    echo $getExtensionDocGoogle .'<br>';
//    $result ='';
//    if($getExtensionDocGoogle === 'xlsx' || $getExtensionDocGoogle === 'pptx' || $getExtensionDocGoogle === 'docx'){
//        $nameSave = $item->document_name.'_'.$item->id.'.'.$getExtensionDocGoogle;
//        $nameSave = str_replace(' ', '_', $nameSave);
//        $savePath = '../subject/document/'.$nameSave;
//        if($getExtensionDocGoogle === 'xlsx'){
//            $result = downloadGoogleSheetAsXlsx($getGoogleFileId, $savePath);
//        }else if($getExtensionDocGoogle === 'pptx'){
//            $result = downloadFilePptx($getGoogleFileId, $savePath);
//        }
//        echo '<pre>'; print_r($item->id.'---'.$result); echo '</pre>';
//
//        $sql = "UPDATE syllabus_plan_document sy SET sy.document_file = '$nameSave', sy.document_file_old = '{$item->document_link}' , sy.document_link = ''  WHERE sy.id = " . intval($item->id);
//        $database->excute_non_query($sql);
//        continue;
//    }
//else if ($getExtensionDocGoogle === 'google-apps.spreadsheet') {
//        $nameSave = $item->document_name.'_'.$item->id.'.xlsx';
//        $nameSave = str_replace(' ', '_', $nameSave).'_'.$key;
//        $savePath = '../subject/document/'.$nameSave;
//        $result = downloadPublicGoogleSheetAsXlsx($getGoogleFileId, $savePath);
//        echo '<pre>'; print_r($item->id.'---'.$result); echo '</pre>';
////        $sql = "UPDATE syllabus_plan_document sy SET sy.document_file = '$nameSave', sy.document_file_old = '{$item->document_link}' , sy.document_link = ''  WHERE sy.id = " . intval($item->id);
////        $database->excute_non_query($sql);
//        continue;
//    }
//
//    //  Xử lý file trên drive
//    $getDriveDileId = extractDriveId($file);
//    $checkTypeFolderOrFile = checkDriveLinkType($getDriveDileId, $apiKey);
//    if($checkTypeFolderOrFile === 'folder'){
//        $checkInsert = false;
//        $allFiles = [];
////        $folders = getAllFilesWithPath($getDriveDileId, $apiKey, '', $allFiles);
////        echo '<pre>'; print_r($folders); echo '</pre>';
////        foreach ($allFiles as $file) {
////            downloadFileFromDrive($file['id'], $file['name'], $file['path']);
////            if($checkInsert === false){
////                $sql = "UPDATE syllabus_plan_document sy SET sy.document_file = '$file', sy.document_file_old = '{$item->document_link}' , sy.document_link = ''  WHERE sy.id = " . intval($item->id);
////                $database->excute_non_query($sql);
////            }
////        }
//    }
//
//    if($checkTypeFolderOrFile === 'file'){
//        $file = downloadFileFromDrive($getDriveDileId, $apiKey, $folderPath = '');
//        if($file){
//            $sql = "UPDATE syllabus_plan_document sy SET sy.document_file = '$file', sy.document_file_old = '{$item->document_link}' , sy.document_link = ''  WHERE sy.id = " . intval($item->id);
//            $database->excute_non_query($sql);
//        }
//        continue;
//    }
//
//     Xu lý khi link là file
    $info = pathinfo($item->document_link);
    $filename = $info['basename'];
    $extension = $info['extension'];
    echo $item->id. '-'.$filename .'<br>';
    if ((strpos($item->document_link, 'https://tlms.scotsenglish.edu.vn/subject/document/') !== false)
        || (strpos($item->document_link, 'https://tlms.scotsenglish.vn/subject/document/') !== false)) {
        if($extension == 'pdf' || $extension == 'jpg' || $extension == 'mp3' || $extension == 'mp4' || $extension == 'zip' || $extension == 'docx'){
            $sql = "UPDATE syllabus_plan_document sy SET sy.document_file = '$filename', sy.document_link = ''  WHERE sy.id = " . intval($item->id);
            $database->excute_non_query($sql);
        }

    }

}
echo 'Thành công';
die;
?>
