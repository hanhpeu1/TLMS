<?php

$date = $_REQUEST["date"];
if ($date != "") {
    echo date("l", strtotime($date));
} else {
    echo "Invalid date";
}
?>
