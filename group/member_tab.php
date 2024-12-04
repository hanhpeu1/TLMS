<?php

include "group.processor.php";
include "../includes/function_database.php";
$groupID         = mysql_real_escape_string(trim($_REQUEST['id']));
$require_teacher = mysql_real_escape_string(trim($_REQUEST['require_teacher']));
$now             = date('Y-m-d H:i:s');
group_edit::pageload();
$ds = $database->excute_query_return_array_list("SELECT * FROM fu_user u inner join fu_group_teacher g on u.user_login=g.teacher_login WHERE g.groupid = '$groupID'");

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
    <?php echo _("Class has ") . " <font color='green'>" . count($ds) . "</font> " . _(" teacher."); ?>
    <br>
    <?php echo $msg; ?>
    <table class="sortable table table-striped" id="member_list" name="member_list">
        <thead>
        <tr>
            <th style="width:5%"><?php echo $title_no; ?></th>
            <th style="width:15%"><?php echo $title_user_login; ?></th>
            <th style="width:15%"><?php echo $title_user_full_name; ?></th>
            <th style="width:10%"><?php echo $title_date_join_class; ?></th>
            <th style="width:5%"><?php echo $title_action; ?></th>
        </tr>
        </thead>
        <tbody>
        <form action="member_tab.php" name="member_group" method="get">
            <input type="hidden" name="id" id="id"/>
            <input type="hidden" name="member_id" id="member_id"/>
            <input type="hidden" name="action" id="action">
            <?php

            for ($i = 0; $i < count($ds); $i++) {
                $user = &$ds[$i];
                ?>
                <tr>
                    <td><?php echo($i + 1); ?></td>
                    <td><?php echo $user->user_login; ?></td>
                    <td><?php echo $user->user_surname . ' ' . $user->user_middlename . ' ' . $user->user_givenname; ?></td>
                    <td><?php echo common::ConvertDateNguoc($user->date); ?></td>
                    <td>
                        <?php
                        if (checkPermission("group_add_teacher")) {
                            ?>
                            <a onclick="return confirm('Are you sure you want to remove this teacher from the class?');"
                               href="javascript:openpage('delete_teacher_group.php?groupid=<?php echo $user->groupid; ?>&teacher_login=<?php echo $user->teacher_login; ?>')">
                                <? echo $title_delete;?></a>
                            <?php
                        } ?>
                    </td>
                </tr>
                <?php
            }
            ?>
        </form>
        </tbody>
    </table>
    <?php
    if (checkPermission("group_add_teacher")) {
        ?>
        <div id="quick_add_member" style="width: 30%; display: inline-block; margin: 10px;">
            <form name="add_member_form" method="post" action="member_tab.php?id=<?php echo $_REQUEST['id'] ?>">
                <?php echo _("Please add the teacher:") ?>
                <br/>
                <input class='form-control' type="text" name="teacher_name" id="teacher_name"/>
                <input type="hidden" name="teacher_login" id="teacher_login"/>
                <br/>
                <input class="form-btn-link-add" type="button" name="btnAddMember" value="<?php echo $title_add ?>"
                       onclick="add_member(<?php echo $_REQUEST['id'] ?>);" id="check"/>
                <input type="hidden" value="doadd" name="action"/>
                <input type="hidden" value="<?php echo $_REQUEST['id'] ?>" name="group_id"/>
            </form>
        </div>
        <?php
    }
    ?>
    <script type="text/javascript">
        self.parent.document.getElementById("tabpanel").height = document.getElementById("member_list").offsetHeight + 50;
        self.parent.document.getElementById("tabpanel").scrolling = "no";
    </script>
