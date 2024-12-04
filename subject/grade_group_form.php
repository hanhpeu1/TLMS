<form name="gradegroupform" method="post" action="subject.add.php">
    <div id="gradegroup">
        <table>
            <tr>
                <th><?php echo _("Tên nhóm đầu điểm"); ?></th>
                <th><?php echo _("Trọng số"); ?></th>
                <th><?php echo _("Số đầu điểm"); ?></th>
                <th><?php echo _("Điểm tối thiểu"); ?></th>
                <th><?php echo _("Xem"); ?></th>
            </tr>
            <tbody>
            <?php
            for ($i = 0, $n = count($dsGradeGroup); $i < $n; $i++) {
                $obj_gradegroup_array = &$dsGradeGroup[$i];
                ?>
                <tr>
                    <td><input type="text" name="grade_group_name<?php echo $i ?>" id="grade_group_name<?php echo $i ?>"
                               value="<?php echo $obj_gradegroup_array->grade_group_name ?>" <?php echo $disabled; ?>/></td>
                    <td><input type="text" name="weight<?php echo $i ?>" id="weight<?php echo $i ?>"
                               value="<?php echo $obj_gradegroup_array->weight ?>" size="3" <?php echo $disabled; ?>/></td>
                    <td>
                        <input type="text" name="number_grade<?php echo $i ?>" id="number_grade<?php echo $i ?>"
                               value="<?php echo $obj_gradegroup_array->number_grade ?>" size="3" <?php echo $disabled; ?>/>
                        <input type="hidden" name="check_number_grade<?php echo $i ?>"
                               id="check_number_grade<?php echo $i ?>"
                               value="<?php echo $obj_gradegroup_array->number_grade ?>"/>
                    </td>
                    <td><input type="text" name="minimum_required<?php echo $i ?>" id="minimum_required<?php echo $i ?>"
                               value="<?php echo $obj_gradegroup_array->minimum_required ?>" size="3" <?php echo $disabled; ?>/></td>
                    <td>
                        <a href="subject.add.php?id=<?php echo $_REQUEST['id'] ?>&syllabus_id=<?php echo $obj_syllabus->id ?>&gradegroup=<?php echo $obj_gradegroup_array->id ?>&task=2"><?php echo _("Chi tiết"); ?></a>
                    </td>

                </tr>
                <input type="hidden" id="<?php echo $obj_gradegroup_array->id ?>" name="id<?php echo $i ?>"
                       value="<?php echo $obj_gradegroup_array->id ?> "/>
            <?php } ?>
            </tbody>
        </table>
        <input type="hidden" name="num_of_group" value="<?php echo $i ?>"/>
        <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>"/>
        <input type="hidden" name="syllabus_id" value="<?php echo $_REQUEST['syllabus_id']; ?>"/>
        <input type="hidden" name="updateType" value="1"/>
        <?php
        if (checkPermission("syllabus_add")) {
            ?>
            <input type="button" name="Save" id="saveGradeGroup"
                   value="<?php echo _("Save"); ?>" <?php echo $disabled; ?> <?php  echo $obj_syllabus->status == "STARTED" ? " disabled=disabled " : "" ?>/>
        <?php } ?>
    </div>
</form>