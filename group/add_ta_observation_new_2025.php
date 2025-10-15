<?php
include "ta_observation.processor.php";
$aut        = getAuthorised();
//$menu_array = array("../index.php", "../group/observation_showlist.php");
print_header(array($title_scots, $title_observation, $title_add), 'sortable', $aut[1]);
$observationId = mysql_real_escape_string(trim($_REQUEST['id']));
checkPermissionAndExit("group_add");
observation_edit::pageload();
if (!empty($_REQUEST['insert'])) {
    if (!empty($_REQUEST['type'])) {
        $msg = "<span style='color:green;text-align: center;display: block'>Observation report has been sent successfully..</span>";
    } else {
        $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
    }
}
?>
<style type="text/css">
    /*css form*/
    .star_item.active
    {
        color: #084bff;
    }
    .container {
        padding: 0 !important;
        border: 1px solid #333;
    }
    input:disabled {
        background-color: #f2f2f2;
        color: #888;
        cursor: not-allowed;
    }

    .content_center {
        align-content: center;
    }

    .header {
        background-color: #6b8caf;
        color: white;
        text-align: center;
        padding: 15px;
        font-size: 24px;
        font-weight: bold;
        border-bottom: 2px solid #333;
    }

    .info-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-bottom: 2px solid #333;
    }

    .info-row {
        display: grid;
        grid-template-columns: 150px 1fr;
        border-bottom: 1px solid #333;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        background-color: white;
        padding: 8px;
        font-weight: bold;
        border-right: 1px solid #333;
    }

    .info-value {
        /*padding: 8px;*/
        background-color: white;
    }

    .info-section .info-row:nth-child(odd) .info-label,
    .info-section .info-row:nth-child(odd) .info-value {
        border-right: 1px solid #333;
    }

    .staffing-section {
        background-color: #4a4a4a;
        color: white;
        padding: 8px;
        font-weight: bold;
        border-bottom: 2px solid #333;
    }

    .checkbox-section {
        padding: 10px;
        background-color: white;
        border-bottom: 2px solid #333;
    }

    .checkbox-item {
        margin-bottom: 5px;
    }

    .checkbox-item input[type="checkbox"] {
        margin-right: 5px;
    }

    .checkbox-item label {
        font-weight: bold;
    }

    .assessment-header {
        background-color: #4a4a4a;
        color: white;
        padding: 8px;
        font-weight: bold;
        border-bottom: 2px solid #333;
    }

    .assessment-table {
        width: 100%;
        border-collapse: collapse;
    }

    .assessment-table th {
        background-color: #d9d9d9;
        padding: 8px;
        border: 1px solid #333;
        font-weight: bold;
        text-align: center;
    }

    .assessment-table td {
        padding: 8px;
        border: 1px solid #333;
        vertical-align: top;
    }

    .category-cell {
        background-color: #e6e6e6;
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
        width: 120px;
    }

    .criteria-cell {
        background-color: white;
        font-weight: bold;
        width: 180px;
    }

    .score-cell {
        background-color: white;
        font-size: 10px;
        line-height: 1.3;
    }

    .score-header {
        width: 22%;
    }

    .final-score {
        width: 8%;
    }

    .total-row {
        background-color: #e6e6e6;
    }

    .total-row td {
        font-weight: bold;
        padding: 8px;
    }

    .star-conversion {
        background-color: white;
    }

    .star-conversion td {
        padding: 8px;
    }

    .feedback-header {
        background-color: #6b8caf;
        color: white;
        padding: 8px;
        font-weight: bold;
        border-top: 2px solid #333;
        border-bottom: 1px solid #333;
    }

    .feedback-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .feedback-column {
        padding: 8px;
        border: 1px solid #333;
        background-color: #a8c5e6;
        font-weight: bold;
        min-height: 100px;
    }

    .feedback-column:first-child {
        border-right: 1px solid #333;
    }

    /* Added styles for feedback text areas and signature sections */
    .feedback-textarea {
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-bottom: 2px solid #333;
    }

    .feedback-area {
        padding: 8px;
        border: 1px solid #333;
        background-color: white;
        min-height: 200px;
    }

    .feedback-area:first-child {
        border-right: 1px solid #333;
    }

    .signature-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .signature-column {
        padding: 8px;
        border: 1px solid #333;
        background-color: #a8c5e6;
        font-weight: bold;
    }

    .signature-column:first-child {
        border-right: 1px solid #333;
    }

    .signature-area {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .signature-box {
        padding: 8px;
        border: 1px solid #333;
        background-color: white;
        min-height: 120px;
    }

    .signature-box:first-child {
        border-right: 1px solid #333;
    }

    /*    css custom*/
    .input_style {
        width: 100%;
        padding: 5px;
        border: none;
        height: 100%;
    }
    /*end-css form*/
    .hidden {
        display: none;
    }

    table.table_question textarea {
        white-space: normal;
        text-align: justify;
        -moz-text-align-last: center;
        /*text-align-last: center;*/
        color: #000 !important;
        font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-weight: bold;
    }

    * {
        margin: 0;
        padding: 0;
        text-indent: 0;
        font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-size: 13px !important;
    }

    .s1 {
        color: black;
        font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-style: normal;
        font-weight: normal;
        text-decoration: none;
    }

    .s2 {
        color: black;
        font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-style: normal;
        font-weight: bold;
        text-decoration: none;
    }

    h2 {
        color: black;
        font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-style: normal;
        font-weight: bold;
        text-decoration: none;
    }

    .s3 {
        color: black;
        font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-style: normal;
        font-weight: normal;
        text-decoration: none;
    }

    .s5 {
        color: #F00;
        font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-style: normal;
        font-weight: bold;
        text-decoration: none;
    }

    .s7 {
        color: black;
        font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-style: normal;
        font-weight: bold;
        text-decoration: none;
    }

    .s8 {
        color: black;
        font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-style: normal;
        font-weight: normal;
        text-decoration: none;
    }

    p {
        font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-style: normal;
        font-weight: bold;
        text-decoration: none;
        margin: 0pt;
    }

    .s9 {
        color: #F00;
        font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-style: normal;
        font-weight: bold;
        text-decoration: none;
    }

    .s10 {
        color: black;
        font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-style: normal;
        font-weight: normal;
        text-decoration: none;
    }

    h1 {
        color: black;
        font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-style: normal;
        font-weight: bold;
        text-decoration: none;
    }

    .s12 {
        color: black;
        font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-style: normal;
        font-weight: normal;
        text-decoration: none;
    }

    li {
        display: block;
    }

    #l1 {
        padding-left: 0pt;
        counter-reset: c1 1;
    }

    #l1 > li > *:first-child:before {
        counter-increment: c1;
        content: counter(c1, upper-latin) ". ";
        color: black;
        font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-style: normal;
        font-weight: bold;
        text-decoration: none;
    }

    #l1 > li:first-child > *:first-child:before {
        counter-increment: c1 0;
    }

    li {
        display: block;
    }

    #l2 {
        padding-left: 0pt;
        counter-reset: d1 1;
    }

    #l2 > li > *:first-child:before {
        counter-increment: d1;
        content: counter(d1, upper-roman) ". ";
        color: black;
        font-familyfont-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-style: normal;
        font-weight: bold;
        text-decoration: none;
    }

    #l2 > li:first-child > *:first-child:before {
        counter-increment: d1 0;
    }

    table, tbody {
        vertical-align: top;
        overflow: visible;
    }
