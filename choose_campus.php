<?php
session_start();
$url = $_SESSION['redirect_url'];

include "resource.inc";

include "core/functions.inc";


$selected_campus    = mysql_real_escape_string($_GET["campus_id"]);
$selected_campus_id = $selected_campus;
if ($selected_campus_id > 0) {
    $_SESSION['campus_id'] = $selected_campus_id;
} else {
    $selected_campus = mysql_real_escape_string($_COOKIE['campus_id']);
    if ($selected_campus_id > 0) {
        $_SESSION['campus'] = $selected_campus_id;
    }
}

$_SESSION['redirect_url'] = $url;
if ($_SESSION['campus_id'] > 0) {

    $campus_id                       = $_SESSION['campus_id'];
    $sql                             = "select * from fu_campus where id='$campus_id'";
    $selected_campus                 = $database->excute_query_return_record($sql);
    $_SESSION['campus_name']         = $selected_campus['campus_name'];
    $_SESSION['campus_code']         = $selected_campus['campus_code'];
    $_SESSION['db_config_file_name'] = $selected_campus['db_config_file_name'];
    setcookie("campus_id", $_SESSION['campus_id'], time() + 3600 * 24 * 30);
    setcookie("campus_name", $selected_campus['campus_name'], time() + 3600 * 24 * 30);
    setcookie("campus_code", $selected_campus['campus_code'], time() + 3600 * 24 * 30);
    setcookie("db_config_file_name", $selected_campus['db_config_file_name'], time() + 3600 * 24 * 30);

    if ($_REQUEST['noredirect'] != 1) {
        header("Location: index.php");
    } else {
        setcookie("campus_id", "", time() - 3600 * 24 * 30);
        setcookie("campus_name", "", time() - 3600 * 24 * 30);
        setcookie("db_config_file_name", "", time() - 3600 * 24 * 30);
    }
}


$sql         = "select * from fu_campus order by id asc";
$campus_list = $database->excute_query_return_array_list($sql);
print_header(array($title_scots), '', '');
?>
    <style>
        .body {
            height: auto;
        }

        .big_box_1 {
            border: 1px #E78F08 solid;
            -moz-border-radius: 4px 4px 0 0;
            -webkit-border-radius: 4px 4px 0 0;
            -border-radius: 4px 4px 0 0;
            width: 45%;
            text-align: left;
            margin: 10px;
            padding: 10px;
            padding-left: 20px;
            font-family: 'Trebuchet MS', Tahoma, Verdana, Arial, sans-serif;
            font-size: 13px;
        }

        .big_box {
            border: 1px #E78F08 solid;
            -moz-border-radius: 4px 4px 0 0;
            -webkit-border-radius: 4px 4px 0 0;
            -border-radius: 4px 4px 0 0;
            width: 45%;
            height: 90px;
            text-align: left;
            margin: 10px;
            padding: 10px;
            padding-left: 20px;
            font-family: 'Trebuchet MS', Tahoma, Verdana, Arial, sans-serif;
            font-size: 13px;
            float: left;
        }

        .header_box {
            font-weight: bold;
            font-size: 15px;
        }

    </style>

    <br>
    <div class="body">

        <center>
            <div><?php echo "<font color=red>" . htmlspecialchars($_REQUEST['msg']) . "</font>"; ?></div>

            <fieldset class="big_box_1">
                <legend><b><?php echo _("Chọn cơ sở/chương trình đào tạo"); ?></b></legend>
                <ol>
                    <?php
                    $forward = '';
                    if ($_REQUEST['forward'] == 1) {
                        $forward = "&forward=1";
                    }

                    for ($i = 0; $i < count($campus_list); $i++) {
                        echo "<li style='height:30px'><a href='choose_campus.php?campus_id=" . $campus_list[$i]->id . "$forward'>" . $campus_list[$i]->campus_name . "</a></li>";
                    }
                    ?>
                </ol>
            </fieldset>
        </center>
        <br>
    </div>
<?php
print_footer();
?>