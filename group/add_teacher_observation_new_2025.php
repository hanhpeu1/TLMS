<?php
include "observation.processor.php";
$aut        = getAuthorised();
$menu_array = array("../index.php", "../group/observation_showlist.php");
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
$report_type = isset($_GET['report_type']) ? $_GET['report_type'] : 'default';
?>
    <style type="text/css">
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
        <h2 class="title-primary"><?php echo $title_observation_add_title; ?></h2>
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
            var today = new Date();
            var firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
            $("#date_observed").datetimepicker({
                format: 'd/m/Y H:i', // Định dạng ngày và giờ
                lang: 'vi', // Ngôn ngữ
                step: 30, // Bước thời gian (30 phút)
                minDate: firstDay
            });
        });

        $(document).ready(function () {
            $("#teacher_name").autocomplete({
                source: 'searchTeacherFullname.php',
                select: function (event, ui) {
                    document.getElementById("teacher_name").value = ui.item.full_name;
                    document.getElementById("teacher_login").value = ui.item.id;
                    document.getElementById("teacher_mail").value = ui.item.id;

                    var teacherLogin = ui.item.id;
                    if (teacherLogin) {
                        $.ajax({
                            url: 'getClassByTeacher.php',
                            type: 'post',
                            data: {teacherLogin: teacherLogin},
                            dataType: 'json',
                            success: function (response) {
                                $("#group_id").html('');
                                $("#group_id").append('<option value="">Select</option>')
                                $.each(response, function () {
                                    $("#group_id").append('<option value="' + this.id + '">' + this.groupName + '</option>')
                                })
                            }
                        });
                    }
                }
            });
            $("#observer_name").autocomplete({
                source: 'searchStaff.php?campusID=<?php echo $_REQUEST['campusID'] ?>',
                select: function (event, ui) {
                    document.getElementById("observer_name").value = ui.item.full_name;
                    document.getElementById("observer_login").value = ui.item.id;
                }
            });
            $(".online_cau_hoi").on("change keyup paste", function () {
                var total = 0;
                $(".online_cau_hoi").each(function () {
                    if (!isNaN(parseInt($(this).val())) && parseInt($(this).val()) > 2) {
                        alert("You must enter Score Valid !!!");
                        $(this).val(0)
                        return;
                    }

                    let idInput = $(this).attr('id');

                    if (!isNaN(parseInt($(this).val())) && parseInt($(this).val()) > 1 && (idInput == 'online_cau_hoi_1' || idInput == 'online_cau_hoi_2')) {
                        alert("You must enter Score Valid !!!");
                        $(this).val(0)
                        return;
                    }

                    if (!isNaN(parseInt($(this).val()))) {
                        total += parseInt($(this).val());
                    }
                });

                $("#span_actual_score_online").html(total);
                $("#actual_score").val(total);

                if (total < 13) {
                    $("#view_ranking").html("2");
                    $("#ranking").val("2");
                    $("#view_rating").html("1 - 12 points");
                    $("#rating").val("1 - 12 points");

                } else if (total >= 13 && total <= 15) {
                    $("#view_ranking").html("3");
                    $("#ranking").val("3");
                    $("#view_rating").html("13 - 15 points");
                    $("#rating").val("13 - 15 points");
                } else if (total >= 16 && total <= 18) {
                    $("#view_ranking").html("4");
                    $("#ranking").val("4");
                    $("#view_rating").html("16 - 18 points");
                    $("#rating").val("16 - 18 points");
                } else if (total >= 19) {
                    $("#view_ranking").html("5");
                    $("#ranking").val("5");
                    $("#view_rating").html("19 - 20 points");
                    $("#rating").val("19 - 20 points");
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
            $('#type_report').on('change', function () {
                var selectedValue = $(this).val();
                console.log(selectedValue);
                if (selectedValue === 'phonic') {
                    window.location.href = 'add_teacher_observation_new_2025.php?report_type=phonic';
                    return;
                }
                window.location.href = 'add_teacher_observation_new_2025.php';

            });
        });
        function getFormValue(form, name, defaultValue = 0) {
            if (!form[name]) {
                return defaultValue;
            }

            return form[name].value || defaultValue;
        }
        function dosubmit_2025(action, type = 'add') {
            var form = document.group;
            var group_id = form.group_id.value;
            var teacher_name = form.teacher_name.value;
            var date_observed = form.date_observed.value;
            var observer_name = form.observer_name.value;
            var lession_link = form.lession_link.value;
            var lesson = form.lesson.value;

            // var lesson_objective = form.lesson_objective.value;
            // var lesson_sequence = form.lesson_sequence.value;
            // var activitie = form.activitie.value;
            // var time_allocation = form.time_allocation.value;
            // var teaching_aids_material = form.teaching_aids_material.value;
            // var professional_demeanor_and_attitude = form.professional_demeanor_and_attitude.value;
            // var class_preparation_and_readiness = form.class_preparation_and_readiness.value;
            // var language_proficiency = form.language_proficiency.value;
            // var lesson_aim_achievement = form.lesson_aim_achievement.value;
            // var class_management = form.class_management.value;
            // var class_engage = form.class_management.value;
            // var time_management = form.time_management.value;
            // var giving_instruction = form.giving_instruction.value;
            // var elicitation_techniques = form.elicitation_techniques.value;
            // var feedback_and_error_correction = form.feedback_and_error_correction.value;
            //
            // var technology_and_resources = form.technology_and_resources.value;
            // var communication_and_instructions = form.communication_and_instructions.value;
            // var student_engagement = form.student_engagement.value;
            // var lesson_goal_achievement = form.lesson_goal_achievement.value;

            var lesson_objective = getFormValue(form, 'lesson_objective');
            var lesson_sequence = getFormValue(form, 'lesson_sequence');
            var activitie = getFormValue(form, 'activitie');
            var time_allocation = getFormValue(form, 'time_allocation');
            var teaching_aids_material = getFormValue(form, 'teaching_aids_material');

            var professional_demeanor_and_attitude = getFormValue(form, 'professional_demeanor_and_attitude');
            var class_preparation_and_readiness = getFormValue(form, 'class_preparation_and_readiness');
            var language_proficiency = getFormValue(form, 'language_proficiency');
            var lesson_aim_achievement = getFormValue(form, 'lesson_aim_achievement');
            var class_management = getFormValue(form, 'class_management');

            var class_engagement = getFormValue(form, 'class_engagement');
            var time_management = getFormValue(form, 'time_management');
            var giving_instruction = getFormValue(form, 'giving_instruction');
            var elicitation_techniques = getFormValue(form, 'elicitation_techniques');
            var feedback_and_error_correction = getFormValue(form, 'feedback_and_error_correction');

            var technology_and_resources = getValue(form, 'technology_and_resources');
            var teaching_methodology = getValue(form, 'teaching_methodology');
            var communication_and_instructions = getValue(form, 'communication_and_instructions');
            var student_engagement = getValue(form, 'student_engagement');
            var lesson_goal_achievement = getValue(form, 'lesson_goal_achievement');

            var strength_comment = form.strength_comment.value;
            var improvement_comment = form.improvement_comment.value;

            if (teacher_name == "") {
                alert("You must enter <?php echo $title_observation_teacher_name; ?> !!!");
                form.teacher_name.focus();
                return false;
            }

            if (group_id == "") {
                alert("You must enter Class !!!");
                form.group_id.focus();
                return false;
            }

            if (date_observed == "") {
                alert("You must enter <?php echo $title_observation_date_observed; ?> !!!");
                form.date_observed.focus();
                return false;
            }

            if (observer_name == "") {
                alert("You must enter Observer !!!");
                form.observer_name.focus();
                return false;
            }
            if (lesson == "") {
                alert("You must enter Lesson !!!");
                form.lesson.focus();
                return false;
            }
            if (lession_link == "") {
                alert("You must enter Lesson video-recording lession_link !!!");
                form.lession_link.focus();
                return false;
            }
            //Dùng chung
            if (professional_demeanor_and_attitude == "") {
                alert("You must enter Full Score professional_demeanor_and_attitude  !!!");
                form.professional_demeanor_and_attitude.focus();
                return false;
            }
            if (class_management == "") {
                alert("You must enter Full Score class_management !!!");
                form.class_management.focus();
                return false;
            }
            if (elicitation_techniques == "") {
                alert("You must enter Full Score elicitation_techniques !!!");
                form.elicitation_techniques.focus();
                return false;
            }
            if (time_management == "") {
                alert("You must enter Full Score time_management !!!");
                form.time_management.focus();
                return false;
            }
            if (time_management == "") {
                alert("You must enter Suggestions for improvement time_management !!!");
                form.time_management.focus();
                return false;
            }
            if (feedback_and_error_correction == "") {
                alert("You must enter Suggestions for improvement feedback_and_error_correction !!!");
                form.feedback_and_error_correction.focus();
                return false;
            }
            <?php
            if($report_type === 'default'){
            ?>

            <?php }?>
            <?php
                if($report_type === 'default'){
            ?>
                if (lesson_objective == "") {
                    alert("You must enter Full Score lesson_objective !!!");
                    form.lesson_objective.focus();
                    return false;
                }
                if (lesson_sequence == "") {
                    alert("You must enter Full Score lesson_sequence !!!");
                    form.lesson_sequence.focus();
                    return false;
                }
                if (activitie == "") {
                    alert("You must enter Full Score activitie !!!");
                    form.activitie.focus();
                    return false;
                }
                if (time_allocation == "") {
                    alert("You must enter Full Score time_allocation !!!");
                    form.time_allocation.focus();
                    return false;
                }
                if (teaching_aids_material == "") {
                    alert("You must enter Full Score teaching_aids_material !!!");
                    form.teaching_aids_material.focus();
                    return false;
                }
                if (class_preparation_and_readiness == "") {
                    alert("You must enter Full Score class_preparation_and_readiness !!!");
                    form.class_preparation_and_readiness.focus();
                    return false;
                }
                if (language_proficiency == "") {
                    alert("You must enter Full Score language_proficiency !!!");
                    form.language_proficiency.focus();
                    return false;
                }
                if (lesson_aim_achievement == "") {
                    alert("You must enter Full Score lesson_aim_achievement !!!");
                    form.lesson_aim_achievement.focus();
                    return false;
                }
                if (class_engagement == "") {
                    alert("You must enter Full Score class_engagement !!!");
                    form.class_engagement.focus();
                    return false;
                }
                if (giving_instruction == "") {
                    alert("You must enter Suggestions for improvement giving_instruction !!!");
                    form.giving_instruction.focus();
                    return false;
                }
                if (elicitation_techniques == "") {
                    alert("You must enter Suggestions for improvement elicitation_techniques  !!!");
                    form.elicitation_techniques.focus();
                    return false;
                }
            <?php }?>

            if (strength_comment == "") {
                alert("You must enter Strengths !!!");
                form.strength_comment.focus();
                return false;
            }
            if (improvement_comment == "") {
                alert("You must enter Suggestions for improvement !!!");
                form.improvement_comment.focus();
                return false;
            }



            if (type == 'send') {
                if (confirm("Do you want to send  the observation report to the teacher?")) {
                    form.action.value = action;
                    let today = new Date();
                    let d = String(today.getDate()).padStart(2, '0');
                    let m = String(today.getMonth() + 1).padStart(2, '0');
                    let y = today.getFullYear();
                    let formatted = y + '-' + m + '-' + d;
                    $('#sent_start_date').val(formatted);
                    form.submit();
                }
            } else {
                form.action.value = action;
                form.submit();
            }
        }

    </script>
    <form name="group" method='post' class="form_add needs-validation">
        <?php
        $sql             = "SELECT * FROM `observation_teacher` where id = '$observationId' ";
        $observationInfo = $database->excute_query_return_record($sql);
        $obiObservation  = (object)$observationInfo;
        $dataCampus = '';
        if($obiObservation->campus_id){
            $sql            = "SELECT id, campus_name FROM fu_campus where id = '$obiObservation->campus_id' and  is_deleted < 1";
            $dataCampus = $database->excute_query_return_record($sql);
        }
        ?>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">Report Type:</label>
            <div class="col-sm-9">
                <select class='form-select' name='type_report'  id='type_report'>
                    <option value='default' <?php echo ($report_type == 'default') ? 'selected' : ''; ?> >Other Observation Report</option>
                    <option value='phonic' <?php echo ($report_type == 'phonic') ? 'selected' : ''; ?> >CK Observation Report</option>
                </select>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">Teacher:</label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="teacher_name" id="teacher_name"
                       value="<?php echo $obiObservation->teacher_name ?>"
                       autocomplete="off" required/></td>
                <input type="hidden" name="teacher_login" id="teacher_login"
                       value="<?php echo $obiObservation->teacher_login ?>"/>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">Teacher mail:</label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="teacher_mail" id="teacher_mail" disabled
                       value="<?php echo $obiObservation->teacher_login ?>"
                       autocomplete="off" required/></td>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">Observation mode:</label>
            <div class="col-sm-9">
                <select class='form-select input-info' name="observation_type"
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

        <div class="mb-3 row">
            <?
            $sql       = "SELECT g.id, g.group_name FROM fu_group g inner join fu_group_teacher gt on g.id=gt.groupid WHERE gt.teacher_login = '$obiObservation->teacher_login'";
            $dataGroup = $database->excute_query_return_array_list($sql);
            ?>
            <label for="" class="col-sm-3 col-form-label"><?php echo $title_class_name; ?></label>
            <div class="col-sm-9">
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
        <div class="mb-3 row">
            <label for="campus" class="col-sm-3 col-form-label">
                Campus:</label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" id="campus" disabled
                       value="<?php echo ($dataCampus && $dataCampus['campus_name']) ? $dataCampus['campus_name'] : '' ?>"
                       autocomplete="off" required/>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                Time and date:</label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="date_observed" id="date_observed"
                       value="<?php echo $obiObservation->date_observed ?>"
                       autocomplete="off" required/>
            </div>
        </div>
        <?
        $observer_login = !empty($obiObservation->observer_login) ? $obiObservation->observer_login : $_SESSION['UserName'];
        $sql            = "SELECT CONCAT(TRIM(user_surname),' ', TRIM(user_middlename), ' ',TRIM(user_givenname)) FROM fu_user WHERE user_login = '" . $observer_login . "'";
        $observer_name  = $database->excute_query_get_one_result($sql);
        ?>

        <input class='form-control input-info' type="hidden" name="observer_name" id="observer_name"
               value="<?php echo $observer_name ?>"
               autocomplete="off" required/>
        <input type="hidden" name="observer_login" id="observer_login"
               value="<?php echo $observer_login ?>"/>

        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">

                Video link:</label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="lession_link" id="lession_link"
                       value="<?php echo $obiObservation->lession_link ?>"
                       autocomplete="off" required/>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <?php echo $title_observation_lesson; ?>:
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="lesson"
                       value="<?php echo $obiObservation->lesson ?>"/>
            </div>
        </div>
        <?php
        if($report_type === 'phonic'){
            include("online_observation_ck_phonic_new_2025.php");
        }else{
            include("online_observation_new_2025.php");
        }

        ?>

        <div class="mb-3 row" style="margin-top:20px; min-height: 100px">
            <label for="" class="s7 col-sm-12 col-form-label">
                <span style="display: block;float:left"><?php echo $title_observation_academic_signature; ?></span>
                <span style="display: block;float:left; margin-left: 300px"><?php echo $title_observation_teacher_signature; ?></span>
            </label>
        </div>
        <input type="hidden" name="type_report" id="type_report" value="<?php echo $report_type ?>"/>
        <input type="hidden" name="campus_id" id="campus_id" value="<?php echo $obiObservation->campus_id ?>"/>
        <input type="hidden" name="rd_only_core" id="rd_only_core" value="<?php echo $obiObservation->rd_only_core ?>"/>
        <input type="hidden" name="actual_score" id="actual_score" value="<?php echo $obiObservation->actual_score ?>"/>
        <input type="hidden" name="total_score" id="total_score" value="20"/>
        <input type="hidden" name="rating" id="rating" value="<?php echo $obiObservation->rating ?>"/>
        <input type="hidden" name="ranking" id="ranking" value="<?php echo $obiObservation->ranking ?>"/>
        <input type="hidden" name="action" value="observation_add"/>
        <input type="hidden" name="isInsert" value="<?php echo empty($observationId) ? '1' : '0'; ?>">
        <input type="hidden" name="sent_start_date" id="sent_start_date" value="<?php echo $obiObservation->sent_start_date ? $obiObservation->sent_start_date : '' ?>">

        <div class="mb-3 row">
            <div class="col-sm-3">
            </div>
            <div class="col-sm-2">
                <input class="form-btn-link-add" name='save' type='button' value='<?php echo $title_save_draft; ?>'
                       onclick="dosubmit_2025('observation_add_new_2025')"
                       style="width: 120px; display: block; align-content: center;margin: 0 auto;float:left">
            </div>
            <div class="col-sm-2">
                <input class="form-btn-link-add" name='save' type='button' value='<?php echo $title_send; ?>'
                       onclick="dosubmit_2025('observation_add_send_new_2025', 'send')"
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


