<?php
include 'resource.inc';
$aut = getAuthorised();
if ($aut[0] == 0 || ($aut[0] == 3)) {
    echo _("You are not authorized to view this page");
    exit;
}
$groupid       = mysql_escape_string($_REQUEST['groupid']);
$teacher_login = mysql_escape_string($_REQUEST['teacher_login']);
$sql           = "delete from fu_group_teacher  where teacher_login ='$teacher_login' and groupid='$groupid' ";
$database->excute_non_query($sql);
$day = date("Y-m-d");

?>
<script type="text/javascript">
    setTimeout(function () {
        window.opener.parent.location.reload(true);
        self.close();
    }, 1000);
</script> 