</style>

<div class="title-title">
    <div class="icon">
        <ul>
            <li>
                <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas"
                     data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                     data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                </svg>
                <!-- <i class="fas fa-star"></i> -->
            </li>
            <li>
                <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas"
                     data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                     data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                </svg>
                <!-- <i class="fas fa-star"></i> -->
            </li>
            <li class="li-center">
                <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas"
                     data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                     data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                </svg>
                <!-- <i class="fas fa-star"></i> -->
            </li>
            <li>
                <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas"
                     data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                     data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                </svg>
                <!-- <i class="fas fa-star"></i> -->
            </li>
            <li>
                <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas"
                     data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                     data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                </svg>
                <!-- <i class="fas fa-star"></i> -->
            </li>
        </ul>
    </div>
    <h2 class="title-primary">
        TA OBSERVATION REPORT <br> <br>
        <?php echo $msg ?>
    </h2>

</div>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet'
      integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin=anonymous'>
<script src='https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js'
        integrity='sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p'
        crossorigin='anonymous'></script>
<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js'
        integrity='sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF'
        crossorigin='anonymous'></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js"></script>
<script type="text/javascript">
    $(function () {
        // $("#date_observed").datepicker({
        //     dateFormat: "dd/mm/yy",
        //     changeMonth: true,
        //     changeYear: true, yearRange: "2010:2050"
        // });
        $("#date_observed").datetimepicker({
            format: 'd/m/Y', // Định dạng ngày và giờ
            lang: 'vi', // Ngôn ngữ
            step: 30 // Bước thời gian (30 phút)
        });
    });

    $(document).ready(function () {
        const scoreInputs = document.querySelectorAll('.score');
        const totalDisplay = document.getElementById('total');
        const totalHidden = document.getElementById('actual_score');

        function calculateTotal() {
            let total = 0;
            scoreInputs.forEach(input => {
                checkValue(input)
                total += parseFloat(input.value) || 0;
            });
            totalDisplay.textContent = total;
            totalHidden.value = total;
        // xử lý rating
            const stars = document.querySelectorAll('.star_item');
            stars.forEach(star => star.classList.remove('active'));
            if (totalHidden.value < 6) {
                stars[0].classList.add('active'); // ★★★
                $('#rating').val('3 - 5 points')
            } else if (totalHidden.value >= 6 && totalHidden.value <= 8) {
                stars[1].classList.add('active'); // ★★★★
                $('#rating').val('6 - 8 points')
            } else if (totalHidden.value >= 9) {
                stars[2].classList.add('active'); // ★★★★★
                $('#rating').val('9-10 points')
            }

        //xử lý ranking
            if (0 < totalHidden.value <= 3) {
                $('#ranking').val('2')
            }else if (3 <= totalHidden.value <= 5) {
                $('#ranking').val('3')
            }else if(6 <= totalHidden.value <= 8) {
                $('#ranking').val('4')
            }else if(9 <= totalHidden.value <= 10) {
                $('#ranking').val('5')
            }else {
                $('#ranking').val('1')
            }


        }

        // Gắn sự kiện real-time
        scoreInputs.forEach(input => {
            input.addEventListener('input', calculateTotal);
        });

        $("#ta_name").autocomplete({
            source: 'searchTA.php',
            select: function (event, ui) {
                console.log(ui,"ssss")

                document.getElementById("ta_name").value = ui.item.label;
                document.getElementById("ta_login").value = ui.item.id;
                document.getElementById("ta_code").value = ui.item.user_code;
                document.getElementById("ta_email").value = ui.item.user_email;
                var taLogin = ui.item.id;

                if (taLogin) {
                    $.ajax({
                        url: 'getClassByTa.php',
                        type: 'post',
                        data: {taLogin: taLogin},
                        dataType: 'json',
                        success: function (response) {
                            $("#group_id").html('');
                            $("#group_id").append('<option value="">Select</option>');
                            $.each(response, function () {
                                $("#group_id").append('<option value="' + this.id + '">' + this.groupName + '</option>')
                            })

                            console.log(response)
                        }
                    });
                }
            }
        });

        $('#group_id').on('change', function(){
            var selectedValue = $(this).val();
            console.log(selectedValue);
            // Gọi ajax nếu có giá trị được chọn
            if (selectedValue) {
                $.ajax({
                    url: 'getCampusByClassId.php', // Đường dẫn tới file xử lý
                    type: 'POST',
                    data: { group_id: selectedValue },
                    success: function(response) {
                        // Xử lý dữ liệu trả về từ server
                        let campus = JSON.parse(response);
                        let nameCampus = campus.campus_name
                        let idCampus = campus.campus_id
                        $('#campus').val(nameCampus)
                        $('#campus_id').val(idCampus)
                    },
                    error: function() {
                        alert('Lỗi khi gọi ajax.');
                    }
                });
            }
        });
    });

    function dosubmit_2025(action, type = 'add') {
        const form = document.forms['ta_report'];

        // var group_id = form.group_id.value;
        var ta_name = form.ta_name.value;
        var observer_name = form.observer_name.value;
        var observation_type = form.observation_type.value;
        var date_observed = form.date_observed.value;
        var campus = form.campus.value;
        var group_id = form.group_id.value;
        var student_attendance = form.student_attendance.value;
        var video_link = form.video_link.value;
        var ta_staffing_control = form.ta_staffing_control.value;
        var professionalism  = form.professionalism.value;
        var attitude_communication = form.attitude_communication.value;
        var language_proficiency = form.language_proficiency.value;
        var support_cooperation = form.support_cooperation.value;
        var student_support = form.student_support.value;
        var strengths = form.strengths.value;
        var areas_of_improvement = form.areas_of_improvement.value;

        const inputs = form.querySelectorAll('input, select, textarea');
        const data = {};
        inputs.forEach(el => {
            if (el.type === 'radio') {
                if (el.checked) data[el.name] = el.value; // chỉ lấy radio được chọn
            } else if (el.type === 'checkbox') {
                if (!data[el.name]) data[el.name] = [];
                if (el.checked) data[el.name].push(el.value);
            } else {
                data[el.name] = el.value;
            }
        });

        console.log(data);

        if (ta_name == "") {
            alert("You must enter TA Name !!!");
            form.ta_name.focus();
            return false;
        }

        if (observer_name == "") {
            alert("You must enter observer !!!");
            form.observer.focus();
            return false;
        }

        if (observation_type == "") {
            alert("You must enter observation type !!!");
            form.observation_type.focus();
            return false;
        }

        if (date_observed == "") {
            alert("You must enter date !!!");
            form.date_observed.focus();
            return false;
        }
        if (campus == "") {
            alert("You must enter campus !!!");
            form.campus.focus();
            return false;
        }
        if (group_id == "") {
            alert("You must enter class !!!");
            form.group_id.focus();
            return false;
        }

        if (student_attendance == "") {
            alert("You must enter student attendance !!!");
            form.student_attendance.focus();
            return false;
        }
        if (video_link == "") {
            alert("You must enter video_link !!!");
            form.video_link.focus();
            return false;
        }
        if (ta_staffing_control == "") {
            alert("You must enter ta staffing control !!!");
            form.ta_staffing_control.focus();
            return false;
        }

        if (strengths == "") {
            alert("You must enter Strengths !!!");
            form.strengths.focus();
            return false;
        }
        if (language_proficiency == "") {
            alert("You must enter Full Score !!!");
            form.language_proficiency.focus();
            return false;
        }
        if (support_cooperation == "") {
            alert("You must enter Full Score !!!");
            form.support_cooperation.focus();
            return false;
        }
        if (student_support == "") {
            alert("You must enter Full Score !!!");
            form.student_support.focus();
            return false;
        }
        if (areas_of_improvement == "") {
            alert("You must enter areas of improvement !!!");
            form.areas_of_improvement.focus();
            return false;
        }

        if (type == 'send') {
            if (confirm("Do you want to send  the observation report to the TA?")) {
                form.action.value = action;
                form.submit();
            }
        } else {
            form.action.value = action;
            form.submit();
        }
    }

    function checkValue(el) {
        if (parseFloat(el.value) > 2) {
            alert("You must enter Score Valid");
            el.value = 0;
        }
    }

