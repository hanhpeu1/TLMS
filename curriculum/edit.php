<?php

require_once "../core/grab_globals.inc.php";
include "../core/config.inc.php";
include "../core/dbsys.inc";
include "../core/functions.inc";
include "../core/fu_auth.inc";
include_once "../core/dbmodule.php";
include_once "../user/user_authorization.php";
include_once $doc_root . "/core/language.php";
checkPermissionAndExit("manage_curriculum");
$aut = getAuthorised();
print_header(array($title_scots, $title_pragram, $title_edit), '', $aut[1]);
?>
    <div class="title-title">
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
        <h2 class="title-primary"><? echo $title_curriculum_add_update_button;?></h2>
    </div>
<?php
if ($aut[0] == 1) {
    $id = get_form_var("id", "int");
    if (is_numeric($id)) {
        $id = sql_query1("select id from $db_common_database.fu_department where id=$id");
    }
    if ($id > 0) {
        if ($_POST['edit']) {
            $inactive = (isset($_POST['inactive']) && $_POST['inactive'] == '1') ? 1 : 0;
            $res = sql_query("update $db_common_database.fu_department set department_code='" . $_POST['department_code'] . "' , department_name='" . $_POST['department_name'] . "', ord ='" . $_POST['ord'] . "', inactive='" . $inactive . "' where id=$id");
            if ($res) {
                echo "<center><font color='green'>Update Program Success!</font></center>";
            } else {
                echo "<center><font color='red'>Update fail!</font></center>";
            }
        } else {
            // Form
            $res = sql_query("select * from $db_common_database.fu_department where id=$id");
            $row = sql_row_keyed($res, 0);
            ?>
            <form method="post" action="edit.php?id=<? echo $id; ?>" class="form_add">
                <div class="mb-3 row">
                    <label for="" class="col-sm-2 col-form-label"><?php echo $title_curriculum_code; ?></label>
                    <div class="col-sm-10">
                        <input class="form-control" type="text" name="department_code"
                               value="<?php echo $row['department_code'] ?>"
                               required/>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="" class="col-sm-2 col-form-label"><?php echo $title_curriculum_name; ?></label>
                    <div class="col-sm-10">
                        <input class="form-control" type="text" name="department_name"
                               value="<?php echo $row['department_name'] ?>"
                               required/>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="" class="col-sm-2 col-form-label"><?php echo $title_curriculum_order; ?></label>
                    <div class="col-sm-10">
                        <input class="form-control" type="text" name="ord" value="<?php echo $row['ord'] ?>"
                               required/>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="" class="col-sm-2 col-form-label">Status</label>
                    <div class="col-sm-10">
                        <label style="margin-right: 20px;">
                            <input type="radio" name="inactive" value="0" <?php echo ($row['inactive'] != '1') ? 'checked' : ''; ?>/>
                            Active
                        </label>
                        <label>
                            <input type="radio" name="inactive" value="1" <?php echo ($row['inactive'] == '1') ? 'checked' : ''; ?>/>
                            Inactive
                        </label>
                    </div>
                </div>

                <input type="submit" class="form-btn-link-add" name="edit" value="<?php echo $title_curriculum_save_button; ?>"/>
            </form>
            <?php
        }
    } else {
        echo "<p><font color='red'>Please <a href='index.php'>select a department</a> for edit!</font></p>";
    }
} else {
    echo "<h2>Access denied!</h2>";
}
print_footer();
?>