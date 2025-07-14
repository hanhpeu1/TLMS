<?php
include("resource.inc");
$sql    = "SELECT * FROM $db_common_database.syllabus_plan_document 
         where  document_link like 'https://drive.google.com/file/d%' AND (document_link IS NOT NULL AND document_link != '') AND (document_file = '')  LIMIT 10";
$listSyllabusDocument = $database->excute_query_return_array_list($sql);
echo '<pre>'; print_r($listSyllabusDocument); echo '</pre>';
$apiKey = 'AIzaSyCwOi9Kiob6VhRgCJdk9gIhnei19w_gIGQ';
foreach ($listSyllabusDocument as $key => $item){
    $fileId = getGoogleSlidesId($item->document_link);
    if(!$fileId){
        continue;
    }
    $fileName = downloadFileFromDrive($fileId, $apiKey, '', $item->id);
    if(!$fileName){
        continue;
    }
    $sql = "UPDATE $db_common_database.syllabus_plan_document sy SET sy.document_file_new = '$fileName', sy.is_convert=2  WHERE sy.id = " . intval($item->id);
    $database->excute_non_query($sql);
}

?>
