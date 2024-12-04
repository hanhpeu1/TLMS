<?php

require_once "../core/grab_globals.inc.php";
include "../core/config.inc.php";
include "../core/dbsys.inc";
include "../core/functions.inc";
include "../core/fu_auth.inc";
include_once $doc_root . "/core/language.php";
$aut = getAuthorised();
print_header(array($title_scots, $title_pragram, $title_delete), '', $aut[1]);

if ($aut[0] == 1) {
    $id = get_form_var('id', 'int');
    if (isset($id)) {
        $Subject = sql_query("select * from fu_subject where department_id ='". $id . "'");
        if (sql_count($Subject) > 0) {
            echo "<p><font color='red'>Xoá Program không thành công vì đã tồn tại môn học theo Program này.!</font></p>";
        } else {
            if ($_POST['ok']) {
                $res = sql_query("delete from $db_common_database.fu_department where id=" . $id);
                echo ($res ? "<p><font color='green'>Delete success!</font></p>" : "<p><font color='red'>Fail to delete!</font></p>");
            } else {
                echo "<center><div style='width: 400px'><p align='justify'>This only delete the entry in Program database. To delete all information in other databases related to the Program, please delete by other methods (e.g. manual delete, ...). Continue?</p><form action='delete.php?id=" . $id . "' method='post'><input type='submit' name='ok' value='Ok'/><p><a href='index.php'>Cancel</a></p></div></center>";
            }
        }

    } else {
        echo "<p>Please <a href='index.php'>select a department</a> for deleting.</p>";
    }
} else {
    echo "<h2>Access denied!</h2>";
}
print_footer();
?>