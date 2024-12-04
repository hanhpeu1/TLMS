<?php

/**
 * Get header based on template system
 * @author TanNT <tannt@FSB.edu.vn>
 */
function get_header($args = array()) {

    global $url_base;

    $defaults = array(
        'title' => 'FSB Polytechnic - AP',
        'body_class' => '',
        'name' => ''
    );

    $args = wp_parse_args($args, $defaults);

    $template_content = file_get_contents(dirname(__FILE__) . '/bootstrap/header' . $args['name'] . '.php');

    $right_nav = '';

    if (isset($_SESSION['is_login']) AND $_SESSION['is_login'] == 1) {
        $right_nav .= '<li><a href="' . $url_base . '/user/view.php?login=' . $_SESSION['UserName'] . '"><i class="icon icon-user"></i> ' . $_SESSION['UserName'] . '</a></li>';
    }

    if (!empty($_SESSION['UserNameBak'])) {
        $right_nav .= '<li><a href="' . $url_base . '/index.php?logoutAlias=' . $_SESSION['UserName'] . '"><i class="icon icon-share-alt"></i> Logout Alias</a></li>';
    }

    if (!empty($_SESSION['is_login']) AND empty($_SESSION['UserNameBak'])) {
        $right_nav .= '<li><a href="' . $url_base . '/logout.php"><i class="icon icon-share-alt"></i> Thoát</a></li>';
    }

    if (empty($_SESSION['is_login']) AND empty($_SESSION['UserNameBak'])) {
        $right_nav .= '<li><a href="' . $url_base . '/index.php">Đăng Nhập</a></li>';
    }

    $arr_replace = array(
        '{{title}}' => $args['title'],
        '{{body_class}}' => $args['body_class'],
        '{{campus_name}}' => $_SESSION['campus_name'],
        '{{url_base}}' => $url_base,
        '{{nav}}' => get_nav_menu(),
        '{{right_nav}}' => $right_nav
    );

    echo strtr($template_content, $arr_replace);
}

/**
 * Cleaner Footer
 */
function get_footer($args = array()) {

    $template_content = file_get_contents(dirname(__FILE__) . '/bootstrap/footer.php');

    echo $template_content;
}

function get_404($args = array()) {

    $defaults = array(
        'name' => ''
    );

    $args = wp_parse_args($args, $defaults);

    $template_content = file_get_contents(dirname(__FILE__) . '/bootstrap/404' . $args['name'] . '.php');

    echo $template_content;
}

function get_not_authorized_message() {
    echo '<div class="alert alert-error">Xin lỗi! Bạn không có quyền truy cập trang này</div>';
}

/**
 * Generate nav menu inside ul
 * @return String nav menu content
 */
