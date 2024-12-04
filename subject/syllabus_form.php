<?php if (isset($_GET['validate'])) { ?>
    <div id="err_result">
        <div id="founded"><?php echo _("Kết quả"); ?></div>
        <div id="close"><img src="../core/Close.png"/></div>
        <div class="clear"></div>
        <b><?php echo _("Tìm thấy"); ?>:</b> <font color="red"><?php echo $total_err ?></font> <?php echo _("lỗi"); ?>
        <br/>
        <b><?php echo _("Mức"); ?>: </b><font color="red"><?php echo $level ?></font> <br/>
        <b><?php echo _("Chi tiết"); ?>: </b><?php echo $err ?> <br/>
    </div>
<?php } ?>

<div id="syllabuswrapper">
    <center>
        <div class="<?php echo $msg != "" ? "notification_message" : "" ?>"><?php echo $msg ?></div>
    </center>
    <form name="syllabus" action='subject.add.php' method='post'>
        <table class="table">
            <thead>
            <tr>
                <th><?php echo $title_syllabus_code; ?></th>
                <th><?php echo $title_syllabus_name; ?></th>
                <th><?php echo $title_syllabus_number_of_session; ?></th>
                <th><?php echo $title_inactive; ?></th>
                <th><?php echo $title_disable_viewFile; ?></th>
                <th><?php echo $title_action; ?></th>
            </tr>
            </thead>
            <tbody>
            <td>
                <?php
                $statusEditSyllabus = '';
                if (!checkPermission("syllabus_add")) {
                    $statusEditSyllabus = 'disabled="disabled"';
                }
                ?>
                <input class='form-control' type="text" name="syllabus_code" id="syllabus_code"
                       value="<?php echo $obj_syllabus->syllabus_code ?>"
                       autofocus <?php echo $statusEditSyllabus; ?>  <?php echo $disabled; ?>/>
            </td>
            <td>

                <input class='form-control' type="text" name="syllabus_name" id="syllabus_name"
                       value="<?php echo $obj_syllabus->syllabus_name ?>" autofocus <?php echo $disabled; ?>/>
            </td>
            <td>
                <input class='form-control' type="text" name="num_of_session" id="num_of_session"
                       value="<?php echo $obj_syllabus->num_of_session ?>" <?php echo $statusEditSyllabus; ?> <?php echo $disabled; ?> />
                <input type="hidden" name="check_num_of_session" id="check_num_of_session"
                       value="<?php echo $obj_syllabus->num_of_session ?>"/>
                <input class='form-control' type="hidden" name="attendance_cutoff" id="attendance_cutoff"
                       value="<?php echo $obj_syllabus->attendance_cutoff ?>" <?php echo $statusEditSyllabus; ?> <?php echo $disabled; ?>/>
                <input class='form-control' type="hidden" name="number_group" id="number_group"
                       value="<?php echo $obj_syllabus->number_group ?>" <?php echo $statusEditSyllabus; ?> <?php echo $disabled; ?>/>
                <input type="hidden" name="check_number_group" id="check_number_group"
                       value="<?php echo $obj_syllabus->number_group ?>"/>
                <input class='form-control' type="hidden" name="minimum_required" id="minimum_required"
                       value="<?php echo $obj_syllabus->minimum_required ?>" <?php echo $statusEditSyllabus; ?>  <?php echo $disabled; ?>/>
            </td>
            <td>
                <input type="checkbox"
                       name="inactive" <?php if ($obj_syllabus->inactive == 1) echo "checked"; else echo ""; ?>  />

            </td>
            <td>
                <input type="checkbox"
                       name="disable_view_file_staff" <?php if ($obj_syllabus->disable_view_file_staff == 1) echo "checked"; else echo ""; ?>  />

            </td>
            <td>
                <input type="hidden" name="subject_id" value="<?php echo $_REQUEST['id']; ?>"/>
                <input type="hidden" name="syllabus_action" value="dosavesyllabus">
                <input type="hidden" name="last_modified" value='<?php echo date("Y-m-d"); ?>'/>
                <input type="hidden" name="created_date" value="<?php echo $obj_syllabus->created_date ?>"/>
                <input type="hidden" name="syllabus_id" value="<?php echo $_REQUEST['syllabus_id'] ?> "/>
                <input type="hidden" name="id" value="<?php echo $_REQUEST['id'] ?> "/>
                <input type="hidden" name="isInsert" value="<?php echo $obj_syllabus->id ? '0' : '1' ?>"/>
                <?php
                if (checkPermission("syllabus_add")) { ?>
                    <input class="form-btn-link-add" name='save' id="saveSyllabus" type='button'
                           value='<?php echo $title_save; ?>' <?php echo $disabled; ?> <?php echo $obj_syllabus->status == "STARTED" ? " disabled=disabled " : "" ?>/>
                <?php } ?>
                <?php if (checkPermission("syllabus_delete")) { ?>
                    <input class="form-btn-link-add" name="delete" id="deleteSyllabus" type="button"
                           value="<?php echo $title_delete ?>" <?php echo $disabled; ?> <?php echo $obj_syllabus->status == "STARTED" ? " disabled=disabled " : "" ?> />
                <?php } ?>
            </td>
            </tbody>
        </table>
    </form>
</div>