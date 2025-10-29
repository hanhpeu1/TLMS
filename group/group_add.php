<?php
$title_ta = "TA";
include "group.processor.php";
$aut        = getAuthorised();
$menu_array = array("../index.php", "../group/group_showlist.php");
if ($aut[0] == 2) {
    $menu_array = array("../index.php", "../index.php");
}
print_header(array($title_scots, $title_class, $title_add), 'sortable', $aut[1]);
$strReadOnly             = $aut[0] == 1 ? "" : " disable ";
$action_class            = mysql_real_escape_string(trim($_REQUEST['action_class']));
$require_teacher         = mysql_real_escape_string(trim($_REQUEST['require_teacher']));
$tabSelected             = 1;
if ($_SESSION['UserName'] == 'Coverteacher@scotsenglish.vn') {
    header("Location: ../access_denied.php");
}

?>
<script type="text/javascript" src="../core/jquery-latest.js"></script>
<script type="text/javascript" src="../core/jquery.maskedinput-1.2.2.min.js"></script>
<script src="../js/jquery-1.9.1.min.js" type="text/javascript"></script>
<script type="text/javascript">
    var mouseClick = 0;
    var urlArray = new Array();

    urlArray[1] = "./class_info.php?id=<?php echo $obj_group->id ?>&subject_id=<?php echo $obj_group->psubject_id ?>&syllabus_id=<?php echo $obj_group->syllabus_id ?>&action_class=<? echo $action_class; ?>&campusID=<? echo $obj_group->campus_id; ?>";
    urlArray[2] = "./plan_tab.php?id=<?php echo $obj_group->id ?>&subject_id=<?php echo $obj_group->psubject_id ?>&syllabus_id=<?php echo $obj_group->syllabus_id ?>&action_class=<? echo $action_class; ?>";
    urlArray[3] = "./textbook_form.php?group_id=<?php echo $obj_group->id ?>&subject_id=<?php echo $obj_group->psubject_id ?>&syllabus_id=<?php echo $obj_group->syllabus_id ?>&task=3&action_class=<? echo $action_class; ?>";
    urlArray[4] = "./member_tab.php?id=<?php echo $obj_group->id ?>&action_class=<? echo $action_class; ?>&campusID=<? echo $obj_group->campus_id; ?>&require_teacher=<? echo $require_teacher; ?>";
    urlArray[5] = "./observation_tab.php?id=<?php echo $obj_group->id ?>&action_class=<? echo $action_class; ?>&campusID=<? echo $obj_group->campus_id; ?>&require_teacher=<? echo $require_teacher; ?>";
    urlArray[6] = "./escots_tab.php?id=<?php echo $obj_group->id ?>";
    urlArray[7] = "./ta_tab.php?id=<?php echo $obj_group->id ?>&action_class=<? echo $action_class; ?>&campusID=<? echo $obj_group->campus_id; ?>";

    <?php if($aut[0] != 2)
    { ?>
    urlArray[8] = "../log/log_showlist.php?tab_name=tabpanel&object_name=group&object_id=<?php echo $obj_group->id ? $obj_group->id : '-1'; ?>";
    <?php } ?>


    function doSelected(tabid) {

        if (mouseClick == 0 || <?php echo $obj_group->id ? 'true' : 'false'; ?>) {
            mouseClick = 1;

            for (var i = 1; i < urlArray.length; i++) {

                element = document.getElementById("tab" + i);
                element.className = "";
            }
            element = document.getElementById("tab" + tabid);
            element.className = "current";
            element = document.getElementById("tabpanel");
            element.src = urlArray[tabid] + '&randvalue=' + Math.random();
            element.height = 980;
        } else {
            alert("You must choose a people before select this tab!")
        }
    }

    function checkAll(field) {
        for (i = 0; i < field.length; i++)
            if (field[i].name == 'check_ids[]')
                field[i].checked = true;
    }

    function uncheckAll(field) {
        for (i = 0; i < field.length; i++)
            if (field[i].name == 'check_ids[]')
                field[i].checked = false;
    }

    function init_frame() {
        tbls = $('#tabpanel').contents().find("#member_list");
        ts_makeSortable(tbls);
    }
</script>
<?php
if ((checkPermission("group_add") && checkPermission("group_view"))) {
    echo _("<h3>Add/Edit Class</h3>");
}
if ($aut[0] == 2) {
    $groupID             = $_POST['id'] ? $_POST['id'] : $_REQUEST['id'] ? $_REQUEST['id'] : "";
    $checkPermisionGroup = $database->excute_query_return_record("SELECT * FROM fu_user u inner join fu_group_teacher g on u.user_login=g.teacher_login WHERE g.groupid = '$groupID'");

    if (empty($checkPermisionGroup)) {
        echo 'Access denied!';
        exit;
    }
}
group_edit::pageload();
echo $msg;
?>

<script type="text/javascript">

    function dosubmit(action) {
        var form = document.group;
        form.action.value = action;
        form.submit();
    }

    function dosearch() {
        var form = document.group;
        form.submit();
    }
