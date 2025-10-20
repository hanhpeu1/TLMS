<?php

include "group.processor.php";
include "../includes/function_database.php";
$groupID         = mysql_real_escape_string(trim($_REQUEST['id']));
$require_teacher = mysql_real_escape_string(trim($_REQUEST['require_teacher']));
$now             = date('Y-m-d H:i:s');
group_edit::pageload();
$ds = $database->excute_query_return_array_list("SELECT * FROM observation_teacher  WHERE group_id = '$groupID' and status =1");

?>
<link type="text/css" rel="stylesheet" href="../core/fu.css"/>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<link type="text/css" rel="stylesheet" href="../core/fu.css"/>
<link type="text/css" rel="stylesheet" href="../core/scots.css"/>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet'
      integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin=anonymous'>
<script src='https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js'
        integrity='sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p'
        crossorigin='anonymous'></script>
<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js'
        integrity='sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF'
        crossorigin='anonymous'></script>
<script>
    $(document).ready(function () {
        $("#teacher_name").autocomplete({
            source: 'searchTeacher.php?campusID=<?php echo $_REQUEST['campusID'] ?>',
            select: function (event, ui) {
                document.getElementById("teacher_name").value = ui.item.full_name;
                document.getElementById("teacher_login").value = ui.item.id;
            }
        });
    });
</script>
<script type="text/javascript">
    function openpage(url) {
        window.open(url, "New", "location: yes, status=no, menubar=yes , resizable=yes,scrollbars=yes, copyhistory=yes, width=800, height=600");
    }

    function add_member() {
        var teacher_login = document.getElementById("teacher_login").value;
        if (teacher_login == "") {
            alert("<?php echo _("Teacher Invalid!"); ?>");
            document.getElementById("teacher_login").focus();
            return;
        }
        document.add_member_form.submit();
    }

    function remove_group_member(groupid, member_login) {
        var form = document.member_group;
        form.id.value = groupid;
        form.member_id.value = member_login;
        form.action.value = "remove_group_member";
        form.submit();
    }
</script>
<div id="member_list" style="height: 300">
    <?php echo _("Class has ") . " <font color='green'>" . count($ds) . "</font> " . _(" observation."); ?>
    <br>
    <?php echo $msg; ?>
    <table class="sortable table table-striped" id="member_list" name="member_list">
        <thead>
        <tr>
            <th style="width:5%"><?php echo _("#"); ?></th>
            <th style="width:15%"><?php echo _("Teacher"); ?></th>
            <th style="width:15%"><?php echo _("Observation Template"); ?></th>
            <th style="width:10%"><?php echo _("<?php echo $title_observation_date_observed; ?>"); ?></th>
            <th style="width:10%"><?php echo _("Total Score"); ?></th>
            <th style="width:10%"><?php echo _("Actual Score"); ?></th>
            <th style="width:10%"><?php echo _("Ranking"); ?></th>
            <th style="width:5%"><?php echo _("Action"); ?></th>
        </tr>
        </thead>
        <tbody>
        <form action="member_tab.php" name="member_group" method="get">
            <?php

            for ($i = 0; $i < count($ds); $i++) {
                $obj = &$ds[$i];
                $link = "view_teacher_observation.php?id=" . $obj->id;
                if ($obj->version == 2) {
                    $link = "view_teacher_observation_new.php?id=" . $obj->id;
                } elseif ($obj->version == 3) {
                    $link = "view_teacher_observation_new_2024.php?id=" . $obj->id;
                } elseif ($obj->version == 4) {
                    $link = "view_teacher_observation_new_2025.php?id=" . $obj->id;
                }
                ?>
                ?>
                <tr>
                    <td><?php echo($i + 1); ?></td>
                    <td><?php echo $obj->teacher_login; ?></td>
                    <td><?php echo ($obj->observation_template == 1 ? "Offline" : "Online") ?></td>
                    <td><?php echo $obj->date_observed; ?></td>
                    <td><?php echo $obj->total_score; ?></td>
                    <td><?php echo $obj->actual_score; ?></td>
                    <td><?php echo $obj->ranking . " "; ?>
                        <svg style="color:#d3b06c" class="svg-inline--fa fa-star fa-w-18" aria-hidden="true"
                             focusable="false" data-prefix="fas"
                             data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                             data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                    </td>
                    <td>
                        <a target="_blank"
                           href="<?php echo  $link; ?>">
                            Detail 123</a>
                    </td>
                </tr>
                <?php
            }
            ?>
        </form>
        </tbody>
    </table>
    <script type="text/javascript">
        self.parent.document.getElementById("tabpanel").height = document.getElementById("member_list").offsetHeight + 50;
        self.parent.document.getElementById("tabpanel").scrolling = "no";
    </script>
