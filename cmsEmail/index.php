<?php
include("../lib/PHPExcel/IOFactory.php");
include("resource.inc");
$aut = getAuthorised();
if ($aut[0] != 1 && $aut[0] != 4 && $aut[0] != 13) {
    header("Location: ../access_denied.php");
}
print_header(array(
    _("FU"),
    _("Send Notification"),
    _("Send Notification")
), "sortable", $aut[1]);

$array_list_drp = array(
    (object)array('name' => 'Lựa chọn', 'value' => 0),
);

if (checkPermission("send_noti_all_campus")) {
    array_push($array_list_drp, (object)array('name' => 'All HV trong cơ sở', 'value' => 1));
}

if (checkPermission("send_noti_student_status")) {
    array_push($array_list_drp, (object)array('name' => 'Trạng thái HV', 'value' => 2));
}

if (checkPermission("send_noti_class")) {
    array_push($array_list_drp, (object)array('name' => 'Lớp Môn học', 'value' => 3));
}

if (checkPermission("send_noti_main_class")) {
    array_push($array_list_drp, (object)array('name' => 'Lớp Chính', 'value' => 7));
}

if (checkPermission("send_noti_list_student")) {
    array_push($array_list_drp, (object)array('name' => 'Danh sách HV', 'value' => 4));
}
array_push($array_list_drp, (object)array('name' => 'Cán bộ nhân viên', 'value' => 8));
array_push($array_list_drp, (object)array('name' => 'Giảng viên', 'value' => 9));
array_push($array_list_drp, (object)array('name' => 'All CBNV', 'value' => 10));
array_push($array_list_drp, (object)array('name' => 'All Giảng viên', 'value' => 11));

if (checkPermission("send_noti_user_login")) {
    array_push($array_list_drp, (object)array('name' => 'Học viên', 'value' => 5));
}

if (checkPermission("send_noti_all_campus")) {
    array_push($array_list_drp, (object)array('name' => 'All người dùng My FSB+ trong cơ sở', 'value' => 6));
}


$array_list_status = array(
    (object)array('name' => 'Đang học/Active', 'value' => "HD"),
    (object)array('name' => 'Bảo lưu/Reserve', 'value' => "BL"),
    (object)array('name' => 'Chờ xếp lớp/Waiting', 'value' => "CXL"),
    (object)array('name' => 'Dropout', 'value' => "DO"),
    (object)array('name' => 'Chuyển cơ sở ĐI/Transfer', 'value' => "CCS"),
    (object)array('name' => 'Rejoin Bảo lưu', 'value' => "NBL"),
    (object)array('name' => 'Rejoin Dropout', 'value' => "ND"),
    (object)array('name' => 'Chờ Tốt nghiệp/WFG', 'value' => "CTN"),
    (object)array('name' => 'Tốt nghiệp/GR', 'value' => "TN"),

);

$drpList   = trim($_REQUEST['drpList']) ? trim($_REQUEST['drpList']) : 0;
$drpStatus = trim($_REQUEST['drpStatus']) ? trim($_REQUEST['drpStatus']) : "HD";

$str_content  = "";
$selectOption = $drpList;
$fileContent  = _("<div class='des'>Upload file Excel (chỉ xử lí đuôi <b>.lsx</b>) có định dạng như sau:<br>"
    . "<div class='exceldes'><b>RollNumber</b><div class='num'>01234<br>67890<br>...</div></div></div>");
