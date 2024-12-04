<?php

require_once "../core/grab_globals.inc.php";
include "../core/config.inc.php";
include "../core/dbsys.inc";
include "../core/functions.inc";
include "../core/fu_auth.inc";
$aut = getAuthorised();
print_header(array($title_scots, 'Group', 'Rename'), '', $aut[1]);

if ($aut[0] == 1) {
    $id = get_form_var('id', 'int');
    if (isset($id) and is_numeric($id)) {
        $res = sql_query("select id,group_name from fu_group where id=$id");
        if ($res and ( sql_count($res) > 0)) {
            $row = sql_row_keyed($res, 0);
            if ($_POST['ok']) {
                // rename group
                $res = sql_query("update fu_group set group_name='" . $_POST['new'] . "' where id=" . $id);
                echo ($res ? "<p><font color='green'>Rename success!</font></p>" : "<p><font color='red'>Fail to rename!</font></p>");
            } else {
                echo "<h2>Renaming group " . $row['group_name'] . "</h2><center><div style='width: 500px'><form action='rename.php?id=" . $id . "' method='post'><p align='justify'>New name: <input type='text' name='new'/> <input type='submit' name='ok' value='Rename'/></div></center>";
            }
        } else {
            echo "<p>Group with group id $id does not exist. Please <a href='index.php'>select a group</a> to rename.</p>";
        }
    } else {
        echo "<p>Please <a href='index.php'>select a group</a> to rename.</p>";
    }
} else {
    echo "<h2>Access denied!</h2>";
}
print_footer();
?>