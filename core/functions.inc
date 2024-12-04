<?php
// Remove backslash-escape quoting if PHP is configured to do it with
// magic_quotes_gpc. Use this whenever you need the actual value of a GET/POST
// form parameter (which might have special characters) regardless of PHP's
// magic_quotes_gpc setting.
include "language.php";

function unslashes($s)
{
    if (get_magic_quotes_gpc()) {
        return stripslashes($s);
    } else {
        return $s;
    }
}

// Hàm này dùng để lấy về tên file thực sự tồn tại trên hệ thống với tên file kiểm tra không phân biệt hoa thường
function get_file_name_existing($fileName, $caseSensitive = true)
{

    if (file_exists($fileName)) {
        return $fileName;
    }
    if ($caseSensitive)
        return false;

    // Handle case insensitive requests            
    $directoryName     = dirname($fileName);
    $fileArray         = glob($directoryName . '/*', GLOB_NOSORT);
    $fileNameLowerCase = strtolower($fileName);
    foreach ($fileArray as $file) {
        if (strtolower($file) == $fileNameLowerCase) {
            return $file;
        }
    }
    return false;
}

function get_user_image_patch($user_code)
{
    global $url_base, $application_folder;
    $document_root = $_SERVER["DOCUMENT_ROOT"] . $application_folder;
    $folder        = $document_root . "/user/" . $_SESSION['campus_code'] . "/";
    $path          = $url_base . "/user/" . $_SESSION['campus_code'] . "/";
    $user_code     = strtoupper(trim($user_code));
    $ext_list      = array('.png', '.jpg', '.gif');
    foreach ($ext_list as $ext) {
        $file_name      = $folder . $user_code . $ext;
        $real_file_name = get_file_name_existing($file_name, false);
        if ($real_file_name) {
            $path .= basename($real_file_name);
            return $path;
        }
    }
    $path .= "NO.PNG";
    return $path;
}

function print_header_parents($array, $js, $user, $array_page = null)
{
    global $HTTP_HOST, $url_base, $menu_array, $include_search;
    header('Content-type: text/html; charset=UTF-8');
    header("Cache-Control: no-cache, must-revalidate");
    echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.1//EN\"\n"
        . "\"http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\">\n"
        . "<head><meta http-equiv=\"Content-type\" value=\"text/html; charset=UTF-8\" />\n <link rel=\"shortcut icon\" href=\"http://ap.poly.edu.vn/favicon.ico\" type=\"image/x-icon\" />"
        . "<title>";
    echo "Scots";
    echo "</title>\n";
    echo '<meta name="description" content="Scots"/>';
    switch ($js) {
        case 'sortable':
//    echo "<link rel=\"stylesheet\" type=\"text/css\" href=\"http://".$HTTP_HOST."/fu/core/sortable.css\"/>\n";
            echo "<script type=\"text/javascript\" src=\"" . $url_base . "/core/sortable.js\"></script>\n";
            ?>
            <link rel="stylesheet" type="text/css" href="<?php echo $url_base; ?>/core/tablesorter/blue/style.css"/>
            <script type="text/javascript" src="<?php echo $url_base; ?>/js/jquery-1.10.0.min.js"></script>
            <script type="text/javascript" src="<?php echo $url_base; ?>/js/jquery.tablesorter.min.js"></script>
            <?php
            break;
    }

    echo "<link rel='StyleSheet' href='" . $url_base . "/core/fu.css' type='text/css'>";
    echo "<link rel='StyleSheet' href='" . $url_base . "/css/style.css' type='text/css'>";
    echo "</head><body>"
        . "<img  src='$url_base/logo.jpeg'> "
        . "<div style=\"float:right\" align=\"left\"><a href=\"#\">" . $user . "</a>" . ($user ? " | " . ($_SESSION["UserNameBak"] ? "<a href=\"" . $url_base . "/index.php?logoutAlias=" . $user . "\">logout alias</a>" : "<a href=\"$url_base/logout.php\">logout</a>") : "" . ($_SESSION["is_login"] ? "" : $a))
        . "</div>\n"
    . "<div style=\"float:right\" align=\"left\"><a href=\"#\">" . $user . "</a>" . ($user ? " | " . ($_SESSION["UserNameBak"] ? "<a href=\"" . $url_base . "/index.php?logoutAlias=" . $user . "\">logout alias</a>" : "<a href=\"$url_base/logout.php\">logout</a>") : "" . ($_SESSION["is_login"] ? "" : $a))
. "</div>\n";

    echo "<div align=left style=\"color:#133579\">";
    $href     = "";
    $str      = "";
    $array[0] = $_SESSION['campus_name'] ? $_SESSION['campus_name'] : _("HomePage");
    $count    = count($array);
    for ($i = 1; $i < $count; $i++) {
        $real_page = $menu_array[$count - $i - 1];
        if (!$menu_array[$count - $i - 1])
            $real_page = $href . "index.php";
        $link_page = $real_page ? $real_page : 'index.php';
        $str       = '<a href="' . $link_page . '"/>' . _($array[$count - $i - 1]) . '</a> > ' . $str;
        $href      = $href . "../";
    }
    echo $str;
    echo '<b>' . _($array[$count - 1]) . "</b> "
        . "\n<hr></div>";
    if ($include_search == 1)
        include "search.php";
}