switch ($selectOption) {
    case 0:
        $str_content = _('<br><b>Lựa chọn</b>');
        break;
    case 1:
        $str_content = _('<br><b>Gửi Notification tới toàn bộ học viên trong cơ sở</b>');
        break;
    case 2:
        $str_content = _('<br><b>Chọn trạng thái học tập</b>');
        $str_content = $str_content . "";
        break;
    case 3:
        $str_content = _('<br><b>Theo Lớp </b>');
        break;
    case 4:
        $str_content = _('<br><b>Theo file</b><br>') . $fileContent;
        break;
    case 5:
        $str_content = _('<br><b>Theo mã sinh viên</b><br>');
        break;
    case 6:
        $str_content = _('<br><b>All người dùng My FSB+ trong cơ sở</b><br>');
        break;
    case 7:
        $str_content = _('<br><b>Lớp Chính</b><br>');
        break;
    case 8:
        $str_content = _('<br><b>Cán bộ nhân viên</b><br>');
        break;
    case 9:
        $str_content = _('<br><b>Giảng viên</b><br>');
        break;
    case 10:
        $str_content = _('<br><b>All CBNV</b><br>');
        break;
    case 11:
        $str_content = _('<br><b>All Giảng viên</b><br>');
        break;
}
$array_list_class = array();
if (isset($_POST['getCls'])) {
    if ($_REQUEST['group_name'] != "") {
        $sqlGetCls = "SELECT psubject_code, id AS groupid FROM fu_group"
            . " WHERE   group_name = '" . $_REQUEST['group_name'] . "'";
        $classList = $database->excute_query_return_array_list($sqlGetCls);
        $codeText  = $_REQUEST['group_name'];

        $perClass = "";
        for ($i = 0; $i <= count($classList); $i++) {
            $perClass = "groupName" . $i;
            if (isset($_POST[$perClass])) {
                $array_list_class[$i] = mysql_real_escape_string($_REQUEST[$perClass]);
            }
        }

    } else {
        $errorMsg = _("<font color='red'>Vui lòng nhập mã môn</font>");
    }
}
include "xac_minh_thong_tin.processor.php";
?>

<script type="text/javascript" src="nicEdit-latest.js"></script>
<script type="text/javascript">
    //<![CDATA[
    {
        buttonList : ['fontSize', 'bold', 'italic', 'underline', 'strikeThrough', 'subscript', 'superscript']
    }
    bkLib.onDomLoaded(function () {
        nicEditors.allTextAreas()
    });

    //]]>
</script>
<h3>Gửi Notification</h3>

<style>
    .wrapper {
        margin: 0 auto;
        width: 900px;

    }

    .searchbox {
        border: 1px solid #DDD;
        padding: 10px;
        margin: 8px;
        width: 900px;

        -moz-border-radius: 4px 4px 4px 4px;
        -webkit-border-radius: 4px 4px 4px 4px;
        -border-radius: 4px 4px 4px 4px;
    }

    .result {
        border: 1px solid #DDD;
        padding: 10px;
        margin: 8px;
        -moz-border-radius: 4px 4px 4px 4px;
        -webkit-border-radius: 4px 4px 4px 4px;
        -border-radius: 4px 4px 4px 4px;
    }

    .action {
        border: 1px solid #DDD;
        padding: 10px;
        margin: 8px;
        height: 28px;
        -moz-border-radius: 4px 4px 4px 4px;
        -webkit-border-radius: 4px 4px 4px 4px;
        -border-radius: 4px 4px 4px 4px;
    }

    .btnSubmit {
        background-color: #3399FF;
        border-radius: 3px;
        height: 30px;
        width: 90px;
        font-family: "Georgia", Times New Roman, Serif;
        color: #FFF;
        font-weight: bold;
        border: none;
    }

    .btnSubmit:hover {
        background-color: #3399CC;
    }

    .des {
        width: 490px;
        background-color: #DDDDDD;
        border-style: dotted;
        border-width: 1px;
        padding: 5px;
    }

    .num {
        font-family: "Calibri", Times New Roman, Serif;
        font-size: 11px;
    }

    .exceldes {
        padding-left: 10px;
    }
