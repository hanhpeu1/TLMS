<?php
require_once "core/grab_globals.inc.php";
include "core/config.inc.php";
include "core/functions.inc";
include "core/fu_auth.inc";
session_destroy();
header("location: index.php");
?>
