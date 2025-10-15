<?php
include 'resource.inc';
$aut = getAuthorised();
if ($aut[0] == 0 || ($aut[0] == 3)) {
    echo _("You are not authorized to view this page");
    exit;
}
$groupid       = mysql_escape_string($_REQUEST['groupid']);
$ta_login = mysql_escape_string($_REQUEST['ta_login']);
$sql      = "delete from fu_group_ta  where ta_login ='$ta_login' and groupid='$groupid' ";
echo '<pre>'; print_r($sql); echo '</pre>';

$database->excute_non_query($sql);
$day = date("Y-m-d");

?>
<script type="text/javascript">
    setTimeout(function () {
        window.opener.parent.location.reload(true);
        self.close();
    }, 1000);
</script>