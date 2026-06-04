<?php
require_once "core/grab_globals.inc.php";
include "core/functions.inc";
include "core/config.inc.php";
include "core/dbsys.inc";
include "core/fu_auth.inc";
include "resource.inc";
include_once 'optimization/database_refine_cached_field.php';
$title_index_admin_Manage_Region ='Manage Region';
$aut = getAuthorised();
if ($aut[0] == 3) {
    header("Location: index_student.php");
}
print_header(array($title_scots), 'sortable', $aut[1]);
cache_activity_metadata();

$UserName       = $_SESSION['UserName'];
$sql            = "SELECT * FROM fu_user where user_login = '$UserName'";
$infoUser       = $database->excute_query_return_record($sql);
$is_change_pass = $infoUser['is_change_pass'];
if (empty($is_change_pass) && $_SESSION['log_type'] !== 'microsoft') {
    header("Location: user/change_pass_staff.php");
}
if ($aut[0] > 0) {
    ?>
    <script type="text/javascript" src="core/jquery_core/jquery-1.6.2.min.js"></script>
    <script type="text/javascript" src="core/jquery_core/jquery-1.5.2.min.js"></script>
    <script type="text/javascript" src="core/jquery_tab/jquery-ui-1.8.16.tab.min.js"></script>
    <link rel='StyleSheet' href="core/jquery_tab/jquery-ui-1.8.16.tab.css" type='text/css'>
    <style>
        .ui-widget-header {
            border: 1px solid #18477f !important;
            background: #18477f !important;
            color: #ffffff !important;
            font-weight: bold;
        }

        .not-ho {
            color: #cccccc;
        }

        .ui-state-active, .ui-widget-content .ui-state-active, .ui-widget-header .ui-state-active {
            border: 1px solid #808080 !important;
        }

        #wrapper {
            border: 1px #ccc solid;
            width: 98%;
            margin-left: 10px;
            margin-top: 50px;
            margin-bottom: 50px;
            padding: 10px;
            display: block;
            float: left;
            font-size: 14px;
            font-family: 'Trebuchet MS', Tahoma, Verdana, Arial, sans-serif;
            -moz-border-radius: 4px 4px 4px 4px;
            -webkit-border-radius: 4px 4px 4px 4px;
            -border-radius: 4px 4px 4px 4px;
        }

        #block_item {
            border: 1px #808080 solid;
            width: 350px;
            height: 310px;
            float: left;
            padding: 5px;
            margin: 5px;
            -moz-border-radius: 4px 4px 4px 4px;
            -webkit-border-radius: 4px 4px 4px 4px;
            -border-radius: 4px 4px 4px 4px;
        }

        #block_item table tr:hover {
            background-color: white !important;
        }

        .noborder tbody td {
            border: none;
        }

        a {
            text-transform: uppercase;
        }
    </style>
    <?php
    if (checkPermission("center_search")) {
        include "center_search.php";
    }
    ?>
    <center>
        <div id="wrapper">
            <center style="width:800px">
                <div id="block_item">
                    <table border="0" class="noborder">
                        <tr style="border-bottom: white">
                            <td style="text-align: center" width="50px" valign="top">
                                <img src="web_img/user_mng.png" height="50px" width="50px"/>
                            </td>
                            <td valign="top">
                                <ul>
                                    <?php if (checkPermission("view_campus")) { ?>
                                        <li>
                                            <a href="campus/index.php"><?php echo $title_index_admin_Manage_Campus; ?></a>
                                        </li>
                                    <?php } ?>
                                    <?php if (checkPermission("view_campus")) { ?>
                                        <li>
                                            <a href="region/index.php"><?php echo $title_index_admin_Manage_Region; ?></a>
                                        </li>
                                    <?php } ?>
                                    <?php if (checkPermission("user_view")) { ?>
                                        <li>
                                            <a href="user/list_staff.php"><?php echo $title_index_admin_Manage_User; ?></a>
                                        </li>
                                        <li>
                                            <a href="user/import_user.php"><?php echo "Import User"; ?></a>
                                        </li>
                                        <li>
                                            <a href="user/import_code_user.php"><?php echo "Import Code User"; ?></a>
                                        </li>
                                    <?php } ?>
                                    <li>
                                        <a href="user/change_pass_staff.php"><?php echo $title_index_admin_Manage_PassWord; ?></a>
                                    </li>

                                    <?php if (checkPermission("role_view_list")) { ?>
                                        <li>
                                            <a href='user/role_showlist.php'><?php echo $title_index_admin_Manage_Role; ?></a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </td>
                        </tr>
                    </table>
                </div>

                <div id="block_item">
                    <table border="0" class="noborder">
                        <tr style="border-bottom: white">

                            <td style="text-align: center" width="50px" valign="top"><img src="web_img/course.png"
                                                                                          height="50px"
                                                                                          width="50px"/>
                            </td>
                            <td valign="top">
                                <ul>
                                    <?php if (checkPermission("view_curriculum")) { ?>
                                        <li><a href="curriculum"><?php echo $title_index_admin_Manage_Program; ?></a>
                                        </li>
                                    <?php } ?>
                                    <?php if (checkPermission("subject_view_list")) { ?>
                                        <li><a href="subject"><?php echo $title_index_admin_View_Syllabus; ?></a>
                                        </li>
                                    <?php } ?>
                                    <?php if (checkPermission("group_view_list")) { ?>
                                        <li>
                                            <a href="subject/subject.showlist_public.php"><?php echo 'Public Syllabus'; ?></a>
                                        </li>
                                        <li>
                                            <a href="group/group_showlist.php"><?php echo $title_index_admin_Manage_Class; ?></a>
                                        </li>
                                        <li>
                                            <a href="group_escot/group_showlist.php"><?php echo $title_index_admin_Manage_Escots_Grade; ?></a>
                                        </li>
                                        <li>
                                            <a href="group/observation_showlist.php"><?php echo $title_index_admin_Manage_Quality; ?></a>
                                        </li>
                                        <li>
                                            <a href="group/observation_showlist_ta.php"><?php echo 'Manage TA Quality'; ?></a>
                                        </li>
                                        <li>
                                            <a href="group/attend_teacher_showlist.php"><?php echo "Visit Campus Report"; ?></a>
                                        </li>
                                        <li>
                                            <a href="user/list_teacher.php"><?php echo $title_index_admin_Manage_Profile; ?></a>
                                        </li>
                                        <li>
                                            <a href="notification/notification_showlist.php"><?php echo $title_index_admin_Manage_Notice; ?></a>
                                        </li>
                                        <li>
                                            <a href="notification/qa_showlist.php"><?php echo $title_index_admin_Manage_QA; ?></a>
                                        </li>
                                        <li>
                                            <a href="notification/add_resource_teacher.php"><?php echo $title_index_admin_Manage_Resources; ?></a>
                                        </li>

                                    <?php } ?>

                                </ul>
                            </td>
                        </tr>
                    </table>
                </div>
            </center>
        </div>
    </center>
    <?php
} else {
    echo _("You are not authorize to view this page");
}
print_footer();
?>