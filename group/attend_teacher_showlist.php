<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
include "attend_teacher.processor.php";
$menu_array = array("../index.php", "attend_teacher_showlist.php");
$aut        = getAuthorised();
print_header(array($title_scots, "VISIT CAMPUS REPORT", $title_list), 'sortable', $aut[1]);
checkPermissionAndExit("group_view_list");
attend_teacher_list::pageload();
echo $msg;
?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script>
        $(document).ready(function () {
            $("#teacher").autocomplete({
                source: 'searchTeacherLogin.php',
                select: function (event, ui) {
                    document.getElementById("teacher").value = ui.item.id;
                }
            });
        });

        $(document).ready(function () {
            $("#observer_login").autocomplete({
                source: 'observationSearchStaffLogin.php',
                select: function (event, ui) {
                    document.getElementById("observer_login").value = ui.item.id;
                }
            });
        });
        $(function () {
            $("#from_date").datepicker({
                dateFormat: "dd/mm/yy",
                changeMonth: true,
                changeYear: true, yearRange: "2010:2050"
            });
        });

        $(function () {
            $("#to_date").datepicker({
                dateFormat: "dd/mm/yy",
                changeMonth: true,
                changeYear: true, yearRange: "2010:2050"
            });
        });
    </script>
    <style>
        .sortheader {
            color: white;
        }
    </style>
    <script type="text/javascript">
        function dodelete(id) {
            var form = document.group_filter;
            form.id.value = id;
            if (confirm("<?php echo _("Bạn có chắc muốn xóa bản ghi này?"); ?>")) {
                form.action.value = "dodelete";
                form.submit();
            }
        }

        function dosearch() {
            var form = document.group_filter;
            form.submit();
        }

    </script>
    <center>
        <div class="title-title">
            <div class="icon">
                <ul>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 576 512" data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 576 512" data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li class="li-center">
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 576 512" data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 576 512" data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 576 512" data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                </ul>
            </div>
            <h2 class="title-primary"><?php echo "Manage Visit Campus Report"; ?></h2>
        </div>
        <?php
        echo _("Total ") . " <font color='red'>" . $total_number . "</font> " . _("record");
        ?>
        <p class="mt-3">
            <?php if (checkPermission("group_add")) { ?>
                <a class="btn-link-add" href='add_attend_teacher.php'
                   title='<?php echo "Add Visit Campus Report"; ?>'><?php echo "Add Visit Campus Report"; ?></a>
            <?php } ?>

        </p>
        <form method='get' name="group_filter" action='observation_showlist.php' style="width: 95%">
            <div class="mt-5 mb-3 row">
                <?php
                $userLogin = $_SESSION['UserName'];
                if ($checkPermissionConnectAllData) {
                    $sql              = "SELECT a.id, a.campus_name FROM fu_campus a where a.is_deleted < 1 ";
                    $dataCampusOfUser = $database->excute_query_return_array_list($sql);
                } else {
                    $sql              = "SELECT a.id, a.campus_name FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.user_login='$userLogin' and a.is_deleted < 1 ";
                    $dataCampusOfUser = $database->excute_query_return_array_list($sql);
                }

                $campusList = implode(",", $_SESSION['campus_code']);
                if ($checkPermissionConnectAllData) {
                    $sql       = "select user_surname,user_middlename,user_givenname,user_login from fu_user where  user_level=1 order by user_login asc";
                    $staffList = $database->excute_query_return_array_list($sql);
                } else {
                    $sql       = "select user_surname,user_middlename,user_givenname,user_login from fu_user where  user_level=1  and user_login in (SELECT b.user_login FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.campus_id IN ($campusList)) order by user_login asc";
                    $staffList = $database->excute_query_return_array_list($sql);
                }

                ?>
                <div class="col-sm-3">
                    <div class="row">
                        <label for="" class="col-sm-4 col-form-label"><?php echo $title_campus; ?>: </label>
                        <div class="col-sm-8">
                            <?
                            echo "<select class='form-select' name='campus_id'  id='campus_id' onchange='dosearch();'><option value='0' selected=selected >Select</option>";
                            foreach ($dataCampusOfUser as $key => $campusOfUser) {
                                echo "<option value='" . $campusOfUser->id . "' " . ($_REQUEST['campus_id'] == $campusOfUser->id ? "selected=selected" : "") . ">" . $campusOfUser->campus_name . "</option>";
                            }
                            echo "</select>";
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="row">
                        <?
                        $userLogin = $_SESSION['UserName'];
                        if ($checkPermissionConnectAllData) {
                            $sql       = "SELECT * FROM fu_group";
                            $dataGroup = $database->excute_query_return_array_list($sql);
                        } else {
                            $sql       = "SELECT * FROM fu_group where campus_id in (SELECT a.id, a.campus_name FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.user_login='$userLogin')";
                            $dataGroup = $database->excute_query_return_array_list($sql);
                        }
                        ?>
                        <label for="" class="col-sm-4 col-form-label"><?php echo $title_class_name; ?>: </label>
                        <div class="col-sm-8">
                            <?php
                            echo "<select class='form-select' name='group_id' id='group_id' onchange='dosearch();'>
                            <option value='' selected=selected >Select</option>";
                            foreach ($dataGroup as $key => $objGroup) {
                                echo "<option value='" . $objGroup->id . "' " . ($_REQUEST['group_id'] == $objGroup->id ? "selected=selected" : "") . ">" . $objGroup->group_name . "</option>";
                            }
                            echo "</select>";
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="row">
                        <label for="" class="col-sm-2 col-form-label"><?php echo $title_teacher; ?>: </label>
                        <div class="col-sm-7">
                            <input class='form-control' type="text" name="teacher" id="teacher"
                                   value="<?php echo $_REQUEST['teacher']; ?>"/>
                        </div>
                        <div class="col-sm-3">
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="row">
                        <div class="col-sm-3">
                            <input class="form-btn-link-add " type="submit" value="<?php echo $title_search; ?>"/>
                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" name="id" id="id">
            <input type="hidden" name="action" id="action">
            </div>
        </form>
        <br/>
        <br/>
        <table class='sortable table table-striped' id='id'>
            <thead>
            <tr>
                <th><?php echo $title_no; ?> </th>
                <th><?php echo "Teacher’s name"; ?></th>
                <th><?php echo "Class Name"; ?> </th>
                <th><?php echo $title_campus; ?></th>
                <th><?php echo "Level"; ?></th>
                <th><?php echo "Date Observed"; ?></th>
                <th><?php echo "Lesson"; ?></th>
                <th><?php echo "No of students"; ?></th>
                <th><?php echo "AF"; ?></th>
                <th><?php echo "AS"; ?></th>
                <th><?php echo $title_action; ?></th>
            </tr>
            </thead>
            <tbody>
            <form action="attend_teacher_showlist.php" method="POST">
                <?php

                $sql            = "SELECT id, campus_name FROM fu_campus where is_deleted < 1";
                $dataCampusList = $database->excute_query_return_array_list($sql);
                $aryCampus      = array();
                foreach ($dataCampusList as $iCampus) {
                    $aryCampus[$iCampus->id] = $iCampus->campus_name;
                }

                $sql          = "SELECT * FROM fu_user";
                $dataUserList = $database->excute_query_return_array_list($sql);
                $aryUser      = array();
                foreach ($dataUserList as $iUser) {
                    $aryUser[$iUser->user_login] = $iUser->user_surname . ' ' . $iUser->user_middlename . ' ' . $iUser->user_givenname;
                }

                $stt = 0;
                for ($i = 0, $n = count($ds); $i < $n; $i++) {
                    $obj = &$ds[$i];
                    ?>
                    <tr>
                        <td class="center"><?php echo ++$stt; ?></td>
                        <td><?php echo $obj->teacher_login . " (" . $aryUser[$obj->teacher_login] . ")"; ?></td>
                        <td>
                            <a href="group_add.php?id=<?php echo $obj->group_id; ?>&action_class=edit"><?php echo htmlspecialchars($obj->group_name) ?></a>
                        </td>
                        <td> <?php echo $aryCampus[$obj->campus_id]; ?></td>
                        <td> <?php echo "level"; ?></td>
                        <td><?php echo "Date Observed"; ?></td>
                        <td><?php echo "Lesson"; ?></td>
                        <td><?php echo "No of students"; ?></td>
                        <td><?php echo "AF"; ?></td>
                        <td><?php echo "AS"; ?></td>
                        <td style="text-align: center">
                            <?php
                            if (checkPermission("group_add")) {
                                ?>
                                <a href="add_attend_teacher.php?id=<?php echo $obj->id; ?>"><?php echo $title_edit; ?></a>
                                <?php
                            }
                            if (checkPermission("group_delete")) {
                                ?>
                                |||
                                <a href="javascript:dodelete(<?php echo $obj->id ?>)"><?php echo $title_delete; ?> </a>
                                <?php
                            }
                            ?>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </form>
            </tbody>
        </table>
    </center>


<?php

echo $objpagenav->writePagesLinks("attend_teacher_showlist.php?search_value=$search_value");
echo " (" . _("Total") . " " . $total_number . " " . _("Record") . ")";
print_footer();
?>