

<?php

include "group.processor.php";
$aut        = getAuthorised();
$menu_array = array("../index.php", "../group/group_showlist.php");
print_header(array($title_scots, $title_class, $title_add), 'sortable', $aut[1]);
checkPermissionAndExit("group_add");
$groupID = mysql_real_escape_string(trim($_REQUEST['id']));
$now     = date('Y-m-d H:i:s');
group_edit::pageload();
$sql       = "SELECT * FROM `fu_group` where id = '$groupID' ";
$groupInfo = $database->excute_query_return_record($sql);
$obj_group = (object)$groupInfo;
$ds        = $database->excute_query_return_array_list("SELECT * FROM fu_user u inner join fu_group_teacher g on u.user_login=g.teacher_login WHERE g.groupid = '$groupID'");
$taList    = $database->excute_query_return_array_list("SELECT * FROM fu_user u inner join fu_group_ta g on u.user_login=g.ta_login WHERE g.groupid = '$groupID'");
?>
    <div class="title-title">
        <div id="content-show-noti">You haven't finished creating the new class.</div>
        <div class="icon">
            <ul>
                <li>
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas"
                         data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                         data-fa-i2svg="">
                        <path fill="currentColor"
                              d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                    <!-- <i class="fas fa-star"></i> -->
                </li>
                <li>
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas"
                         data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                         data-fa-i2svg="">
                        <path fill="currentColor"
                              d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                    <!-- <i class="fas fa-star"></i> -->
                </li>
                <li class="li-center">
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas"
                         data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                         data-fa-i2svg="">
                        <path fill="currentColor"
                              d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                    <!-- <i class="fas fa-star"></i> -->
                </li>
                <li>
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas"
                         data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                         data-fa-i2svg="">
                        <path fill="currentColor"
                              d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                    <!-- <i class="fas fa-star"></i> -->
                </li>
                <li>
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas"
                         data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                         data-fa-i2svg="">
                        <path fill="currentColor"
                              d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                    <!-- <i class="fas fa-star"></i> -->
                </li>
            </ul>
        </div>
        <h2 class="title-primary"><?php echo $title_class_info_add_teacher;?></h2>
        <h5 class="title-noti"><?php echo $title_warning_create_class; ?></h5>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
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
                source: 'searchTeacher.php?campusID=<?php echo $obj_group->campus_id ?>',
                select: function (event, ui) {
                    document.getElementById("teacher_name").value = ui.item.full_name;
                    document.getElementById("teacher_login").value = ui.item.id;
                }
            });

            $("#ta_name").autocomplete({
                source: 'search_teaching_assistant.php?campusID=<?php echo $obj_group->campus_id ?>',
                select: function (event, ui) {
                    document.getElementById("ta_name").value = ui.item.full_name;
                    document.getElementById("ta_login").value = ui.item.id;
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

        function add_ta() {
            var ta_login = document.getElementById("ta_login").value;
            if (ta_login == "") {
                alert("<?php echo _("TA Invalid!"); ?>");
                document.getElementById("ta_login").focus();
                return;
            }
            document.add_ta_form.submit();
        }

        function remove_group_member(groupid, member_login) {
            var form = document.member_group;
            form.id.value = groupid;
            form.member_id.value = member_login;
            form.action.value = "remove_group_member";
            form.submit();
        }

        function doNext(groupid, countTeacher) {
            if (countTeacher < 1) {
                alert("<?php echo _("Please Input Teacher "); ?>");
                return;
            }
            window.location.href = "add_step4.php?id=" + groupid;
        }

        function doPre(groupid) {
            window.location.href = "add_step2.php?id=" + groupid;
        }
        $(".hover-show-noti").hover(function(){
            $("#content-show-noti").show()
        },function(){
            $("#content-show-noti").hide()
        });
    </script>

    <form name="add_member_form" method="post" action="add_step3.php?id=<?php echo $_REQUEST['id'] ?>"
          class="form_add needs-validation">
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label"><?php echo $tile_please_teacher ?></label>
            <div class="col-sm-6">
                <input class='form-control' type="text" name="teacher_name" id="teacher_name"/>
                <input type="hidden" name="teacher_login" id="teacher_login"/>

                <input type="hidden" value="doadd" name="action"/>
                <input type="hidden" value="<?php echo $_REQUEST['id'] ?>" name="group_id"/>
            </div>
            <div class="col-sm-3">
                <input class="form-btn-link-add" type="button" name="btnAddMember" value="<?php echo $title_add; ?>"
                       onclick="add_member(<?php echo $_REQUEST['id'] ?>);" id="check"/>
            </div>
        </div>
    </form>
    <form name="add_ta_form" method="post" action="add_step3.php?id=<?php echo $groupID ?>" class="form_add needs-validation">
        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label"><?php echo _("Please choose TA"); ?></label>
            <div class="col-sm-6">
                <input class="form-control" type="text" name="ta_name" id="ta_name"/>
                <input type="hidden" name="ta_login" id="ta_login"/>
                <input type="hidden" value="doadd_ta" name="action"/>
                <input type="hidden" value="<?php echo $groupID ?>" name="group_id"/>
            </div>
            <div class="col-sm-3">
                <input class="form-btn-link-add"
                       type="button" value="<?php echo $title_add ?>"
                       onclick="add_ta(<?php echo $_REQUEST['id'] ?>);" id="check" />
            </div>
        </div>
    </form>
<?php echo _("Class has ") . " <font color='green'>" . count($ds) . "</font> " . _(" teacher."); ?>
    <br>
<?php echo $msg; ?>
    <table class="table table-striped" id="member_list" name="member_list">
        <thead>
        <tr>
            <th style="width:5%; color:white"><?php echo $title_no; ?></th>
            <th style="width:15%; color:white"><?php echo $title_user_login; ?></th>
            <th style="width:15%; color:white"><?php echo $title_user_full_name; ?></th>
            <th style="width:10%; color:white"><?php echo $title_date_join_class; ?></th>
            <th style="width:5%; color:white"><?php echo $title_action; ?></th>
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
                                <?php echo $title_delete;?></a>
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

    <h4><?php echo _("TAs in class"); ?></h4>
<?php echo _("Class has ") . " <font color='green'>" . count($taList) . "</font> " . _(" TA."); ?>
    <br>
    <table class="table table-striped">
        <thead>
        <tr>
            <th style="width:5%; color:white"><?php echo $title_no; ?></th>
            <th style="width:15%; color:white" ><?php echo $title_user_login; ?></th>
            <th style="width:15%; color:white"><?php echo $title_user_full_name; ?></th>
            <th style="width:10%; color:white"><?php echo $title_date_join_class; ?></th>
            <th style="width:5%; color:white"><?php echo $title_action; ?></th>
        </tr>
        </thead>
        <tbody>
        <?php
        for ($i = 0; $i < count($taList); $i++) {
            $ta = &$taList[$i]; // Lấy từng phần tử TA trong mảng
            ?>
            <tr>
                <td><?php echo ($i + 1); ?></td>
                <td><?php echo $ta->user_login; ?></td>
                <td><?php echo $ta->user_surname . ' ' . $ta->user_middlename . ' ' . $ta->user_givenname; ?></td>
                <td><?php echo common::ConvertDateNguoc($ta->date); ?></td>
                <td>
                    <?php
                    if (checkPermission("group_add_teacher")) {
                        ?>
                        <a onclick="return confirm('Are you sure you want to remove this TA from the class?');"
                           href="javascript:openpage('delete_ta_group.php?groupid=<?php echo $ta->groupid; ?>&ta_login=<?php echo $ta->user_login; ?>')">
                            <?php echo $title_delete; ?>
                        </a>
                        <?php
                    }
                    ?>
                </td>
            </tr>
            <?php
        }
        ?>

        </tbody>
    </table>
<form name=""  class="form_add needs-validation">
    <input type="hidden" name="action" value="confirmClass"/>
    <div class="mb-3 row">
        <div class="col-sm-3">
        </div>
        <div class="col-sm-3">
            <input class="form-btn-link-add" name='save' type='button' value='<?php echo $title_pre; ?>'
                   onclick="doPre(<?php echo $groupID; ?>)" style="width: 100px; display: block; align-content: center">
        </div>
        <div class="col-sm-3">
            <input class="form-btn-link-add"
                   name='save' type='button'
                   value='<?php echo $title_next; ?>'
                   onclick="doNext(<?php echo $groupID; ?>, <?php echo count($ds); ?>, <?php echo count($taList); ?>)"
                   style="width: 100px; display: block; align-content: center">
        </div>
        <div class="col-sm-3">
        </div>
    </div>
</form>
<?php

print_footer();
?>