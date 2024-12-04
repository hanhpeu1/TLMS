<?php
set_time_limit(0);
ini_set("memory_limit", -1);
include_once "/var/www/html/batch/resource.inc";
require_once('/var/www/html/cmsEmail/phpmailer/class.phpmailer.php');
require_once '/var/www/html/cmsEmail/phpmailer/PHPMailerAutoload.php';
$query          = "SELECT * FROM notification_teacher WHERE is_send_mail = 1 and status_send_mail = 0 ";
$listSendNotify = $database->excute_query_return_array_list($query);
if (count($listSendNotify) > 0) {
    foreach ($listSendNotify as $iSendNotify) {
        $id         = $iSendNotify->id;
        $title      = $iSendNotify->title;
        $content    = $iSendNotify->content;
        $user_login = $iSendNotify->user_login;
        $sql        = "select user_telephone,user_email from fu_user where user_login = '$user_login'";
        $UserInfo   = $database->excute_query_return_record($sql);
        $user_email = $UserInfo['user_email'];
        $mail       = new PHPMailer();
        $mail->IsSMTP();
        $mail->SMTPDebug  = false;
        $mail->SMTPAuth   = true;
        $mail->SMTPSecure = "ssl";
        $mail->Host       = "smtp.gmail.com";
        $mail->Port       = 465;
        $mail->Username   = 'academic_notice@scotsenglish.vn';
        $mail->Password   = 'Vuvanbinh@123';
        $mail->SetFrom("academic_notice@scotsenglish.vn", 'Notice From TLMS ScotsEnglish');
        $mail->IsHTML(true);
        $mail->Subject = $title;
        $mail->addAddress("$user_email", "Notice From TLMS ScotsEnglish");
        $mail->CharSet = "utf-8";
        $mail->Body    = "<p style='color:red; font-weight: bold; background: yellow; padding:10px;'>This is an automatic email. Please do not reply. Should you have any questions, please raise it in the Q&A section on the TLMS website. Thank you.</p>$content";
        if ($mail->Send()) {
            $sqlUpdateStatusdMail = "update notification_teacher set status_send_mail = 1 where id = '$id'";
            $database->excute_non_query($sqlUpdateStatusdMail);
        } else {
            $sqlUpdateStatusdMail = "update notification_teacher set status_send_mail = 2 where id = '$id'";
            $database->excute_non_query($sqlUpdateStatusdMail);
        }
        echo $user_email;
    }
}
?>