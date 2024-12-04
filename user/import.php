<?php
//connect to the database
// ini_set("display_error","1");
// error_reporting(E_ALL);
//include("resource.inc");
include_once "resource.inc";
checkPermissionAndExit('edit_student_info');
$database = new dbmodule($db_host, $db_login, $db_password, $db_database);
$aut = getAuthorised();
print_header(array($title_scots, 'User', 'Import group name'), 'sortable', $aut[1]);
//
if ($_FILES[csv][size] > 0) {
//get the csv file
    $file = $_FILES[csv][tmp_name];
    $handle = fopen($file, "r");
//loop through the csv file and insert into database
    fgetcsv($handle, 1024, ",", "'"); // bỏ qua dòng đầu tiên
    do {

        if ($data[0]) {
//$sql="update fu_graduation(diem_ly_thuyet,diem_thuc_hanh) VALUES('$data[1]','$data[2]') WHERE student_code='$data[0]'";
            $sql = "UPDATE fu_user set group_name='$data[1]' WHERE user_code='$data[0]'";
            $database->excute_non_query($sql);
        }
    } while ($data = fgetcsv($handle, 1024, ",", "'"));
//
    //redirect
    header('Location: import.php?success=1');
    die;
}
?>


<body>
    <h2><?php echo _("Hướng dẫn sử dụng"); ?></h2>
    <hr />
    <ul class="unstyled">
        <li>
            <span class="badge badge-info">1</span> <?php echo _("Tạo một file CSV có định dạng như sau: "); ?><br />
            <p><code>user_code,group_name</code><br />
                <code>ph00005,PT0601</code></p>
        </li>
        <li><span class="badge badge-info">2</span> <?php echo _("Duyệt tới file này sau đó nhấn nút <strong>Import CSV</strong>"); ?></li>
    </ul>
    <?php
    if (!empty($_GET[success])) {
        echo _("<font style='color: green'><strong>Dữ liệu đã được cập nhật.</strong></font><br /><br />");
    } //generic success notice  
    ?>
    <form action="" method="post" enctype="multipart/form-data" name="form2" id="form2">
<?php echo _("Chọn file CSV cần import:"); ?> <br />
        <input name="csv" type="file" id="csv" /> 
        <input type="submit" name="Submit" value="Import CSV" />
    </form>
</body>
</html>
<?php print_footer(); ?>