<?php

require_once "../core/grab_globals.inc.php";
include "../core/config.inc.php";
include "../core/dbsys.inc";
include "../core/functions.inc";
include "../core/fu_auth.inc";

$aut = getAuthorised();
print_header(array($title_scots, 'Region', 'Delete'), '', $aut[1]);

if ($aut[0] == 1) {
    $id = get_form_var('id', 'int');
    if (isset($id)) {
        if ($_POST['ok']) {
            $res = sql_query("UPDATE fu_region SET is_delete = 1, updated_at = NOW() WHERE id=" . intval($id));
            echo ($res ? "<p><font color='green'>Delete success!</font></p>" : "<p><font color='red'>Fail to delete!</font></p>");
        } else {
            echo "<center><div style='width: 400px'><p align='justify'>This only disables the entry in Region database. Continue?</p><form action='delete.php?id=" . intval($id) . "' method='post'><input type='submit' name='ok' value='Ok'/><p><a href='index.php'>Cancel</a></p></div></center>";
        }
    } else {
        echo "<p>Please <a href='index.php'>select a region</a> for deleting.</p>";
    }
} else {
    echo "<h2>Access denied!</h2>";
}
print_footer();
?>
