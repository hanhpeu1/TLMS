<?php
include "observation.processor.php";
include './activity/helper/utility.php';
$aut = getAuthorised();

$menu_array = array("../index.php", "../group/observation_showlist.php");
print_header(array($title_scots, $title_observation, $title_view), 'sortable', $aut[1]);
$observationId = mysql_real_escape_string(trim($_REQUEST['id']));
observation_edit::pageload();
if (!empty($_REQUEST['insert'])) {
    $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
}
$UserName = $_SESSION['UserName'];
$sql = "SELECT * FROM fu_user where user_login = '$UserName'";
$infoUser = $database->excute_query_return_record($sql);
$userLevel = 1;
if ($infoUser && $infoUser['user_level'] == 2) {
    $userLevel = 2;
}
?>

<div class="title-title">

    <h2 class="title-primary" style="font-size: 30px !important;">
        TA OBSERVATION REPORT</h2>
    <a class="btn-link-add" onclick="PrintDiv();"><?php echo $title_print; ?> </a>
</div>
<form name="ta_report" id="divToPrint" method='post' class="form_add needs-validation" style="width: 80%!important;">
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
        input:disabled {
            background-color: #FFFFFF!important;
            color: #000000 !important;
            cursor: not-allowed;
        }
    </style>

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
                    <input class='input_style required'
                           value="<?php echo $obiObservation->ta_name ?>"
                           disabled/>
                    </td>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Campus:</div>
                <div class="info-value">
                    <input class='input_style required' type="text" id="campus" name="campus" disabled
                           value="<?php echo ($dataCampus && $dataCampus['campus_name']) ? $dataCampus['campus_name'] : '' ?>"
                          />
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
                    <input class="input_style" disabled value="<?php echo $obiObservation->group_name ?>">
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Observation type:</div>
                <div class="info-value">
                    <input class="input_style" type="text" disabled value="<?= (isset($obiObservation->observation_type) && $obiObservation->observation_type == 1) ? 'Offline' : 'Online' ?>">

                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Students' attendance / Total</div>
                <div class="info-value">
                    <input type="text" name="student_attendance" class="input_style" disabled  value="<?php echo $obiObservation->student_attendance ?>">
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Date:</div>
                <div class="info-value">
                    <input class='input_style' type="text" name="date_observed" id="date_observed" disabled
                           value="<?php echo $obiObservation->date_observed ?>"
                           autocomplete="off" required/>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Video link:</div>
                <div class="info-value">
                    <input type="text" name="video_link" class="input_style" disabled value="<?php echo $obiObservation->video_link ?>">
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
                <td class="content_center" style="text-align: center;">
                    <span ><?php echo $obiObservation->professionalism ?></span>
                </td>
            </tr>
            <tr>
                <td class="criteria-cell"><strong>2. Attitude & Communication | Thái độ & giao tiếp</strong></td>
                <td class="score-cell">Negative attitude, uncooperative | Thái độ làm việc thiếu tích cực, không hợp tác</td>
                <td class="score-cell">Generally acceptable but sometimes passive, limited engagement. | Thái độ làm việc nhìn chung chưa tốt, chưa chủ động, nhưng đôi lúc còn thụ động, chưa chủ động cải thiện</td>
                <td class="score-cell">Positive, receptive to feedback, communicates respectfully with staff and parents | Thái độ làm việc tích cực, tiếp thu và cải thiện. Giao tiếp với nhân sự và phụ huynh đúng mực</td>
                <td class="content_center" style="text-align: center;">
                    <span ><?php echo $obiObservation->attitude_communication ?></span>
                </td>
            </tr>
            <tr>
                <td rowspan="3" class="category-cell content_center">PROFESSIONAL PRACTICE</td>
                <td class="criteria-cell"><strong>3. Language Proficiency | Năng lực Tiếng Anh</strong></td>
                <td class="score-cell">Does not use English or lacks confidence in communication |Không sử dụng Tiếng Anh hoặc không tự tin diễn đạt khi giao tiếp với giáo viên nước ngoài</td>
                <td class="score-cell">Limited use of English, unclear pronunciation, frequent errors | Sử dụng tiếng Anh còn hạn chế, phát âm chưa rõ còn nhiều lỗi. Có nỗ lực sử dụng Tiếng Anh với học viên</td>
                <td class="score-cell">Communicates clearly and appropriately in English, prioritizes use with students | Giao tiếp tự tin, rõi chuẩn và sử dụng Tiếng Anh trong lớp phù hợp. Ưu tiên sử dụng Tiếng Anh với học viên</td>
                <td class="content_center" style="text-align: center;">
                    <span ><?php echo $obiObservation->language_proficiency ?></span>
                </td>
            </tr>

            <!-- Professional Practice Section -->
            <tr>
                <td class="criteria-cell"><strong>4. Support & Cooperation with Teachers & AFs | Hỗ trợ & phối hợp với giáo viên trong lớp và AF</strong></td>
                <td class="score-cell">No cooperation or support in classroom activities among teachers and AFs | Không hỗ trợ, không phối hợp với giáo viên hoặc phối hợp thụ động với giáo viên hoặc phối hợp thụ động với giáo viên hoặc phối hợp thụ động với giáo viên trong các hoạt động trong lớp</td>
                <td class="score-cell">Some cooperation but inconsistent and not effective | Có hỗ trợ nhưng chưa xuyên suốt, chưa hiệu quả, chưa chủ động trong tác modelling những không thường xuyên hoặc thiếu tác với AF</td>
                <td class="score-cell">Proactive and effective cooperation, supports teacher in managing class and weaker students, uses positive language, models appropriate behavior | Có hỗ trợ tốt hơn cho học viên yếu trong lớp. Phối hợp modelling với giáo viên hiệu quả</td>
                <td class="content_center" style="text-align: center;">
                    <span ><?php echo $obiObservation->support_cooperation ?></span>
                </td>
            </tr>
            <tr>
                <td class="criteria-cell"><strong>5. Student Support & Interaction | Hỗ trợ & tương tác với học viên</strong></td>
                <td class="score-cell">No support, negative or threatening communication in class or during pick-up/drop off and break time | Không hỗ trợ, giao tiếp tiêu cực hoặc đe dọa học viên trong lớp đặc biệt là học viên yếu. Đứng ngồi tự do đọc, quát mắng học viên. Không quản lý học viên trong quá trình đón trả & ra chơi</td>
                <td class="score-cell">Some support but inconsistent, language not always positive, student management during pick-up/drop off and break time needs improvement. | Có hỗ trợ nhưng chưa bao quát hết học viên trong lớp, ngôn ngữ sử dụng chưa tích cực, chưa hiệu quả, quản lý học viên trong lúc đón – trả và ra chơi còn hạn chế</td>
                <td class="score-cell">Actively supports all students, especially weaker ones, uses positive and encouraging language, proactively manages students during pick-up/drop off and break time | hỗ trợ tất cả học viên, đặc biệt là học viên yếu hoặc cần hỗ trợ thêm, sử dụng ngôn ngữ tích cực, thân thiện, quản lý học viên hiệu quả trong lúc đón – trả và ra chơi.</td>
                <td class="content_center" style="text-align: center;">
                    <span ><?php echo $obiObservation->student_support ?></span>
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
                <span><?php echo $obiObservation->strengths ?></span>
            </div>
            <div class="signature-box">
                <span><?php echo $obiObservation->areas_of_improvement ?></span>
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

</form>
<br><br>
<link rel="stylesheet" type="text/css" href="../core/ddcolortabs.css"/>

<script type="text/javascript">
    function PrintDiv() {
        $(".show-title").show()
        var divToPrint = document.getElementById('divToPrint');
        var popupWin = window.open('', '_blank', 'width=800,height=800');
        popupWin.document.open();
        popupWin.document.write('<html><head><title>OBSERVATION REPORT TA</title><style>.pdfrating { margin-top:120px!important;}</style></head><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
        popupWin.document.close();
        $(".show-title").hide()
    }
</script>
<?php
print_footer();
?>
