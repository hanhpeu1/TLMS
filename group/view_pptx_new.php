<?php
include "group.processor.php";
include("resource.inc");
$aut = getAuthorised();
$menu_array = array("../index.php", "../group/group_showlist.php");
if ($aut[0] == 2) {
    $menu_array = array("../index.php", "../index.php");
}
$id = $_REQUEST['id'];
$t = $_REQUEST['t'];

?>
<link rel="shortcut icon" href="https://tlms.scotsenglish.edu.vn/logoicon.png" type="image/x-icon">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<div class="container my-4">
    <div class="card shadow">
        <div class="card-body text-center position-relative">
            <iframe src="stream_pptx.php?id=<?php echo $id;?>&t=<?php echo $t; ?>" width="100%" height="100%" frameborder="0"></iframe>
        </div>
    </div>
</div>
<script>
    document.addEventListener('contextmenu', function (e) {
        e.preventDefault();
    });
</script>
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

