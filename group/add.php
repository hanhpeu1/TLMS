<?php
include "group.processor.php";
$aut        = getAuthorised();
$menu_array = array("../index.php", "../group/group_showlist.php");
print_header(array($title_scots, $title_class, $title_add), 'sortable', $aut[1]);
checkPermissionAndExit("group_add");
group_edit::pageload();
echo $msg;
?>
    <div class="title-title">
        <div id="content-show-noti">You haven't finished creating the new class.</div>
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
        <h2 class="title-primary"><?php echo $title_class_create; ?></h2>
        <h5 class="title-noti"><?php echo $title_warning_create_class; ?></h5>
    </div>
    <script type="text/javascript">
        function dosubmit(action) {
            var form = document.group;
            var campus_id = form.campus_id.value;
            var department_id = form.department_id.value;
            var subject_id = form.subject_id.value;
            var syllabus_id = form.syllabus_id.value;
            var group_name = form.group_name.value;
            if (campus_id == "") {
                alert("You must enter Campus !!!");
                form.campus_id.focus();
                return false;
            }

            if (department_id == "") {
                alert("You must enter Program !!!");
                form.department_id.focus();
                return false;
            }

            if (subject_id == "") {
                alert("You must enter Subject !!!");
                form.subject_id.focus();
                return false;
            }

            if (syllabus_id == "") {
                alert("You must enter Syllabus !!!");
                form.syllabus_id.focus();
                return false;
            }

            if (group_name == "") {
                alert("You must enter Class Name !!!");
                form.group_name.focus();
                return false;
            }

            form.action.value = action;
            form.submit();
        }

        function dosearch() {
            var form = document.group;
            form.submit();
        }

        $(".hover-show-noti").hover(function () {
            $("#content-show-noti").show()
        }, function () {
            $("#content-show-noti").hide()
        });
    </script>
    <form name="group" method='post' class="form_add needs-validation">
        <?
        $userLogin = $_SESSION['UserName'];
        if ($checkPermissionConnectAllData) {
            $sql              = "SELECT a.id, a.campus_name FROM fu_campus a where a.is_deleted < 1 ";
            $dataCampusOfUser = $database->excute_query_return_array_list($sql);
        } else {
            $sql              = "SELECT a.id, a.campus_name FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.user_login='$userLogin' and a.is_deleted < 1 ";
            $dataCampusOfUser = $database->excute_query_return_array_list($sql);
        }
        ?>
        <div class="mb-3 row">
            <label for="" class="col-sm-2 col-form-label"><?php echo $title_campus; ?></label>
            <div class="col-sm-10">
                <?php
                echo "<select class='form-select' name='campus_id'  id='campus_id'><option value='' selected=selected >Select</option>";
                foreach ($dataCampusOfUser as $key => $campusOfUser) {
                    echo "<option value='" . $campusOfUser->id . "' " . ($_REQUEST['campus_id'] == $campusOfUser->id ? "selected=selected" : "") . ">" . $campusOfUser->campus_name . "</option>";
                }
                echo "</select>";
                ?>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-2 col-form-label"><?php echo $title_pragram; ?></label>
            <div class="col-sm-10">
                <?php
                baseHTMLControl::genDropDownList("department_id", isset($_REQUEST['department_id']) ? $_REQUEST['department_id'] : $department_id, $department->result, "department_code", "id", "onchange=dosearch();", "class='form-select' $strReadOnly ", 1);
                ?>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-2 col-form-label"><?php echo $title_level; ?></label>
            <div class="col-sm-10">
                <?php
                baseHTMLControl::genDropDownList("subject_id", isset($_REQUEST['subject_id']) ? $_REQUEST['subject_id'] : $obj_group->psubject_id, $subjectClass->result, "subject_name", "id", "onchange=dosearch();", "class='form-select' $strReadOnly ", 1);
                ?>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-2 col-form-label"><?php echo $title_syllabus; ?></label>
            <div class="col-sm-10">
                <?php
                baseHTMLControl::genDropDownList("syllabus_id", isset($_REQUEST['syllabus_id']) ? $_REQUEST['syllabus_id'] : $obj_group->syllabus_id, $syllabusClass->result, "syllabus_name", "id", "onchange=dosearch();", "class='form-select' $strReadOnly ", 1);
                ?>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-2 col-form-label"><?php echo $title_class_name; ?></label>
            <div class="col-sm-10">
                <input class="form-control" type="text" id="group_name" name="group_name" value=""/> (VD:
                LD_KIDS_1A_21.11.16_01)
            </div>
        </div>

        <input type="hidden" name="action" value="">
        <input type="hidden" name="isInsert" value="1">

        <?php if (checkPermission("group_add")) {
            if (!$obj_group->is_started) {
                ?>
                <div class="mb-3 row">
                    <div class="col-sm-12">
                        <input class="form-btn-link-add" name='save' type='button' value='<?php echo $title_next; ?>'
                               onclick="dosubmit('dosave')"
                               style="width: 100px; display: block; align-content: center;margin: 0 auto;">
                    </div>
                </div>

                <?php
            } else {
                echo _("This class has already been learned, so it cannot be corrected");
            }
        }
        ?>
    </form>
    <br><br>
    <link rel="stylesheet" type="text/css" href="../core/ddcolortabs.css"/>
<?php
print_footer();
?>