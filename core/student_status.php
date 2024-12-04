<?php

function get_display_string_for_student_study_status($study_status_code) {
    switch ($study_status_code) {
        case 1:
            return "<span style='color: green'>Đang học/Active</span>";
        case 2:
            return "<span style='color: red'>Bảo lưu/Reserve</span>";
        case 3:
            return "<span style='color: red'>Chờ xếp lớp/Waiting</span>";
        case 4:
            return "<span style='color: red'>Dropout</span>";
        case 5:
            return "<span style='color: red'>Chuyển cơ sở ĐI/Transfer</span>";
        case 6:
            return "<span style='color: red'>Rejoin Bảo lưu</span>";
        case 7:
            return "<span style='color: green'>Chờ Tốt nghiệp/WFG</span>";
        case 8:
            return "<span style='color: green'>Tốt nghiệp/GR</span>";
        case 9:
            return "<span style='color: red'>Rejoin Dropout</span>";
        default:
            return "<span style='color: red'>Không xác định</span>";
    }
    return "<span style='color: green'>Không xác định</span>";
}

function get_name_study_status($study_status_code) {
    switch ($study_status_code) {
        case 1:
            return "Đang học/Active";
        case 2:
            return "Bảo lưu/Reserve";
        case 3:
            return "Chờ xếp lớp/Waiting";
        case 4:
            return "Dropout";
        case 5:
            return "Chuyển cơ sở ĐI/Transfer";
        case 6:
            return "Rejoin Bảo lưu";
        case 7:
            return "Chờ Tốt nghiệp/WFG";
        case 8:
            return "Tốt nghiệp/GR";
        case 9:
            return "Rejoin Dropout";
        default:
            return "Không xác định";
    }
    return "Không xác định";
}

function get_student_study_status_code($study_status_code) {
    switch ($study_status_code) {
        case 1:
            return "HD";
        case 2:
            return "BL";
        case 3:
            return "CXL";
        case 4:
            return "DO";
        case 5:
            return "CCS";
        case 6:
            return "NBL";
        case 7:
            return "CTN";
        case 8:
            return "TN";
		case 9:
			return "ND";
		case 0:
			return "KXD";
        default:
            return "N/A";
    }
    return "N/A";
}

function get_student_study_status_list() {
    $array = array(
        (object) array('name' => 'Đang học/Active', 'value' => 1, 'join_group' => true),
        (object) array('name' => 'Bảo lưu/Reserve', 'value' => 2, 'join_group' => false),
        (object) array('name' => 'Chờ xếp lớp/Waiting', 'value' => 3, 'join_group' => true),
        (object) array('name' => 'Dropout', 'value' => 4, 'join_group' => false),
        (object) array('name' => 'Chuyển cơ sở ĐI/Transfer', 'value' => 5, 'join_group' => false),
        (object) array('name' => 'Rejoin Bảo lưu', 'value' => 6, 'join_group' => false),
        (object) array('name' => 'Chờ Tốt nghiệp/WFG', 'value' => 7, 'join_group' => false),
        (object) array('name' => 'Tốt nghiệp/GR', 'value' => 8, 'join_group' => false),
        (object) array('name' => 'Rejoin Dropout', 'value' => 9, 'join_group' => false),
    );
    return $array;
}

function get_all_kind_student() {
    $array = array(
        (object) array('name' => 'Sinh viên Việt Nam', 'value' => 1, 'join_group' => true),
        (object) array('name' => 'Sinh viên nước ngoài', 'value' => 2, 'join_group' => true)
    );
    return $array;
}

function get_study_status_name($number) {
    $list = get_student_study_status_list();
    foreach ($list as $status) {
        if ($status->value == $number) {
            return $status->name;
        }
    }
    return 'Không xác định';
}

function can_be_group_member($number) {
    $list = get_student_study_status_list();
    foreach ($list as $status) {
        if ($status->value == $number) {
            return $status->join_group;
        }
    }
    return false;
}

?>