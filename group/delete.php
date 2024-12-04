<?php

require_once "../core/grab_globals.inc.php";
include "../core/config.inc.php";
include "../core/dbsys.inc";
include "../core/functions.inc";
include "../core/fu_auth.inc";
$aut = getAuthorised();
print_header(array($title_scots, 'Group', 'Delete'), '', $aut[1]);

if ($aut[0] == 1) {
    $id = get_form_var('id', 'int');
    if (isset($id) and is_numeric($id)) {
        if ($_POST['ok']) {
            // delete group
            $res = sql_query("delete from fu_group where id=" . $id);
            // delete member
            $res = $res and sql_query("delete from fu_group_member where groupid='" . $id . "'");
            $res1 = $res and sql_query("delete from t7_course_result where groupid='" . $id . "'");
            echo ($res ? "<p><font color='green'>Delete success!</font></p>" : "<p><font color='red'>Fail to delete!</font></p>");
        } else {
            echo "<center><div style='width: 500px'><form action='delete.php?id=" . $id . "' method='post'><p align='justify'>Are you sure to delete? <input type='submit' name='ok' value='Yes'/> <a href='index.php'>Cancel</a></p></div></center>";
        }
    } else {
        echo "<p>Please select a group to delete.</p>";
    }
} else {
    echo "<h2>Access denied!</h2>";
}
print_footer();
?>