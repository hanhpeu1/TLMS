<?php
include "log.processor.php";
$aut = getAuthorised();
//  print_header(array("SCOTS", 'Lịch sử  '), 'sortable', $aut[1]);
$database = new dbmodule($db_host, $db_login, $db_password, $db_database);
$aut      = getAuthorised();
print_blank_header_1(array("SCOTS", 'User', 'List'), 'sortable', $aut[1]);
header('Content-type: text/html; charset=UTF-8');
if ($aut[0] == 1) { // 'ro' can read only their info; they may see student/staff separately
    log_list::pageload();
    ?>
    <div id="log_div">
        <style>
            th * {
                color: white !important;
            }
        </style>
        </h2>
        <center style="overflow: scroll;height: 230px;">
            <?php
            echo _("Found") . " <font color='red'>" . $total_number . "</font> " . _("log(s)");
            ?>
            <table id='display' class='sortable table table-striped' >
                <thead>
                <tr>
                    <th>Actor</th>
                    <th>Time</th>
                    <th>Action</th>
                    <th>Object</th>
                    <th>Group name</th>
                    <th>Subject code</th>
                    <th>Description</th>
                </tr>
                </thead>
                <tbody>
                <?php
                for ($i = 0, $n = count($ds); $i < $n; $i++) {
                    $obj = &$ds[$i];
                    ?>
                    <tr>
                        <td valign="top"> <?php echo $obj->actor ?></td>
                        <td valign="top"> <?php echo $obj->log_time ?></td>
                        <td valign="top"> <?php echo $obj->action ?> </td>
                        <?php
                        if ($obj->object_name == 'group') {
                            $group_id     = mysql_real_escape_string($obj->object_id);
                            $sql          = 'SELECT group_name, psubject_code from fu_group WHERE id = ' . $group_id;
                            $result       = $database->excute_query_return_record($sql);
                            $group_name   = $result['group_name'];
                            $subject_code = $result['psubject_code'];
                            ?>
                            <td valign="top"><a
                                        href='../group/group_add.php?id=<?php echo $obj->object_id; ?>'><?php echo htmlspecialchars($obj->object_name . " (" . $obj->object_id . ")"); ?></a>
                            </td>
                            <td><?php echo $group_name; ?></td>
                            <td><?php echo $subject_code; ?></td>
                            <?php
                        } else {
                            ?>
                            <td valign="top"> <?php echo htmlspecialchars($obj->object_name . " (" . $obj->object_id . ")") ?></td>
                            <td>N/A</td>
                            <td>N/A</td>
                            <?php
                        }
                        ?>
                        <td valign="top"> <?php echo $obj->description ?></td>

                    </tr>
                <?php } ?>
                <tr>
                    <td colspan="9">
                        <? echo $objpagenav->writePagesLinks(common::refineParamenter("", "log_showlist.php"));
                        echo " (" . _("total" . " " . $total_number . " " . _("records") . ")") ?>
                    </td>
                </tr>
                </tbody>
            </table>
        </center>
        <?php
        } elseif ($aut[0] == 10 or $aut[0] == 4 or $aut[0] == 2 or $aut[0] == 8 or $aut[0] == 7) {
            //header("Location: transcript.php");
        } else {
            header("Location: ../access_denied.php");
        }
        ?>
    </div>
    <script type="text/javascript">
        self.parent.document.getElementById("tabs-history").height = document.getElementById("log_div").offsetHeight + 50;
        self.parent.document.getElementById("tabpanel_history").height = document.getElementById("log_div").offsetHeight + 50;
        self.parent.document.getElementById("tabpanel_history").scrolling = "auto";

    </script>
<?php
//print_footer();
?>