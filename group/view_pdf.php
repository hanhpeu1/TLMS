<?php
include "group.processor.php";
include("resource.inc");
$aut = getAuthorised();
$menu_array = array("../index.php", "../group/group_showlist.php");
if ($aut[0] == 2) {
    $menu_array = array("../index.php", "../index.php");
}

if ($_SESSION['UserName'] == 'Coverteacher@scotsenglish.vn') {
    header("Location: ../access_denied.php");
}
$id = $_GET['id'];
$t = $_GET['t'];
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
?>
<link rel="shortcut icon" href="https://tlms.scotsenglish.edu.vn/logoicon.png" type="image/x-icon">
<!-- Thêm CSS Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

<style>
    .pdf-container {
        margin: 16px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        padding: 16px;
    }

    h4 {
        font-weight: 600;
        color: #333;
        margin-bottom: 30px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    #pdf-controls {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 24px;
        margin-bottom: 0;
    }

    #pdf-controls button {
        min-width: 120px;
        font-size: 1rem;
        font-weight: 600;
        padding: 10px 16px;
        border-radius: 50px;
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    #pdf-controls button:disabled {
        background-color: #adb5bd !important;
        cursor: not-allowed;
        box-shadow: none !important;
    }

    #pdf-controls button:not(:disabled):hover {
        background-color: #0d6efd;
        box-shadow: 0 8px 20px rgba(13, 110, 253, 0.4);
    }

    #page-info {
        font-size: 1.1rem;
        color: #555;
        font-weight: 500;
        min-width: 140px;
        text-align: center;
        user-select: none;
    }

    #pdf-canvas {
        display: block;
        margin: 0 auto;
        max-width: 100%;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
        border: 1px solid #ddd;
        background-color: #fff;
    }

    #pdf-page-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }

    #pdf-link-layer {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }

    #pdf-link-layer a {
        position: absolute;
        display: block;
        background: transparent;
    }

    #pdf-controls button {
        min-width: 80px;
        font-size: 0.85rem;
        font-weight: 500;
        padding: 6px 12px;
        border-radius: 30px;
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    #pdf-loading, .view-pdf {
        display: none;
    }

    #pdf-loading {
        height: 300px;
        margin: 40px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        padding: 30px 40px;
    }

    #page-list {
        border-right: 1px solid #ccc;
        padding-right: 10px;
        width: 200px;
        height: 1100px;
        overflow-y: scroll;
    }

    .page-item {
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 6px;
        margin-bottom: 6px;
        transition: background-color 0.2s;
        width: 183px;
    }

    .page-item:hover {
        background-color: #f1f1f1;
    }

    .page-item.active {
        background-color: #f1f1f1;
        font-weight: bold;
    }
</style>
<div class="view-pdf">
    <div class="container pdf-container d-flex">
        <!-- Sidebar bên trái -->
        <!--        <div id="page-list" class="me-4">-->
        <!-- Danh sách số trang sẽ được chèn vào đây -->
        <!--        </div>-->

        <!-- Vùng hiển thị PDF -->
        <div class="flex-grow-1">
            <div id="pdf-page-wrapper">
                <canvas id="pdf-canvas" role="img" aria-label="Trang PDF"></canvas>
                <div id="pdf-link-layer"></div>
            </div>
            <div id="pdf-controls" class="mt-4">
                <button id="prev-page" class="btn btn-primary" disabled>Trang trước</button>
                <div id="page-info">
                    Trang <span id="page-num">0</span> / <span id="page-count">0</span>
                </div>
                <button id="next-page" class="btn btn-primary" disabled>Trang tiếp</button>
                <?php if ($item['is_print']) { ?>
                    <button id="print-page" class="btn btn-success">In trang này</button>
                <?php } ?>
                <?php if ($item['is_download']) { ?>
                    <?php if ($item['document_link']) { ?>
                        <a href="<?php echo $item['document_link'] ?>" download target="_blank" class="btn btn-danger"
                           style="border-radius: 30px;">Download</a>
                    <?php } else { ?>
                        <a href="/group/download_pdf.php?id=<?php echo $item['id'] ?>&t=spd" 0 class="btn btn-danger"
                           style="border-radius: 30px;">Download</a>
                    <?php }
                } ?>
            </div>
        </div>
    </div>
