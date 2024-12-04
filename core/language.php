<?php

include_once "config.inc.php";

session_start();
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = "en";
}

if ($_SESSION['lang'] == "en") {
    include_once $doc_root . "/core/language/en.php";
} else {
//    include_once $doc_root . "/core/language/en.php";
    include_once $doc_root . "/core/language/vi.php";
}
?>