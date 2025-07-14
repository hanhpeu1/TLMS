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
$link_file = $item['document_link'] != "" ? $item['document_link'] : ("https://tlmsdev.scotsenglish.com/subject/document/" . $item['document_file']);
$viewer_url = "https://view.officeapps.live.com/op/embed.aspx?src=" . urlencode($link_file);
// Tạo token
?>
<style>
    #loading {
        height: 300px;
        margin: 40px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        padding: 30px 40px;
    }
</style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<div id="loading" class="container text-center mt-3">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <p class="mt-2 text-secondary">Đang tải tài liệu, vui lòng chờ...</p>
</div>
<div class="container my-4">
    <div class="card shadow"></div>
    <div class="card shadow">
        <div class="card-body text-center">
            <div id="iframe-wrapper" style="position: relative; background: #444444; height: 100%; width: 100%;"
                 oncontextmenu="return false;">
                <iframe
                        src="<?php echo $viewer_url; ?>"
                        width="100%"
                        height="100%"
                        frameborder="0"
                        onload="iframeLoaded()">
                </iframe>
                <div id="border-bt"></div>
                <div id="iframe-overlay"
                     style="
                        position: absolute;
                        top: 0; left: 0;
                        width: 100%; height: 100%;
                        z-index: 9999;
                        pointer-events: auto;
                        background: transparent;"
                >
                </div>
            </div>
            <div style="text-align: center; margin-top: 5px">
                <a style="cursor: pointer;" id="toggleFullscreen">Bật/Tắt Fullscreen</a>
            </div>
        </div>
    </div>
</div>
<style>
    #iframe-wrapper {
        display: none;
    }

    #border-bt {
        position: absolute;
        bottom: 1px;
        right: 0;
        width: 100%;
        height: 23px;
        opacity: 1;
        z-index: 10;
    }
</style>
<script>
    $(document).ready(function () {
        // Chặn chuột phải
        $('#iframe-overlay').on('contextmenu', function (e) {
            e.preventDefault();
            alert('Chuột phải đã bị chặn.');
        });

        // Giữ pointer-events bật sau mọi thao tác chuột
        $('#iframe-overlay').on('mousedown mouseup click', function () {
            $(this).css('pointer-events', 'auto');
        });

        // Đề phòng sự kiện ngoài iframe gây lỗi
        $(document).on('click', function () {
            $('#iframe-overlay').css('pointer-events', 'auto');
        });
    });
</script>
<script>
    function detectDevTool(allowedTime = 100) {
        const start = new Date();
        // debugger;
        const end = new Date();
        if (end - start > allowedTime) {
            // Ví dụ: chuyển trang hoặc ẩn nội dung
            document.body.innerHTML = "<h1>DevTools bị phát hiện! Truy cập bị từ chối</h1>";
            // Hoặc chuyển hướng
            // window.location.href = 'https://your-domain.com/access-denied';
        }
    }
    setInterval(() => {
        detectDevTool();
    }, 1000);
</script>
<script>
    const overlay = document.getElementById('iframe-overlay');

    // Ngăn chặn menu chuột phải trên overlay
    overlay.addEventListener('contextmenu', function(event) {
        event.preventDefault(); // Ngăn chặn menu chuột phải hiển thị
        overlay.style.zIndex = 10; // Đặt z-index lại thành 10
        alert('Bạn đã nhấp chuột phải!');
    });

    // Thay đổi z-index khi nhấp chuột trái

    // Đặt lại z-index khi nhấp chuột phải
    document.addEventListener('click', function(event) {
        if (event.button === 2) { // Button 2 là chuột phải
            overlay.style.zIndex = 10; // Đặt lại z-index cho overlay
        }
    });
    overlay.addEventListener('click', function(event) {
        if (event.button === 0) { // Button 0 là chuột trái
            overlay.style.zIndex = -1; // Đặt z-index thành -1
        }
    });

</script>
<script>
    function iframeLoaded() {
        const div = document.getElementById('border-bt');
        div.style.background = "#FFF";
        document.getElementById("loading").style.display = "none";
        div.style.width = "100%";
        div.style.background = "#555";
        document.getElementById("iframe-wrapper").style.display = "block";
        div.style.background = "#444";
        div.style.width = "100px";
    }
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
<script>
    let devtoolsOpen = false;

    function detectDevToolsBySize() {
        const threshold = 160;

        const widthDiff = window.outerWidth - window.innerWidth;
        const heightDiff = window.outerHeight - window.innerHeight;

        if (widthDiff > threshold || heightDiff > threshold) {
            if (!devtoolsOpen) {
                devtoolsOpen = true;
                document.body.innerHTML = "<h1>DevTools bị phát hiện! Truy cập bị từ chối</h1>";
            }
        } else {
            devtoolsOpen = false;
        }
    }

    setInterval(detectDevToolsBySize, 1000);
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

