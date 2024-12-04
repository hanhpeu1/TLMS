<?php
    include_once "../core/baseHTMLcontrol.php";
    include_once "../core/grab_globals.inc.php";
    include_once "../core/config.inc.php";
    include_once "../core/pagenavigation.php";
    include_once "../core/dbsys.inc";
    include_once "../core/functions.inc";
    include_once "../core/fu_auth.inc";
    include_once "../core/dbmodule.php";
    include_once "../core/sclass.php";
    include_once "../core/common.php";
    $database = new dbmodule($db_host, $db_login, $db_password, $db_database);
    include_once "../user/user_authorization.php";
   $disabled =  "" ;
?>