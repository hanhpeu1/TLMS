<?php
include "attend_teacher.processor.php";
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
$aut        = getAuthorised();
$menu_array = array("../index.php", "../group/attend_teacher_showlist.php");
print_header(array($title_scots, "VISIT CAMPUS REPORT", $title_add), 'sortable', $aut[1]);
$attendTeacherId = mysql_real_escape_string(trim($_REQUEST['id']));
checkPermissionAndExit("group_add");
attend_teacher_edit::pageload();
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
        <h2 class="title-primary"><?php echo "Visit Campus Report"; ?></h2>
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
                source: 'searchTeacherLogin.php',
                select: function (event, ui) {
                    document.getElementById("teacher_name").value = ui.item.full_name;
                    document.getElementById("teacher_login").value = ui.item.id;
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
        });

        function dosubmit(action, type = 'add') {
            var form = document.group;
            var group_id = form.group_id.value;
            var teacher_name = form.teacher_name.value;
            var date_observed = form.date_observed.value;
            var lesson = form.lesson.value;

            if (teacher_name == "") {
                alert("You must enter teacher_name !!!");
                form.teacher_name.focus();
                return false;
            }

            if (group_id == "") {
                alert("You must enter Class !!!");
                form.group_id.focus();
                return false;
            }

            if (date_observed == "") {
                alert("You must enter Date Observed !!!");
                form.date_observed.focus();
                return false;
            }

            if (lesson == "") {
                alert("You must enter Lesson !!!");
                form.lesson.focus();
                return false;
            }

            if (confirm("Do you want save?")) {
                form.action.value = action;
                form.submit();
            }
        }

    </script>
    <form name="group" method='post' class="form_add needs-validation">
        <?php
        $sql               = "SELECT * FROM `attend_teacher` where id = '$attendTeacherId' ";
        $InfoAttendTeacher = $database->excute_query_return_record($sql);
        $objAttendTeacher  = (object)$InfoAttendTeacher;
        ?>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label"><?php echo $title_observation_teacher_name; ?>:</label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="teacher_name" id="teacher_name"
                       value="<?php echo $objAttendTeacher->teacher_name ?>"
                       autocomplete="off" required/></td>
                <input type="hidden" name="teacher_login" id="teacher_login"
                       value="<?php echo $objAttendTeacher->teacher_login ?>"/>
            </div>
        </div>

        <div class="mb-3 row">
            <?
            $sql       = "SELECT g.id, g.group_name FROM fu_group g inner join fu_group_teacher gt on g.id=gt.groupid WHERE gt.teacher_login = '$objAttendTeacher->teacher_login'";
            $dataGroup = $database->excute_query_return_array_list($sql);
            ?>
            <label for="" class="col-sm-3 col-form-label"><?php echo $title_class_name; ?></label>
            <div class="col-sm-9">
                <?php
                echo "<select class='form-select' name='group_id'  id='group_id'>
                <option value='' selected=selected >Select</option>";
                foreach ($dataGroup as $key => $objGroup) {
                    echo "<option value='" . $objGroup->id . "' " . ($objAttendTeacher->group_id == $objGroup->id ? "selected=selected" : "") . ">" . $objGroup->group_name . "</option>";
                }
                echo "</select>";
                ?>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <?php echo $title_level; ?>:</label>
            <div class="col-sm-9">
                <?php
                baseHTMLControl::genDropDownList("syllabus_id", isset($_REQUEST['syllabus_id']) ? $_REQUEST['syllabus_id'] : $objAttendTeacher->syllabus_id, $syllabusClass->result, "syllabus_name", "id", " ", "class='form-select'  ", 1);
                ?>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <?php echo $title_observation_date_observed; ?>:</label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="date_observed" id="date_observed"
                       value="<?php echo $objAttendTeacher->date_observed ?>"
                       autocomplete="off" required/>
            </div>
        </div>

        <?
        $observer_login = !empty($objAttendTeacher->observer_login) ? $objAttendTeacher->observer_login : $_SESSION['UserName'];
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
                <?php echo $title_observation_lesson; ?>:
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="lesson"
                       value="<?php echo $objAttendTeacher->lesson ?>"/>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <?php echo "Num of Student"; ?>:
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="lesson"
                       value="<?php echo $objAttendTeacher->number_of_student ?>"/>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <?php echo "AF"; ?>:
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="lesson"
                       value="<?php echo $objAttendTeacher->academic_facilitator ?>"/>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <?php echo "AS"; ?>:
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="lesson"
                       value="<?php echo $objAttendTeacher->academic_supervisor ?>"/>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <?php echo "Homework checking"; ?>:
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="lesson"
                       value="<?php echo $objAttendTeacher->homework_checking ?>"/>
            </div>
        </div>


        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo "At-risk students/wrong- level students/students need support"; ?>
            </label>
            <div class="col-sm-9">
                <textarea style="height:100pt" row="5" class='form-control input-info' type="text"
                          name="students_need_support"
                          value="<?php echo $objAttendTeacher->students_need_support ?>"><?php echo $objAttendTeacher->students_need_support ?></textarea>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo "Teachers' proficiency in using TLMS, Escots & Eco"; ?>
            </label>
            <div class="col-sm-9">
                <textarea style="height:100pt" row="5" class='form-control input-info' type="text"
                          name="teacher_proficiency_in_using"
                          value="<?php echo $objAttendTeacher->teacher_proficiency_in_using ?>"><?php echo $objAttendTeacher->teacher_proficiency_in_using ?></textarea>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo "Class Flow"; ?>
            </label>
            <div class="col-sm-9">
                <textarea style="height:100pt" row="5" class='form-control input-info' type="text"
                          name="class_flow"
                          value="<?php echo $objAttendTeacher->class_flow ?>"><?php echo $objAttendTeacher->class_flow ?></textarea>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo "Other comments/feedback from the campus"; ?>
            </label>
            <div class="col-sm-9">
                <textarea style="height:100pt" row="5" class='form-control input-info' type="text"
                          name="other_comments"
                          value="<?php echo $objAttendTeacher->other_comments ?>"><?php echo $objAttendTeacher->other_comments ?></textarea>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo "Teaching material feedback/error (gv, AS, AF)"; ?>
            </label>
            <div class="col-sm-9">
                <textarea style="height:100pt" row="5" class='form-control input-info' type="text"
                          name="teaching_material_feedback"
                          value="<?php echo $objAttendTeacher->teaching_material_feedback ?>"><?php echo $objAttendTeacher->teaching_material_feedback ?></textarea>
            </div>
        </div>

        <input type="hidden" name="action" value="observation_add"/>
        <input type="hidden" name="isInsert" value="<?php echo empty($attendTeacherId) ? '1' : '0'; ?>">

        <div class="mb-3 row">
            <div class="col-sm-3">
            </div>
            <div class="col-sm-2">
                <input class="form-btn-link-add" name='save' type='button' value='Save'
                       onclick="dosubmit('attend_teacher_add')"
                       style="width: 120px; display: block; align-content: center;margin: 0 auto;float:left">
            </div>
        </div>
    </form>
    <br><br>
    <link rel="stylesheet" type="text/css" href="../core/ddcolortabs.css"/>
<?php
print_footer();
?>