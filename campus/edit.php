<?php
include "campus.proccessor.php";
$aut = getAuthorised();
print_header(array($title_scots, $title_campus, $title_campus_menu_update), '', $aut[1]);
checkPermissionAndExit("manage_campus");
if ($aut[0] == 1) {
    campus_update::pageload();
    $id         = intval($_REQUEST['id']);
    $sql        = "select * from fu_campus where id='$id'";
    $campusInfo = $database->excute_query_return_record($sql);
    ?>
    <link type="text/css" rel="StyleSheet" href="../css/style.css"/>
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
        <h2 class="title-primary"><?php echo $title_campus_updated;?></h2>
    </div>
    <center>
        <div class="<?php echo $msg != "" ? "notification_message" : "" ?>"><?php echo $msg ?></div>
    </center>
    <form method="post" action="edit.php?id=<?php echo $id; ?>" name="frm_room" class="form_add">

        <div class="mb-3 row">
            <label for="" class="col-sm-2 col-form-label"><?php echo $title_campus_code; ?></label>
            <div class="col-sm-10">
                <input class="form-control" type="text" name="campus_code"
                       value="<?php echo $campusInfo['campus_code'] ?>" required/>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-2 col-form-label"><?php echo $title_campus_name; ?></label>
            <div class="col-sm-10">
                <input class="form-control" type="text" name="campus_name"
                       value="<?php echo $campusInfo['campus_name'] ?>" required/>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-2 col-form-label"><?php echo 'Vùng'; ?></label>
            <div class="col-sm-10">
                <select name="region_id" id="region_id" class="form-control">
                    <option value="">-- Chọn vùng --</option>

                    <?php
                    $selected_region_id = isset($_POST['region_id'])
                            ? $_POST['region_id']
                            : (isset($campusInfo['region_id']) ? $campusInfo['region_id'] : '');

                    if (!empty($region_list)) {
                        foreach ($region_list as $region) {
                            $selected = ($selected_region_id == $region->id) ? 'selected="selected"' : '';

                            echo '<option value="' . $region->id . '" ' . $selected . '>';
                            echo $region->region_name . ' - ' . $region->region_code;
                            echo '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="col-sm-2 col-form-label"><?php echo $title_phone; ?></label>
            <div class="col-sm-10">
                <input class="form-control" type="text" name="phone" value="<?php echo $campusInfo['phone'] ?>"/>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-2 col-form-label"><?php echo $title_mail; ?></label>
            <div class="col-sm-10">
                <input class="form-control" type="text" name="email" value="<?php echo $campusInfo['email'] ?>"/>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-2 col-form-label"><?php echo $title_address; ?></label>
            <div class="col-sm-10">
                <textarea class="form-control" name="address"
                          value="<?php echo $campusInfo['address']; ?>"/><?php echo $campusInfo['address']; ?></textarea>
            </div>
        </div>

        <div class="mb-3 row">
            <label for="" class="col-sm-2 col-form-label"><?php echo $title_description; ?></label>
            <div class="col-sm-10">
                <textarea class="form-control" name="description"
                          value="<?php echo $campusInfo['description']; ?>"/><?php echo $campusInfo['description']; ?></textarea>
            </div>
        </div>

        <input type="submit" class="form-btn-link-add" name="btnSave" value="<?php echo $title_save; ?>"/>
    </form>
    <?php
} else {
    echo _("You are not authorized to view this page");
}
print_footer();
?>