</script>

<form name="ta_report" method='post' class="form_add needs-validation" style="width: 80%!important;">
    <?php
    $sql             = "SELECT * FROM `observation_ta` where id = '$observationId' ";
    $observationInfo = $database->excute_query_return_record($sql);
    $obiObservation  = (object)$observationInfo;
    $dataCampus = '';
    if($obiObservation->campus_id){
        $sql            = "SELECT id, campus_name FROM fu_campus where id = '$obiObservation->campus_id' and  is_deleted < 1";
        $dataCampus = $database->excute_query_return_record($sql);
    }
    ?>

    <div class="container">
        <!-- Header -->
        <div class="header">
            TA Observation Report
        </div>
        <!-- Info Section -->
        <div class="info-section">
            <div class="info-row">
                <div class="info-label">TA Name:</div>
                <div class="info-value">
                    <!--                <input type="text" name="ta_name" id="ta_name" class="input_style">-->
                    <input class='input_style required' type="text" name="ta_name" id="ta_name"
                           value="<?php echo $obiObservation->ta_name ?>"
                           autocomplete="off" required/></td>
                    <input type="hidden" name="ta_login" id="ta_login"
                           value="<?php echo $obiObservation->ta_login ?>"/>
                    <input type="hidden" name="ta_email" id="ta_email"
                           value="<?php echo $obiObservation->ta_email ?>"/>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Campus:</div>
                <div class="info-value">
                    <input class='input_style required' type="text" id="campus" name="campus" disabled
                           value="<?php echo ($dataCampus && $dataCampus['campus_name']) ? $dataCampus['campus_name'] : '' ?>"
                           autocomplete="off" required/>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Observer:</div>
                <div class="info-value">
