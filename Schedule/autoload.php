<?php

include_once $_SERVER["DOCUMENT_ROOT"] . '/core/config.inc.php';
spl_autoload_register(function ($class) {
    global $doc_root;
    $path = $doc_root . '/Schedule/' . $class . '.php';
    if (file_exists($path)) {
        include_once $path;
    }
});
