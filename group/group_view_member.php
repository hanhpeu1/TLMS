<?php
include "group.processor.php";
$menu_array = array("../../", "../group/group_showlist.php");
print_header(array($title_scots, _('Group'), _('View member')), 'sortable', $aut[1]);

group_edit::pageload();
?>
<script type="text/javascript">
    function confirm_copy_member() {
        if (confirm("<?php echo _("Are you sure want to copy member from this group?"); ?>")) {
            return true;
        }
        return false;
    }
    function checkUnCheckAll(form) {
        for (var i = 0; i < form.elements.length; i++) {

            var e = form.elements[i];

            if ((e.type == 'checkbox')) {

                e.checked = form.check_all.checked;

            }

        }
    }
</script>
<h3>Members of group <?php echo $obj_group->group_name ?><font color="red"> <?php echo count($ds) . " " . _("member"); ?> </font></h3>
<form onsubmit="return confirm_copy_member();" method="post" name="frm_member_list" action="group_view_member.php?id=<?php echo $_REQUEST['id'] ?>&to_id=<?php echo $_REQUEST['to_id'] ?>&action=copy_member">
    <input type="submit" value="<?php echo _("Copy members from this group"); ?>"/>
    <br><br>
    <table class="sortable">
        <thead>
            <tr>
                <th><input type="checkbox" name="check_all" id="check_all" onclick="checkUnCheckAll(this.form)"/> NO.</th>
                <th>IMAGE</th>
                <th>MEMBER</th>
                <th>CODE</th>
                <th>SURNAME</th>
                <th>MIDDLE NAME</th>
                <th>GIVEN NAME</th>
            </tr>
        </thead>
        <tbody>
            <?php
            for ($i = 0; $i < count($ds); $i++) {
                $user = $ds[$i];
                $image_path = (file_exists("../user/img/" . $user->user_code . ".png") ? $user->user_code : "no") . "png";
                ?>
                <tr>
                    <td>
                        <input type="hidden" name="student_logins[]" value="<?php echo $user->user_login ?>" />
                        <input type="checkbox" <?php echo $_POST["cb_" . $user->user_login] != '' ? "checked=checked" : "" ?> name="cb_<?php echo $user->user_login ?>" value="<?php echo $user->user_login ?>"/>
                        <?php echo ($i + 1); ?>
                    </td>
                    <td>
            <center><image src="<?php echo $image_path ?>"width='40px' height='50px' border='1'/></center>
            </td>
            <td><a href="../user/view.php?login=<?php echo $user->user_login; ?>"><?php echo $user->user_login; ?></a></td>
            <td><?php echo $user->user_code; ?></td>
            <td><?php echo $user->user_surname; ?></td>
            <td><?php echo $user->user_middlename; ?></td>
            <td><?php echo $user->user_givenname; ?></td>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
</form>
<?php
print_footer();
?>