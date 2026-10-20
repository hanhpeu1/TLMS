<?php
include "plan_tab.processor.php";
$aut = getAuthorised();

if (!checkPermission("syllabus_create_plan") && $aut[0] != 2) {
    header("Location: ../access_tab_denied.php");
}
$groupdID = $_REQUEST['id'];
$syl_id = $_REQUEST['syllabus_id'];
//echo $syl_id; die;
$sql = "SELECT * FROM t7_syllabus_plan where syllabus_id = '$syl_id' order by course_session asc";
$dsSyllabusPlan = $database->excute_query_return_array_list($sql);
$checkPermissionConnectAllData = checkPermission("conect_all_data");
$additionalCondition = "";

//if (isset($aut[1]) && $aut[1] != 'hanhdv@scotsenglish.vn') {
//    $additionalCondition = " AND parent_id IS NULL";
//}
if ($checkPermissionConnectAllData) {
<<<<<<< HEAD
    $sql = "SELECT * FROM syllabus_plan_document where syllabus_id = '$syl_id' $additionalCondition order by document_order asc";
    $listSyllabusDocumentPlan = $database->excute_query_return_array_list($sql);
} else {
    $sql = "SELECT * FROM syllabus_plan_document where syllabus_id = '$syl_id' and is_ebook != 1 $additionalCondition order by document_order asc";
    $listSyllabusDocumentPlan = $database->excute_query_return_array_list($sql);
=======
    $sql                           = "SELECT * FROM syllabus_plan_document where syllabus_id = '$syl_id' AND parent_id IS NULL   order by document_order asc";
    $listSyllabusDocumentPlan      = $database->excute_query_return_array_list($sql);
} else {
    $sql                           = "SELECT * FROM syllabus_plan_document where syllabus_id = '$syl_id' and is_ebook != 1 AND parent_id IS NULL  order by document_order asc";
    $listSyllabusDocumentPlan      = $database->excute_query_return_array_list($sql);
>>>>>>> 808ca4de4f909b3dda49a5f174fd996b6c3814de
}

$i = 0;
$documentPlan = array();
foreach ($listSyllabusDocumentPlan as $iSyllabusDocumentPlan) {
    $link_file = $iSyllabusDocumentPlan->document_link != "" ? $iSyllabusDocumentPlan->document_link : ("../subject/document/" . $iSyllabusDocumentPlan->document_file);
    $documentPlan[$iSyllabusDocumentPlan->syllabus_plan_id . "_" . $iSyllabusDocumentPlan->document_type][$iSyllabusDocumentPlan->id]["name"] = $iSyllabusDocumentPlan->document_name;

    if ($iSyllabusDocumentPlan->is_convert == 1) {
        $link_file = ("../subject/document/" . $iSyllabusDocumentPlan->document_file);
    }
//    if ($iSyllabusDocumentPlan->is_convert == 2 && isset($aut[1]) && $aut[1] == 'hanhdv@scotsenglish.vn') {
    if ($iSyllabusDocumentPlan->is_convert == 2) {
        $link_file = ("../subject/document/" . $iSyllabusDocumentPlan->document_file_new);
        $documentPlan[$iSyllabusDocumentPlan->syllabus_plan_id . "_" . $iSyllabusDocumentPlan->document_type][$iSyllabusDocumentPlan->id]["name"] = $iSyllabusDocumentPlan->document_name_new;
    }
    $documentPlan[$iSyllabusDocumentPlan->syllabus_plan_id . "_" . $iSyllabusDocumentPlan->document_type][$iSyllabusDocumentPlan->id]["link"] = $link_file;
    $documentPlan[$iSyllabusDocumentPlan->syllabus_plan_id . "_" . $iSyllabusDocumentPlan->document_type][$iSyllabusDocumentPlan->id]["is_ebook"] = $iSyllabusDocumentPlan->is_ebook;
    $documentPlan[$iSyllabusDocumentPlan->syllabus_plan_id . "_" . $iSyllabusDocumentPlan->document_type][$iSyllabusDocumentPlan->id]["folder_ebook"] = $iSyllabusDocumentPlan->folder_ebook;
    $documentPlan[$iSyllabusDocumentPlan->syllabus_plan_id . "_" . $iSyllabusDocumentPlan->document_type][$iSyllabusDocumentPlan->id]["id"] = $iSyllabusDocumentPlan->id;
    $documentPlan[$iSyllabusDocumentPlan->syllabus_plan_id . "_" . $iSyllabusDocumentPlan->document_type][$iSyllabusDocumentPlan->id]["is_convert"] = $iSyllabusDocumentPlan->is_convert;
    $documentPlan[$iSyllabusDocumentPlan->syllabus_plan_id . "_" . $iSyllabusDocumentPlan->document_type][$iSyllabusDocumentPlan->id]["is_convert_ispring"] = $iSyllabusDocumentPlan->is_convert_ispring;
}

