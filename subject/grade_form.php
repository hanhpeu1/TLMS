<form name="gradeform" method="post" action="subject.add.php">
    <div id="grade">
        <h4><?php echo _("List các đầu điểm của "); ?><?php echo $grade_group_name; ?></h4>
        <table>
            <tr>
                <th><?php echo _("Tên đầu điểm"); ?></th>
                <th><?php echo _("Trọng số"); ?></th>
                <th><?php echo _("Điểm tối thiểu"); ?></th>
                <th><?php echo _("Có thi lại lần 2"); ?></th>
                <th><?php echo _("Là thi hết môn"); ?></th>
                <th><?php echo _("Loại"); ?></th>
            </tr>
            <tbody>
            <?php
            for ($i = 0, $n = count($dsGrade); $i < $n; $i++) {
                $obj_grade_array = &$dsGrade[$i];
                ?>
                <tr>
                    <td><input type="text" name="grade_name<?php echo $i ?>"
                               value="<?php echo $obj_grade_array->grade_name ?>" <?php echo $disabled; ?>/></td>
                    <td><input type="text" name="weight<?php echo $i ?>" value="<?php echo $obj_grade_array->weight ?>"
                               size="3" <?php echo $disabled; ?>/></td>
                    <td><input type="text" name="minimum_required<?php echo $i ?>"
                               value="<?php echo $obj_grade_array->minimum_required ?>" size="3" <?php echo $disabled; ?>/></td>

                    <td><input type="checkbox"
                               name="allow_resit<?php echo $i ?>" <?php if ($obj_grade_array->allow_resit == 1) echo "checked"; else echo ""; ?>  <?php echo $disabled; ?>/>
                    </td>
                    <td>
                        <input type="checkbox"
                               name="is_final_exam<?php echo $i ?>" <?php if ($obj_grade_array->is_final_exam == 1) echo "checked"; else echo ""; ?> <?php echo $disabled; ?> />
                    </td>


                    <td><?php if ($obj_grade_array->grade_type == 2) echo "Resit"; ?>
                        <input type="hidden" name="master_grade<?php echo $i ?>"
                               value="<?php echo $obj_grade_array->master_grade ?>"/>
                        <input type="hidden" name="substitute_grade<?php echo $i ?>"
                               value="<?php echo $obj_grade_array->substitute_grade ?>"/>
                        <input type="hidden" name="grade_type<?php echo $i ?>"
                               value="<?php echo $obj_grade_array->grade_type ?>"/></td>
                    <input type="hidden" name="gradeID<?php echo $i ?>" value="<?php echo $obj_grade_array->id ?> "/>
                </tr>
                <?php
            }
            ?>
            <tr>
                <input type="hidden" name="numOfGrade" value="<?php echo $i ?>"/>
                <input type="hidden" name="syllabusID" value="<?php echo $obj_syllabus->id ?>"/>
                <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>"/>
                <input type="hidden" name="syllabus_id" value="<?php echo $_REQUEST['syllabus_id'] ?>"/>
                <input type="hidden" name="gradegroupID" value="<?php echo $_REQUEST['gradegroup']; ?>"/>
                <input type="hidden" name="updateGrade" value="1"/>

                <td colspan="11"><input type="button" name="Save" id="saveGrade"
                                        value="<?php echo _("Lưu"); ?>" <?php  echo $obj_syllabus->status == "STARTED" ? " disabled=disabled " : "" ?> <?php echo $disabled; ?>/>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</form>
<div class="clear"></div>