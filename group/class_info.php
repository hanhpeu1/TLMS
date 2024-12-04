<?php
include "group.processor.php";
$aut               = getAuthorised();
$groupid           = mysql_real_escape_string(trim($_REQUEST['id']));
$actionClassStatus = !empty($_REQUEST['action_class']) && ($_REQUEST['action_class'] == 'edit');
$strReadOnly       = $aut[0] == 1 && $actionClassStatus ? "" : " disabled ";
?>
<link type="text/css" rel="stylesheet" href="../core/fu.css"/>
<link type="text/css" rel="stylesheet" href="../core/scots.css"/>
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
<style>
    .input-info {
        width: 300px;
    }

    .text-active {
        opacity: 1 !important;
    }
</style>
<script type="text/javascript">
    $(function () {
        $("#group_start_date").datepicker({
            dateFormat: "dd/mm/yy",
            changeMonth: true,
            changeYear: true, yearRange: "2010:2050"
        });

        $("#group_end_date").datepicker({
            dateFormat: "dd/mm/yy",
            changeMonth: true,
            changeYear: true, yearRange: "2010:2050"
        });
    });

    function handle_update_class_info() {
        var form = document.class_info;
        form.submit();
    }

    $(document).ready(function () {
        $("#academic_facilitator").autocomplete({
            source: 'searchStaff.php?campusID=<?php echo $_REQUEST['campusID'] ?>',
            select: function (event, ui) {
                document.getElementById("academic_facilitator").value = ui.item.full_name;
                var user_login = ui.item.id;
                if (user_login) {
                    $.ajax({
                        url: 'getUserInfo.php',
                        type: 'post',
                        data: {user_login: user_login},
                        dataType: 'json',
                        success: function (response) {
                            var user_telephone = response.user_telephone;
                            var user_email = response.user_email;
                            $("#academic_facilitator_email").val(user_email);
                            $("#academic_facilitator_phone").val(user_telephone);
                        }
                    });
                }
            }
        });

        $("#academic_supervisor").autocomplete({
            source: 'searchStaff.php?campusID=<?php echo $_REQUEST['campusID'] ?>',
            select: function (event, ui) {
                document.getElementById("academic_supervisor").value = ui.item.full_name;
                var user_login = ui.item.id;
                if (user_login) {
                    $.ajax({
                        url: 'getUserInfo.php',
                        type: 'post',
                        data: {user_login: user_login},
                        dataType: 'json',
                        success: function (response) {
                            var user_telephone = response.user_telephone;
                            var user_email = response.user_email;
                            $("#academic_supervisor_email").val(user_email);
                            $("#academic_supervisor_phone").val(user_telephone);
                        }
                    });
                }
            }
        });
    });