function get_nav_menu() {

    global $url_base;

    // Only show up menu when loaded checkPermission function
    if (!function_exists('checkPermission'))
        return;

    $output = '<li><a href="' . $url_base . '">Trang chủ</a></li>';

    // Lich
    $output .= '<li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">Lịch <b class="caret"></b></a>
                        <ul class="dropdown-menu">
                            <li><a href="' . $url_base . '/activity">Lịch</a></li>';

    if (checkPermission("practice_exam_view")) {
        $output .= '<li><a href="' . $url_base . '/activity/pe.php">Lịch thi thực hành</a></li>';
    }
    if (checkPermission("examination_view")) {
        $output .= '<li><a href="' . $url_base . '/activity/e.php">Lịch thi giữa kỳ/cuối kỳ</a></li>';
    }

    $output .= '</ul></li>';

    // Dao tao
    if (checkPermission("subject_view_list") || checkPermission("course_view_list") || checkPermission("group_view_list") || checkPermission("course_view_list") || checkPermission("group_view_list") || checkPermission("grade_book_view") || checkPermission("teaching_view")) {
        $output .= '<li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">Đào tạo <b class="caret"></b></a>
                        <ul class="dropdown-menu">
                            <li><a href="' . $url_base . '/activity">Đào tạo</a></li>';

        if (checkPermission("subject_view_list")) {
            $output .= '<li><a href="' . $url_base . '/subject">Quản lý Subject/lịch trình học</a></li>';
        }
        if (checkPermission("course_view_list") || checkPermission("group_view_list")) {
            if (checkPermission("course_view_list")) {
                $output .= '<li><a href="' . $url_base . '/course/course_showlist.php">Quản lý khóa học</a></li>';
            }
            if (checkPermission("group_view_list")) {
                $output .= '<li><a href="' . $url_base . '/group/group_showlist.php">Lớp</a></li>';
            }
        }
        if (checkPermission("grade_book_view")) {
            $output .= '<li><a href="' . $url_base . '/grade/">Sổ điểm</a></li>';
        }
        if (checkPermission("teaching_view")) {
            $output .= '<li><a href="' . $url_base . '/attendance/teach_all.php">Thống kê giờ giảng</a></li>';
        }
        if (checkPermission("grade_cam")) {
            $output .= '<li><a href="' . $url_base . '/gradecam">Grade cam</a></li>';
        }
        $output .= '</ul></li>';
    }

    // Bao cao
    if (checkPermission("academic_report_view") || checkPermission('teaching_summary') || checkPermission('report_ketquahoctap')) {
        $output .= '<li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">Báo cáo <b class="caret"></b></a>
                        <ul class="dropdown-menu">';

        if (checkPermission("academic_report_view")) {
            $output .= '<li><a href="' . $url_base . '/report">Báo cáo đào tạo</a></li>';
        }
        if (checkPermission('report_ketquahoctap')) {
            $output .= '<li><a href="' . $url_base . '/report/baocaoky.php">Thống kê lượt học chi tiết</a></li>';
        }
        if (checkPermission('teaching_summary')) {
            $output .= '<li><a href="' . $url_base . '/report/teaching_summary.php">Thống kê số tiết giảng dạy</a></li>';
        }
        $output .= '</ul></li>';
    }

    // Nhap / xuat
    if (checkPermission("activity_import") || checkPermission("student_import") || checkPermission("grade_import") ||
            checkPermission("phieubaodiem_export") || checkPermission("diemtichluy_export") || checkPermission("attendance_export") ||
            checkPermission("restudy_export") || checkPermission("grade_term_export")) {

        $output .= '<li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">Nhập / Xuất <b class="caret"></b></a>
                        <ul class="dropdown-menu">';
        if (checkPermission("activity_import") || checkPermission("student_import") || checkPermission("grade_import")) {
            $output .= '<li class="dropdown-submenu"><a tabindex="-1" href="#">Nhập</a>
                                                <ul class="dropdown-menu">';
            if (checkPermission("activity_import")) {
                $output .= '<li><a href="' . $url_base . '/activity/import.php">Nhập lịch</a></li>';
            }
            if (checkPermission("student_import")) {
                $output .= '<li><a href="' . $url_base . '/group/importall.php">Nhập sinh viên cho lớp</a></li>';
            }
            if (checkPermission("student_group_subject_import")) {
                $output .= '<li><a href="' . $url_base . '/group/import.php">Nhập sinh viên cho lớp môn</a></li>';
            }
            if (checkPermission("grade_import")) {
                $output .= '<li><a href="' . $url_base . '/grade/">Nhập điểm</a></li>';
            }
            if (checkPermission("delete_student_by_group_subject")) {
                $output .= '<li><a href="' . $url_base . '/group/deimportall.php">Xóa sinh viên của lớp-môn</a></li>';
            }
            if (checkPermission("delete_student_by_group_subject")) {
                $output .= '<li><a href="' . $url_base . '/group/import.php">Nhập sinh viên vào lớp-môn</a></li>';
            }
            if (checkPermission("assign_manually_multiple_subject_for_one_student")) {
                $output .= '<li><a href="' . $url_base . '/coursereg/index.php">Xếp tay nhiều môn cho 1 SV</a></li>';
            }
            $output .= '</ul></li>';

            if (checkPermission("phieubaodiem_export") || checkPermission("diemtichluy_export") || checkPermission("attendance_export") || checkPermission("restudy_export") || checkPermission("grade_term_export")) {
                $output .= '<li class="dropdown-submenu"><a tabindex="-1" href="#">Xuất</a>
                                                <ul class="dropdown-menu">';
                if (checkPermission("phieubaodiem_export")) {
                    $output .= '<li><a href="' . $url_base . '/ctsinhvien/template/' . $_SESSION["campus_code"] . '/phieu_bao_diem.php">Phiếu báo điểm</a></li>';
                }
                if (checkPermission("diemtichluy_export")) {
                    $output .= '<li><a href="' . $url_base . '/grade/export_student_grade.php">Điểm tích lũy</a></li>';
                }


                if (checkPermission("attendance_export")) {
                    $output .= '<li><a href="' . $url_base . '/attendance/export_student_attendance.php">Thông tin điểm danh</a></li>';
                }
                if (checkPermission("tinhhinhdihoc_view")) {
                    $output .= '<li><a href="' . $url_base . '/ctsinhvien/tinh_hinh_di_hoc.php">Tình hình đi học</a></li>';
                }

                if (checkPermission("restudy_export")) {
                    $output .= '<li><a href="' . $url_base . '/grade/export_not_passed_student.php">DSSV phải học lại</a></li>';
                }
                if (checkPermission("grade_term_export")) {
                    $output .= '<li><a href="' . $url_base . '/grade_term/index.php">Bảng điểm theo kì, khóa</a></li>';
                }
                $output .= '</ul></li>';
            }

            $output .= '</ul></li>';
        }
    }


    // Nguoi dung
    if (checkPermission("user_view_list") || checkPermission("feedback_view_list") || checkPermission("initial_password_manage") || checkPermission("dropout_view_list") || checkPermission("discipline_view_list")) {
        $output .= '<li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">Người dùng <b class="caret"></b></a>
                        <ul class="dropdown-menu">';

        if (checkPermission("user_view_list")) {
            $output .= '<li><a href="' . $url_base . '/user">Quản lý người dùng</a></li>';
        }
        if (checkPermission("updategrade")) {
            $output .= '<li><a href="' . $url_base . '/user/updategrade.php">Cập nhật khóa học cho SV</a></li>';
        }
        if (checkPermission("feedback_view_list")) {
            $output .= '<li><a href="' . $url_base . '/feedback">Quản lý phản hồi</a></li>';
        }
        if (checkPermission("initial_password_manage")) {
            $output .= '<li><a href="' . $url_base . '/user/initial_password.php">Mật khẩu ban đầu</a></li>';
        }
        if (checkPermission("dropout_view_list")) {
            $output .= '<li><a href="' . $url_base . '/dropout/index.php">Dropout</a></li>';
        }
        if (checkPermission("dropout_view_list")) {
            $output .= '<li><a href="' . $url_base . '/discipline/index.php">Kỷ luật</a></li>';
        }
        $output .= '</ul></li>';
    }


    // Misc
    if (checkPermission("sms_view_mo_history") ||
            checkPermission("sms_view_account_list") ||
            checkPermission("sms_register_account") ||
            checkPermission("send_mt_group") ||
            checkPermission("send_mt_student") ||
            checkPermission("approve_sms_request") ||
            checkPermission("curriculum_view") ||
            checkPermission("fee_view") ||
            checkPermission("general_report_view") ||
            checkPermission("area_view_list") ||
            checkPermission("room_view_list") ||
            checkPermission("term_view_list") ||
            checkPermission("config_view_list")
    ) {

        $output .= '<li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">Khác <b class="caret"></b></a>
                <ul class="dropdown-menu">';

        if (checkPermission("sms_view_mo_history") || checkPermission("sms_view_account_list") || checkPermission("sms_register_account")) {
            $output .= '<li class="dropdown-submenu"><a tabindex="-1" href="#">SMS theo yêu cầu</a>
                                <ul class="dropdown-menu">';

            if (checkPermission("sms_view_mo_history")) {
                $output .= '<li><a href="' . $url_base . '/sms/mo/mo_history.php">Lịch sử tin nhắn theo yêu cầu</a></li>';
            }

            if (checkPermission("sms_view_account_list")) {
                $output .= '<li><a href="' . $url_base . '/sms/view_account.php">Quản lý tài khoản</a></li>';
            }

            if (checkPermission("sms_register_account")) {
                $output .= '<li><a href="' . $url_base . '/sms/register.php">Đăng ký tài khoản mới</a></li>';
            }

            $output .= '</ul></li>';
        }


        if (checkPermission("send_mt_group") || checkPermission("send_mt_student") || checkPermission("approve_sms_request")) {
            $output .= '<li class="dropdown-submenu"><a tabindex="-1" href="#">SMS chủ động</a>
                                <ul class="dropdown-menu">';

            if (checkPermission("send_mt_group")) {
                $output .= '<li><a href="' . $url_base . '/sms/mt/send_mt_group.php">Gửi tin nhắn lớp</a></li>';
            }

            if (checkPermission("send_mt_csv")) {
                $output .= '<li><a href="' . $url_base . '/sms/mt/send_csv.php">Gửi tin nhắn (CSV)</a></li>';
            }

            if (checkPermission("approve_sms_request")) {
                $output .= '<li><a href="' . $url_base . '/sms/mt/queue.php">Duyệt tin nhắn gửi đi</a></li>';
            }
            $output .= '</ul></li>';
        }

        if (checkPermission("curriculum_view") || checkPermission("fee_view") || checkPermission("general_report_view")) {
            $output .= '<li class="dropdown-submenu"><a tabindex="-1" href="#">Lịch trình</a>
                                <ul class="dropdown-menu">';

            if (checkPermission("curriculum_view")) {
                $output .= '<li><a href="' . $url_base . '/curriculum/curriculum_showlist.php">Lịch trình</a></li>';
            }

            if (checkPermission("general_report_view")) {
                $output .= '<li><a href="' . $url_base . '/fee/general_report.php">Báo cáo tổng thể</a></li>';
            }

            if (checkPermission("general_report_view")) {
                $output .= '<li><a href="' . $url_base . '/fee/BaoLuuBatBuoc.php">Bảo lưu bắt buộc</a></li>';
            }

            $output .= '</ul></li>';
        }

        if (checkPermission("area_view_list") || checkPermission("room_view_list") ||
                checkPermission("term_view_list") || checkPermission("config_view_list")) {

            $output .= '<li class="dropdown-submenu"><a tabindex="-1" href="#">Cài đặt</a>
                                <ul class="dropdown-menu">';

            if (checkPermission("area_view_list")) {
                $output .= '<li><a href="' . $url_base . '/area">Khu</a></li>';
            }
            if (checkPermission("room_view_list")) {
                $output .= '<li><a href="' . $url_base . '/room">Phòng</a></li>';
            }

            if (checkPermission("term_view_list")) {
                $output .= '<li><a href="' . $url_base . '/term">Kỳ</a></li>';
            }
            if (checkPermission("slot_view_list")) {
                $output .= '<li><a href="' . $url_base . '/slot/index.php">Ca học</a></li>';
            }
            if (checkPermission("config_view_list")) {
                $output .= '<li><a href="' . $url_base . '/configuration">Cấu hình</a></li>';
            }
            if (checkPermission("ap_crm_synchronize")) {
                $output .= '<li><a href="' . $url_base . '/synchronize_ap_crm.php">Đồng bộ với CRM</a></li>';
            }
            if (checkPermission("backup_database")) {
                $output .= '<li><a href="' . $url_base . '/backup/index.php">Backup CSDL</a></li>';
            }

            $output .= '</ul></li>';
        }
        $output .= '</ul></li>';
    }

    return $output;
}

?>