function print_header($array, $js, $user, $array_page = null)
{
    global $HTTP_HOST, $url_base, $menu_array, $include_search;
//    echo $url_base; exit;
    header('Content-type: text/html; charset=UTF-8');
    header("Cache-Control: no-cache, must-revalidate");
    echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.1//EN\"\n"
        . "\"http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\">\n"
        . "<head><meta http-equiv=\"Content-type\" value=\"text/html; charset=UTF-8\" />\n <link rel=\"shortcut icon\" href=\"https://tlms.scotsenglish.edu.vn/logoicon.png\" type=\"image/x-icon\" />"
        . "<title>";
    echo _("TLMS SCOTSENGLISH");
    echo "</title>\n";
    echo '<meta name="robots" content="index,follow" />';
    echo '<meta name="author" content="tlms scots english" />';
    echo '<meta name="keywords" content="tlms scotsenglish, scotsenglish, tlms scots english">';
    echo '<meta name="copyright" content="tlms scots english" />';
    echo '<meta name="description" charset="UTF-8" content="" />';
    echo '<link rel="canonical" href="https://tlms.scotsenglish.edu.vn/" />	';
    echo '<meta property="og:locale" content="vi_VN" />';
    echo '<meta property="og:title" content="tlms scots english" />';
    echo '<meta property="og:type" content="website" />';
    echo '<meta property="og:url" content="https://tlms.scotsenglish.edu.vn/" />	';
    echo '<meta property="og:description" content="" />	';
    echo '<meta property="og:site_name" content="tlms scots english" />';
    echo '<meta property="fb:admins" content=""/>';
    echo '<meta property="fb:app_id" content="" />';
    echo '<meta name="twitter:card" content="summary" />';
    echo '<meta name="twitter:title" content="tlms scots english" />';
    echo '<meta name="twitter:description" content="" />';
    echo '<meta property="og:url" content="https://tlms.scotsenglish.edu.vn/" />	';

    switch ($js) {
        case 'sortable':
            echo "<script type=\"text/javascript\" src=\"" . $url_base . "/core/sortable.js\"></script>\n";
            ?>
            <link rel="stylesheet" type="text/css" href="<?php echo $url_base; ?>/core/tablesorter/blue/style.css"/>
            <script type="text/javascript" src="<?php echo $url_base; ?>/js/jquery-1.10.0.min.js"></script>
            <script type="text/javascript" src="<?php echo $url_base; ?>/js/jquery.tablesorter.min.js"></script>
            <?php
            break;
    }


    echo "<link rel='StyleSheet' href='" . $url_base . "/core/scots.css' type='text/css'>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin=anonymous'>";
    echo "<script src='https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js' integrity='sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p' crossorigin='anonymous'></script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js' integrity='sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF' crossorigin='anonymous'></script>";

    echo "</head><body>"; ?>
    <div style="background-image: url('<? echo $url_base; ?>/banner.png');background-color: #181f56; width:100%; height:100px;background-repeat: no-repeat; /* Do not repeat the image */">
        <?
        echo "<div style=\"float:right\" align=\"left\">
            <p><a class='label-account' href=\"/user/change_pass_staff.php\">" . $user . "</a>" . ($user ? " <span class='label-account'> | </span>" . ($_SESSION["UserNameBak"] ? "<a class='label-account' href=\"" . $url_base . "/index.php?logoutAlias=" . $user . "\">logout alias</a>" : "<a class='label-account' href=\"$url_base/logout.php\">logout</a>") : "" . ($_SESSION["is_login"] ? "" : $a))
            . "</p>
            <p style='color: white'>Language : <a style='color: white' href=\"/change_lang.php?lang=en\">English </a> | <a style='color: white' href=\"/change_lang.php?lang=vi\">Vietnamese </a></p>
            </div>\n"
        ?>
    </div>
    <?php

    echo "<div align=left style=\"color:#133579; height:40px; width:100%; background: #16225c;margin-bottom: 30px;\">";
    $href     = "";
    $str      = "";
    $array[0] = $_SESSION['campus_name'] ? $_SESSION['campus_name'] : "Scots";
    $count    = count($array);
    for ($i = 1; $i < $count; $i++) {
        $real_page = $menu_array[$count - $i - 1];
        if (!$menu_array[$count - $i - 1])
            $real_page = $href . "index.php";
        $link_page = $real_page ? $real_page : 'index.php';
        if ($link_page == "../group/group_showlist.php" && !(strpos($_SERVER['REQUEST_URI'], 'add_step5') > 0 || strpos($_SERVER['REQUEST_URI'], 'group_add') > 0)) {
            $str = '<a class="item-break hover-show-noti" title = "You haven\'t finished creating the new class." onclick="return confirm(\'You have not finished creating the new class.\')" href="' . $link_page . '"/>' . _($array[$count - $i - 1]) . '</a> <span class="item-break"> > </span> ' . $str;
        } else {
            $str = '<a class="item-break" href="' . $link_page . '"/>' . _($array[$count - $i - 1]) . '</a> <span class="item-break"> > </span> ' . $str;
        }
        $href = $href . "../";
    }
    echo $str;
    echo '<b class="item-break">' . (!empty($array[$count - 1]) ? _($array[$count - 1]) : '') . "</b> "
        . "</div>";
    if ($include_search == 1)
        include "search.php";
}


