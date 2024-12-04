<?php

require_once "../core/grab_globals.inc.php";
include "../core/functions.inc";
$filename = 'export.csv';
$table = get_form_var('table', 'string');
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Length: " . strlen($table));
// Output to browser with appropriate mime type, you choose ;)
header("Content-type: text/x-csv");
//header("Content-type: text/csv");
//header("Content-type: application/csv");
header("Content-Disposition: attachment; filename=$filename");
echo str_replace("|", "\n", $table);
exit;
?>