<!--                    <input type="text" name="observer" class="input_style required" value="--><?php //echo $obiObservation->observer ?><!--">-->

                    <?
                    $observer_login = !empty($obiObservation->observer_login) ? $obiObservation->observer_login : $_SESSION['UserName'];
                    $sql            = "SELECT CONCAT(TRIM(user_surname),' ', TRIM(user_middlename), ' ',TRIM(user_givenname)) FROM fu_user WHERE user_login = '" . $observer_login . "'";
                    $observer_name  = $database->excute_query_get_one_result($sql);
                    ?>

                    <input class='input_style' type="text" disabled
                           value="<?php echo $observer_name ?>"
                           />
                    <input class='input_style' type="hidden" name="observer_name" id="observer_name"
                           value="<?php echo $observer_name ?>"
                           />
                    <input class='input_style' type="hidden" name="observer_login" id="observer_login"
                           value="<?php echo $observer_login ?>"
                           />
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Class:</div>
                <div class="info-value">
                    <?
                    $sql       = "SELECT g.id, g.group_name FROM fu_group g inner join fu_group_ta gt on g.id=gt.groupid WHERE gt.ta_login = '$obiObservation->ta_login'";
                    $dataGroup = $database->excute_query_return_array_list($sql);
                    ?>
                    <div class="input_style">
                        <?php
                        echo "<select class='form-select' name='group_id'  id='group_id'>
                              <option value='' selected=selected >Select</option>";
                        foreach ($dataGroup as $key => $objGroup) {
                            echo "<option value='" . $objGroup->id . "' " . ($obiObservation->group_id == $objGroup->id ? "selected=selected" : "") . ">" . $objGroup->group_name . "</option>";
                        }
                        echo "</select>";
                        ?>
                    </div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Observation type:</div>
                <div class="info-value">
                    <select class='input_style' name="observation_type"
                            id="observation_type">
                        <option value="1" <?php if ((isset($obiObservation->observation_type) && $obiObservation->observation_type == 1)) echo "selected"; ?>>
                            Offline
                        </option>
                        <option value="2" <?php if ((isset($obiObservation->observation_type) && $obiObservation->observation_type == 2)) echo "selected"; ?>>
                            Online
                        </option>
                    </select>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Students' attendance / Total</div>
                <div class="info-value">
                    <input type="text" name="student_attendance" class="input_style"  value="<?php echo $obiObservation->student_attendance ?>">
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Date:</div>
                <div class="info-value">
                    <input class='input_style' type="text" name="date_observed" id="date_observed"
                           value="<?php echo $obiObservation->date_observed ?>"
                           autocomplete="off" required/>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Video link:</div>
                <div class="info-value">
                    <input type="text" name="video_link" class="input_style" value="<?php echo $obiObservation->video_link ?>">
                </div>
            </div>
        </div>

        <!-- Staffing Section -->
        <div class="staffing-section">
            I. TA Staffing Control / Kiểm soát định biên TA
        </div>

        <div class="checkbox-section">
            <div class="checkbox-item">
                <input type="radio" id="proper" name="ta_staffing_control" value="Proper staffing" <?php echo ($obiObservation->ta_staffing_control == "Proper staffing") ? "checked" : ""; ?>>
                <label for="proper">Proper staffing</label> – TA allocation follows regulations | Đúng định biên – số lượng TA bố trí theo đúng quy định
            </div>
            <div class="checkbox-item">
                <input type="radio" id="understaffed" name="ta_staffing_control" value="Understaffed" <?php echo ($obiObservation->ta_staffing_control == "Understaffed") ? "checked" : ""; ?>>
                <label for="understaffed">Understaffed</label> – Fewer TAs than required, class support affected.|Thiếu định biên – số lượng TA ít hơn quy định, ảnh hưởng đến hỗ trợ lớp học
            </div>
            <div class="checkbox-item">
                <input type="radio" id="overstaffed" name="ta_staffing_control" value="Overstaffed" <?php echo ($obiObservation->ta_staffing_control == "Overstaffed") ? "checked" : ""; ?>>
                <label for="overstaffed">Overstaffed</label> – More TAs than required, resource waste. |Vượt định biên – số lượng TA nhiều hơn quy định, gây lãng phí nguồn lực
            </div>
        </div>

        <!-- Assessment Section -->
        <div class="assessment-header">
            II. Observation Assessment
        </div>

        <table class="assessment-table">
            <thead>
            <tr>
                <th colspan="2">Tiêu chí / Criteria</th>
                <th class="score-header">0 point/ 0 điểm</th>
                <th class="score-header">1 point/ 1 điểm</th>
                <th class="score-header">2 points/ 2 điểm</th>
                <th class="final-score">Điểm / Score</th>
            </tr>
            </thead>
            <tbody>
            <!-- Professionalism Section -->
            <tr>
                <td rowspan="2" class="category-cell content_center">PROFESSIONALISM</td>
                <td class="criteria-cell"><strong>1. Professionalism | Tác phong làm việc</strong></td>
                <td class="score-cell">Lacks professionalism, fails to follow Scots standards (time, dress code, phone use, etc.) | Không tuân thủ quy định về giờ giấc, đồng phục, sử dụng điện thoại, thực hiện tham gia, v.v.)</td>
                <td class="score-cell">Displays professionalism consistently and does not always adhere to Scots standard. (time, dress code, phone uset, etc.) | Tác phong chưa tốt, chưa tuân thủ đầy đủ tuân thủ quy định Scots.</td>
                <td class="score-cell">Consistently demonstrates professionalism, maintains positive and approachable demeanor and fully follows Scots standard (dress code, phone use, etc.) | Tuân thủ quy định và đảm bảo công việc thực hiện hiệu quả</td>
                <td class="content_center">
                    <input class="form-control score input_score" type="number" name="professionalism" id="professionalism"  value="<?php echo $obiObservation->professionalism ?>">
                </td>
            </tr>
            <tr>
                <td class="criteria-cell"><strong>2. Attitude & Communication | Thái độ & giao tiếp</strong></td>
                <td class="score-cell">Negative attitude, uncooperative | Thái độ làm việc thiếu tích cực, không hợp tác</td>
                <td class="score-cell">Generally acceptable but sometimes passive, limited engagement. | Thái độ làm việc nhìn chung chưa tốt, chưa chủ động, nhưng đôi lúc còn thụ động, chưa chủ động cải thiện</td>
                <td class="score-cell">Positive, receptive to feedback, communicates respectfully with staff and parents | Thái độ làm việc tích cực, tiếp thu và cải thiện. Giao tiếp với nhân sự và phụ huynh đúng mực</td>
                <td class="content_center">
                    <input class="form-control score input_score" type="number" name="attitude_communication" id="attitude_communication"  value="<?php echo $obiObservation->attitude_communication ?>">
                </td>
            </tr>
            <tr>
                <td rowspan="3" class="category-cell content_center">PROFESSIONAL PRACTICE</td>
                <td class="criteria-cell"><strong>3. Language Proficiency | Năng lực Tiếng Anh</strong></td>
                <td class="score-cell">Does not use English or lacks confidence in communication |Không sử dụng Tiếng Anh hoặc không tự tin diễn đạt khi giao tiếp với giáo viên nước ngoài</td>
                <td class="score-cell">Limited use of English, unclear pronunciation, frequent errors | Sử dụng tiếng Anh còn hạn chế, phát âm chưa rõ còn nhiều lỗi. Có nỗ lực sử dụng Tiếng Anh với học viên</td>
                <td class="score-cell">Communicates clearly and appropriately in English, prioritizes use with students | Giao tiếp tự tin, rõi chuẩn và sử dụng Tiếng Anh trong lớp phù hợp. Ưu tiên sử dụng Tiếng Anh với học viên</td>
                <td class="content_center">
                    <input class="form-control score input_score" type="number" name="language_proficiency" id="language_proficiency"  value="<?php echo $obiObservation->language_proficiency ?>">
                </td>
            </tr>

            <!-- Professional Practice Section -->
            <tr>
                <td class="criteria-cell"><strong>4. Support & Cooperation with Teachers & AFs | Hỗ trợ & phối hợp với giáo viên trong lớp và AF</strong></td>
                <td class="score-cell">No cooperation or support in classroom activities among teachers and AFs | Không hỗ trợ, không phối hợp với giáo viên hoặc phối hợp thụ động với giáo viên hoặc phối hợp thụ động với giáo viên hoặc phối hợp thụ động với giáo viên trong các hoạt động trong lớp</td>
                <td class="score-cell">Some cooperation but inconsistent and not effective | Có hỗ trợ nhưng chưa xuyên suốt, chưa hiệu quả, chưa chủ động trong tác modelling những không thường xuyên hoặc thiếu tác với AF</td>
                <td class="score-cell">Proactive and effective cooperation, supports teacher in managing class and weaker students, uses positive language, models appropriate behavior | Có hỗ trợ tốt hơn cho học viên yếu trong lớp. Phối hợp modelling với giáo viên hiệu quả</td>
                <td class="content_center">
                    <input class="form-control score input_score" type="number" name="support_cooperation" id="support_cooperation" value="<?php echo $obiObservation->support_cooperation ?>">
                </td>
            </tr>
            <tr>
                <td class="criteria-cell"><strong>5. Student Support & Interaction | Hỗ trợ & tương tác với học viên</strong></td>
                <td class="score-cell">No support, negative or threatening communication in class or during pick-up/drop off and break time | Không hỗ trợ, giao tiếp tiêu cực hoặc đe dọa học viên trong lớp đặc biệt là học viên yếu. Đứng ngồi tự do đọc, quát mắng học viên. Không quản lý học viên trong quá trình đón trả & ra chơi</td>
                <td class="score-cell">Some support but inconsistent, language not always positive, student management during pick-up/drop off and break time needs improvement. | Có hỗ trợ nhưng chưa bao quát hết học viên trong lớp, ngôn ngữ sử dụng chưa tích cực, chưa hiệu quả, quản lý học viên trong lúc đón – trả và ra chơi còn hạn chế</td>
                <td class="score-cell">Actively supports all students, especially weaker ones, uses positive and encouraging language, proactively manages students during pick-up/drop off and break time | hỗ trợ tất cả học viên, đặc biệt là học viên yếu hoặc cần hỗ trợ thêm, sử dụng ngôn ngữ tích cực, thân thiện, quản lý học viên hiệu quả trong lúc đón – trả và ra chơi.</td>
                <td class="content_center">
                    <input class="form-control score input_score" type="number" name="student_support" id="student_support"  value="<?php echo $obiObservation->student_support ?>">
                </td>
            </tr>

            <!-- Total Row -->
            <tr class="total-row">
                <td colspan="2"><strong>Total</strong></td>
                <td colspan="3"></td>
                <td>
                    <strong>
                        <span id="total"><?php echo !empty($obiObservation->actual_score) ? $obiObservation->actual_score : 0 ?></span>/10
                    </strong>
                    <input type="hidden" name="actual_score" id="actual_score">

                </td>
            </tr>

            <!-- Star Conversion Row -->
            <tr class="star-conversion">
                <td colspan="2"><strong>STAR CONVERSION</strong></td>
                <td><strong class="star_item">★★★ | 3 - 5 points</strong></td>
                <td><strong class="star_item">★★★★ | 6 - 8 points</strong></td>
                <td colspan="2" class="star_item"><strong>★★★★★ | 9 - 10 points</strong></td>
            </tr>
            </tbody>
        </table>

        <!-- Feedback Section -->
        <div class="feedback-header">
            OBSERVER'S FEEDBACK & COMMENTS
        </div>

        <!-- Updated feedback section structure with separate header and text areas -->
        <div class="feedback-section">
            <div class="signature-column">
                Strengths | Điểm mạnh
            </div>
            <div class="signature-column">
                Areas of improvement | Điểm cần cải thiện
            </div>
        </div>

        <div class="feedback-textarea">
            <div class="signature-box">
                <textarea spellcheck="false" style="height:100pt" row="5" class="form-control input-info" type="text" name="strengths" value=""><?php echo $obiObservation->strengths ?></textarea>
            </div>
            <div class="signature-box">
                <textarea spellcheck="false" style="height:100pt" row="5" class="form-control input-info" type="text" name="areas_of_improvement" value=""><?php echo $obiObservation->areas_of_improvement ?></textarea>
            </div>
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-column">
                Observer's signature |Xác nhận của người dự giờ
            </div>
            <div class="signature-column">
                TA's & AS' signature | Xác nhận của TA & AS
            </div>
        </div>

        <div class="signature-area">
            <div class="signature-box">
            </div>
            <div class="signature-box">
            </div>
        </div>
    </div>

    <div class="mb-3 row" style="margin-top:20px; min-height: 100px">
