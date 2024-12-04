<?php
include "core/baseHTMLcontrol.php";
require_once "core/grab_globals.inc.php";
include "core/config.inc.php";
include "core/pagenavigation.php";
include "core/dbsys.inc";
include "core/functions.inc";
include "core/fu_auth.inc";
include "core/dbmodule.php";
include "core/sclass.php";
include "core/common.php";
$database = new dbmodule($db_host, $db_login, $db_password, $db_database);
$aut = getAuthorised();
print_header(array($title_scots, _("Error")), "", $aut[1]);
?>
<h3 style="text-align: center;padding-left: 20px"><?php echo _("Access is denied because you do not have permission."); ?></h3>
<?php
print_footer();
?>