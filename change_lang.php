<?php
include "core/config.inc.php";
include "core/functions.inc";
require_once "core/grab_globals.inc.php";
include "core/dbsys.inc";
include "core/fu_auth.inc";
$lang = strtolower(get_form_var("lang", "string"));
$aut  = getAuthorised();

if ($lang == 'en')
    $_SESSION["lang"] = 'en';
else
    $_SESSION["lang"] = 'vi';

switch ($aut[0]) {
    case 1://admin
        header("Location: index_admin.php");
        break;
    case 2:////teacher
        header("Location: index_teacher.php");
        break;
    default :
        header("Location: login.php");
        break;
}
?>
