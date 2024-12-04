<?php

require_once "../core/grab_globals.inc.php";
include "../core/config.inc.php";
include "../core/dbsys.inc";
include "../core/functions.inc";
include "../core/fu_auth.inc";

$aut = getAuthorised();
$menu_array = array("../..", "../group/group_showlist.php");
print_header(array($title_scots, _('Group'), $title_list), 'sortable', $aut[1]);

switch ($aut[0]) {
    case 1:
        include "index.1.inc";
        break;
    case 4:
    case 10: // chief academic admin officer
        include "index.4.inc";
        break;
    case 2:
    case 6:
    case 7:
    case 8:
    case 11:
        include "index.2.inc";
        break;
    case 5:
        include "index.5.inc";
        break;
    default:
        echo "<h2>Access denied!</h2>";
        break;
}
print_footer();
?>
