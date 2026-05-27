<?php
include "campus.proccessor.php";
$aut = getAuthorised();
print_header(array($title_scots, $title_campus, $title_list), '', $aut[1]);
checkPermissionAndExit("view_campus");
if ($aut[0] == 1) {
    index::pageload();
    ?>
    <script type="text/javascript" src="../core/jquery-latest.js"></script>
    <script type="text/javascript" src="../core/jquery.maskedinput-1.2.2.min.js"></script>
    <script type="text/javascript">

        function dodelete(id) {
            if (!confirm("<?php echo _("Bạn có chắc?"); ?>")) {
                return;
            }
            var form = document.frm_room;
            form.action.value = "delete";
            form.id.value = id;
            form.submit();
        }

        function dosave() {
            var form = document.frm_room;
            form.action.value = "save";
            form.submit();
        }
    </script>
    <link type="text/css" rel="StyleSheet" href="../css/style.css"/>
    <form method="post" action="index.php" name="frm_room">
        <center>
            <? if (checkPermission("manage_campus")) { ?>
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
                    <h2 class="title-primary"><?php echo $title_campus_list; ?></h2>
                </div>
                <a class="btn-link-add" href="add.php"><?php echo $title_campus_add; ?></a><br/>
            <? } ?>
            <br/>
            <br/>

            <div class="<?php echo $msg != "" ? "notification_message" : "" ?>"><?php echo $msg ?></div>
        </center>
        <table class="table table-striped">
            <thead>
            <tr>
                <th><?php echo $title_campus_code; ?></th>
                <th><?php echo $title_campus_name; ?></th>
                <th><?php echo 'Vùng'; ?></th>
                <th><?php echo $title_phone; ?></th>
                <th><?php echo $title_mail; ?></th>
                <th><?php echo $title_address; ?></th>
                <th><?php echo $title_description; ?></th>
                <th><?php echo $title_action; ?></th>
            </tr>
            </thead>
            <tbody>
            <?php
            for ($i = 0; $i < count($campus_list); $i++) {
                $campus = $campus_list[$i];
                ?>
                <tr>
                    <td><?php echo $campus->campus_code ?></td>
                    <td><?php echo $campus->campus_name ?></td>
                    <td><?php echo $campus->region_name .' - '. $campus->region_code; ?></td>
                    <td><?php echo $campus->phone ?></td>
                    <td><?php echo $campus->email ?></td>
                    <td><?php echo $campus->address ?></td>
                    <td><?php echo $campus->description ?></td>

                    <td>
                        <? if (checkPermission("manage_campus")) { ?>
                            <a href="edit.php?id=<?php echo $campus->id ?>"><?php echo $title_edit; ?></a>
                            ||| <a href="javascript:dodelete(<?php echo $campus->id ?>)"><?php echo $title_delete; ?></a>
                        <? } ?>
                    </td>
                </tr>
                <?php
            }
            ?>
            </tbody>
        </table>
        <input type="hidden" name="action"/>
        <input type="hidden" name="id"/>
    </form>
    <?php
} else {
    echo _("You are not authorized to view this page");
}
print_footer();
?>