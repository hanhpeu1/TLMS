<?php
include "role.processor.php";
$database_ho = new dbmodule($db_common_host, $db_common_login, $db_common_password, $db_common_database);
$aut = getAuthorised();
$menu_array = array("../index.php", "list_staff.php");
print_header(array($title_scots, _("User"), _("Role & Permission")), "sortable", $aut[1]);
checkPermissionAndExit("role_view_list");
role_showlist::page_load();
?>
<script type="text/javascript" src="../core/jquery-latest.js"></script>
<link rel='StyleSheet' href='../core/fu.css' type='text/css'>
<link rel='StyleSheet' href='../css/style.css' type='text/css'>
<script type="text/javascript" src="../core/jquery_autocomplete/jquery-ui-1.8.16.autocomplete.min.js"></script>
<link rel='StyleSheet' href="../core/jquery_autocomplete/jquery-ui-1.8.16.autocomplete.css" type='text/css'>
<style>
    .ui-autocomplete-loading { background: white url('../core/wait.gif') right center no-repeat; }
    .ui-autocomplete {
        max-height: 300px;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 10px;
        font-family: "tahoma";
    }

</style>
<script type="text/javascript">
    $(document).ready(function () {
        //auto complete for leader
        $("#user_fullname").autocomplete({
            source: "../search.php?type=user&level=all",
            minLength: 1,
            autoFocus: true,
            select: function (event, ui) {
                var form = document.frm_user_role;
                form.user_login.value = ui.item.id;
                add_user_to_role();
            }
        });
    });

    function do_delete(id) {
        if (!confirm("<?php echo _("Bạn có thực sự chắc chắn?"); ?>")) {
            return;
        }
        var form = document.frm_role;
        form.action.value = "delete";
        form.selected_role_id.value = id;
        form.submit();
    }

    function remove_user(user_login) {
        if (!confirm("<?php echo _("Bạn có thực sự chắc chắn?"); ?>")) {
            return;
        }
        var form = document.frm_user_in_role;
        form.action.value = "remove";
        form.selected_user_login.value = user_login;
        form.submit();
    }
    function add_user_to_role() {
        var form = document.frm_user_role;
        var user_login = form.user_login.value;
        if (user_login != "") {
            form.submit();
        }
    }
</script>
<div class="wrapper">
    <div class="content">
        <div class="top_content">
            <h4><?php echo _("Quản lý vai trò và ") . "<a href='permission_add.php'>" . _("quyền hạn") . "</a>"; ?></h4>
            <center>
                <div class="<?php echo $msgSyn != "" ? "notification_message" : "" ?>">
                    <?php echo $msgSyn; $msgSyn = "" ?>
                </div>
            </center>
        </div>

        <div class="left_content">
            <div>
                <form name="frm_role" method="post" action="role_showlist.php">
                    <b><?php echo _("List vai trò"); ?></b>
                    <ol>
                        <?php
                        for ($i = 0; $i < count($ds_role); $i++) {
                            $role = $ds_role[$i];
                            ?>
                            <li>
                                <div>
                                    <span>
                                        <?php
                                        if ($role->id != $selected_role->id) {
                                            ?>
                                            <a href="role_showlist.php?id=<?php echo $role->id ?>"><?php echo $role->role_name ?></a> 
                                            <?php
                                        } else {
                                            echo "<b>" . $role->role_name . "</b>";
                                        }
                                        ?>
                                    </span>
                                    <?php if (checkPermission("role_delete")) { ?>
                                        <span class="right" style="margin-right: 10px"><a href="javascript:do_delete(<?php echo $role->id ?>)"><?php echo _("Xóa"); ?></a></span>
                                    <?php } ?>
                                        
                                    <?php if (checkPermission("role_add")) { ?>
                                        <span class="right" style="margin-right: 10px"><a href="role_add.php?id=<?php echo $role->id ?>"><?php echo  _("Sửa"); ?></a></span>
                                    <?php } ?>
                                    
                                </div>
                                <?php
                            }
                            ?>
                    </ol>
                    <input type="hidden" name="selected_role_id"/>
                    <input type="hidden" name="action"/>
                </form>
            </div>
            <?php if (checkPermission("role_add")) { ?>
                <div><a href="role_add.php" class="link icon icon-add"><?php echo _("Thêm vai trò"); ?></a></div>
            <?php } ?>
        </div>
        <div class="right_content">
            <div><b><?php echo _("List người dùng có vai trò này"); ?></b></div>
            <div align="center">
                <b><?php echo _($selected_role->role_name); ?></b><br>
                <i><?php echo _($selected_role->role_description); ?></i>
            </div>
            <br>
            <?php if (checkPermission("role_user_add")) { ?>
                <form name="frm_user_role" method="post" action="role_showlist.php">
                    <?php echo _("Thêm người dùng vào vai trò ") . "<b>" . $selected_role->role_name . "</b>"; ?>
                    <input id="user_fullname" type="text" name="user_fullname"  style="width: 250px"/>
                    <input type="hidden" name="user_login"/>
                    <input type="hidden" name="action" value="add"/>
                    <input type="hidden" name="id" value="<?php echo $selected_role->id ?>"/>
                    <input type="hidden" name="role_alias" value="<?php echo $selected_role->role_alias ?>"/>
                    <a href="" class="link icon icon-add"><?php echo _("Thêm"); ?></a>
                    <center><div class="<?php echo $msg != "" ? "notification_message" : "" ?>"><?php
                            echo $msg;
                            $msg = ""
                            ?></div></center>
                </form>
            <?php } ?>
            <br>
            <form name="frm_user_in_role" action="role_showlist.php" method="post">
                <table class='table table-striped' id="table_user_in_role">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th><?php echo _("Họ tên"); ?></th>
                            <th><?php echo _("Tên đăng nhập"); ?></th>
                            <th><?php echo _("Email"); ?></th>
                            <th><?php echo _("Thao tác"); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        for ($i = 0; $i < count($ds_user_in_role); $i++) {
                            $user_role = $ds_user_in_role[$i];
                            ?>
                            <tr>
                                <td><?php echo $i + 1 ?></td>
                                <td><?php echo $user_role->fullname ?></td>
                                <td><?php echo $user_role->user_login ?></td>
                                <td><?php echo $user_role->user_email ?></td>
                                <td>
<!--                                    --><?php //if (checkPermission("user_loginas")) { ?>
<!--                                        <a href='--><?php //echo $url_base; ?><!--/index.php?loginAlias=--><?php //echo $user_role->user_login ?><!--' title='--><?php //echo _("Đăng nhập"); ?><!--' >--><?php //echo _("Đăng nhập"); ?><!--</a>-->
<!--                                    --><?php //} ?>
                                    <?php if (checkPermission("role_user_delete")) { ?>
                                        <a href="javascript:remove_user('<?php echo $user_role->user_login ?>');"><?php echo _("Xóa"); ?></a>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
                <input type="hidden" name="action" value=""/>
                <input type="hidden" name="selected_user_login" value=""/>
                <input type="hidden" name="id" value="<?php echo $selected_role->id ?>"/>
                <input type="hidden" name="role_alias" value="<?php echo $selected_role->role_alias ?>"/>
            </form>
        </div>
    </div>
</div>
<div class="wrapper">
    <?php
    print_footer();
    ?>
</div>
