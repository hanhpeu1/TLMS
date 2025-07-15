<?php
include "group.processor.php";
include("resource.inc");
$aut        = getAuthorised();
$menu_array = array("../index.php", "../group/group_showlist.php");
if ($aut[0] == 2) {
    $menu_array = array("../index.php", "../index.php");
}
print_header(array($title_scots, $title_class, $title_add), 'sortable', $aut[1]);
if ($_SESSION['UserName'] == 'Coverteacher@scotsenglish.vn') {
    header("Location: ../access_denied.php");
}
$id = $_REQUEST['id'];
$t = $_REQUEST['t'];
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
$audio = $database->excute_query_return_record($sql);

if (!$audio) {
    http_response_code(404);
    exit("Audio not found.");
}

$filepath = 'https://tlms.scotsenglish.edu.vn/subject/document/' . $audio['document_file'];
if($audio['is_convert'] == 2) {
    $filepath = 'https://tlms.scotsenglish.edu.vn/subject/document/' . $audio['document_file_new'];
}
echo $filepath;
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<div class="container my-4">
    <div class="card shadow">
        <div class="card-header text-center">
            <h3>Audio</h3>
        </div>
        <div class="card-body text-center">
            <audio controls controlsList="nodownload">
                <source src="stream_audio.php?id=<?php echo $filepath; ?>" type="audio/mpeg">
                Your browser does not support the audio element.
            </audio>
            <audio controls controlsList="nodownload">
                <source src="stream_audio.php?id=<?php echo $id; ?>&t=<?php echo $t ?>" type="audio/mpeg">
                Your browser does not support the audio element.
            </audio>
        </div>
    </div>
</div>
<!--<script>-->
<!--    document.addEventListener('contextmenu', function (e) {-->
<!--        e.preventDefault();-->
<!--    });-->
<!--</script>-->
<script>
    // Chặn phím F12, Ctrl+Shift+I, Ctrl+U, Ctrl+S
    document.onkeydown = function (e) {
        if (
            e.keyCode == 123 || // F12
            (e.ctrlKey && e.shiftKey && e.keyCode == 73) || // Ctrl+Shift+I
            (e.ctrlKey && e.keyCode == 85) || // Ctrl+U
            (e.ctrlKey && e.keyCode == 83) || // Ctrl+S
            (e.ctrlKey && e.shiftKey && e.keyCode == 74) // Ctrl+Shift+J
        ) {
            return false;
        }
    };
</script>
<?php

print_footer();
?>
