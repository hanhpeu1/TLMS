<?php
include "grade.processor.php";
include "resource.inc";
print_header(array($title_scots, 'AP', _('July'), _('Grade')), 'sortable', $aut[1]);

if (1 == 1) {
    grade_list::pageload();
    ?>
    <h2><?php echo _("Grade list"); ?></h2>
    <?php echo $msg; ?>

    <center>
        <?php echo _("Total") . " <font color='red'>" . $total_number . "</font> " . _("grade(s)"); ?>
        <p>
            <a href='grade.add.php' title='<?php echo _("Add new"); ?>'><?php echo _("Add new"); ?></a>
        </p>
        <script type="text/javascript">
            function dodelete(msg, id) {
                var form = document.grade_list;
                form.id.value = id;
                if (confirm(msg))
                {
                    dosubmit('dodelete');
                }
            }
            function dosubmit(action) {
                var form = document.grade_list;
                form.action.value = action;
                form.submit();
            }
        </script>

        <form action="grade.showlist.php" method="POST" name="grade_list" id="grade_list">
            <table class='sortable' id='id'>
                <thead><tr>
                        <th><?php echo _("Grade"); ?></th>
                        <th><?php echo _("Syllabus"); ?></th>
                        <th><?php echo _("Subject"); ?></th>
                        <th><?php echo _("Weight"); ?></th>
                        <th><?php echo _("Min Required"); ?></th>
                        <th><?php echo _("Course session"); ?></th>
                        <th><?php echo _("Resit?"); ?></th>
                        <th><?php echo _("Final?"); ?></th>
                        <th><?php echo _("Master"); ?></th>
                        <th><?php echo _("Substitute"); ?></th>
                        <th><?php echo _("Lock?"); ?></th>
                        <th><?php echo _("Grade type"); ?></th>
                        <th><?php echo _("Action"); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    for ($i = 0, $n = count($ds); $i < $n; $i++) {
                        $obj = &$ds[$i];
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($obj->grade_name) ?></td>
                            <td><?php echo htmlspecialchars($obj->syllabus_name) ?></td>
                            <td><?php echo htmlspecialchars($obj->subject_name) ?></td>
                            <td><?php echo htmlspecialchars($obj->weight) ?></td>
                            <td><?php echo htmlspecialchars($obj->minimum_required) ?></td>
                            <td><?php echo htmlspecialchars($obj->course_session) ?></td>
                            <td><input type="checkbox" name="allow_resit" <?php if ($obj->allow_resit == 1) echo "checked"; else  echo ""; ?> /></td>
                            <td><input type="checkbox" name="is_final_exam" <?php if ($obj->is_final_exam == 1) echo "checked";  else echo ""; ?> /></td>
                            <td><?php echo htmlspecialchars($obj->master_grade) ?></td>
                            <td><?php echo htmlspecialchars($obj->substitute_grade) ?></td>
                            <td><input type="checkbox" name="is_locked" <?php if ($obj->is_locked == 1)  echo "checked"; else echo ""; ?> /></td>
                            <td><?php echo htmlspecialchars($obj->grade_type) ?></td>
                            <td><a href='grade.add.php?id=<?php echo $obj->id ?>'><?php echo _("Edit"); ?> </a>
                                <a href="javascript:dodelete('<?php echo _("Are you sure want to delete?"); ?>',<?php echo $obj->id ?>)"><?php echo _("Delete"); ?></a>
                            </td>
                        </tr>
                        <?php } ?>
                </tbody>
            </table>

            <input type="hidden" name="action" value="">
            <input type="hidden" name="id" value="">
        </form>
    </center>
    <?php echo $objpagenav->writePagesLinks("grade.showlist.php?search_value=$search_value");
    echo " (" . _("total") . " " . $total_number . " " . _("records") . ")"
    ?>
    <?php
    unset($res);
}
elseif ($aut[0] == 10 or $aut[0] == 4 or $aut[0] == 2 or $aut[0] == 8 or $aut[0] == 7) {
    header("Location: transcript.php");
} else {
    echo "<h2>Access denied!</h2>";
}
print_footer();
?>