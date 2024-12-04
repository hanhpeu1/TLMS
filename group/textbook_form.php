<link type="text/css" rel="stylesheet" href="../core/fu.css"/>
<link type="text/css" rel="stylesheet" href="../core/scots.css"/>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet'
      integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin=anonymous'>
<script src='https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js'
        integrity='sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p'
        crossorigin='anonymous'></script>
<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js'
        integrity='sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF'
        crossorigin='anonymous'></script>
<?php
include("resource.inc");
$UserName                      = $_SESSION['UserName'];
$syl_id                        = $_REQUEST['syllabus_id'];
$checkPermissionConnectAllData = checkPermission("conect_all_data");

$sql                     = "SELECT * FROM fu_user where user_login = '$UserName'";
$infoUser                = $database->excute_query_return_record($sql);
$user_level              = $infoUser['user_level'];
$statusViewLinkFile      = false;
$strsql                  = "Select disable_view_file_staff from t7_grade_syllabus where id='$syl_id'";
$disable_view_file_staff = $database->excute_query_get_one_result($strsql);
if ($user_level == 2 || ($user_level == 1 and ($checkPermissionConnectAllData || empty($disable_view_file_staff)))) {
    $statusViewLinkFile = true;
}
if ($_REQUEST['task'] == 3 || $_REQUEST['task'] == "3") {
    $syllabus_id          = mysql_real_escape_string($_REQUEST["syllabus_id"]);
    $sql                  = "SELECT * FROM $db_common_database.syllabus_document where syllabus_id = '$syllabus_id' order by document_order asc, id asc";
    $listSyllabusDocument = $database->excute_query_return_array_list($sql);
    ?>
    <form method='post' enctype='multipart/form-data' name="form_textbook" id="form_textbook">
        <div id="textbook">
            <div id="tabs-completed_course" align="left">
                <table class="sortable table table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th><?php echo $title_coursebook_name; ?></th>
                        <th><?php echo $title_order; ?></th>
                        <th><?php echo $title_file; ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $i = 0;
                    foreach ($listSyllabusDocument as $iSyllabusDocument) {
                        $link_file = $iSyllabusDocument->document_link != "" ? $iSyllabusDocument->document_link : ("../subject/document/" . $iSyllabusDocument->document_file);
                        ?>
                        <tr>
                            <td><?php echo ++$i; ?></td>
                            <td><?php echo $iSyllabusDocument->document_name; ?></td>
                            <td><?php echo $iSyllabusDocument->document_order; ?></td>
                            <td>
                                <? if ($statusViewLinkFile) { ?>
                                    <a href="<?php echo $link_file; ?>" target="_blank">Link Download</a>
                                <?php } ?>
                            </td>

                        </tr>
                    <?php } ?>
                    </tbody>
                </table>

            </div>
        </div>
    </form>
<?php } ?>

