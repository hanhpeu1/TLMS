<?php

require_once "../core/grab_globals.inc.php";
include "../core/config.inc.php";
include "../core/dbsys.inc";
include "../core/functions.inc";
include "../core/fu_auth.inc";

$aut = getAuthorised();
$menu_array = array("../index.php", "list_staff.php");
print_header(array($title_scots, 'List Users', 'Delete'), '', $aut[1]);

if ($aut[0] == 1) {
    $login = get_form_var('login', 'string');
    if (isset($login)) {
        if ($_POST['ok']) {
            $dataGroup = sql_query("select member_login from fu_group_member where member_login='$login'");
            if (sql_count($dataGroup) > 0) {
                echo "<p>Học viên này đã có lớp đang học nên không thể xóa được.</p>";
            } else {
                $dataUser = sql_query("select user_login from fu_user where  user_login='" . $login . "'");
                if (sql_count($dataUser) > 0) {
                    $res = sql_query("delete from fu_user where user_login='" . $login . "'");
                    echo "<p><font color='green'>Xóa thành công!</font></p>";

                } else {
                    echo "<p><font color='red'>Trạng thái người dùng này không được phép xóa!</font></p>";
                }
            }
        } else {
            echo "<center><div style='width: 400px'><p align='justify'>Hệ thống sẽ xóa toàn bộ thông tin liên quan đến người dùng khỏi hệ thống, Bạn có chắc chắn?</p><form action='delete.php?login=" . $login . "' method='post'><input type='submit' name='ok' value='Tiếp tục'/><p><a href='list_staff.php'>Hủy bỏ</a></p></div></center>";
        }
    } else {
        echo "<p>Please <a href='index.php'>Chọn</a> 1 user để xóa.</p>";
    }
} else {
    echo "<h2>Access denied!</h2>";
}
print_footer();
?>
