<?php

require_once "../core/grab_globals.inc.php";
include "../core/config.inc.php";
include "../core/dbsys.inc";
include "../core/functions.inc";
include "../core/fu_auth.inc";

$aut = getAuthorised();
print_header(array($title_scots, 'Campus', 'Delete'), '', $aut[1]);

if ($aut[0] == 1) {
    $id = get_form_var('id', 'int');
    if (isset($id)) {
        if ($_POST['ok']) {
            $res = sql_query("delete from fu_campus where id=" . $id);
            echo ($res ? "<p><font color='green'>Delete success!</font></p>" : "<p><font color='red'>Fail to delete!</font></p>");
        } else {
            echo "<center><div style='width: 400px'><p align='justify'>This only delete the entry in Campus database. To delete all information in other databases related to the Campus, please delete by other methods (e.g. manual delete, ...). Continue?</p><form action='delete.php?id=" . $id . "' method='post'><input type='submit' name='ok' value='Ok'/><p><a href='index.php'>Cancel</a></p></div></center>";
        }
    } else {
        echo "<p>Please <a href='index.php'>select a room</a> for deleting.</p>";
    }
} else {
    echo "<h2>Access denied!</h2>";
}
print_footer();
?>