</script>
<form name="group" action="group_add.php?action_class=<? echo $action_class; ?>" method='get'>
    <table class="table" border="0">
        <tr>
            <?

            $sql            = "SELECT id, campus_name FROM fu_campus where is_deleted < 1";
            $dataCampusList = $database->excute_query_return_array_list($sql);
            $aryCampus      = array();
            foreach ($dataCampusList as $iCampus) {
                $aryCampus[$iCampus->id] = $iCampus->campus_name;
            }

            ?>
            <td><?php echo $title_campus; ?></td>
            <td>
                <?php
                    echo $aryCampus[$obj_group->campus_id];
                ?>
            </td>
        </tr>
        <tr>
            <td><?php echo $title_pragram; ?></td>
            <td>
                <?php
                baseHTMLControl::genDropDownList("department_id", isset($_REQUEST['department_id']) ? $_REQUEST['department_id'] : $department_id, $department->result, "department_name", "id", "onchange=dosearch();", " $strReadOnly ", 1, "edit");
                ?>
            </td>
        </tr>

        <tr>
            <td><?php echo $title_level; ?></td>
            <td>
                <?php
                baseHTMLControl::genDropDownList("subject_id", isset($_REQUEST['subject_id']) ? $_REQUEST['subject_id'] : $obj_group->psubject_id, $subjectClass->result, "subject_name", "id", "onchange=dosearch();", " $strReadOnly ", 1, "edit");
                ?>
            </td>
        </tr>
        <tr>
            <td><?php echo $title_syllabus; ?></td>
            <td>
                <?php
                baseHTMLControl::genDropDownList("syllabus_id", isset($_REQUEST['syllabus_id']) ? $_REQUEST['syllabus_id'] : $obj_group->syllabus_id, $syllabusClass->result, "syllabus_name", "id", "onchange=dosearch();", " $strReadOnly ", 1, "edit");
                ?>
            </td>
        </tr>
        <?php
        if ($obj_group->id < 1) {
            ?>
            <tr>
                <td valign="top">
                    <?php echo $title_class_name; ?>
                </td>
                <td>
                    <?php baseHTMLControl::genEditorArea("groups_name", $obj_group->num_of_group, $strjavascript = '', "class='form-control' $strReadOnly", $mode = 'edit', $maxlength = '', $size = '25', $valid = '') ?>
                </td>
            </tr>
            <?php
        } else {
            ?>
            <tr>
                <td><?php echo $title_class_name; ?></td>
                <td>
                    <? if ($aut[0] == 1 && $action_class == 'edit') { ?>
                        <input class='form-control' type="text" name="group_name" style="width: 300px"
                               value="<?php echo $obj_group->group_name ?>" <?php echo $strReadOnly; ?> />
                    <? } else { ?>
                        <?php echo $obj_group->group_name ?>
                    <? } ?>
                </td>
            </tr>
            <?php
        }
        ?>
        <tr>
            <td></td>
            <td>
                <?php if (checkPermission("group_add") && $action_class == 'edit') {
                    if (!$obj_group->is_started) {
                        ?>
                        <input class="form-btn-link-add" name='save' type='button' value='<?php echo $title_save; ?>'
                               onclick="dosubmit('dosave')">
                        <?php
                    } else {
                        echo _("This class has already been learned, so it cannot be corrected");
                    }
                }
                ?>
            </td>
        </tr>
    </table>
    <input type="hidden" name="action" value="">
    <input type="hidden" name="action_class" value="<? echo $action_class; ?>">
    <input type="hidden" name="isInsert" value="<?php echo isset($obj_group->id) ? '0' : '1' ?>">
    <input type="hidden" name="id" value="<?php echo $obj_group->id ?>">
    <input type="hidden" name="old_group_name" value="<?php echo $obj_group->group_name; ?>">
</form>
<link rel="stylesheet" type="text/css" href="../core/ddcolortabs.css"/>
<input type="hidden" name="currentTab"/>
<?php if ($obj_group->id) {
    ?>
    <div id="ddtabs4" class="ddcolortabs">
        <ul>
            <li><a name="tab1" id="tab1" class="current"
                   href="javascript:doSelected(1);"><span><?php echo $title_class_info; ?><br>&nbsp;</span></a></li>
            <li><a name="tab2" id="tab2"
                   href="javascript:doSelected(2);"><span><?php echo $title_syllabus; ?><br>&nbsp;</span></a>
            <li><a name="tab3" id="tab3"
                   href="javascript:doSelected(3);"><span><?php echo $title_coursebook; ?><br>&nbsp;</span></a>
            </li>
            <li><a name="tab4" id="tab4"
                   href="javascript:doSelected(4);"><span><?php echo $title_teacher; ?><br>&nbsp;</span></a>
            </li>
            <li><a name="tab7" id="tab7"
                   href="javascript:doSelected(7);"><span><?php echo "TA" ?><br>&nbsp;</span></a>
            </li>

            <li><a name="tab5" id="tab5"
                   href="javascript:doSelected(5);"><span><?php echo $title_observation; ?><br>&nbsp;</span></a>
            </li>

            <li><a name="tab6" id="tab6"
                   href="javascript:doSelected(6);"><span><?php echo $title_escot_grade; ?><br>&nbsp;</span></a>
            </li>
            <?php if ($aut[0] != 2) { ?>
                <li><a name="tab8" id="tab8"
                       href="javascript:doSelected(8);"><span><?php echo $title_log_history; ?><br><br></span></a>
                </li>
            <?php } ?>
        </ul>
    </div>
    <iframe frameborder="0" id="tabpanel" name="tabpanel" src="" width="100%" scrolling="no" height="auto"
            style="overflow-y: scroll" onload="init_frame()"></iframe>

    <script type="text/javascript">
        doSelected(<?php echo $tabSelected; ?>);
    </script>
    <?php
}
?>
<?php
print_footer();
?>