</div>
<div id="pdf-loading" class="container text-center mt-3">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <p class="mt-2 text-secondary">Đang tải tài liệu, vui lòng chờ...</p>
</div>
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
<script>
    // document.addEventListener('contextmenu', function (e) {
    //     e.preventDefault();
    // });
    $(document).ready(function () {
        $('#pdf-loading').show();
        $('.view-pdf').hide();
        $.ajax({
            url: 'stream_pdf.php',
            type: 'post',
            data: {
                id: '<?php echo $id; ?>',
                t: '<?php echo $t; ?>'
            },
            dataType: 'json',
            success: function (response) {
                if (!response) {
                    $('#pdf-loading').hide();
                    alert('Không tìm thấy tài liệu.');
                    return;
                }
                const url = response;
                const pdfjsLib = window['pdfjs-dist/build/pdf'];
                pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

                let pdfDoc = null,
                    pageNum = 1,
                    pageRendering = false,
                    pageNumPending = null,
                    scale = 1.5,
                    canvas = document.getElementById('pdf-canvas'),
                    ctx = canvas.getContext('2d');

                function updateButtons() {
                    $('#prev-page').prop('disabled', pageNum <= 1);
                    $('#next-page').prop('disabled', pageNum >= pdfDoc.numPages);
                }

                function renderLinkAnnotations(page, viewport) {
                    page.getAnnotations().then(function (annotations) {
                        const $layer = $('#pdf-link-layer');
                        $layer.empty();
                        const scaleX = canvas.clientWidth / viewport.width;
                        const scaleY = canvas.clientHeight / viewport.height;
                        annotations.forEach(function (annotation) {
                            if (annotation.subtype !== 'Link') return;
                            const href = annotation.url || annotation.unsafeUrl;
                            if (!href) return;
                            const vr = viewport.convertToViewportRectangle(annotation.rect);
                            const left = Math.min(vr[0], vr[2]) * scaleX;
                            const top = Math.min(vr[1], vr[3]) * scaleY;
                            const width = Math.abs(vr[2] - vr[0]) * scaleX;
                            const height = Math.abs(vr[3] - vr[1]) * scaleY;
                            $('<a></a>')
                                .attr('href', href)
                                .attr('target', '_blank')
                                .attr('rel', 'noopener noreferrer')
                                .attr('title', href)
                                .css({
                                    left: left + 'px',
                                    top: top + 'px',
                                    width: width + 'px',
                                    height: height + 'px'
                                })
                                .appendTo($layer);
                        });
                    });
                }

                function renderPage(num) {
                    pageRendering = true;
                    pdfDoc.getPage(num).then(function (page) {
                        const viewport = page.getViewport({scale: scale});
                        canvas.height = viewport.height;
                        canvas.width = viewport.width;

                        const renderContext = {
                            canvasContext: ctx,
                            viewport: viewport
                        };
                        const renderTask = page.render(renderContext);

                        renderTask.promise.then(function () {
                            pageRendering = false;
                            $('#page-num').text(num);
                            updateButtons();

                            if (pageNumPending !== null) {
                                renderPage(pageNumPending);
                                pageNumPending = null;
                            }
                            $('#pdf-loading').hide();
                            $('.view-pdf').show();
                            renderLinkAnnotations(page, viewport);
                        });
                    });
                }

                function queueRenderPage(num) {
                    if (pageRendering) {
                        pageNumPending = num;
                    } else {
                        renderPage(num);
                    }
                }

                function onPrevPage() {
                    if (pageNum <= 1) return;
                    pageNum--;
                    queueRenderPage(pageNum);
                }

                function onNextPage() {
                    if (pageNum >= pdfDoc.numPages) return;
                    pageNum++;
                    queueRenderPage(pageNum);
                    const canvasElement = document.getElementById('pdf-canvas');
                    canvasElement.scrollIntoView({behavior: 'smooth', block: 'start'});
                }

                pdfjsLib.getDocument(url).promise.then(function (pdfDoc_) {
                    pdfDoc = pdfDoc_;
                    $('#page-count').text(pdfDoc.numPages);
                    updateButtons();
                    renderPage(pageNum);

                    // Tạo danh sách các trang
                    const $pageList = $('#page-list');
                    $pageList.empty();
                    for (let i = 1; i <= pdfDoc.numPages; i++) {
                        pdfDoc.getPage(i).then(function (page) {
                            const scale = 0.3; // scale nhỏ để làm thumbnail
                            const viewport = page.getViewport({scale: scale});
                            const canvas = document.createElement('canvas');
                            const context = canvas.getContext('2d');
                            canvas.width = viewport.width;
                            canvas.height = viewport.height;

                            page.render({canvasContext: context, viewport: viewport}).promise.then(() => {
                                const $thumb = $('<div class="page-item" data-page="' + i + '"></div>');
                                $thumb.append(canvas);
                                $thumb.append(`<div class="text-center small">${i}</div>`);
                                $pageList.append($thumb);
                            });
                        });
                    }
                    $pageList.on('click', '.page-item', function () {
                        const selectedPage = parseInt($(this).data('page'));
                        $('.page-item').removeClass('active');
                        $(this).addClass('active');
                        pageNum = selectedPage;
                        queueRenderPage(pageNum);
                    });
                }).catch(error => {
                    console.error('PDF loading error:', error);
                    alert('Không thể tải tài liệu PDF.');
                });

                $('#prev-page').on('click', onPrevPage);
                $('#next-page').on('click', onNextPage);
            },
            error: function (xhr, status, error) {
                $('#pdf-loading').hide();
                let message = 'Đã xảy ra lỗi khi tải tài liệu.';
                if (xhr.status === 415) {
                    message = xhr.responseText;
                }

                const alertHtml = `<div class="alert alert-danger mt-4 text-center">${message}</div>`;
                $('.container.pdf-container').after(alertHtml);
            }
        });


        $('#print-page').on('click', function () {
            const canvas = document.getElementById('pdf-canvas');
            const dataUrl = canvas.toDataURL();
            const printWindow = window.open('', '_blank');

            printWindow.document.write(`
        <html>
            <head>
                <title>In trang PDF</title>
                <style>
                    body { margin: 0; text-align: center; }
                    img { max-width: 100%; max-height: 100vh; }
                </style>
            </head>
            <body onload="window.print(); setTimeout(() => window.close(), 1000);">
                <img src="${dataUrl}" alt="PDF page" />
            </body>
        </html>
    `);
            printWindow.document.close();
        });

    });

    function renderItemPages(counts) {
        for (let i = 1; i <= counts; i++) {
            pdfDoc.getPage(i).then(function (page) {
                const scale = 0.3; // scale nhỏ để làm thumbnail
                const viewport = page.getViewport({scale: scale});
                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');
                canvas.width = viewport.width;
                canvas.height = viewport.height;

                page.render({canvasContext: context, viewport: viewport}).promise.then(() => {
                    const $thumb = $('<div class="page-item" data-page="' + i + '"></div>');
                    $thumb.append(canvas);
                    $thumb.append(`<div class="text-center small">Trang ${i}</div>`);
                    $pageList.append($thumb);
                });
            });
        }
    }
</script>

<?php
print_footer();
?>
