<?php
require_once "../core/grab_globals.inc.php";
include "../core/config.inc.php";
include "../core/dbsys.inc";
include "../core/functions.inc";
include "../core/fu_auth.inc";


$aut = getAuthorised();
print_header(array($title_scots, _('Người dùng'), _('Thông tin người dùng')), FALSE, $aut[1]);

$login = get_form_var('login', 'string');

echo _("<h2>Thông tin tài khoản người dùng</h2>");
if (isset($login) and ! ($login == '')) {
    $login = mysql_real_escape_string($login);
    $res = sql_query("select * from fu_user where user_login='" . $login . "'");
    $nfields = sql_num_fields($res);
    $row = sql_row_keyed($res, 0);
    if ($row) {
        //user can view and edit some of his/her own data, but can not delete him/herself.
        if (($aut[0] == 1) or ( $login == $aut[1]) or ( (($aut[0] == 4) or ( $aut[0] == 10) or ( $aut[0] == 13)) and ( ($row['user_level'] == 3) or ( $row['user_level'] == 2)))) {
            $str = "<center><p>"
                    . (($row['user_level'] == 3) ? "<a href='../index_student.php?login=$login'>" . _("Trang chủ sinh viên") . "</a>\n" : "")
                    . (($row['user_level'] == 3) ? " | <a href='../attendance/view.php?login=$login'>" . _("Thông tin điểm danh") . "</a>\n" : "")
                    . (($row['user_level'] == 3) ? " | <a href='../grade/index.php?login=$login'>" . _("Bảng điểm") . "</a>\n" : "")
                    . ((($aut[0] == 1) or ( $login == $aut[1])) && ($aut[0] != 3) ? " | <a href='add.php?login=$login'>" . _("Cập nhật thông tin") . "</a>" : "")
                    . ((($aut[0] == 1) and ( $login != $aut[1])) ? " | <a href='/index.php?loginAlias=" . $row['user_login'] . "' title='Login alias " . $row['user_login'] . _("'>Đăng nhập như ") . $row['user_login'] . "</a>" : "")
                    . "</p><table><tbody>\n"
                    . _("<tr><th scope='row'>Tên đăng nhập</th><td>") . $row['user_login'] . "</td></tr>\n"
                    . _("<tr><th scope='row'>Ảnh</th><td><image src='") . get_user_image_patch($row['user_login']) . "' height='200px'/></td></tr>\n"
                    . _("<tr><th scope='row'>Họ</th><td>") . htmlspecialchars($row['user_surname']) . "</td></tr>\n"
                    . _("<tr><th scope='row'>Tên đệm</th><td>") . htmlspecialchars($row['user_middlename']) . "</td></tr>\n"
                    . _("<tr><th scope='row'>Tên</th><td>") . htmlspecialchars($row['user_givenname']) . "</td></tr>\n";
            if ($aut[0] == 1) {
                $str = $str . "<tr><th scope='row'>Level</th><td>" . ($row['user_level'] == 1 ? "Admin" : ($row['user_level'] == 2 ? "Teacher" : ($row['user_level'] == 3 ? "Student" : ($row['user_level'] == 4 ? "Academic staff" : ($row['user_level'] == 5 ? "Examination staff" : ($row['user_level'] == 6 ? "Administration staff" : ($row['user_level'] == 7 ? "Head of department" : ($row['user_level'] == 8 ? "Campus director" : ($row['user_level'] == 9 ? "General staff" : ($row['user_level'] == 10 ? "Chief Academic Admin Officer" : ($row['user_level'] == 11 ? "Distance Teacher" : ($row['user_level'] == 12 ? "Q.A." : "S.R.O.")))))))))))) . "</td></tr>\n";
                $str = $str . "<tr><th scope='row'>User code</th><td>" . $row['user_code'] . "</td></tr>\n";
            } else {
                $str = $str . _("<tr><th scope='row'>Mã người dùng/Mã sinh viên</th><td>") . $row['user_code'] . "</td></tr>\n";
            }
            $str = $str . _("<tr><th scope='row'>Ngày sinh</th><td>") . strftime('%A %d %B %Y', strtotime($row['user_DOB'])) . "</td></tr>\n";
            $str = $str . "<tr><th scope='row'>Email</th><td>" . $row['user_email'] . "</td></tr>\n";
            $str = $str . _("<tr><th scope='row'>Địa chỉ</th><td>") . $row['user_address'] . "</td></tr>\n";
            $str = $str . _("<tr><th scope='row'>Số điện thoại</th><td>") . $row['user_telephone'] . "</td></tr>\n";
            // additional fields
            /*
              for ($i = 11; $i<$nfields; $i++)
              {
              $fieldname = sql_field_name($res, $i);
              $str = $str . "<tr><th scope='row'>" . $fieldname . "</th><td>" . $row[$fieldname] . "</td></tr>";
              }

             */
            $str = $str . '</tbody></table></center>';
            echo $str;
        } elseif (($aut[0] == 2) or ( $aut[0] == 4) or ( $aut[0] == 5) or ( $aut[0] == 6) or ( $aut[0] == 7) or ( $aut[0] == 11)) {
            echo "<center>"
            . "<p><a href='../attendance/view.php?login=$login'>Course activity summary for user</a></p>\n"
            . "<table><tbody><tr><th scope='row'>Login</th><td>" . $row['user_login'] . "</td></tr>\n"
            . "<tr><th scope='row'>Image</th><td><image src='/user/img/" . (file_exists("../user/img/" . $row['user_code'] . ".png") ? $row['user_code'] : "no") . ".png'/></td></tr>\n"
            . "<tr><th scope='row'>Surname</th><td>" . htmlspecialchars($row['user_surname']) . "</td></tr>\n"
            . "<tr><th scope='row'>Middle name</th><td>" . htmlspecialchars($row['user_middlename']) . "</td></tr>\n"
            . "<tr><th scope='row'>Given name</th><td>" . htmlspecialchars($row['user_givenname']) . "</td></tr>\n"
            . "<tr><th scope='row'>Email</th><td>" . $row['user_email'] . "</td></tr>\n"
            . "<tr><th scope='row'>Telephone</th><td>" . $row['user_telephone'] . "</td></tr>\n"
            . '</tbody></table></center>';
        } else {
            echo "<p>Access denied.</p>";
        }
    } else {
        echo "<p>User does not exist.</p>";
    }
} else {
    echo "<p>No user selected for viewing.</p>";
}
print_footer();
?>