<!--        <label for="" class="s7 col-sm-12 col-form-label">-->
<!--            <span style="display: block;float:left">--><?php //echo $title_observation_academic_signature; ?><!--</span>-->
<!--            <span style="display: block;float:left; margin-left: 300px">--><?php //echo $title_observation_teacher_signature; ?><!--</span>-->
<!--        </label>-->
    </div>
    <input type="hidden" name="campus_id" id="campus_id" value="<?php echo $obiObservation->campus_id ?>"/>
    <input type="hidden" name="rd_only_core" id="rd_only_core" value="<?php echo $obiObservation->rd_only_core ?>"/>
<!--    <input type="hidden" name="actual_score" id="actual_score" value="--><?php //echo $obiObservation->actual_score ?><!--"/>-->
    <input type="hidden" name="total_score" id="total_score" value="20"/>
    <input type="hidden" name="rating" id="rating" value="<?php echo $obiObservation->rating ?>"/>
    <input type="hidden" name="ranking" id="ranking" value="<?php echo $obiObservation->ranking ?>"/>
    <input type="hidden" name="action" id="action" value="observation_add"/>
    <input type="hidden" name="isInsert" value="<?php echo empty($observationId) ? '1' : '0'; ?>">
    <input type="hidden" name="ta_code" id="ta_code" value="<?php echo $obiObservation->ta_code ?>">

    <div class="mb-3 row">
        <div class="col-sm-3">
        </div>
        <div class="col-sm-2">
            <input class="form-btn-link-add" name='save' type='button' value='<?php echo $title_save_draft; ?>'
                   onclick="dosubmit_2025('ta_observation_add_new_2025')"
                   style="width: 120px; display: block; align-content: center;margin: 0 auto;float:left">
        </div>
        <div class="col-sm-2">
            <input class="form-btn-link-add" name='save' type='button' value='<?php echo $title_send; ?>'
                   onclick="dosubmit_2025('ta_observation_add_send_new_2025', 'send')"
                   style="width: 100px; display: block; margin-left:15px; align-content: center;margin: 0 auto;float:left">
        </div>
        <div class="col-sm-2">
            <?php if (!empty($obiObservation->id)) { ?>
                <a class="btn-link-add"
                   href="view_teacher_observation_new_2025.php?id=<?php echo $obiObservation->id; ?>"
                   style="width: 114px; display: block; align-content: center;margin: 0 auto;float:left"><?php echo $title_print; ?></a>
            <? } ?>
        </div>
        <div class="col-sm-3">
        </div>
    </div>
</form>
<br><br>
<link rel="stylesheet" type="text/css" href="../core/ddcolortabs.css"/>
<?php
print_footer();
?>