function print_footer()
{
    global $HTTP_HOST, $url_base;
    ?>
    <hr>
    <center>
        <a href="http://scotsenglish.edu.vn/"><?php echo _("SCOTS ENGLISH. ALL RIGHTS RESERVED."); ?></a>
    </center>

    </body></html>
    <?php
}

function print_blank_header($array, $js, $user, $array_page = null)
{
    global $HTTP_HOST, $url_base, $menu_array, $include_search;

    header('Content-type: text/html; charset=UTF-8');
    header("Cache-Control: no-cache, must-revalidate");
    echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.1//EN\"\n"
        . "\"http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\">\n"
        . "<head><meta http-equiv=\"Content-type\" value=\"text/html; charset=UTF-8\" />\n <link rel=\"shortcut icon\" href=\"https://tlms.scotsenglish.edu.vn/logoicon.png\" type=\"image/x-icon\" />"
        . "<title>";
    echo "Scots";
    echo "</title>\n";
    echo '<meta name="description" content="Scots"/>';
//    echo '<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">';
    switch ($js) {
        case 'sortable':
            echo "<script type=\"text/javascript\" src=\"" . $url_base . "/core/sortable.js\"></script>\n";
            ?>
            <link rel="stylesheet" type="text/css" href="<?php echo $url_base; ?>/core/tablesorter/blue/style.css"/>
            <script type="text/javascript" src="<?php echo $url_base; ?>/js/jquery-1.10.0.min.js"></script>
            <script type="text/javascript" src="<?php echo $url_base; ?>/js/jquery.tablesorter.min.js"></script>
            <?php
            break;
    }

    echo "<link rel='StyleSheet' href='" . $url_base . "/core/scots.css' type='text/css'>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin=anonymous'>";
    echo "<script src='https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js' integrity='sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p' crossorigin='anonymous'></script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js' integrity='sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF' crossorigin='anonymous'></script>";

    echo "</head><body>"; ?>
    <div style="background-image: url('<? echo $url_base; ?>/banner.png');background-color: #181f56; width:100%; height:100px;background-repeat: no-repeat; /* Do not repeat the image */">
        <?
        echo "<div style=\"float:right\" align=\"left\"><a class='label-account' href=\"/user/change_pass_staff.php\">" . $user . "</a>" . ($user ? " <span class='label-account'> | </span>" . ($_SESSION["UserNameBak"] ? "<a class='label-account' href=\"" . $url_base . "/index.php?logoutAlias=" . $user . "\">logout alias</a>" : "<a class='label-account' href=\"$url_base/logout.php\">logout</a>") : "" . ($_SESSION["is_login"] ? "" : $a))

            . "</div>\n";
        ?>
    </div>
    <?php
}


function print_blank_header_1($array, $js, $user, $array_page = null)
{
    global $HTTP_HOST, $url_base, $menu_array, $include_search;
    header('Content-type: text/html; charset=UTF-8');
    header("Cache-Control: no-cache, must-revalidate");
    echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.1//EN\"\n"
        . "\"http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\">\n"
        . "<head><meta http-equiv=\"Content-type\" value=\"text/html; charset=UTF-8\" />\n <link rel=\"shortcut icon\" href=\"https://tlms.scotsenglish.edu.vn/logoicon.png\" type=\"image/x-icon\" />"
        . "<title>";
    echo "Scots";
    echo "</title>\n";
    echo '<meta name="description" content="Scots"/>';
//    echo '<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">';
    echo "<link rel='StyleSheet' href='" . $url_base . "/core/scots.css' type='text/css'>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin=anonymous'>";
    echo "<script src='https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js' integrity='sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p' crossorigin='anonymous'></script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js' integrity='sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF' crossorigin='anonymous'></script>";
    switch ($js) {
        case 'sortable':
//    echo "<link rel=\"stylesheet\" type=\"text/css\" href=\"http://".$HTTP_HOST."/fu/core/sortable.css\"/>\n";
            echo "<script type=\"text/javascript\" src=\"" . $url_base . "/core/sortable.js\"></script>\n";
            ?>
            <link rel="stylesheet" type="text/css" href="<?php echo $url_base; ?>/core/tablesorter/blue/style.css"/>
            <script type="text/javascript" src="<?php echo $url_base; ?>/js/jquery-1.10.0.min.js"></script>
            <script type="text/javascript" src="<?php echo $url_base; ?>/js/jquery.tablesorter.min.js"></script>
            <?php
            break;
    }

    echo "</head><body>";
}

?>
