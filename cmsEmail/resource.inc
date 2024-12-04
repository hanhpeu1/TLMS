<?php

include "../core/baseHTMLcontrol.php";
require_once "../core/grab_globals.inc.php";
include "../core/config.inc.php";
include "../core/pagenavigation.php";
include "../core/dbsys.inc";
include "../core/functions.inc";
include "../core/fu_auth.inc";
include "../core/dbmodule.php";
include "../core/sclass.php";
include "../core/common.php";
$database = new dbmodule($db_host, $db_login, $db_password, $db_database);
include "../user/user_authorization.php";
?>