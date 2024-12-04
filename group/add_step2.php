<?php
include "group.processor.php";
$aut        = getAuthorised();
$menu_array = array("../index.php", "../group/group_showlist.php");
print_header(array($title_scots, $title_class, $title_add), 'sortable', $aut[1]);
$groupid = mysql_real_escape_string(trim($_REQUEST['id']));
checkPermissionAndExit("group_add");
group_edit::pageload();
echo $msg;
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
        <h2 class="title-primary"><?php echo $title_class_info_create; ?></h2>
        <h5 class="title-noti"><?php echo $title_warning_create_class; ?></h5>
    </div>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet'
          integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin=anonymous'>
    <script src='https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js'
            integrity='sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p'
            crossorigin='anonymous'></script>
    <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js'
            integrity='sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF'
            crossorigin='anonymous'></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script type="text/javascript">
        $(function () {
            $("#group_start_date").datepicker({
                dateFormat: "dd/mm/yy",
                changeMonth: true,
                changeYear: true, yearRange: "2010:2050"
            });

            $("#group_end_date").datepicker({
                dateFormat: "dd/mm/yy",
                changeMonth: true,
                changeYear: true, yearRange: "2010:2050"
            });
        });

        $(document).ready(function () {
            $("#academic_facilitator").autocomplete({
                source: 'searchStaffLogin.php?campusID=<?php echo $_REQUEST['campusID'] ?>',
                select: function (event, ui) {
                    document.getElementById("academic_facilitator").value = ui.item.full_name;
                    var user_login = ui.item.id;
                    if (user_login) {
                        $.ajax({
                            url: 'getUserInfo.php',
                            type: 'post',
                            data: {user_login: user_login},
                            dataType: 'json',
                            success: function (response) {
                                var user_telephone = response.user_telephone;
                                var user_email = response.user_email;
                                $("#academic_facilitator_email").val(user_email);
                                $("#academic_facilitator_phone").val(user_telephone);
                            }
                        });
                    }
                }
            });

            $("#academic_supervisor").autocomplete({
                source: 'searchStaffLogin.php?campusID=<?php echo $_REQUEST['campusID'] ?>',
                select: function (event, ui) {
                    document.getElementById("academic_supervisor").value = ui.item.full_name;
                    var user_login = ui.item.id;
                    if (user_login) {
                        $.ajax({
                            url: 'getUserInfo.php',
                            type: 'post',
                            data: {user_login: user_login},
                            dataType: 'json',
                            success: function (response) {
                                var user_telephone = response.user_telephone;
                                var user_email = response.user_email;
                                $("#academic_supervisor_email").val(user_email);
                                $("#academic_supervisor_phone").val(user_telephone);
                            }
                        });
                    }
                }
            });
        });
        $(".hover-show-noti").hover(function () {
            $("#content-show-noti").show()
        }, function () {
            $("#content-show-noti").hide()
        });
    </script>
    <script type="text/javascript">
        function dosubmit(action) {
            var form = document.group;
            var group_start_date = form.group_start_date.value;
            var group_end_date = form.group_end_date.value;
            var group_mode = form.group_mode.value;
            var academic_facilitator = form.academic_facilitator.value;
            var academic_supervisor = form.academic_supervisor.value;
            if (group_start_date == "") {
                alert("You must enter Start Date !!!");
                form.group_start_date.focus();
                return false;
            }

            if (group_end_date == "") {
                alert("You must enter Expected End Date !!!");
                form.group_end_date.focus();
                return false;
            }

            if (group_mode == "") {
                alert("You must enter Learning Mode !!!");
                form.group_mode.focus();
                return false;
            }

            if (academic_facilitator == "") {
                alert("You must enter Academic Facilitator (AF) !!!");
                form.academic_facilitator.focus();
                return false;
            }

            if (academic_supervisor == "") {
                alert("You must enter Academic Supervisor (AS)  !!!");
                form.academic_supervisor.focus();
                return false;
            }

            form.action.value = action;
            form.submit();
        }

    </script>
    <form name="group" method='post' class="form_add needs-validation">
        <?php
        $sql       = "SELECT * FROM `fu_group` where id = '$groupid' ";
        $groupInfo = $database->excute_query_return_record($sql);
        $obj_group = (object)$groupInfo;
        ?>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label"><? echo $title_start_date; ?> <span
                        style="color: red">*</span></label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="group_start_date" id="group_start_date"
                       value="<?php echo $obj_group->group_start_date ?>"
                       autocomplete="off" required/></td>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label"><? echo $title_expected_end_date; ?> <span style="color: red">*</span>
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="group_end_date" id="group_end_date"
                       value="<?php echo $obj_group->group_end_date ?>"
                       autocomplete="off" required/>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label"><? echo $title_class_status; ?></label>
            <div class="col-sm-9">
                <select class='form-select input-info' name="group_status"
                        id="group_status">
                    <option value="0" <?php if (isset($obj_group->group_status) && $obj_group->group_status == 0) echo "selected"; ?>>
                        On-going
                    </option>
                    <option value="1" <?php if (isset($obj_group->group_status) && $obj_group->group_status == 1) echo "selected"; ?>>
                        Closed
                    </option>
                </select>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label"><? echo $title_learning_mode; ?> <span
                        style="color: red">*</span></label>
            <div class="col-sm-9">
                <select class='form-select input-info' name="group_mode"
                        id="group_mode">
                    <option value="0" <?php if (isset($obj_group->group_mode) && $obj_group->group_mode == 0) echo "selected"; ?>>
                        Online
                    </option>
                    <option value="1" <?php if (isset($obj_group->group_mode) && $obj_group->group_mode == 1) echo "selected"; ?>>
                        Convert to Online
                    </option>
                    <option value="2" <?php if (isset($obj_group->group_mode) && $obj_group->group_mode == 2) echo "selected"; ?>>
                        Offline
                    </option>
                </select>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label"><? echo $title_numbers_of_student; ?></label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="group_num_of_student"
                       value="<?php echo $obj_group->group_num_of_student ?>"/>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <? echo $title_zoom_link1; ?>
            </label>
            <div class="col-sm-9">
                    <textarea rows="4" class='form-control input-info' type="text" name="zoom_link"
                              value="<?php echo $obj_group->zoom_link ?>"><?php echo $obj_group->zoom_link ?></textarea>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <? echo $title_zoom_id1; ?>
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="zoom_id"
                       value="<?php echo $obj_group->zoom_id ?>" autocomplete="off"/>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <? echo $title_zoom_pass1; ?>
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="zoom_password"
                       value="<?php echo $obj_group->zoom_password ?>"
                       autocomplete="off"/>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <? echo $title_zoom_link2; ?>
            </label>
            <div class="col-sm-9">
                    <textarea rows="4" class='form-control input-info' type="text" name="zoom_link2"
                              value="<?php echo $obj_group->zoom_link2 ?>"><?php echo $obj_group->zoom_link2 ?></textarea>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <? echo $title_zoom_id2; ?>
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="zoom_id2"
                       value="<?php echo $obj_group->zoom_id2 ?>" autocomplete="off"/>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <? echo $title_zoom_pass2; ?>
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="zoom_password2"
                       value="<?php echo $obj_group->zoom_password2 ?>"
                       autocomplete="off"/>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <? echo $title_academic_facilitator; ?> <span style="color: red">*</span> :
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="academic_facilitator"
                       id="academic_facilitator"
                       value="<?php echo $obj_group->academic_facilitator ?>" required/>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <? echo $title_af_mail; ?> :
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="academic_facilitator_email"
                       id="academic_facilitator_email"
                       value="<?php echo $obj_group->academic_facilitator_email ?>"/>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <? echo $title_af_phone; ?> :
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="academic_facilitator_phone"
                       id="academic_facilitator_phone"

                       value="<?php echo $obj_group->academic_facilitator_phone ?>"/>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <? echo $title_academic_supervisor; ?> <span style="color: red">*</span> :
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="academic_supervisor"
                       id="academic_supervisor"
                       value="<?php echo $obj_group->academic_supervisor ?>" required/>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <? echo $title_as_mail; ?> :
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="academic_supervisor_email"
                       id="academic_supervisor_email"

                       value="<?php echo $obj_group->academic_supervisor_email ?>"/>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label">
                <? echo $title_as_phone; ?> :
            </label>
            <div class="col-sm-9">
                <input class='form-control input-info' type="text" name="academic_supervisor_phone"
                       id="academic_supervisor_phone"

                       value="<?php echo $obj_group->academic_supervisor_phone ?>"/>
            </div>
        </div>

        <input type="hidden" name="groupid" value="<?php echo $groupid; ?>"/>
        <input type="hidden" name="action" value="update_class_info"/>
        <input type="hidden" name="isInsert" value="1">

        <div class="mb-3 row">
            <div class="col-sm-12">
                <input class="form-btn-link-add" name='save' type='button' value='<?php echo $title_next; ?>'
                       onclick="dosubmit('dosaveClassInfo')"
                       style="width: 100px; display: block; align-content: center;margin: 0 auto;">
            </div>
        </div>
    </form>
    <br><br>
    <link rel="stylesheet" type="text/css" href="../core/ddcolortabs.css"/>
<?php
print_footer();
?>