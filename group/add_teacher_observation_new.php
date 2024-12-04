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

echo $msg;
?>
    <style type="text/css">
        .hidden {
            display: none;
        }

        table.table_question textarea {
            white-space: normal;
            text-align: justify;
            -moz-text-align-last: center;
            text-align-last: center;
            color: red !important;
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
    <script type="text/javascript">
        $(function () {
            $("#date_observed").datepicker({
                dateFormat: "dd/mm/yy",
                changeMonth: true,
                changeYear: true, yearRange: "2010:2050"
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

            $(".offline_cau_hoi").on("change keyup paste", function () {
                var total = 0;
                $(".offline_cau_hoi").each(function () {
                    if (!isNaN(parseInt($(this).val())) && parseInt($(this).val()) > 2) {
                        alert("You must enter Score Valid !!!");
                        $(this).val(0)
                        return;
                    }

                    let idInput = $(this).attr('id');

                    if (!isNaN(parseInt($(this).val())) && parseInt($(this).val()) > 1 && (idInput == 'offline_cau_hoi_1' || idInput == 'offline_cau_hoi_2' || idInput == 'offline_cau_hoi_3' || idInput == 'offline_cau_hoi_4')) {
                        alert("You must enter Score Valid !!!");
                        $(this).val(0)
                        return;
                    }

                    if (!isNaN(parseInt($(this).val()))) {
                        total += parseInt($(this).val());
                    }
                });

                $("#span_actual_score_offline").html(total);
                $("#actual_score").val(total);

                if (total < 14) {
                    $("#view_ranking").html("1");
                    $("#ranking").val("1");
                    $("#view_rating").html("<14: Fail");
                    $("#rating").val("<14: Fail");

                } else if (total >= 15 && total <= 19) {
                    $("#view_ranking").html("2");
                    $("#ranking").val("2");
                    $("#view_rating").html("19-15: Close to fail");
                    $("#rating").val("19-15: Close to fail");
                } else if (total >= 20 && total <= 24) {
                    $("#view_ranking").html("3");
                    $("#ranking").val("3");
                    $("#view_rating").html("24-20: Average");
                    $("#rating").val("24-20: Average");
                } else if (total >= 25 && total <= 28) {
                    $("#view_ranking").html("4");
                    $("#ranking").val("4");
                    $("#view_rating").html("28-25: Competent");
                    $("#rating").val("28-25: Competent");
                } else if (total >= 29) {
                    $("#view_ranking").html("5");
                    $("#ranking").val("5");
                    $("#view_rating").html("30-29: Excellent");
                    $("#rating").val("30-29: Excellent");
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

                    if (!isNaN(parseInt($(this).val())) && parseInt($(this).val()) > 1 && (idInput == 'online_cau_hoi_2' || idInput == 'online_cau_hoi_3' || idInput == 'online_cau_hoi_4' || idInput == 'online_cau_hoi_5')) {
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

                if (total < 14) {
                    $("#view_ranking").html("1");
                    $("#ranking").val("1");
                    $("#view_rating").html("<14: Fail");
                    $("#rating").val("<14: Fail");

                } else if (total >= 15 && total <= 19) {
                    $("#view_ranking").html("2");
                    $("#ranking").val("2");
                    $("#view_rating").html("19-15: Close to fail");
                    $("#rating").val("19-15: Close to fail");
                } else if (total >= 20 && total <= 24) {
                    $("#view_ranking").html("3");
                    $("#ranking").val("3");
                    $("#view_rating").html("24-20: Average");
                    $("#rating").val("24-20: Average");
                } else if (total >= 25 && total <= 28) {
                    $("#view_ranking").html("4");
                    $("#ranking").val("4");
                    $("#view_rating").html("28-25: Competent");
                    $("#rating").val("28-25: Competent");
                } else if (total >= 29) {
                    $("#view_ranking").html("5");
                    $("#ranking").val("5");
                    $("#view_rating").html("30-29: Excellent");
                    $("#rating").val("30-29: Excellent");
                }
            });
            $(".flex_time_cau_hoi").on("change keyup paste", function () {
                var total = 0;
                $(".flex_time_cau_hoi").each(function () {
                    if (!isNaN(parseInt($(this).val())) && parseInt($(this).val()) > 2) {
                        alert("You must enter Score Valid !!!");
                        $(this).val(0)
                        return;
                    }

                    let idInput = $(this).attr('id');

                    if (!isNaN(parseInt($(this).val())) && parseInt($(this).val()) > 1 && (idInput == 'flex_time_cau_hoi_1' || idInput == 'flex_time_cau_hoi_2' || idInput == 'flex_time_cau_hoi_3' || idInput == 'flex_time_cau_hoi_4')) {
                        alert("You must enter Score Valid !!!");
                        $(this).val(0)
                        return;
                    }

                    if (!isNaN(parseInt($(this).val()))) {
                        total += parseInt($(this).val());
                    }
                });

                $("#span_actual_score_flextime").html(total);
                $("#actual_score").val(total);

                if (total < 14) {
                    $("#view_ranking").html("1");
                    $("#ranking").val("1");
                    $("#view_rating").html("<14: Fail");
                    $("#rating").val("<14: Fail");

                } else if (total >= 15 && total <= 19) {
                    $("#view_ranking").html("2");
                    $("#ranking").val("2");
                    $("#view_rating").html("19-15: Close to fail");
                    $("#rating").val("19-15: Close to fail");
                } else if (total >= 20 && total <= 24) {
                    $("#view_ranking").html("3");
                    $("#ranking").val("3");
                    $("#view_rating").html("24-20: Average");
                    $("#rating").val("24-20: Average");
                } else if (total >= 25 && total <= 28) {
                    $("#view_ranking").html("4");
                    $("#ranking").val("4");
                    $("#view_rating").html("28-25: Competent");
                    $("#rating").val("28-25: Competent");
                } else if (total >= 29) {
                    $("#view_ranking").html("5");
                    $("#ranking").val("5");
                    $("#view_rating").html("30-29: Excellent");
                    $("#rating").val("30-29: Excellent");
                }
            });
        });

        function changeTypeObservation(selectObj) {
            var selectIndex = selectObj.selectedIndex;
            var selectValue = selectObj.options[selectIndex].value;

            if (selectValue == "0") {
                $("#table_question_online").show();
                $("#table_question_offline").hide();
                $("#table_question_flextime").hide();
                var total = 0;
                $(".online_cau_hoi").each(function () {
                    if (!isNaN(parseInt($(this).val())) && parseInt($(this).val()) > 2) {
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

                if (total < 14) {
                    $("#view_ranking").html("1");
                    $("#ranking").val("1");
                    $("#view_rating").html("<14: Fail");
                    $("#rating").val("<14: Fail");

                } else if (total >= 15 && total <= 19) {
                    $("#view_ranking").html("2");
                    $("#ranking").val("2");
                    $("#view_rating").html("19-15: Close to fail");
                    $("#rating").val("19-15: Close to fail");
                } else if (total >= 20 && total <= 24) {
                    $("#view_ranking").html("3");
                    $("#ranking").val("3");
                    $("#view_rating").html("24-20: Average");
                    $("#rating").val("24-20: Average");
                } else if (total >= 25 && total <= 28) {
                    $("#view_ranking").html("4");
                    $("#ranking").val("4");
                    $("#view_rating").html("28-25: Competent");
                    $("#rating").val("28-25: Competent");
                } else if (total >= 29) {
                    $("#view_ranking").html("5");
                    $("#ranking").val("5");
                    $("#view_rating").html("30-29: Excellent");
                    $("#rating").val("30-29: Excellent");
                }
            }

            if (selectValue == "1") {
                $("#table_question_offline").show();
                $("#table_question_online").hide();
                $("#table_question_flextime").hide();
                var total = 0;
                $(".offline_cau_hoi").each(function () {
                    if (!isNaN(parseInt($(this).val())) && parseInt($(this).val()) > 2) {
                        alert("You must enter Score Valid !!!");
                        $(this).val(0)
                        return;
                    }

                    if (!isNaN(parseInt($(this).val()))) {
                        total += parseInt($(this).val());
                    }
                });

                $("#span_actual_score_offline").html(total);
                $("#actual_score").val(total);

                if (total < 14) {
                    $("#view_ranking").html("1");
                    $("#ranking").val("1");
                    $("#view_rating").html("<14: Fail");
                    $("#rating").val("<14: Fail");

                } else if (total >= 15 && total <= 19) {
                    $("#view_ranking").html("2");
                    $("#ranking").val("2");
                    $("#view_rating").html("19-15: Close to fail");
                    $("#rating").val("19-15: Close to fail");
                } else if (total >= 20 && total <= 24) {
                    $("#view_ranking").html("3");
                    $("#ranking").val("3");
                    $("#view_rating").html("24-20: Average");
                    $("#rating").val("24-20: Average");
                } else if (total >= 25 && total <= 28) {
                    $("#view_ranking").html("4");
                    $("#ranking").val("4");
                    $("#view_rating").html("28-25: Competent");
                    $("#rating").val("28-25: Competent");
                } else if (total >= 29) {
                    $("#view_ranking").html("5");
                    $("#ranking").val("5");
                    $("#view_rating").html("30-29: Excellent");
                    $("#rating").val("30-29: Excellent");
                }
            }

            if (selectValue == "2") {
                $("#table_question_offline").hide();
                $("#table_question_online").hide();
                $("#table_question_flextime").show();
                var total = 0;
                $(".flex_time_cau_hoi").each(function () {
                    if (!isNaN(parseInt($(this).val())) && parseInt($(this).val()) > 2) {
                        alert("You must enter Score Valid !!!");
                        $(this).val(0)
                        return;
                    }

                    if (!isNaN(parseInt($(this).val()))) {
                        total += parseInt($(this).val());
                    }
                });

                $("#span_actual_score_flextime").html(total);
                $("#actual_score").val(total);

                if (total < 14) {
                    $("#view_ranking").html("1");
                    $("#ranking").val("1");
                    $("#view_rating").html("<14: Fail");
                    $("#rating").val("<14: Fail");

                } else if (total >= 15 && total <= 19) {
                    $("#view_ranking").html("2");
                    $("#ranking").val("2");
                    $("#view_rating").html("19-15: Close to fail");
                    $("#rating").val("19-15: Close to fail");
                } else if (total >= 20 && total <= 24) {
                    $("#view_ranking").html("3");
                    $("#ranking").val("3");
                    $("#view_rating").html("24-20: Average");
                    $("#rating").val("24-20: Average");
                } else if (total >= 25 && total <= 28) {
                    $("#view_ranking").html("4");
                    $("#ranking").val("4");
                    $("#view_rating").html("28-25: Competent");
                    $("#rating").val("28-25: Competent");
                } else if (total >= 29) {
                    $("#view_ranking").html("5");
                    $("#ranking").val("5");
                    $("#view_rating").html("30-29: Excellent");
                    $("#rating").val("30-29: Excellent");
                }
            }
        }

        function dosubmit(action, type = 'add') {
            var form = document.group;
            var observation_template = form.observation_template.value;
            var group_id = form.group_id.value;
            var teacher_name = form.teacher_name.value;
            var date_observed = form.date_observed.value;
            var observer_name = form.observer_name.value;
            var lession_link = form.lession_link.value;
            var lesson = form.lesson.value;
            var summary_time = form.summary_time.value;
            var summary_main_step = form.summary_main_step.value;
            var offline_cau_hoi_1 = form.offline_cau_hoi_1.value;
            var offline_cau_hoi_2 = form.offline_cau_hoi_2.value;
            var offline_cau_hoi_3 = form.offline_cau_hoi_3.value;
            var offline_cau_hoi_4 = form.offline_cau_hoi_4.value;
            var offline_cau_hoi_5 = form.offline_cau_hoi_5.value;
            var offline_cau_hoi_6 = form.offline_cau_hoi_6.value;
            var offline_cau_hoi_7 = form.offline_cau_hoi_7.value;
            var offline_cau_hoi_8 = form.offline_cau_hoi_8.value;
            var offline_cau_hoi_9 = form.offline_cau_hoi_9.value;
            var offline_cau_hoi_10 = form.offline_cau_hoi_10.value;
            var offline_cau_hoi_11 = form.offline_cau_hoi_11.value;
            var offline_cau_hoi_12 = form.offline_cau_hoi_12.value;
            var offline_cau_hoi_13 = form.offline_cau_hoi_13.value;
            var offline_cau_hoi_14 = form.offline_cau_hoi_14.value;
            var offline_cau_hoi_15 = form.offline_cau_hoi_15.value;
            var offline_cau_hoi_16 = form.offline_cau_hoi_16.value;
            var offline_cau_hoi_17 = form.offline_cau_hoi_17.value;
            var online_cau_hoi_1 = form.online_cau_hoi_1.value;
            var online_cau_hoi_2 = form.online_cau_hoi_2.value;
            var online_cau_hoi_3 = form.online_cau_hoi_3.value;
            var online_cau_hoi_4 = form.online_cau_hoi_4.value;
            var online_cau_hoi_5 = form.online_cau_hoi_5.value;
            var online_cau_hoi_6 = form.online_cau_hoi_6.value;
            var online_cau_hoi_7 = form.online_cau_hoi_7.value;
            var online_cau_hoi_8 = form.online_cau_hoi_8.value;
            var online_cau_hoi_9 = form.online_cau_hoi_9.value;
            var online_cau_hoi_10 = form.online_cau_hoi_10.value;
            var online_cau_hoi_11 = form.online_cau_hoi_11.value;
            var online_cau_hoi_12 = form.online_cau_hoi_12.value;
            var online_cau_hoi_13 = form.online_cau_hoi_13.value;
            var online_cau_hoi_14 = form.online_cau_hoi_14.value;
            var online_cau_hoi_15 = form.online_cau_hoi_15.value;
            var online_cau_hoi_16 = form.online_cau_hoi_16.value;
            var online_cau_hoi_17 = form.online_cau_hoi_17.value;
            var flex_time_cau_hoi_1 = form.flex_time_cau_hoi_1.value;
            var flex_time_cau_hoi_2 = form.flex_time_cau_hoi_2.value;
            var flex_time_cau_hoi_3 = form.flex_time_cau_hoi_3.value;
            var flex_time_cau_hoi_4 = form.flex_time_cau_hoi_4.value;
            var flex_time_cau_hoi_5 = form.flex_time_cau_hoi_5.value;
            var flex_time_cau_hoi_6 = form.flex_time_cau_hoi_6.value;
            var flex_time_cau_hoi_7 = form.flex_time_cau_hoi_7.value;
            var flex_time_cau_hoi_8 = form.flex_time_cau_hoi_8.value;
            var flex_time_cau_hoi_9 = form.flex_time_cau_hoi_9.value;
            var flex_time_cau_hoi_10 = form.flex_time_cau_hoi_10.value;
            var flex_time_cau_hoi_11 = form.flex_time_cau_hoi_11.value;
            var flex_time_cau_hoi_12 = form.flex_time_cau_hoi_12.value;
            var flex_time_cau_hoi_13 = form.flex_time_cau_hoi_13.value;
            var flex_time_cau_hoi_14 = form.flex_time_cau_hoi_14.value;
            var flex_time_cau_hoi_15 = form.flex_time_cau_hoi_15.value;
            var flex_time_cau_hoi_16 = form.flex_time_cau_hoi_16.value;
            var flex_time_cau_hoi_17 = form.flex_time_cau_hoi_17.value;
            var strength_comment = form.strength_comment.value;
            var improvement_comment = form.improvement_comment.value;

            if (observation_template == "") {
                alert("You must enter Observation Template !!!");
                form.observation_template.focus();
                return false;
            }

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
            if (lession_link == "") {
                alert("You must enter Lesson video-recording !!!");
                form.lession_link.focus();
                return false;
            }
            if (lesson == "") {
                alert("You must enter Lesson !!!");
                form.lesson.focus();
                return false;
            }
            if (summary_time == "") {
                alert("You must enter Summary Time !!!");
                form.summary_time.focus();
                return false;
            }
            if (summary_main_step == "") {
                alert("You must enter Main Steps !!!");
                form.summary_main_step.focus();
                return false;
            }

            if (observation_template == "1") {
                if (offline_cau_hoi_1 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_1.focus();
                    return false;
                }
                if (offline_cau_hoi_2 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_2.focus();
                    return false;
                }
                if (offline_cau_hoi_3 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_3.focus();
                    return false;
                }
                if (offline_cau_hoi_4 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_4.focus();
                    return false;
                }
                if (offline_cau_hoi_5 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_5.focus();
                    return false;
                }
                if (offline_cau_hoi_6 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_6.focus();
                    return false;
                }
                if (offline_cau_hoi_7 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_7.focus();
                    return false;
                }
                if (offline_cau_hoi_8 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_8.focus();
                    return false;
                }
                if (offline_cau_hoi_9 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_9.focus();
                    return false;
                }
                if (offline_cau_hoi_10 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_10.focus();
                    return false;
                }
                if (offline_cau_hoi_11 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_11.focus();
                    return false;
                }
                if (offline_cau_hoi_12 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_12.focus();
                    return false;
                }
                if (offline_cau_hoi_13 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_13.focus();
                    return false;
                }
                if (offline_cau_hoi_14 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_14.focus();
                    return false;
                }
                if (offline_cau_hoi_15 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_15.focus();
                    return false;
                }
                if (offline_cau_hoi_16 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_16.focus();
                    return false;
                }
                if (offline_cau_hoi_17 == "") {
                    alert("You must enter Full Score !!!");
                    form.offline_cau_hoi_17.focus();
                    return false;
                }
            }

            if (observation_template == "2") {
                if (flex_time_cau_hoi_1 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_1.focus();
                    return false;
                }
                if (flex_time_cau_hoi_2 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_2.focus();
                    return false;
                }
                if (flex_time_cau_hoi_3 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_3.focus();
                    return false;
                }
                if (flex_time_cau_hoi_4 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_4.focus();
                    return false;
                }
                if (flex_time_cau_hoi_5 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_5.focus();
                    return false;
                }
                if (flex_time_cau_hoi_6 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_6.focus();
                    return false;
                }
                if (flex_time_cau_hoi_7 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_7.focus();
                    return false;
                }
                if (flex_time_cau_hoi_8 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_8.focus();
                    return false;
                }
                if (flex_time_cau_hoi_9 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_9.focus();
                    return false;
                }
                if (flex_time_cau_hoi_10 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_10.focus();
                    return false;
                }
                if (flex_time_cau_hoi_11 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_11.focus();
                    return false;
                }
                if (flex_time_cau_hoi_12 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_12.focus();
                    return false;
                }
                if (flex_time_cau_hoi_13 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_13.focus();
                    return false;
                }
                if (flex_time_cau_hoi_14 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_14.focus();
                    return false;
                }
                if (flex_time_cau_hoi_15 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_15.focus();
                    return false;
                }
                if (flex_time_cau_hoi_16 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_16.focus();
                    return false;
                }
                if (flex_time_cau_hoi_17 == "") {
                    alert("You must enter Full Score !!!");
                    form.flex_time_cau_hoi_17.focus();
                    return false;
                }
            }

            if (observation_template == "0") {
                if (online_cau_hoi_1 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_1.focus();
                    return false;
                }
                if (online_cau_hoi_2 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_2.focus();
                    return false;
                }
                if (online_cau_hoi_3 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_3.focus();
                    return false;
                }
                if (online_cau_hoi_4 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_4.focus();
                    return false;
                }
                if (online_cau_hoi_5 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_5.focus();
                    return false;
                }
                if (online_cau_hoi_6 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_6.focus();
                    return false;
                }
                if (online_cau_hoi_7 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_7.focus();
                    return false;
                }
                if (online_cau_hoi_8 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_8.focus();
                    return false;
                }
                if (online_cau_hoi_9 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_9.focus();
                    return false;
                }
                if (online_cau_hoi_10 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_10.focus();
                    return false;
                }
                if (online_cau_hoi_11 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_11.focus();
                    return false;
                }
                if (online_cau_hoi_12 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_12.focus();
                    return false;
                }
                if (online_cau_hoi_13 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_13.focus();
                    return false;
                }
                if (online_cau_hoi_14 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_14.focus();
                    return false;
                }
                if (online_cau_hoi_15 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_15.focus();
                    return false;
                }
                if (online_cau_hoi_16 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_16.focus();
                    return false;
                }
                if (online_cau_hoi_17 == "") {
                    alert("You must enter Full Score !!!");
                    form.online_cau_hoi_17.focus();
                    return false;
                }
            }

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
        ?>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label"><?php echo $title_observation_mode_of_teaching; ?>:</label>
            <div class="col-sm-9">
                <select class='form-select input-info' name="observation_template"
                        id="group_status" onchange="changeTypeObservation(this)">
                    <option value="0" <?php if ((isset($obiObservation->observation_template) && $obiObservation->observation_template == 0)) echo "selected"; ?>>
                        Online
                    </option>
                    <option value="1" <?php if ((isset($obiObservation->observation_template) && $obiObservation->observation_template == 1) || !isset($obiObservation->observation_template)) echo "selected"; ?>>
                        Offline
                    </option>
                    <option value="2" <?php if ((isset($obiObservation->observation_template) && $obiObservation->observation_template == 2)) echo "selected"; ?>>
                        FLEX-TIME
                    </option>

                </select>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label"><?php echo $title_observation_teacher_name; ?>:</label>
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
                <input class='form-control input-info' type="text" name="teacher_mail" id="teacher_mail"
                       value="<?php echo $obiObservation->teacher_login ?>"
                       autocomplete="off" required/></td>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">Teacher Type:</label>
            <div class="col-sm-9">
                <select class='form-select input-info' name="teacher_type"
                        id="teacher_type">
                    <option value=""  selected>
                        Chọn
                    </option>
                    <option value="0" <?php if ((isset($obiObservation->teacher_type) && $obiObservation->teacher_type == 0)) echo "selected"; ?>>
                        Foreign teacher
                    </option>
                    <option value="1" <?php if ((isset($obiObservation->teacher_type) && $obiObservation->teacher_type == 1)) echo "selected"; ?>>
                        Vietnamese teacher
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
            <label for="" class="col-sm-3 col-form-label">
                <?php echo $title_observation_date_observed; ?>:</label>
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
                <?php echo $title_observation_lesson_video; ?>:</label>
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
        <div class="mb-3 row">
            <div class="col-sm-12">
                <b class="s7"><?php echo $title_observation_class_summary; ?></b>
            </div>
        </div>
        <div class="mb-3 row">
            <table style="border-collapse:collapse;margin-left:6.125pt" cellspacing="0">
                <tr style="height:17pt">
                    <td style="width:183pt;border-style:solid;border-width:1pt"
                        bgcolor="#D9D9D9">
                        <p class="s7"
                           style="text-align: center;">
                            <?php echo $title_observation_time; ?></p>
                    </td>
                    <td style="width:505pt;border-style:solid;border-width:1pt;"
                        bgcolor="#D9D9D9">
                        <p class="s7"
                           style="text-align: center;">
                            <?php echo $title_observation_main_step; ?></p>
                    </td>
                </tr>
                <tr style="height:150pt">
                    <td style="width:183pt;border-style:solid;border-width:1pt">
                        <textarea style="height:150pt" class='form-control input-info' type="text" name="summary_time"
                                  value="<?php echo $obiObservation->summary_time ?>"><?php echo $obiObservation->summary_time ?></textarea>
                    </td>
                    <td style="width:505pt;border-style:solid;border-width:1pt">
                       <textarea style="height:150pt" class='form-control input-info' type="text"
                                 name="summary_main_step"
                                 value="<?php echo $obiObservation->summary_main_step ?>"><?php echo $obiObservation->summary_main_step ?></textarea>
                    </td>
                </tr>
            </table>
        </div>

        <div class="mb-3 row">
            <div class="col-sm-12">
                <b class="s7"><?php echo $title_observation_teacher_evaluation; ?></b>
            </div>
        </div>
        <div class="mb-3 row">
            <?
            include("online_observation_new.php");
            include("offline_observation_new.php");
            include("flextime_observation_new.php");
            ?>
            <div class="row pdfrating">
                <center>
                    <p style="padding-top: 4pt;padding-bottom: 1pt;padding-left: 8pt;text-indent: 0pt;text-align: left;color: red;
    font-weight: bold;width: fit-content;">
                        Rating: <span id="view_ranking"><?php echo $obiObservation->ranking ?></span>
                        <svg style="color:#d3b06c" class="svg-inline--fa fa-star fa-w-18" aria-hidden="true"
                             focusable="false" data-prefix="fas"
                             data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                             data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                    </p>
                    <p id="view_rating"
                       style="color: red;
    font-weight: bold;padding-top: 4pt;padding-bottom: 1pt;padding-left: 8pt;text-indent: 0pt;text-align: left;;width: fit-content;">
                        <?php echo $obiObservation->rating ?>
                    </p>
                </center>
            </div>
        </div>

        <div class="mb-3 row">
            <div class="col-sm-12">
                <b class="s7">
                    <?php echo $title_observation_other_comment; ?></b>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo $title_observation_strength; ?>
            </label>
            <div class="col-sm-9">
                <textarea style="height:100pt" row="5" class='form-control input-info' type="text"
                          name="strength_comment"
                          value="<?php echo $obiObservation->strength_comment ?>"><?php echo $obiObservation->strength_comment ?></textarea>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo $title_observation_suggestions; ?>
            </label>
            <div class="col-sm-9">
                <textarea style="height:100pt" row="5" class='form-control input-info' type="text"
                          name="improvement_comment"
                          value="<?php echo $obiObservation->improvement_comment ?>"><?php echo $obiObservation->improvement_comment ?></textarea>
            </div>
        </div>
        <? if ($_SESSION['lang'] == "en") { ?>
            <div class="mb-3 row">
                <label for="" class="col-sm-12">
                    <p style="padding-top: 2pt;padding-left: 3pt;text-indent: 0pt;text-align: left;color: red;margin-bottom: 3px">
                        Notes: </p>
                    <p style="padding-left: 10pt;text-indent: 0pt;text-align: left;color: red;margin-bottom: 3px">* The
                        Academic Supervisor (AS) is required to discuss in person with the teacher on how to improve
                        his/her
                        teaching right after the observed lesson. </p>
                    <p style=";padding-left: 10pt;text-indent: 0pt;text-align: left;color: red;margin-bottom: 3px">*
                        Within
                        24 hours after the observation or no later than the next lesson, AS prints out the report PDF
                        file
                        and gives it to the teacher for writing feedback and signature.</p>
                </label>
            </div>
        <? } else { ?>
            <div class="mb-3 row">
                <label for="" class="col-sm-12">
                    <p style="padding-top: 2pt;padding-left: 3pt;text-indent: 0pt;text-align: left;color: red;margin-bottom: 3px">
                        Lưu ý: </p>
                    <p style="padding-left: 10pt;text-indent: 0pt;text-align: left;color: red;margin-bottom: 3px">* Quản
                        lý học thuật chi nhánh (AS) cần trực tiếp trao đổi với giáo viên sau buổi dự giờ về những vấn đề
                        cần cải thiện trong buổi dạy của giáo viên. </p>
                    <p style=";padding-left: 10pt;text-indent: 0pt;text-align: left;color: red;margin-bottom: 3px">* AS
                        cần in bản báo cáo dự giờ đã hoàn thành và gửi giáo viên đọc, nêu ý kiến phản hồi và kí vào báo
                        cáo dự giờ trong vòng 24 tiếng sau buổi dự giờ hoặc muộn nhất là trước buổi học tiếp theo. </p>
                </label>
            </div>
        <? } ?>
        <div class="mb-3 row" style="margin-top:20px; min-height: 200px">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo $title_observation_teacher_feedback; ?>:
            </label>
            <div class="col-sm-9">

            </div>
        </div>

        <div class="mb-3 row" style="margin-top:20px; min-height: 100px">
            <label for="" class="s7 col-sm-12 col-form-label">
                <span style="display: block;float:left"><?php echo $title_observation_academic_signature; ?></span>
                <span style="display: block;float:left; margin-left: 300px"><?php echo $title_observation_teacher_signature; ?></span>
            </label>
        </div>
        <input type="hidden" name="actual_score" id="actual_score" value="<?php echo $obiObservation->actual_score ?>"/>
        <input type="hidden" name="total_score" id="total_score" value="30"/>
        <input type="hidden" name="rating" id="rating" value="<?php echo $obiObservation->rating ?>"/>
        <input type="hidden" name="ranking" id="ranking" value="<?php echo $obiObservation->ranking ?>"/>
        <input type="hidden" name="action" value="observation_add"/>
        <input type="hidden" name="isInsert" value="<?php echo empty($observationId) ? '1' : '0'; ?>">

        <div class="mb-3 row">
            <div class="col-sm-3">
            </div>
            <div class="col-sm-2">
                <input class="form-btn-link-add" name='save' type='button' value='<?php echo $title_save_draft; ?>'
                       onclick="dosubmit('observation_add_new')"
                       style="width: 120px; display: block; align-content: center;margin: 0 auto;float:left">
            </div>
            <div class="col-sm-2">
                <input class="form-btn-link-add" name='save' type='button' value='<?php echo $title_send; ?>'
                       onclick="dosubmit('observation_add_send_new', 'send')"
                       style="width: 100px; display: block; margin-left:15px; align-content: center;margin: 0 auto;float:left">
            </div>

            <div class="col-sm-2">
                <?php if (!empty($obiObservation->id)) { ?>
                    <a class="btn-link-add"
                       href="print_teacher_observation_new.php?id=<?php echo $obiObservation->id; ?>"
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