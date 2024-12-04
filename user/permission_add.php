<?php
include "permission.processor.php";
$aut = getAuthorised();
$menu_array = array("../", "../user/list_staff.php", "../user/role_showlist.php");
print_header(array(_("Polytechnic"), _("Người dùng"), _("Vai trò và quyền hạn"), _("Thêm quyền hạn")), "sortable", $aut[1]);
checkPermissionAndExit("permission_view_list");
permission_add::pageload();
?>
<link rel='StyleSheet' href='../core/fu.css' type='text/css'>
<link rel='StyleSheet' href='../css/style.css' type='text/css'>
<script type="text/javascript">
    function do_delete(id) {
        if (!confirm("<?php echo _("Bạn có chắc?"); ?>")) {
            return;
        }
        var form = document.permission_add;
        form.action.value = "delete";
        form.id.value = id;
        form.submit();
    }
</script>
<div class="wrapper">
    <div class="content">
        <?php if (checkPermission('permission_add')) { ?>
        <center><div class="<?php echo $msg != '' ? 'notification_message' : '' ?>"><?php
                echo $msg;
                $msg = ""
                ?></div></center>
        <div class="top_content">
            <b><?php echo _("Thêm quyền hạn"); ?></b><br>
            <p>
                <i><?php echo _("Nhập chi tiết quyền hạn, nhấn Lưu để lưu lại"); ?></i>
            </p>
        </div>
        <div class="top_content">
            <div>
                <form name="permission_add" action="permission_add.php" method="post">
                    <table class='table table-striped'>
                        <tr>
                            <td><?php echo _("Tên quyền hạn: (Ví dụ: Add user) "); ?></td>
                            <td><input type="text" name="permission_title" value="<?php echo $selected_permission->permission_title ?>" class="varitable_value"/>
                            </td>
                        </tr>
                        <tr>
                            <td width="300px"><?php echo _("Mã quyền hạn: (Ví dụ: add_user) "); ?></td>
                            <td><input type="text" name="permission_name" value="<?php echo $selected_permission->permission_name ?>" class="varitable_value"/>
                                <input type="hidden" name="permission_name_old" value="<?php echo $selected_permission->permission_name ?>" class="varitable_value"/>
                            </td>
                        </tr>
                        <tr>
                            <td><?php echo _("Mô tả quyền hạn: (Ví dụ: Add a new user) "); ?></td>
                            <td><textarea name="permission_description" class="varitable_value"><?php echo $selected_permission->permission_description ?></textarea>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <?php if (checkPermission("permission_add")) { ?>
                                    <input type="submit" value="<?php echo _("Lưu"); ?>"/>
                                    <a href="permission_add.php" class="link icon icon-add"><?php echo _("Thêm quyền hạn khác"); ?></a>
                                <?php } ?>
                            </td>
                        </tr>
                    </table>
                    <input type="hidden" value="save" name="action"/>
                    <input type="hidden" value="<?php echo $selected_permission->id ?>" name="id"/>
                </form>
            </div>
        </div>
        <?php } ?>
        <div class="top_content">
            <b><?php echo _("List quyền hạn"); ?></b> - <?php echo _("Tìm thấy ") . "<font color=red>" . count($ds) . "</font>" . _(" quyền hạn"); ?><br>
            <table class="sortable table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th><?php echo _("Tên quyền hạn"); ?></th>
                        <th><?php echo _("Mã quyền hạn"); ?></th>
                        <th><?php echo _("Mô tả quyền hạn"); ?></th>
                        <th><?php echo _("Thao tác"); ?></th>
                    </tr>
                </thead>
                <?php
                for ($i = 0; $i < count($ds); $i++) {
                    $permission = $ds[$i];
                    ?>
                    <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td><?php echo $permission->permission_title; ?></td>
                        <td><?php echo $permission->permission_name; ?></td>
                        <td><?php echo $permission->permission_description; ?></td>
                        <td>
                            <?php if (checkPermission("permission_add")) { ?>
                                <a href="permission_add.php?id=<?php echo $permission->id ?>" class="right"><?php echo _("Sửa"); ?></a>
                            <?php } ?>
                            <?php if (checkPermission("permission_delete")) { ?>
                                <a class="left" href="javascript:do_delete(<?php echo $permission->id ?>)"><?php echo _("Xóa"); ?></a>
    <?php } ?>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </table>
        </div>
    </div>
</div>
<div class="wrapper">
    <?php
    print_footer();
    ?>
</div>
