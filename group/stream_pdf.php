<?php
include("resource.inc");
$aut = getAuthorised();

if (!isset($_REQUEST["id"]) || !is_numeric($_REQUEST["id"])) {
    http_response_code(400);
    exit("Invalid ID.");
}

$id = trim($_REQUEST["id"]);
$t = trim($_REQUEST["t"]);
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
$doc = $database->excute_query_return_record($sql);
$link_file = $doc['document_link'] != "" ? $doc['document_link'] : ("../subject/document/" . $doc['document_file']);

if($doc['is_convert'] == 1) {
    $link_file = ("../subject/document/" . $doc['document_file']);
}
if($doc['is_convert'] == 2) {
    $link_file = ("../subject/document/" . $doc['document_file_new']);
}
$ext = strtolower(pathinfo($link_file, PATHINFO_EXTENSION));
if ($ext !== 'pdf') {
    http_response_code(415); // Unsupported Media Type
    exit("Tập tin không phải là PDF. Vui lòng kiểm tra lại");
}

echo json_encode($link_file);
exit;
?>
