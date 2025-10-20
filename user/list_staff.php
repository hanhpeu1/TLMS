<?php
include_once "user.processor.php";
$database   = new dbmodule($db_host, $db_login, $db_password, $db_database);
$aut        = getAuthorised();
$menu_array = array("../index.php", "list_staff.php");
print_header(array($title_scots, $title_user_list_menu, $title_list), 'sortable', $aut[1]);
checkPermissionAndExit("user_view");
user_list::pageload();
?>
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
        <h2 class="title-primary"><?php echo $title_user_list; ?></h2>
    </div>
    <style>
        .zoom-mage {
            transition: transform .2s; /* Animation */
            width: 40px;
            height: 40px;
            margin: 0 auto;
        }

        .zoom-mage:hover {
            transform: scale(4); /* (150% zoom - Note: if the zoom is too large, it will go outside of the viewport) */
        }
    </style>
    <?php
    echo " <p>Total " . " <font color='red'>" . $total_number . "</font> " . " record.</p>";
    if (checkPermission("user_add")) { ?>
        <a href='add_staff.php' class="btn-link-add"
           title='<?php echo $title_user_add; ?>'><?php echo $title_user_add; ?></a><br/>
    <?php } ?>
    <script>
        function deActiveUser(user_login, is_delete) {
            if (!confirm('Bạn có chắc chắn thực thiện thao tác này không?')) {
                return false;
            }
            if (window.XMLHttpRequest) {// code for IE7+, Firefox, Chrome, Opera, Safari
                xmlhttp = new XMLHttpRequest();
            } else {// code for IE6, IE5
                xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
            }
            xmlhttp.onreadystatechange = function () {
                if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                    alert("Đã cập nhật thành công");
                    location.reload();
                }
            }
            xmlhttp.open("GET", "deactive.php?user_login=" + user_login + "&is_delete=" + is_delete, true);
            xmlhttp.send();
        }
    </script>
    <form method='get' action='list_staff.php' style="width: 95%">
        <div class="mt-5 mb-3 row">
            <?
            $userLogin = $_SESSION['UserName'];
            if ($checkPermissionConnectAllData) {
                $sql              = "SELECT a.id, a.campus_name FROM fu_campus a where a.is_deleted < 1 ";
                $dataCampusOfUser = $database->excute_query_return_array_list($sql);
            } else {
                $sql              = "SELECT a.id, a.campus_name FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.user_login='$userLogin' and a.is_deleted < 1 ";
                $dataCampusOfUser = $database->excute_query_return_array_list($sql);
            }
            ?>
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_campus; ?>: </label>
                    <div class="col-sm-8">
                        <?
                        echo "<select class='form-select' name='campus_id'  id='campus_id' onchange='this.form.submit();'><option value='' selected=selected>Select</option>";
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
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_user_type; ?>: </label>
                    <div class="col-sm-8">
                        <?php baseHTMLcontrol::genDropDownList("user_level", $user_level, $role->result, "name", "number", "onchange='this.form.submit();'", " class='form-select'", 1); ?>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_staff_type; ?>: </label>
                    <div class="col-sm-8">
                        <select class="form-select" name="staff_type" id="staff_type" onchange="this.form.submit();">
                            <option value="0" <?php echo $_REQUEST['staff_type'] == "0" ? "selected=selected" : "" ?>><?php echo _("Select"); ?></option>
                            <option value="1" <?php echo $_REQUEST['staff_type'] == "1" ? "selected=selected" : "" ?>>
                                AS
                            </option>
                            <option value="2" <?php echo $_REQUEST['staff_type'] == "2" ? "selected=selected" : "" ?>>
                                AF
                            </option>
                            <option value="3" <?php echo $_REQUEST['staff_type'] == "3" ? "selected=selected" : "" ?>>
                                CM
                            </option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_status; ?>: </label>
                    <div class="col-sm-8">
                        <select class="form-select" name="is_delete" id="is_delete" onchange="this.form.submit();">
                            <option value="" <?php echo $_REQUEST['is_delete'] == "" ? "selected=selected" : "" ?>><?php echo _("Select"); ?></option>
                            <option value="0" <?php echo $_REQUEST['is_delete'] == "0" ? "selected=selected" : "" ?>>
                                Activated
                            </option>
                            <option value="1" <?php echo $_REQUEST['is_delete'] == "1" ? "selected=selected" : "" ?>>
                                Deactivated
                            </option>
                        </select>
                    </div>
                </div>
            </div>
        </div>


        <div class="mt-5 mb-3 row">
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_search; ?>:</label>
                    <div class="col-sm-8">
                        <?php
                        $search_value = $_REQUEST['search_value'];
                        baseHTMLcontrol::genInputTextbox("search_value", $search_value, "", " class='form-control'"); ?>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <input class="form-btn-link-add" type="submit" value="<?php echo $title_search; ?>"/>
                <?php
                $level        = 1;
                $search_value = $_REQUEST['search_value'];
                ?>
                <a  href="export.php?user_level=<?php echo $level; ?>&search_value=<?php echo $search_value; ?>"
                   title='<?php echo $title_export_excel; ?>'><?php echo $title_export_excel; ?></a>
            </div>
        </div>
    </form>
    </br>
    </br>
    <table class='table table-striped' id='id'>
        <thead>
        <tr>
            <th><?php echo $title_user_type; ?></th>
            <th><?php echo $title_user_avatar; ?></th>
            <th><?php echo $title_user_login; ?></th>
            <th><?php echo " Mã User "; ?></th>
            <th><?php echo "Email"; ?></th>
            <th><?php echo $title_user_surname; ?></th>
            <th><?php echo $title_user_middle_name; ?></th>
            <th><?php echo $title_user_first_name; ?></th>
            <th><?php echo $title_user_phone; ?></th>
            <th class='unsortable'><?php echo $title_action; ?></th>
        </tr>
        </thead>
        <tbody>
        <?php
        for ($i = 0, $n = count($ds); $i < $n; $i++) {
            $obj = &$ds[$i];
            ?>
            <tr <?php if ($obj->is_delete == 1) {
                echo " style = 'color:red'";
            } ?>>
                <td><?php
                    if ($obj->user_level == 1) {
                        echo "Staff";
                        if ($obj->staff_type == 1) {
                            echo " (AS)";
                        }
                        if ($obj->staff_type == 2) {
                            echo " (AF)";
                        }
                        if ($obj->staff_type == 3) {
                            echo " (CM)";
                        }
                    } else if ($obj->user_level == 2) {
                        echo "Teacher";
                    }
                    else if ($obj->user_level == 3) {
                        echo "TA";
                    }?></td>
                <td>
                    <?php if (!empty($obj->user_image)) { ?>
                    <img src='<?php echo $obj->user_image; ?>' class='zoom-mage'/></td>
                <? } ?>
                </td>
                <td><?php echo $obj->user_login ?></td>
                <td><?php echo $obj->ma_nguoi_dung ?></td>
                <td><?php echo $obj->user_email ?></td>
                <td><?php echo htmlspecialchars($obj->user_surname) ?></td>
                <td><?php echo htmlspecialchars($obj->user_middlename) ?></td>
                <td><?php echo htmlspecialchars($obj->user_givenname) ?></td>
                <td><?php echo htmlspecialchars($obj->user_telephone) ?></td>
                <td>
                    <?php if (checkPermission("user_add")) { ?>
                        <a href='edit_staff.php?login=<?php echo $obj->user_login ?>'
                           title="<?php echo $title_edit; ?>"><?php echo $title_edit; ?> </a>
                    <?php } ?>
                    <?php if ($obj->is_delete == 0) { ?>
                        ||| <a href='#'
                               onclick="deActiveUser('<?php echo $obj->user_login; ?>', 1)"
                               title="<?php echo $title_deactive; ?>"><?php echo $title_deactive; ?></a>
                    <?php } else { ?>
                        ||| <a href='#'
                               onclick="deActiveUser('<?php echo $obj->user_login; ?>', 0)"
                               title="<?php echo $title_active; ?>"><?php echo $title_active; ?></a>
                    <?php } ?>

                    <?php if (checkPermission("user_delete")) { ?>

                        ||| <a href='delete.php?login=<?php echo $obj->user_login ?>'
                               title="<?php echo $title_delete; ?>"><?php echo $title_delete; ?></a>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
        <tr>
            <td colspan="9">
                <?php
                echo $objpagenav->writePagesLinks("list_staff.php?user_level=$user_level&search_value=$search_value");
                echo " (" . "total" . " " . $total_number . " " . "records" . ")";
                ?>
            </td>
        </tr>
        </tbody>
    </table>
</center>
<?php
unset($res);
print_footer();
?>
