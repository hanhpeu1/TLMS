<?php
include "group.processor.php";
if (!checkPermission("group_view_list")) {
    header("Location: ../access_tab_denied.php");
    exit;
}
group_list::pageload();
echo $msg;
?>
<link rel='StyleSheet' href='<?php echo $url_base ?>/core/fu.css' type='text/css'>
<div style="float:left;font-size: 12px">
    <form method="post" name="group" action="group_tab.php?course_id=<?php echo $_REQUEST['course_id']; ?>">
        <?php
        for ($i = 0, $n = count($ds); $i < $n; $i++) {
            $obj = &$ds[$i];
            if ($obj->id == $_REQUEST['id']) {
                continue;
            }
            ?>
            <div style="float: left; width: 150px; border-bottom: 1px solid #ccc;border-right: 1px solid #ccc;  padding: 6px; ">
                <a href="group_add.php?id=<?php echo $obj->id ?>" target="_parent"><?php echo htmlspecialchars($obj->group_name) ?></a> (<?php echo $obj->number_student ?>)
            </div>
            <?php
        }
        ?>
    </form>

</div>
<?php
print_blank_footer();
?>