<?php
include("resource.inc");
$id = $_REQUEST['id'];
$sql = "SELECT * FROM syllabus_document where id = '$id'";
$item = $database->mysqli_fetch_object($sql);
echo '<pre>';
print_r($db_common_database);
print_r($sql);
echo '</pre>';
?>
<h3>Xem video 1</h3>