$UserName = $_SESSION['UserName'];
$checkPermissionConnectAllData = checkPermission("conect_all_data");

$sql = "SELECT * FROM fu_user where user_login = '$UserName'";
$infoUser = $database->excute_query_return_record($sql);
$user_level = $infoUser['user_level'];
$statusViewLinkFile = false;
$strsql = "Select disable_view_file_staff from t7_grade_syllabus where id='$syl_id'";
$disable_view_file_staff = $database->excute_query_get_one_result($strsql);
if ($user_level == 2 || ($user_level == 1 and ($checkPermissionConnectAllData || empty($disable_view_file_staff)))) {
    $statusViewLinkFile = true;
}
?>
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
<script type="text/javascript" src="../core/jquery-latest.js"></script>
<link rel="stylesheet" href="../core/jquery.autocomplete.css" type="text/css"/>
<script type="text/javascript" src="../core/jquery.autocomplete.js"></script>
<script type="text/javascript" src="../core/jquery.maskedinput-1.2.2.min.js"></script>
<style type="text/css">
    #divEditPlan {
        visibility: visible;
        height: "auto";
    }

    table {
        width: 100%;
    }

    td {
        border: 1px solid #c7d5d4;
    }

    .column-default {
        min-width: 150px;
    }

    .column-des {
        min-width: 200px !important;
    }

    .column-small {
        min-width: 40px;
    }

    .column-small-1 {
        min-width: 100px;
    }

    .same {
        color: black;
        font-weight: bold;
    }

    input[type=text], textarea {
        -webkit-transition: all 0.30s ease-in-out;
        -moz-transition: all 0.30s ease-in-out;
        -ms-transition: all 0.30s ease-in-out;
        -o-transition: all 0.30s ease-in-out;
        outline: none;
        padding: 3px 0px 3px 3px;
        margin: 5px 1px 3px 0px;
        border: 1px solid #DDDDDD;
    }

    input[type=text]:focus, textarea:focus {
        box-shadow: 0 0 5px rgba(81, 203, 238, 1);
        padding: 3px 0px 3px 3px;
        margin: 5px 1px 3px 0px;
        border: 1px solid rgba(81, 203, 238, 1);
    }

    input[type=button] {
        /*-webkit-box-shadow: rgba(0, 0, 0, 0.98) 0 1px 0 0;*/
        /*-moz-box-shadow: rgba(0, 0, 0, 0.98) 0 1px 0 0;*/
        /*box-shadow: rgba(0, 0, 0, 0.98) 0 1px 0 0;*/
        /*background-color: #EEE;*/
        /*border-radius: 0;*/
        /*-webkit-border-radius: 0;*/
        /*-moz-border-radius: 0;*/
        /*border: 1px solid #999;*/
        /*color: #666;*/
        /*font-family: 'Lucida Grande', Tahoma, Verdana, Arial, Sans-serif;*/
        /*font-size: 11px;*/
        /*font-weight: 700;*/
        /*padding: 2px 6px;*/
        /*height: 28px*/
    }

    body, input, textarea {
        font-family: Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-size: 13px; /* if that’s what you want... */
    }

    .button-save {
        color: white;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        align-items: center;
        margin: 20px auto;
        display: block;
        cursor: pointer;
    }
