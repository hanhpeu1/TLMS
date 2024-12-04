<?php

function lay_trinhdo($trinhdo) {
    switch ($trinhdo) {
        case 1:
            return "Đại Học";
        case 2:
            return "Thạc Sỹ";
        case 3:
            return "Tiến Sỹ";
        case 4:
            return "Advanced diploma in multimedia";
        case 5:
            return "Đang học ThS";
        default:
            return "N/A";
    }
    return "N/A";
}

function lay_bomon($mabomon) {
    switch ($mabomon) {
        case 28:
            return "Công nghệ thông tin";
        case 29:
            return "Kế toán";
        case 30:
            return "Cơ bản";
        default:
            return "N/A";
    }
    return "N/A";
}

$list_trinhdo = array(
    '1' => "Đại Học",
    '2' => "Thạc Sỹ",
    '3' => "Tiến Sỹ",
    '4' => "Advanced diploma in multimedia",
);
$list_bomon = array(
    '28' => "Công nghệ thông tin",
    '29' => "Kế toán",
    '30' => "Cơ bản"
);
?>