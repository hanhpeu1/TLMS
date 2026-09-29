<?php
include "subject.processor.php";
include "syllabus.processor2.php";
$aut = getAuthorised();
subject_edit::pageload();
$menu_array = array("../", "../subject/subject.showlist.php");
print_header(array($title_scots, $title_level, $title_add), 'sortable', $aut[1]);
echo $msg;
if ($_REQUEST['exist'] == 1) {
    echo "<b style='display:block;text-align: center;color:red;'>Mã Level đã có trên hệ thống, Bạn cần chọn mã khác.</b>";
}
if ($_REQUEST['existsyllabus'] == 1) {
    echo "<b style='display:block;text-align: center;color:red;'>Mã Syllabus đã có trên hệ thống, Bạn cần chọn mã khác.</b>";
}

if ($_REQUEST['save'] == 1) {
    echo "<b style='display:block;text-align: center;color:green;'>Saved</b>";
}

checkPermissionAndExit("subject_view");

if (!checkPermission("subject_add")) {
    $disabled = "disabled='disabled'";
}
?>
    <script type="text/javascript" src="../core/jquery-latest.js"></script>
    <script type="text/javascript">
        $(function () {
            $("#checkValidate").click(function () {
                <?php
                if (isset($_GET['validate'])) {
                    echo "add = 0;";
                } else {
                    echo "add = 1;";
                }
                ?>
                if (add == 0) {
                    location.href = document.URL;
                } else {
                    location.href = document.URL + '&validate=1';
                }
            });

            $(":input#saveGradeGroup").click(function () {
                num_of_group = parseInt(document.gradegroupform.num_of_group.value);
                for (i = 0; i < num_of_group; i++) {
                    if (parseInt(document.getElementById("check_number_grade" + i).value) > 0 && parseInt(document.getElementById("check_number_grade" + i).value) != parseInt(document.getElementById("number_grade" + i).value)) {
                        alert('Error! This group already have grade, if you want to create new grade, delete this gradegroup and create new one');
                        document.getElementById("number_grade" + i).value = document.getElementById("check_number_grade" + i).value;
                        document.getElementById("number_grade" + i).focus();
                        return;
                    }
                }
                document.gradegroupform.submit();
            });

            $(":input#saveGrade").click(function () {
                document.gradeform.submit();
            });

            $(":input#saveSyllabusPlan").click(function () {
                document.syllabusplanform.submit();
            });

            $(":input#saveSyllabus").click(function () {
                var form = document.syllabus;

                check_num_of_group = parseInt(form.check_number_group.value);
                check_num_of_session = parseInt(form.check_num_of_session.value);
                num_of_group = parseInt(form.number_group.value);
                num_of_session = parseInt(form.num_of_session.value);

                if (check_num_of_group > num_of_group) {
                    alert('Error! The value you entered must greater than this value!');
                    form.number_group.value = num_of_group;
                    form.number_group.focus();
                    return;
                }
                if (check_num_of_session > num_of_session) {
                    alert('Error! The value you entered must greater than this value!');
                    form.num_of_session.value = num_of_session;
                    form.num_of_session.focus();
                    return;
                }
                form.submit();
            });

            $(":input#deleteSyllabus").click(function () {
                var form = document.syllabus;
                check_continue = confirm('This will delete syllabus and it content, do you want to continue?');
                if (check_continue == true) {
                    form.syllabus_action.value = 'dodeletesyllabus';
                    form.submit();
                }
            });

            $("#close").click(function () {
                $("#err_result").hide(500);
            });

            $("#term_id").change(function () {
                var select_list_field = document.getElementById("term_id");
                var select_list_selected_index = select_list_field.selectedIndex;
                var text = select_list_field.options[select_list_selected_index].value;
                document.location.href = 'subject.add.php?id=<?php echo $_GET['id'] ?>&term_id=' + text + '&view_child=2';
            });

            //When user click Plus button
            <?php if (isset($_GET['syllabus_id'])) { ?>
            $("#syllabus-" +<?php echo $_GET['syllabus_id'] ?> +" a").css('background-color', 'orange');
            <?php } ?>

        });

        $(document).ready(function () {
            $("#err_result").hide();
            <?php if ($_GET['validate'] == 1) { ?>
            $("#err_result").show(500);
            <?php } ?>

            $("#gradegroup, #grade").hide();

            $("div#totask1").click(function () {
                $("#syllabusplan").show();
                $("#gradegroup, #grade").hide();
                $("#textbook").hide();
            });

            // $("div#totask2").click(function () {
            //     $("#gradegroup, #grade").show();
            //     $("#syllabusplan").hide();
            //     $("#textbook").hide();
            // });

            $("div#totask3").click(function () {
                $("#gradegroup, #grade").hide();
                $("#syllabusplan").hide();
                $("#textbook").show();
            });

            <?php if ($_GET['task'] == 2 || $_GET['task'] == "2") { ?>
            // $("#gradegroup, #grade").show();
            $("#syllabusplan").hide();
            $("#textbook").hide();
            $("#gradegroup th, #totask2 a").css('background-color', '#6b90da');
            <?php } else if ($_GET['task'] == 1 || $_GET['task'] == "1") { ?>
            $("#syllabusplan").show();
            // $("#gradegroup, #grade").hide();
            $("#syllabusplan th, #totask1 a").css('background-color', '#6b90da');
            $("#textbook").hide();
            <?php } else if ($_GET['task'] == 3 || $_GET['task'] == "3") { ?>
            $("#syllabusplan").hide();
            // $("#gradegroup, #grade").hide();
            $("#textbook th, #totask3 a").css('background-color', '#6b90da');
            $("#textbook").show();
            <?php } ?>

            //Hide header and footer of iframe
            $('iframe').load(function () {
                $(this).contents().find("#meta, #navigation, img, #footer, hr").hide();
                $(this).contents().find("h3").css("font-size", "17px");
                $(this).css("height", $('iframe').contents().height());
            });
        });

        function dosubmit(action) {
            var form = document.subject_edit;
            var department_id = form.department_id.value;
            var subject_code = form.subject_code.value;
            var subject_name = form.subject_name.value;

            if (department_id == "") {
                alert("Bạn phải nhập Program !!!");
                form.department_id.focus();
                return false;
            }

            if (subject_code == "") {
                alert("Bạn phải nhập LEVEL CODE !!!");
                form.subject_code.focus();
                return false;
            }

            if (subject_name == "") {
                alert("Bạn phải nhập LEVEL NAME !!!");
                form.subject_name.focus();
                return false;
            }

            form.action.value = action;
            form.submit();
        }

        function dodelete(id) {
            if (confirm("Delete?")) {
                var form = document.syllabus_name;
                form.id.value = id;
                form.action.value = "dodelete";
                form.submit();
            }
        }

        function doFill(id) {
            var select_list_field = document.getElementById("session_type" + id);
            var select_list_selected_index = select_list_field.selectedIndex;
            var text = select_list_field.options[select_list_selected_index].text;
            document.getElementById("description" + id).value = text;
            if (text == "Final Exam") {
                document.getElementById("course_session" + id).value = 150;
            }
            if (text == "2nd Final Exam") {
                document.getElementById("course_session" + id).value = 201;
            }
            if (text != "Final Exam" && text != "2nd Final Exam") {
                document.getElementById("course_session" + id).value = id + 1;
            }
        }
    </script>
    <style type="text/css">
        .list_subject {
            max-height: 100px;
            overflow-y: scroll;
        }

        .clear {
            display: block;
            clear: both;
        }

        #checkValidate {
            margin: 10px 0;
            clear: both;
            color: #fff;
            background: <?php
        if (!isset($color))
            $color = "green";
        echo $color;
        ?>;
            font-size: 12px;
            padding: 5px 10px;
            font-weight: bold;
            text-shadow: 0px 1px 0px #333;
            width: 70px;
            border-radius: 0 5px 5px 0;
            box-shadow: 2px 2px 2px #ccc;
            cursor: pointer;
        }

        #grade, #gradegroup, #syllabusplan {
            width: 100%;
            clear: both;
        }

        .left {
            float: left;
        }

        .right {
            float: right;
        }

        center {
            width: 100%;
            clear: both;
        }

        .main {
            width: 100%;
            float: left;
            margin-bottom: 40px;
            border-bottom: 1px solid #4c4c4c;
            padding: 30px 0;
        }

        #taskgroup {
            float: left;
            width: 600px;
            margin: 0 0 -10px -39px;
            padding: 0;
        }

        #taskgroup ul {
            list-style: none;
        }

        #taskgroup ul li {
            display: inline;
        }

        #taskgroup ul li a {
            background: #999;
            color: white;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: bold;
            -moz-border-radius: 2px 2px 0 0;
            -webkit-border-radius: 2px 2px 0 0;
            border-radius: 2px 2px 0 0;
            text-shadow: 1px 1px #888;
        }

        #taskgroup ul li a:hover {
            background: blue;
        }

        th {
            background: #999;
            height: 30px;
            color: #fff;
            font-size: 12px;
            border: 1px solid #fff;
        }

        #err_result {
            width: 400px;
            background: #efefef;
            padding: 10px;
            border: 1px solid #ddd;
            position: fixed;
            z-index: 9999;
            left: 300px;
            text-shadow: 1px 1px 1px #fff;
            box-shadow: 2px 2px 4px #aaa;
        }

        #founded {
            width: 200px;
            float: left;
            font-size: 18px;
            font-weight: bold;
        }

        #close {
            float: right;
            width: 24px;
        }

        .syllabus_list {
            list-style: none;
            margin-left: -40px;
            padding-bottom: 4px;
            border-bottom: 1px solid #aaa;
        }

        .syllabus_list li {
            display: inline;
        }

        .syllabus_list a {
            color: #fff;
            background: #003E96;
            padding: 5px 10px;
            margin: 0 1px;
            font-size: 12px;
            border-radius: 2px 2px 0 0;
        }

        .group-section, .syllabus-section {
            width: 900px;
            height: auto;
            float: left;
        }

        .group-section h3, .syllabus-section h3 {
            margin: 0;
            padding: 0 10px;
            font-size: 17px;
        }

        .group-section ul {
            list-style: none;
            width: 1000px;
            float: left;
            padding: 0;
        }

        .group-section ul li {
            display: inline-block;
            margin-right: 10px;
            min-width: 100px !important;
            width: 100px;
            border-right: 1px solid #ccc;
        }

        .group-section li a {
            font-weight: bold;
            padding: 0 10px;
            color: #333;
        }

        .syllabus-section ul {
            border-bottom: 1px solid #ccc;
        }

        .syllabus-section ul li {
            display: inline-block;
        }

        .syllabus-section li a {
            padding: 5px 10px;
            margin-right: 5px;
            color: #fff;
            background: #6B90DA;
            font-weight: bold;
            border-radius: 2px 2px 0 0;
        }

        .syllabus-section ul {
            margin-left: -40px;
        }

        #group_list {
            list-style: none;
            width: 900px;
        }

        #group_list li {
            display: inline;
            margin-right: 10px;
        }

        #group_list li a {
            padding: 5px;
            font-weight: bold;
        }

        .text-uppercase {
            text-transform: uppercase;
        }
    </style>
    <center>
        <div class="title-title">
            <div class="icon">
                <ul>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 576 512" data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 576 512" data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li class="li-center">
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 576 512" data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 576 512" data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 576 512" data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                </ul>
            </div>
            <h2 class="title-primary"><?php echo $title_level_manager; ?></h2>
        </div>
    </center>
    <form name="subject_edit" action='subject.add.php' method='post'>
        <?php $res = sql_query("select * from $db_common_database.fu_department where inactive = 0 ORDER BY ord ASC"); ?>
        <table class="table">
            <thead>
            <tr>
                <th><?php echo $title_program; ?></th>
                <th><?php echo $title_level_code; ?></th>
                <th><?php echo $title_level_name; ?></th>
                <th><?php echo $title_order; ?></th>
                <th><?php echo $title_inactive; ?></th>
                <th>PUBLIC</th>
                <th><?php echo $title_action; ?></th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>
                    <select class='form-select' name="department_id" <?php echo $disabled; ?>>
                        <option value=''>Chọn</option>
                        <?php
                        for ($i = 0; ($row = sql_row_keyed($res, $i)); $i++) {
                            echo "<option value='" . $row['id'] . "' " . ($obj_subject->department_id == $row['id'] ? "selected" : "") . ">" . $row['department_code'] . "</option>\n";
                        }
                        ?>
                    </select>
                </td>
                <td><input class='form-control' type="text" name="subject_code" id="subject_code"
                           value="<?php echo $obj_subject->subject_code ?>" autofocus <?php echo $disabled; ?>
                           required/>
                </td>
                <td><input class='form-control' type="text" name="subject_name" id="subject_name"
                           value="<?php echo $obj_subject->subject_name ?>" <?php echo $disabled; ?> required/></td>
                <td><input class='form-control' type="text" name="ordering" id="ordering"
                           value="<?php echo $obj_subject->ordering ?>" <?php echo $disabled; ?> /></td>
                <td>
                    <input type="checkbox"
                           name="inactive" <?php if ($obj_subject->inactive == 1) echo "checked"; else echo ""; ?>  />

                </td>
                <td>
                    <input type="checkbox"
                           name="is_public" <?php if ($obj_subject->is_public == 1) echo "checked"; else echo ""; ?>  />

                </td>
                <td>
                    <?php
                    if (checkPermission("subject_add")) {
                        ?>
                        <input class="form-btn-link-add" name='save' type='button' value='<?php echo $title_save; ?>'
                               onclick="dosubmit('dosave')" <?php echo $disabled; ?>/>
                    <?php } ?>
                    <input class="form-btn-link-add" type="button" value="<?php echo $title_back; ?>"
                           onclick="javascript:window.location = 'subject.showlist.php'"/>
                </td>
            </tr>
            </tbody>
        </table>
        <br/>
        <input type="hidden" name="action" value="">
        <input type="hidden" name="id" value="<?php echo $_REQUEST['id'] ?> "/>
        <input type="hidden" name="isInsert" value="<?php echo $obj_subject->id ? '0' : '1' ?>">
    </form>
<?php
if (isset($_REQUEST['id'])) {
    include 'subject-tab.php';
}
print_footer();
?>