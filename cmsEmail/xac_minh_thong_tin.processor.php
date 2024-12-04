<?php

require_once('phpmailer/class.phpmailer.php');
$mail = new PHPMailer();
require 'phpmailer/PHPMailerAutoload.php';

function get_next_row($current_session, $current_col, $current_row, &$worksheet)
{
	global $worksheet;
	for ($i = $current_row + 1; $i < $current_row + 20; $i++) {
		if ($worksheet->getCellByColumnAndRow($current_col, $i)->getValue() != "") {
			return $i;
		}
	}
	return 0;
}

function chuanhoa($content)
{
	$content = trim($content);
	$content = str_replace("-", "", $content);
	$content = preg_replace('/\s+/', '', $content);
	$content = preg_match("/[Pp]{1}[HhKkTtBbAaQqDdSs]{1}\d{5}/", $content, $matches);
	return $matches[0];
}

if ($_REQUEST['btnSentmail']) {
	$msg = 0;
	$sqlRecipient = "";
	$recipientList = "";
	$aryMailSendNoti = array();
	switch ($selectOption) {
		case 0:
		case 1:
			$sqlRecipient = "SELECT user_login AS member_login,user_email FROM fu_user WHERE user_level = 3";
			$recipientList = $database->excute_query_return_array_list($sqlRecipient);
			break;
		case 2:
			$status = mysql_real_escape_string($_REQUEST['drpStatus']);
			if ($status == 'HD') {
				$status = 1;
			} else {
				if ($status == 'BL') {
					$status = 2;
				} else {
					if ($status == 'CXL') {
						$status = 3;
					} else {
						if ($status == 'DO') {
							$status = 4;
						} else {
							if ($status == 'CCS') {
								$status = 5;
							} else {
								if ($status == 'NBL') {
									$status = 6;
								} else {
									if ($status == 'CTN') {
										$status = 7;
									} else {
										if ($status == 'TN') {
											$status = 8;
										} else {
											if ($status == 'ND') {
												$status = 9;
											}
										}
									}
								}
							}
						}
					}
				}
			}

			$sqlRecipient = "SELECT user_login AS member_login,user_email FROM fu_user WHERE user_level = 3 AND study_status = '$status'";
			$recipientList = $database->excute_query_return_array_list($sqlRecipient);
			break;
		case 3:
			$sqlRecipient = "SELECT DISTINCT member_login FROM fu_group_member"
				. " WHERE 0 = 1";
			foreach ($array_list_class as $oneClass) {
				$sqlRecipient .= " OR groupid = '" . $oneClass . "'";
			}
			$recipientList = $database->excute_query_return_array_list($sqlRecipient);
			break;
		case 5:
			$usercode = mysql_real_escape_string($_REQUEST['usercode']);
			$sqlRecipient = "SELECT user_login AS member_login,user_email FROM fu_user WHERE user_level = 3 AND (user_login = '$usercode' or user_code ='$usercode')";

			$recipientList = $database->excute_query_return_array_list($sqlRecipient);
			break;
        case 8:
            $usercode = mysql_real_escape_string($_REQUEST['usercode']);
            $sqlRecipient = "SELECT user_login AS member_login,user_email FROM fu_user WHERE user_level = 1 AND (user_login = '$usercode' or user_code ='$usercode')";

            $recipientList = $database->excute_query_return_array_list($sqlRecipient);
            break;
        case 9:
            $usercode = mysql_real_escape_string($_REQUEST['usercode']);
            $sqlRecipient = "SELECT user_login AS member_login,user_email FROM fu_user WHERE user_level = 2 AND (user_login = '$usercode' or user_code ='$usercode')";

            $recipientList = $database->excute_query_return_array_list($sqlRecipient);
            break;
        case 10:
            $sqlRecipient = "SELECT user_login AS member_login,user_email FROM fu_user WHERE user_level = 1";

            $recipientList = $database->excute_query_return_array_list($sqlRecipient);
            break;
        case 11:
            $sqlRecipient = "SELECT user_login AS member_login,user_email FROM fu_user WHERE user_level = 2";

            $recipientList = $database->excute_query_return_array_list($sqlRecipient);
            break;
		case 6:
			$sqlRecipient = "SELECT user_login AS member_login,user_email FROM fu_user";
			$recipientList = $database->excute_query_return_array_list($sqlRecipient);
			break;
		case 7:
			$main_class = mysql_real_escape_string($_REQUEST['main_class']);
			$sqlRecipient = "SELECT user_login  AS member_login,user_email FROM fu_user"
				. " WHERE class_code = '" . $main_class . "'";
			$recipientList = $database->excute_query_return_array_list($sqlRecipient);
			break;
		case 4:
			$fileType = 'Excel5';
			$fileName = 'testFile.xls';
			// Read the file
			$objReader = PHPExcel_IOFactory::createReader($fileType);
			if ($_FILES['importStudent'][size] > 0) {
				//get the csv file
				$file = $_FILES[importStudent][tmp_name];
				$name = $_FILES[importStudent][name];

				$ext = pathinfo($name, PATHINFO_EXTENSION);
				if ($ext == 'xls') {
					move_uploaded_file($file, 'temp/' . $name);
				} else {
					echo "<h3 style='color:red'>Định dạng file không hợp lệ</h3>";
					exit;
				}
			}
			$objPHPExcel = $objReader->load("temp/$name");
			$sheetNames = $objPHPExcel->getSheetNames();
			$worksheet = $objPHPExcel->setActiveSheetIndex(0);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$highestRow = $objWorksheet->getHighestRow();
			$first_col = 0;
			$first_row = 2;
			$number_col = 10;
			$current_col = $first_col;
			$current_row = $first_row;
			$current_session = $worksheet->getCellByColumnAndRow($first_col, $first_row)->getValue();
			$array_list_student = array();
			$count = 0;

			do {
				$rollNumber = $worksheet->getCellByColumnAndRow($current_col, $current_row)->getValue();
				$current_row = get_next_row($current_session, $current_col, $current_row, $worksheet);
				$last_row = $current_row;

				$rollNumber = mysql_real_escape_string($rollNumber);
				$array_list_student[$count] = $rollNumber;
				$count++;
			} while ($current_row > 0);
			$sqlRecipient = "SELECT user_login AS member_login,user_email FROM fu_user WHERE user_level = 3 AND ";
			if ($array_list_student != "") {
				$sqlRecipient .= "(";
				foreach ($array_list_student as $student) {
					$sqlRecipient .= "user_code = '$student' OR ";
				}
				$sqlRecipient .= "0 = 1)";
			} else {
				$sqlRecipient .= "0 = 1";
				$msg = 1;
			}
			$recipientList = $database->excute_query_return_array_list($sqlRecipient);
			break;
	}

	$email = "";
	if (count($recipientList) > 0) {
		foreach ($recipientList as $recipient) {
			$email = !empty($recipient->user_email) ? $recipient->user_email : $recipient->member_login . "@fsb.edu.vn";
			addToNotification($recipient->member_login, $_REQUEST['Subject'], $_REQUEST['content'], "", $database);
			array_push($aryMailSendNoti, $email);
		}
	} else {
		$msg = 1;
	}

	$headers = array
	(
		'host: exp.host',
		'accept: application/json',
		'accept-encoding: gzip, deflate',
		'content-type: application/json'
	);
	$query = "SELECT * FROM `app_token_api` WHERE email IN('" . implode("','", $aryMailSendNoti) . "')";
	$listSendNotifyApp = $database->excute_query_return_array_list($query);
	$aryUsersSendNoti = array();
	if (count($listSendNotifyApp) > 0) {
		foreach ($listSendNotifyApp as $iSendNotifyApp) {
			$token = $iSendNotifyApp->token;
			$fields = array
			(
				"to"    => "$token",
				"title" => $_REQUEST['Subject'],
				"body"  => " ",
				"badge" => 1,
			);

			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, 'https://exp.host/--/api/v2/push/send');
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
			$result = curl_exec($ch);
			curl_close($ch);
		}
	}


	header("Location:index.php?msg=$msg");
}


function addToNotification($userLogin, $subject, $content, $fileUpload, $database)
{
	$date = date('Y-m-d H:i:s');
	$sql = "INSERT INTO `fu_notification` ( `title`,  `full_text`, `created`, `user_login`, `status`, file_attack) VALUES ( '$subject','$content','$date','$userLogin', 0, '$fileUpload');";
	$database->excute_non_query($sql);
}

?>