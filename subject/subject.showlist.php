<?php
include "subject.processor.php";
include "resource.inc";
$aut        = getAuthorised();
$menu_array = array("../index.php", "../subject/subject.showlist.php");
print_header(array($title_scots, $title_level, $title_list), 'sortable', $aut[1]);
checkPermissionAndExit("subject_view_list");
subject_list::pageload();
?>
    <style>
        .sortheader {
            color: white;
        }
    </style>
    <script type="text/javascript" src="../core/jquery-latest.js"></script>
    <script type="text/javascript" src="../core/jquery_autocomplete/jquery-ui-1.8.16.autocomplete.min.js"></script>
    <link rel="stylesheet" type="text/css" href="../core/jquery_autocomplete/jquery-ui-1.8.16.autocomplete.css"/>
    <script type="text/javascript">
        $().ready(function () {
            var availableTags = [
                <?php
                for ($e = 0; $e <= count($ds); $e++) {
                    echo '"' . $subject_code[$e] . '",';
                }
                ?>
            ];
            $("#svalue").autocomplete({
                source: availableTags
            });

            $("select#department").change(function () {
                document.filter.submit();
            });

            $("select#level").change(function () {
                document.filter.submit();
            });
        });

    </script>
    <script type="text/javascript">
        function dodelete(msg, id) {
            var form = document.subject_list;
            form.id.value = id;
            if (confirm(msg)) {
                dosubmit('dodelete');
            }
        }

        function dosubmit(action) {
            var form = document.subject_list;
            form.action.value = action;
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
            <h2 class="title-primary"><?php echo $title_level_list; ?></h2>
        </div>
        <p style="color:red;"><? if (!empty($msg)) echo $msg; ?></p>
        <p>
            <?php
            echo _("Total ") . " <font color='red'>" . $total_number . "</font> " . _("Level") . "<br>";
            ?>
        </p>
        <p>
            <?php if (checkPermission("subject_add")) { ?>
                <a class="btn-link-add" href='subject.add.php'
                   title='<?php echo $title_level_add_level; ?>'><?php echo $title_level_add_level; ?></a>
            <?php } ?>
        </p>

        <div id="filter">
            <?php $department = sql_query("SELECT * FROM $db_common_database.fu_department ORDER BY ord ASC");
            $aryDepartment    = array();
            $aryDepartmentInactive = array();
            ?>
            <form name="filter" action="subject.showlist.php" method="get" style="width: 95%">
                <div class="mt-5 mb-3 row">
                    <div class="col-sm-6">
                        <div class="row">
                            <label for="" class="col-sm-4 col-form-label"><?php echo $title_program; ?>:</label>
                            <div class="col-sm-8">

                                <select class='form-select' name="department" id="department">
                                    <option value="all">Please select</option>
                                    <?php for ($i = 0; ($row = sql_row_keyed($department, $i)); $i++) {
                                        $aryDepartment[$row['id']] = $row['department_code'];
                                        $aryDepartmentInactive[$row['id']] = $row['inactive'];
                                        ?>
                                        <option value="<?php echo $row['id'] ?>" <?php if (isset($_GET['department']) && $_GET['department'] == $row['id']) echo "selected"; ?>>
                                            <?php echo($row['department_code']) ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row">
                            <label for="" class="col-sm-4 col-form-label"><?php echo $title_search; ?>:</label>
                            <div class="col-sm-8">
                                <input class='form-control' type="text" name="svalue" id="svalue"/>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div><!--#filter-->
        <br/>

        <form action="subject.showlist.php" method="POST" name="subject_list" id="subject_list">
            <table class='sortable table table-striped' id='id'>
                <thead>
                <tr>
                    <th><?php echo $title_program; ?></th>
                    <th><?php echo $title_level; ?></th>
                    <th><?php echo $title_syllabus; ?></th>
                    <th><?php echo $title_action; ?></th>
                </tr>
                </thead>
                <tbody>
                <?php
                for ($i = 0, $n = count($ds); $i < $n; $i++) {
                    $obj = &$ds[$i];
                    ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($aryDepartment[$obj->department_id]) ?>
                            <?php if (isset($aryDepartmentInactive[$obj->department_id]) && $aryDepartmentInactive[$obj->department_id] == 1) { ?>
                                <span style="color: red; font-weight: bold; margin-left: 6px;">✗</span>
                            <?php } else { ?>
                                <span style="color: green; font-weight: bold; margin-left: 6px;">✓</span>
                            <?php } ?>
                        </td>
                        <td>
                            <a href="subject.add.php?id=<?php echo $obj->id ?>"><?php echo htmlspecialchars($obj->subject_name) ?></a>
                        </td>
                        <td><?php get_total_syllabus($obj->id) ?></td>
                        <td>
                            <?php
                            if (checkPermission("subject_delete")) {
                                ?>
                                <a href="subject.add.php?id=<?php echo $obj->id ?>"><?php echo $title_edit; ?> ||| </a>
                                <a href="javascript:dodelete('<?php echo _("Bạn có chắc muốn xóa?"); ?>',<?php echo $obj->id ?>)"><?php echo $title_delete; ?></a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            <input type="hidden" name="action" value="">
            <input type="hidden" name="id" value="">
        </form>
    </center>

<?php
echo $objpagenav->writePagesLinks("subject.showlist.php?search_value=$search_value");
echo " (" . _("total") . " " . $total_number . " " . _("records") . ")";
unset($res);

print_footer();
?>