</style>
<script type="text/javascript">
    function add_materials_plan(id, type, groupid) {
        window.open("add_materials_plan.php?id=" + id + "&type=" + type + "&groupid=" + groupid, '_blank').focus();
    }

    function setDataMaterial(id, type, data) {
        var idboxDocument = "list_file_" + type + "_" + id;
        document.getElementById(idboxDocument).innerHTML = data;
    }

    function delete_activity() {
        var form = document.edit_plan;
        if (confirm("<?php echo _("Bạn có muốn xóa lịch này không?"); ?>")) {
            form.action.value = "delete_activity";
            form.submit();
        }
    }

    function save_plan() {
        var form = document.edit_plan;
        form.action.value = "dosave";
        form.submit();
    }
</script>
<link rel='StyleSheet' href='../css/style.css' type='text/css'>
<div id="plan_tab" style='overflow: scroll;'>
    <div id="divEditPlan" style="margin-top:20px">
        <form method="post" name="edit_plan"
              action="plan_tab.php?id=<?php echo $_REQUEST['id'] ?>&action_class=<?php echo $_REQUEST['action_class'] ?>">
            <table class="sortable table table-striped">
                <thead>
                <tr>
                    <th class="column-default column-small-1"><?php echo _("Lecture"); ?></th>
                    <th class="column-default column-small-1"><?php echo $title_syllabus_unit; ?></th>
                    <th class="column-default column-des"><?php echo $title_syllabus_section_object ?></th>
                    <th class="column-default column-des"><?php echo $title_syllabus_main_contents ?></th>
                    <th class="column-default column-des"><?php echo $title_syllabus_teaching_materials ?></th>
                    <th class="column-default column-des"><?php echo $title_syllabus_homework_assignment ?></th>
                    <th class="column-default column-des"><?php echo $title_syllabus_worksheet ?></th>
                </tr>
                </thead>
                <tbody>
                <?
                for ($i = 0, $n = count($dsSyllabusPlan); $i < $n; $i++) {
                    //Assign value to an array
                    $obj_syllabusplan_array = &$dsSyllabusPlan[$i];
                    ?>
                    <tr>
                        <td><?php echo $obj_syllabusplan_array->lecture_name ?></td>
                        <td><?php echo $obj_syllabusplan_array->unit ?>
                        </td>
                        <td><?php echo nl2br($obj_syllabusplan_array->muc_tieu) ?></td>
                        <td><?php echo nl2br($obj_syllabusplan_array->noi_dung) ?></td>
                        <td>
                            <div id="list_file_materials_<?php echo $obj_syllabusplan_array->id ?>"
                                 style="display: grid">
                                <?
                                if (!empty($documentPlan[$obj_syllabusplan_array->id . "_materials"])) {
                                    foreach ($documentPlan[$obj_syllabusplan_array->id . "_materials"] as $iDocumentMaterial) {
//                                        echo '<pre>'; print_r($iDocumentMaterial); echo '</pre>';
                                        if ($statusViewLinkFile) {
                                            $is_ebook = $iDocumentMaterial["is_ebook"];
                                            $folder_ebook = $iDocumentMaterial["folder_ebook"];
                                            $file_ext = getFileExtension($iDocumentMaterial["link"]);
                                            $sizeInMB = 0;
                                            if (file_exists($iDocumentMaterial["link"])) {
                                                $sizeInBytes = filesize($iDocumentMaterial["link"]);
                                                $sizeInMB = round($sizeInBytes / 1048576, 2); // 1MB = 1024*1024
                                            }
//                                            if (isset($aut[1]) && $aut[1] == 'hanhdv@scotsenglish.vn') {
//                                                echo $file_ext . '_' . $iDocumentMaterial['id'] . '_' . $sizeInMB;
//                                            }

                                            if ($is_ebook == 1) {
                                                echo " <a href='../subject/document/ebook/" . $folder_ebook . "/view.php' target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
                                            } else {
//                                                if(isset($aut[1]) && $aut[1] == 'hanhdv@scotsenglish.vn') {
                                                    if ($file_ext == "mp4") {
                                                        echo "<a href='/group/view_video.php?id=" . $iDocumentMaterial['id'] . "&t=spd' target='_blank'>
                                                        " . $iDocumentMaterial["name"] . "(video)</a>
                                                        </br>";
                                                    } else if ($file_ext === 'pdf') {
                                                        echo "<a href='/group/view_pdf.php?id=" . $iDocumentMaterial['id'] . "&t=spd' target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
                                                    } else if ($file_ext === 'pptx' || $file_ext ==='html') {
                                                        $encodedId = rtrim(base64_encode($iDocumentMaterial['id']), '=');
                                                        $encodedId = $iDocumentMaterial['id'];
                                                        if ($iDocumentMaterial['is_convert'] == 1) {
                                                            echo "<a href='/group/view_pptx_new.php?id=" . $encodedId . "&t=spd' target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
                                                        } else if ($iDocumentMaterial['is_convert_ispring'] == 1){
                                                            echo "<a href='/group/view_pptx_new.php?id=" . $encodedId . "&t=spd' target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
                                                        }else {
                                                            $path = $iDocumentMaterial["link"];
                                                            $encodedPath = implode('/', array_map('rawurlencode', explode('/', $path)));
                                                            echo " <a href=" . $encodedPath . "  target='_blank'>" . $iDocumentMaterial["name"] . " </a></br>";
                                                        }
                                                    } else if ($file_ext === 'xlsx') {
                                                        echo "<a href='/group/view_xlsx_new.php?id=" . $iDocumentMaterial['id'] . "&t=spd' target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
                                                    } else if ($file_ext === 'mp3' || $file_ext === 'wav' || $file_ext === 'wma' || $file_ext === 'm4a') {
                                                        echo "<a href='/group/view_audio.php?id=" . $iDocumentMaterial['id'] . "&t=spd' target='_blank'>" . $iDocumentMaterial["name"] . "(audio)</a></br>";
                                                    } else if ($file_ext === 'docx') {
                                                        echo "<a href='/group/view_docx.php?id=" . $iDocumentMaterial['id'] . "&t=spd' target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
                                                    }
//                                                    else if($file_ext === 'zip'){
//                                                        echo "<a href='/group/unzip_file.php?ids=" . $iDocumentMaterial['id'] ."' target='_blank'>Un_zip</a></br>";
//                                                        echo " <a href=" . $iDocumentMaterial["link"] . " target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
//                                                    }
                                                    else{
                                                        echo " <a href=" . $iDocumentMaterial["link"] . " target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
                                                    }

//                                                }else {
//                                                    echo " <a href=" . $iDocumentMaterial["link"] . " target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
//                                                }
                                            }
                                        } else {
                                            echo " <span>" . $iDocumentMaterial["name"] . "</span></br>";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </td>
                        <td><?php echo nl2br($obj_syllabusplan_array->tu_hoc) ?></td>
                        <td>
                            <div id="list_file_homeworks_<?php echo $obj_syllabusplan_array->id ?>">
                                <?
                                if (!empty($documentPlan[$obj_syllabusplan_array->id . "_homeworks"])) {
                                    echo '<pre>';
                                    print_r($documentPlan[$obj_syllabusplan_array->id]);
                                    echo '</pre>';
                                    foreach ($documentPlan[$obj_syllabusplan_array->id . "_homeworks"] as $iDocumentMaterial) {
                                        if ($statusViewLinkFile) {
                                            $is_ebook = $iDocumentMaterial["is_ebook"];
                                            $folder_ebook = $iDocumentMaterial["folder_ebook"];
                                            if ($is_ebook == 1) {
                                                echo " <a href='./subject/document/ebook/" . $folder_ebook . "/view.php' target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";


                                            } else {
                                                echo " <a href=" . $iDocumentMaterial["link"] . " target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
                                            }
                                        } else {
                                            echo " <span>" . $iDocumentMaterial["name"] . "</span></br>";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </td>
                    </tr>
                <? }
                ?>
                </tbody>
            </table>
        </form>

    </div>
</div>
<script type="text/javascript">
    self.parent.document.getElementById("tabpanel").height = document.getElementById("plan_tab").offsetHeight + 50;
    self.parent.document.getElementById("tabpanel").scrolling = "no";
</script>
