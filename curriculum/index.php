<?php
require_once "../core/grab_globals.inc.php";
include "../core/config.inc.php";
include "../core/dbsys.inc";
include "../core/functions.inc";
include "../core/fu_auth.inc";
include "../core/common.php";
include_once "../core/dbmodule.php";
include_once "../user/user_authorization.php";
include_once $doc_root . "/core/language.php";
checkPermissionAndExit("view_curriculum");
$aut = getAuthorised();
print_header(array($title_scots, $title_pragram, $title_list), '', $aut[1]);
if ($aut[0] == 0) {
    echo "<h2>Access denied!</h2>";
} else {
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
            <h2 class="title-primary"><? echo $title_curriculum; ?></h2>
            <?
            if (checkPermission("manage_curriculum")) {
                echo "<p><a  class='btn-link-add' href='add.php' title='Add a department'>$title_curriculum_add_new_button</a></p>\n";
            }
            ?>
        </div>
    </center>
    <?php

    $res = sql_query("select * from $db_common_database.fu_department order by ord asc");
    echo "<table  class='table table-striped'>\n<thead><tr>"
        . "<th>$title_curriculum_no</th>"
        . "<th>$title_curriculum_code</th>"
        . "<th>$title_curriculum_name</th>"
        . "<th>$title_curriculum_action</th>"
        . "</tr></thead><tbody>\n";
    for ($i = 0; ($row = sql_row_keyed($res, $i)); $i++) {
        $statusIcon = ($row['inactive'] == 1)
            ? " <span style='color: red; font-weight: bold; margin-left: 6px;'>&#10007;</span>"
            : " <span style='color: green; font-weight: bold; margin-left: 6px;'>&#10003;</span>";
        echo "<tr><td>" . htmlspecialchars($row['ord']) . " </td>";
        echo "<td>" . htmlspecialchars($row['department_code']) . $statusIcon . " </td>";
        echo "<td>" . htmlspecialchars($row['department_name']) . " </td>";
        if (checkPermission("manage_curriculum")) {
            echo "<td><a href = 'edit.php?id=" . $row['id'] . "'> $title_curriculum_action_edit</a> || <a href = 'delete.php?id=" . $row['id'] . "'> $title_curriculum_action_delete </a></td>";
        } else {
            echo "<td></td>";
        }
        echo "</tr>\n";
    }
    echo "</tbody></table>\n\n";
}
print_footer();
?>
