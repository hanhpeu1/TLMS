<?php
include "role.processor.php";

$aut = getAuthorised();
$menu_array = array("../", "../user/index.php", "../user/role_showlist.php");
print_header(array($title_scots, _("Người dùng"), _("Vai trò và quyền hạn"), _("Thêm vai trò")), "sortable", $aut[1]);
checkPermissionAndExit("role_add");
role_add::page_load();
?>
<link rel='StyleSheet' href='../core/fu.css' type='text/css'>
<link rel='StyleSheet' href='../css/style.css' type='text/css'>
<script type="text/javascript">
    function check_uncheck_all(control, form) {
        var elements = form.elements;
        for (var i = 0; i < elements.length; i++) {
            if (elements[i].type == "checkbox" && elements[i].name != "is_active") {
                elements[i].checked = control.checked;
            }
        }
    }
</script>
<div class="wrapper">
    <div class="content">
        <center><div class="<?php echo $msg != "" ? "notification_message" : "" ?>"><?php echo $msg;
$msg = ""
?></div></center>
        <div class="top_content">
		<?php if (checkPermission('role_add')) { ?>
            <b><?php echo _("Thêm vai trò"); ?></b><br>
            <p>
                <i><?php echo _("Nhập chi tiết vai trò và chọn các quyền gán cho vai trò này, nhấn Lưu để tạo vai trò mới"); ?></i>
            </p>
		<?php } else { ?>
			<b><?php echo _("Xem vai trò"); ?></b><br>
            <p>
                <i><?php echo _("Cơ sở chỉ được phép xem. Chỉ HO mới được bổ sung, thay thế quyền trong vai trò."); ?></i>
            </p>
		<?php } ?>
        </div>
        <form name="role_add" method="post" action="role_add.php">
            <div class="left_content">
                <table class="table table-striped">
                    <tr>
                        <td>Tên vai trò</td>
                        <td><input type="text" name="role_name" class="varitable_value" value="<?php echo $selected_role->role_name ?>"/></td>
                    </tr>
                    <tr>
                        <td>Mô tả</td>
                        <td><textarea  name="role_description" class="varitable_value" ><?php echo $selected_role->role_description ?></textarea></td>
                    </tr>
                    <tr>
                        <td>Kích hoạt</td>
                        <td><input type="checkbox" name="is_active" value="1" <?php echo $selected_role->is_active == 1 ? "checked='checked'" : ($selected_role->id ? "" : "checked='checked'") ?>/></td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <input  type="submit" value="<?php echo _("Lưu"); ?>"/>
                            <input type="hidden" value="save" name="action"/>
                            <input type="hidden" value="<?php echo $selected_role->role_name ?>" name="role_name_old"/>
                            <input type="hidden" name="id" value="<?php echo $selected_role->id; ?>"/>
                        </td>
                    </tr>
                </table>            
            </div>
            <div class="right_content">
                <b><?php echo _("Quyền hạn"); ?></b> - <?php echo _("Tìm thấy ") . "<font color=red>" . count($ds_permission) . "</font>" . _(" quyền hạn"); ?> - <a href="permission_add.php" class="link icon icon-add"><?php echo _("Quản lý quyền hạn"); ?></a><br><br>
                <div>
                    <table class="sortable table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><input  type="checkbox"  onchange="check_uncheck_all(this, this.form);"/></th>
                                <th><?php echo _("Tên quyền hạn"); ?></th>
                                <th><?php echo _("Mã quyền hạn"); ?></th>
                                <th><?php echo _("Mô tả quyền hạn"); ?></th>
                            </tr>
                        </thead>
                        <?php
                        for ($i = 0; $i < count($ds_permission); $i++) {
                            $permission = $ds_permission[$i];
                            ?>
                            <tr>
                                <td>
                                    <?php echo $i + 1; ?>
                                    <input type="hidden" value="<?php echo $permission->permission_name ?>" name="list_permission_names[]"/>
                                </td>
                                <td style="text-align: center">
                                    <input type="checkbox" value="<?php echo $permission->permission_name ?>" name="permission_name_<?php echo $permission->permission_name ?>" <?php echo $array_role_permission[$permission->permission_name] == 1 ? "checked='checked'" : "" ?>/>
                                </td>
                                <td><?php echo $permission->permission_title; ?></td>
                                <td><?php echo $permission->permission_name; ?></td>
                                <td><?php echo $permission->permission_description; ?></td>
                            </tr>
                            <?php
                        }
                        ?>
                    </table>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="wrapper">
    <?php
    print_footer();
    ?>
</div>