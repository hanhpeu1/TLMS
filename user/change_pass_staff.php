<?php
include "user.processor.php";
$aut        = getAuthorised();
$menu_array = array("../index.php", "list_staff.php");
print_header(array($title_scots, $title_user_list_menu, $title_user_change_pass), '', $aut[1]);
user_edit::pageload();
$login = get_form_var('login', 'string');
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>


    function dosubmit(action) {
        var form = document.change_pass_staff;
        var old_password = form.old_password.value;
        var new_password = form.new_password.value;
        var confirm_new_password = form.confirm_new_password.value;

        if (old_password == "") {
            alert("You must enter Current Password!!!");
            form.old_password.focus();
            return false;
        }

        if (new_password == "") {
            alert("You must enter New Password!!!");
            form.new_password.focus();
            return false;
        }

        if (confirm_new_password == "") {
            alert("You must enter Confirm New Password!!!");
            form.confirm_new_password.focus();
            return false;
        }


        if (confirm_new_password != new_password) {
            alert("Confirm New Password and New Password must be the same!!!");
            form.confirm_new_password.focus();
            return false;
        }

        form.action.value = action;
        form.submit();
    }
</script>
<style>
    .read_only {
        border: 1px solid #999999;
        background-color: #cccccc;
        color: #666666;
    }
</style>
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
    <h2 class="title-primary"><?php echo $title_user_change_pass; ?></h2>
    <h5 class="title-noti" style="color: red; font-size: 13px !important;">(You must change your password the first time you log in to the system.)</h5>
</div>
<div style="text-align:center">
    <strong style="font-size: 20px; color: #0e9042;"><?php echo $msg; ?></strong>
</div>
<form name="change_pass_staff" id="change_pass_staff" action='change_pass_staff.php' method='post'
      enctype="multipart/form-data"
      class="form_add needs-validation">
    <?
    $login    = $_SESSION['UserName'];
    $sql      = "select CONCAT(TRIM(user_surname),' ', TRIM(user_middlename),' ', TRIM(user_givenname)) as full_name,user_email from fu_user where user_login='$login' ";
    $userInfo = $database->excute_query_return_record($sql);
    ?>
    <div class="mb-3 row">
        <label for="" class="col-sm-3 col-form-label"><?php echo $title_user_full_name; ?></label>
        <div class="col-sm-9">
            <? echo $userInfo['full_name']; ?>
        </div>
    </div>
    <div class="mb-3 row">
        <label for="" class="col-sm-3 col-form-label"><?php echo $title_user_email; ?></label>
        <div class="col-sm-9">
            <? echo $userInfo['user_email']; ?>
        </div>
    </div>

    <div class="mb-3 row">
        <label for="" class="col-sm-3 col-form-label"><?php echo $title_user_old_pass; ?></label>
        <div class="col-sm-9">
            <input type="password" name="old_password" id="old_password" class='form-control'/>
        </div>
    </div>

    <div class="mb-3 row">
        <label for="" class="col-sm-3 col-form-label"><?php echo $title_user_new_pass; ?></label>
        <div class="col-sm-9">
            <input type="password" name="new_password" id="new_password" class='form-control'/>
        </div>
    </div>

    <div class="mb-3 row">
        <label for="" class="col-sm-3 col-form-label"><?php echo $title_user_confirm_new_pass; ?></label>
        <div class="col-sm-9">
            <input type="password" name="confirm_new_password" id="confirm_new_password" class='form-control'/>
        </div>
    </div>

    <input type="hidden" name="action" value="">
    <input name='save' class="form-btn-link-add" type='button' value='<?php echo $title_save ?>'
           onclick="dosubmit('change_pass_staff')"/>
</form>

<?php
print_footer();
?>