</script>
<?php
if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'update_class_info') {
    $group_date_learn           = implode(",", $_POST["group_date_learn"]);
    $groupid                    = mysql_real_escape_string(trim($_REQUEST['groupid']));
    $group_time_learn           = mysql_real_escape_string(trim($_REQUEST['group_time_learn']));
    $group_start_date           = mysql_real_escape_string(trim($_REQUEST['group_start_date']));
    $group_end_date             = mysql_real_escape_string(trim($_REQUEST['group_end_date']));
    $group_status               = mysql_real_escape_string(trim($_REQUEST['group_status']));
    $group_mode                 = mysql_real_escape_string(trim($_REQUEST['group_mode']));
    $group_num_of_student       = mysql_real_escape_string(trim($_REQUEST['group_num_of_student']));
    $zoom_link                  = mysql_real_escape_string(trim($_REQUEST['zoom_link']));
    $zoom_id                    = mysql_real_escape_string(trim($_REQUEST['zoom_id']));
    $zoom_password              = mysql_real_escape_string(trim($_REQUEST['zoom_password']));
    $zoom_link2                 = mysql_real_escape_string(trim($_REQUEST['zoom_link2']));
    $zoom_id2                   = mysql_real_escape_string(trim($_REQUEST['zoom_id2']));
    $zoom_password2             = mysql_real_escape_string(trim($_REQUEST['zoom_password2']));
    $academic_facilitator       = mysql_real_escape_string(trim($_REQUEST['academic_facilitator']));
    $academic_facilitator_email = mysql_real_escape_string(trim($_REQUEST['academic_facilitator_email']));
    $academic_facilitator_phone = mysql_real_escape_string(trim($_REQUEST['academic_facilitator_phone']));
    $academic_supervisor        = mysql_real_escape_string(trim($_REQUEST['academic_supervisor']));
    $academic_supervisor_email  = mysql_real_escape_string(trim($_REQUEST['academic_supervisor_email']));
    $academic_supervisor_phone  = mysql_real_escape_string(trim($_REQUEST['academic_supervisor_phone']));
    $sql                        = "update fu_group set group_created = 0, group_mode= '$group_mode', group_status= '$group_status', group_date_learn='$group_date_learn', group_time_learn='$group_time_learn', group_start_date='$group_start_date', group_end_date='$group_end_date', group_num_of_student='$group_num_of_student', 
                    zoom_link='$zoom_link',zoom_id='$zoom_id',zoom_password='$zoom_password',zoom_link2='$zoom_link2',zoom_id2='$zoom_id2',zoom_password2='$zoom_password2',academic_facilitator='$academic_facilitator',academic_facilitator_email='$academic_facilitator_email',academic_facilitator_phone='$academic_facilitator_phone',
                    academic_supervisor='$academic_supervisor',academic_supervisor_email='$academic_supervisor_email',academic_supervisor_phone='$academic_supervisor_phone'
                     where id='$groupid'";
    $database->excute_non_query($sql);
    $teacherInClass = $database->excute_query_return_array_list("SELECT * FROM fu_user u inner join fu_group_teacher g on u.user_login=g.teacher_login WHERE g.groupid = '$groupid'");
    if (empty($teacherInClass)) {
        echo "<h5 style='color:red; padding:10px;'>You haven't filled in sufficient class information. Please Add Teacher in tab Teacher.</h5>";
    } else {
        $sql                        = "update fu_group set group_created = 1 where id='$groupid'";
        $database->excute_non_query($sql);
        echo "<h4 style='color:green; padding:10px;'>Saved.</h4>";
    }
}
?>
<div id="member_list" style="height: auto">
    <table class="table" id="member_list" name="member_list">
        <tbody>
        <form action="class_info.php?action_class=<?php echo $_REQUEST['action_class'] ?>" name="class_info"
              id="class_info" method="post">
            <?php
            $sql       = "SELECT * FROM `fu_group` where id = '$groupid' ";
            $groupInfo = $database->excute_query_return_record($sql);
            $obj_group = (object)$groupInfo;
            ?>
            <tr>
                <td><? echo $title_start_date;?> <span style="color: red">*</span> </td>
                <td><input class='form-control input-info' type="text" name="group_start_date" id="group_start_date"
                           value="<?php echo $obj_group->group_start_date ?>" <?php echo $strReadOnly; ?>
                           autocomplete="off" required/></td>
            </tr>
            <tr>
                <td><? echo $title_expected_end_date;?> <span style="color: red">*</span> </td>
                <td><input class='form-control input-info' type="text" name="group_end_date" id="group_end_date"
                           value="<?php echo $obj_group->group_end_date ?>" <?php echo $strReadOnly; ?>
                           autocomplete="off" required/></td>
            </tr>

            <tr>
                <td><? echo $title_class_status;?></td>
                <td>
                    <select class='form-select input-info' name="group_status"
                            id="group_status" <?php echo $strReadOnly; ?>>
                        <option value="0" <?php if (isset($obj_group->group_status) && $obj_group->group_status == 0) echo "selected"; ?>>
                            On-going
                        </option>
                        <option value="1" <?php if (isset($obj_group->group_status) && $obj_group->group_status == 1) echo "selected"; ?>>
                            Closed
                        </option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><? echo $title_learning_mode;?> <span style="color: red">*</span> </td>
                <td>
                    <select class='form-select input-info' name="group_mode"
                            id="group_mode" <?php echo $strReadOnly; ?>>
                        <option value="0" <?php if (isset($obj_group->group_mode) && $obj_group->group_mode == 0) echo "selected"; ?>>
                            Online
                        </option>
                        <option value="1" <?php if (isset($obj_group->group_mode) && $obj_group->group_mode == 1) echo "selected"; ?>>
                            Convert to Online
                        </option>
                        <option value="2" <?php if (isset($obj_group->group_mode) && $obj_group->group_mode == 2) echo "selected"; ?>>
                            Offline
                        </option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><? echo $title_numbers_of_student;?></td>
                <td><input class='form-control input-info' type="text" name="group_num_of_student"
                           value="<?php echo $obj_group->group_num_of_student ?>" <?php echo $strReadOnly; ?> /></td>
            </tr>
            <tr>
                <td><? echo $title_zoom_link1;?></td>
                <td>
                    <? if ($aut[0] == 1 && $_REQUEST['action_class'] == 'edit') { ?>
                        <!--                        <input class='form-control input-info' type="text" name="zoom_link"-->
                        <!--                               value="--><?php //echo $obj_group->zoom_link ?><!--" --><?php //echo $strReadOnly; ?><!-- />-->
                        <textarea rows="4" class='form-control input-info' type="text" name="zoom_link"
                                  value="<?php echo $obj_group->zoom_link ?>" <?php echo $strReadOnly; ?>><?php echo $obj_group->zoom_link ?></textarea>
                    <? } else { ?>
                        <a href="<?php echo $obj_group->zoom_link ?>"
                           target="_blank"><?php echo $obj_group->zoom_link ?></a>
                    <? } ?>
                </td>
            </tr>
            <tr>
                <td><? echo $title_zoom_id1;?></td>
                <td><input class='form-control input-info' type="text" name="zoom_id"
                           value="<?php echo $obj_group->zoom_id ?>" <?php echo $strReadOnly; ?> autocomplete="off"/>
                </td>
            </tr>
            <tr>
                <td><? echo $title_zoom_pass1;?></td>
                <td><input class='form-control input-info' type="text" name="zoom_password"
                           value="<?php echo $obj_group->zoom_password ?>" <?php echo $strReadOnly; ?>
                           autocomplete="off"/></td>
            </tr>
            <tr>
                <td><? echo $title_zoom_link2;?></td>
                <td>
                    <? if ($aut[0] == 1 && $_REQUEST['action_class'] == 'edit') { ?>
                        <textarea rows="4" class='form-control input-info' type="text" name="zoom_link2"
                                  value="<?php echo $obj_group->zoom_link2 ?>" <?php echo $strReadOnly; ?>><?php echo $obj_group->zoom_link2 ?></textarea>
                    <? } else { ?>
                        <a href="<?php echo $obj_group->zoom_link2 ?>"
                           target="_blank"><?php echo $obj_group->zoom_link2 ?></a>
                    <? } ?>
                </td>
            </tr>
            <tr>
                <td><? echo $title_zoom_id2;?></td>
                <td><input class='form-control input-info' type="text" name="zoom_id2"
                           value="<?php echo $obj_group->zoom_id2 ?>" <?php echo $strReadOnly; ?> autocomplete="off"/>
                </td>
            </tr>
            <tr>
                <td><? echo $title_zoom_pass2;?></td>
                <td><input class='form-control input-info' type="text" name="zoom_password2"
                           value="<?php echo $obj_group->zoom_password2 ?>" <?php echo $strReadOnly; ?>
                           autocomplete="off"/></td>
            </tr>
            <tr>
                <td><? echo $title_academic_facilitator;?> <span style="color: red">*</span></td>
                <td><input class='form-control input-info' type="text" name="academic_facilitator"
                           id="academic_facilitator"
                           value="<?php echo $obj_group->academic_facilitator ?>" <?php echo $strReadOnly; ?> required /></td>
            </tr>
            <tr>
                <td><? echo $title_af_mail;?></td>
                <td><input class='form-control input-info' type="text" name="academic_facilitator_email"
                           id="academic_facilitator_email"

                           value="<?php echo $obj_group->academic_facilitator_email ?>" <?php echo $strReadOnly; ?> />
                </td>
            </tr>
            <tr>
                <td><? echo $title_af_phone;?></td>
                <td><input class='form-control input-info' type="text" name="academic_facilitator_phone"
                           id="academic_facilitator_phone"

                           value="<?php echo $obj_group->academic_facilitator_phone ?>" <?php echo $strReadOnly; ?> />
                </td>
            </tr>
            <tr>
                <td><? echo $title_academic_supervisor;?> <span style="color: red">*</span></td>
                <td><input class='form-control input-info' type="text" name="academic_supervisor"
                           id="academic_supervisor"
                           value="<?php echo $obj_group->academic_supervisor ?>" <?php echo $strReadOnly; ?> required /></td>
            </tr>
            <tr>
                <td><? echo $title_as_mail;?></td>
                <td><input class='form-control input-info' type="text" name="academic_supervisor_email"
                           id="academic_supervisor_email"

                           value="<?php echo $obj_group->academic_supervisor_email ?>" <?php echo $strReadOnly; ?> />
                </td>
            </tr>
            <tr>
                <td><? echo $title_as_phone;?></td>
                <td><input class='form-control input-info' type="text" name="academic_supervisor_phone"
                           id="academic_supervisor_phone"

                           value="<?php echo $obj_group->academic_supervisor_phone ?>" <?php echo $strReadOnly; ?> />
                </td>
            </tr>
            <input type="hidden" name="groupid" value="<?php echo $groupid; ?>"/>
            <input type="hidden" name="action" value="update_class_info"/>
            <? if ($aut[0] == 1 && $actionClassStatus) { ?>
                <tr>
                    <td>
                        <input class="form-btn-link-add" type="submit"
                               name="update_class_info" <?php echo $strReadOnly; ?>
                               value="<?php echo $title_save ?>"/>
                    </td>
                </tr>
            <? } ?>
        </form>
        </tbody>
    </table>
