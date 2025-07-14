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
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<div class="container my-4">
    <div class="card shadow">
        <div class="card-header text-center">
            <h3>Xem Video</h3>
        </div>
        <div class="card-body text-center">
            <p>123</p>
            <video width="720" height="400" controls autoplay controlsList="nodownload" oncontextmenu="return false;">
                <source src="stream_video.php?id=<?php echo $id; ?>&t=<?php echo $t ?>" type="video/mp4">
                Trình duyệt của bạn không hỗ trợ xem video.
            </video>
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