</style>
<script>
    function showUser(str) {
        if (str == "") {
            document.getElementById("showuser").innerHTML = "";
            return;
        }
        if (window.XMLHttpRequest) {// code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {// code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }

        xmlhttp.onreadystatechange = function () {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("showuser").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET", "getuser.php?q=" + str, true);
        xmlhttp.send();
    }

    function CCNote() {
        document.getElementById("ccNote").style.display = 'block';
    }
</script>
<center>
    <?php
    $msgSend = "";
    if (isset($_REQUEST['msg'])) {
        $message = $_REQUEST['msg'];
        if ($message == 0) {
            $msgSend = _("<font color='green'>Đã gửi Notification thành công!</font>");
        } else {
            if ($message == 1) {
                $msgSend = _("<font color='red'>Không có dữ liệu. Vui lòng kiểm tra lại file tải lên!</font>");
            }
        }
    }
    echo $msgSend;
    ?>
</center>
<div class="wrapper">
    <form name="xac_minh_thong_tin" method="post" action="index.php" enctype="multipart/form-data">
        <div class="searchbox">
            <table>
                <tr>
                    <td colspan=2>
                        <?php echo $thongbao; ?>
                    </td>
                </tr>
                <tr>
                    <td><?php echo _("To"); ?></td>
                    <td>
                        <?php
                        baseHTMLcontrol::genDropDownList('drpList', $drpList, $array_list_drp, "name", "value",
                            "onchange='this.form.submit();'", '', 0, "edit");
                        ?>
                        <div>
                            <?php
                            if ($selectOption == 1) {
                                echo $str_content;
                            } else {
                                if ($selectOption == 2) {
                                    echo $str_content . " ";
                                    baseHTMLcontrol::genDropDownList('drpStatus', $drpStatus, $array_list_status,
                                        "name", "value", "onchange='this.form.submit();'", '', 0, "edit");
                                } else {
                                    if ($selectOption == 3) {
                                        echo $str_content . " ";

                                        $sqlgroupList = "select * from fu_class order by class_code asc, date_start desc";
                                        $groupList    = $database->excute_query_return_array_list($sqlgroupList);
                                        ?>
                                        <select name="group_name">
                                            <?php
                                            if (count($groupList) > 0) {
                                                foreach ($groupList as $iList) {
                                                    ?>
                                                    <option value="<?php echo $iList->class_code; ?>" <?php echo $_REQUEST['group_name'] == $iList->class_code ? "selected=selected" : "" ?>><?php echo $iList->class_name; ?></option>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </select>

                                        <input type="checkbox" name="getCls" onchange='this.form.submit();'
                                        <?php if (isset($_POST['getCls'])) {
                                            echo "checked";
                                        } ?>><?php echo _("Xem tất cả môn"); ?>
                                        <?php
                                        echo $errorMsg;
                                        if ($classList != "") {
                                            $tagNumber = 1;
                                            $groupName = "";
                                            foreach ($classList as $className) {
                                                $groupName = "groupName" . $tagNumber;
                                                ?>
                                                <br><input type="checkbox" name="<?php echo $groupName; ?>"
                                                           value="<?php echo $className->groupid; ?>"
                                                           onchange='this.form.submit();'
                                                    <?php if (isset($_POST[$groupName])) {
                                                        echo "checked";
                                                    } ?>>
                                                <?php
                                                echo $className->psubject_code;
                                                $tagNumber++;
                                            }
                                        }
                                    } else {
                                        if ($selectOption == 4) {
                                            echo $str_content . " ";
                                            ?>
                                            <input type="file" name="importStudent"/>
                                            <?php
                                        } else {
                                            if ($selectOption == 8) {
                                                echo $str_content . " ";
                                                ?>
                                                <input type="text" name="usercode"
                                                       placeholder="<?php echo _('Mã Cán bộ nhân viên'); ?>"
                                                />
                                                <?php
                                            } elseif ($selectOption == 9) {
                                                echo $str_content . " ";
                                                ?>
                                                <input type="text" name="usercode"
                                                       placeholder="<?php echo _('Mã GV'); ?>"
                                                />
                                                <?php
                                            } else if ($selectOption == 5) {
                                                echo $str_content . " ";
                                                ?>
                                                <input type="text" name="usercode"
                                                       placeholder="<?php echo _('Mã sinh viên'); ?>"
                                                />
                                                <?php
                                            } else {
                                                if ($selectOption == 7) {
                                                    echo $str_content . " ";
                                                    $sqlgroupList = "select * from fu_class order by class_code asc, date_start desc";
                                                    $groupList    = $database->excute_query_return_array_list($sqlgroupList);
                                                    ?>
                                                    <select name="main_class">
                                                        <?php
                                                        if (count($groupList) > 0) {
                                                            foreach ($groupList as $iList) {
                                                                ?>
                                                                <option value="<?php echo $iList->class_code; ?>" <?php echo $_REQUEST['group_name'] == $iList->class_code ? "selected=selected" : "" ?>><?php echo $iList->class_name; ?></option>
                                                                <?php
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                    <?php
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                            ?>
                        </div>
                    </td>
                </tr>


                <tr>
                    <td>
                        Subject
                    </td>
                    <td>
                        <input name="Subject" type="text" style="width:500px;"/>
                    </td>
                </tr>

                <tr>
                    <td>
                        Content
                    </td>
                    <td>
                        <textarea name="content" id="content" style="width:680px; height:250px;"></textarea>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="submit" class="btnSubmit" name="btnSentmail" value="<?php echo _("Send"); ?>"/>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"></td>
                </tr>

            </table>
        </div>
    </form>
</div>
<br>

<?php
print_footer();
?>
