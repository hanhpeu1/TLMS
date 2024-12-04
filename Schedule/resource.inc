<?php

include_once $_SERVER["DOCUMENT_ROOT"] . '/core/config.inc.php';
include_once $doc_root . "/core/baseHTMLcontrol.php";
include_once $doc_root . "/core/grab_globals.inc.php";
include_once $doc_root . "/core/pagenavigation.php";
include_once $doc_root . "/core/dbsys.inc";
include_once $doc_root . "/core/functions.inc";
include_once $doc_root . "/core/fu_auth.inc";
include_once $doc_root . "/core/dbmodule.php";
include_once $doc_root . "/core/sclass.php";
include_once $doc_root . "/core/common.php";
$database = new dbmodule($db_host, $db_login, $db_password, $db_database);
?>