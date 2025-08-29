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
$item = $database->excute_query_return_record($sql);
$link_file = $item['document_link'] != "" ? $item['document_link'] : ("https://tlms.scotsenglish.edu.vn/subject/document/" . $item['document_file']);
if($item['is_convert'] == 2) {
    $link_file = ("https://tlms.scotsenglish.edu.vn/subject/document/" . $item['document_file_new']);
}
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<div class="container my-4">
    <div class="card shadow">
        <div class="card-body text-center position-relative">
            <iframe id="docViewer" src="https://docs.google.com/gview?url=<?php echo urlencode($link_file);?>&embedded=true"
                    style="width:100%; height:1000px;" frameborder="0"></iframe>
            <div id="overlayBlock" class="position-absolute" style="display: none; background: #313131; height: 73px; width: 50px; top: 18px; right: 28px;"></div>
            <div style="text-align: center; margin-top: 5px">
                <a style="cursor: pointer;" id="toggleFullscreen">Bật/Tắt Fullscreen</a>
                <?php if($item['is_download']) { ?>
                     <span> | </span>
                    <a href="/group/download_office.php?id=<?php echo $item['id'] ?>&t=spd">Download file</a>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<script>
    // Ngăn chặn nhấp chuột phải
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
    });

    // Ngăn chặn phím tắt
    document.addEventListener('keydown', function(e) {
        if (e.key === 'F12' || (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J')) || (e.ctrlKey && e.key === 'U')) {
            e.preventDefault();
        }
    });
</script>
<script>
    document.getElementById('docViewer').onload = function () {
        setTimeout(() => {
            document.getElementById('overlayBlock').style.display = 'block';
        }, 10); // đợi thêm 500ms sau khi iframe onload
    };
</script>
<script>
    function toggleFullscreen() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch((err) => {
                alert(`Không thể vào fullscreen: ${err.message}`);
            });
        } else {
            document.exitFullscreen();
        }
    }

    // Dùng F11 để bật/tắt fullscreen
    $(document).on('keydown', function (e) {
        if (e.key === "F11" || e.keyCode === 122) {
            e.preventDefault(); // ngăn mở full mặc định của trình duyệt
            toggleFullscreen();
        }
    });

    // Có thể gán thêm nút bấm
    $('#toggleFullscreen').on('click', function () {
        toggleFullscreen();
    });
</script>

