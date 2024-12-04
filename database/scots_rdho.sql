/*
 Navicat Premium Data Transfer

 Source Server         : 210.245.80.60
 Source Server Type    : MySQL
 Source Server Version : 50565
 Source Host           : 210.245.80.60
 Source Database       : scots_rdho

 Target Server Type    : MySQL
 Target Server Version : 50565
 File Encoding         : utf-8

 Date: 11/29/2021 01:37:16 AM
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
--  Table structure for `dra_t1_permission`
-- ----------------------------
DROP TABLE IF EXISTS `dra_t1_permission`;
CREATE TABLE `dra_t1_permission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `permission_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `permission_title` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `permission_description` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `permission_name` (`permission_name`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=166 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Records of `dra_t1_permission`
-- ----------------------------
BEGIN;
INSERT INTO `dra_t1_permission` VALUES ('5', 'center_search', 'Admin - Search đa năng', 'Chức năng search đa năng'), ('9', 'student_import', 'Đtạo - Giáo vụ - Import HV từ file CSV', 'Nhập sinh viên vào hệ thống từ file CSV'), ('10', 'manage_deparment', 'Đtạo - Bộ môn/Thêm, Sửa, Xóa', 'Quản lý bộ môn/ quyền chuyên môn của Dean (xem,thêm,sửa,xóa)'), ('11', 'manage_group_duppicate', 'Đtạo - Giáo vụ - Lớp và Lớp ghép (Thêm/Sửa/Xóa)', 'Quản lý lớp-môn và lớp-môn ghép (Xem,thêm,sửa,xóa)'), ('35', 'area_add', 'Khu - Thêm Khu giảng đường/cơ sở (Dean)', 'Thêm các khu giảng đường/cơ sở mới (quyền của Dean)'), ('36', 'area_view_list', 'Khu - Xem/Sửa/Xóa Tên Khu', 'Xem/Sửa/Xóa danh sách các khu giảng đường/cơ sở'), ('37', 'course_import', 'Môn theo Syllabus - Import', 'Môn theo Syllabus: import'), ('38', 'course_add', 'Môn theo Syllabus  - Thêm mới', 'Thêm mới Môn theo Syllabus'), ('39', 'course_view_list', 'Môn theo Syllabus - Xem danh sách', 'Xem danh sách Môn theo Syllabus'), ('40', 'course_delete', 'Môn theo Syllabus - Xóa', 'Môn theo Syllabus Xóa'), ('41', 'group_import', 'Lớp Môn - Import từ file CSV', 'Nhập lớp từ file CSV'), ('42', 'add_student_to_group_subject', 'Lớp Môn - Nhập sinh viên cho Lớp Môn', 'Nhập sinh viên cho Lớp Môn'), ('43', 'group_add', 'Lớp Môn - Thêm lớp', 'Thêm lớp mới'), ('45', 'group_view_list', 'Lớp Môn - Xem danh sách lớp môn', 'Xem danh sách lớp môn'), ('49', 'group_delete', 'Lớp Môn - Xóa lớp môn', 'Xóa một Lớp-Môn (chỉ khi chưa học - chưa có số liệu)'), ('51', 'subject_add', 'R&D Môn - Thêm/Sửa môn học', 'Quyền Thêm mới/Sửa môn học'), ('52', 'subject_view', 'R&D Môn - Xem chi tiết môn học', 'Xem chi tiết môn học (tên môn, mã môn, lịch trình học...)'), ('53', 'subject_view_list', 'R&D Môn - Xem danh sách môn học', 'Xem danh sách các môn học'), ('54', 'subject_delete', 'R&D Môn - Xóa môn học', 'Xóa môn học'), ('61', 'activity_add', 'Phòng - Book phòng học/ phòng họp', 'Book phòng, đặt lịch cho 1 buổi, ca bất kỳ'), ('62', 'activity_change', 'Phòng - Đổi lịch book phòng', 'Đổi lịch 1 buổi nào đó.'), ('63', 'activity_import', 'Phòng - Nhập lịch học từ file CSV', 'Nhập lịch từ file CSV'), ('64', 'room_view_list', 'Phòng - Xem/sửa/xóa Tên phòng', 'Xem, sửa, xóa tên phòng'), ('65', 'activity_delete_series', 'Phòng - Xóa chuỗi lịch phòng đã book', 'Xóa lịch cho cả khóa học, cho các hoạt động được đặt liên tục'), ('66', 'activity_delete', 'Phòng - Xóa lịch book phòng', 'Xóa buổi học, hoạt động trên Lịch'), ('71', 'permission_add', 'Quyền - Thêm quyền hạn (Dean)', 'Thêm quyền hạn'), ('72', 'permission_view_list', 'Quyền - Xem danh sách quyền hạn', 'Xem danh sách quyền hạn'), ('73', 'permission_delete', 'Quyền - Xóa quyền hạn (Dean)', 'Xóa quyền hạn'), ('74', 'slot_add', 'Slot - Sửa thông tin Slot ca_học (Dean)', 'Sửa thông tin ca học/slot'), ('75', 'slot_view', 'Slot - Xem danh sách Slot học', 'Xem danh sách ca học'), ('76', 'slot_view_list', 'Slot - Xem/sửa danh sách slot học', 'Xem/sửa danh sách ca học'), ('77', 'syllabus_ho', 'R&D Syllabus - Quản lý syllabus', 'Quản lý syllabus'), ('78', 'syllabus_create_plan', 'R&D Syllabus - Tạo lịch học cho lớp môn', 'Tạo lịch học cho lớp môn'), ('79', 'syllabus_add', 'R&D Syllabus - Thêm/Sửa Syllabus/ Ch.tr học', 'Thêm/sửa Syllabus; chương trình học'), ('80', 'syllabus_delete', 'R&D Syllabus - Xóa syllabus/ ch.tr học', 'Xóa khung chương trình học'), ('89', 'user_loginas', 'User - Đăng nhập như người dùng (Dean)', 'Đăng nhập dưới tên 1 người dùng khác'), ('90', 'user_import', 'User - Import người dùng bằng file CSV', 'Import người dùng vào hệ thống lần đầu (danh sách)'), ('91', 'user_add', 'User - Thêm User (All)', 'Thêm người dùng vào hệ thống (All)'), ('92', 'user_view_list', 'User - Quản lý người dùng - Học viên', 'Truy cập vào thư mục user, là điều kiện cần cho các quyền User tiếp theo'), ('93', 'user_delete', 'User - Xóa người dùng (all)', 'Xóa người sử dụng ra khỏi hệ thống (all-toàn bộ user)'), ('94', 'user_export', 'User - Xuất file excel DS người dùng', 'Xuất danh sách người dùng ra Excel'), ('95', 'role_user_add', 'Vai trò - Thêm user vào vai trò (Dean/IT)', 'Thêm người dùng vào vai trò'), ('96', 'role_add', 'Vai trò - Thêm vai trò mới (Dean)', 'Thêm vai trò mới'), ('97', 'role_view_list', 'Vai trò - Xem DS vai trò & user thuộc vai trò', 'Xem danh sách vai trò và danh sách người dùng thuộc vai trò'), ('98', 'role_user_delete', 'Vai trò - Xóa user khỏi vai trò (Dean/IT)', 'Xóa người dùng khỏi vai trò'), ('99', 'role_delete', 'Vai trò - Xóa vai trò (Dean)', 'Xóa vai trò'), ('106', 'view_department', 'Đtạo - Bộ môn/Xem', 'Quản lý bộ môn - xem'), ('154', 'upload_image_user', 'User - Upload ảnh Người dùng', 'Quyền Upload ảnh nhiều người dùng 1 lần (bao gồm cả HV, CBNV, và GV)'), ('139', 'add_edit_teacher', 'User - Thêm/Sửa Giảng viên tại Cơ sở', 'Quyền Thêm/Sửa Giảng viên tại cơ sở'), ('140', 'add_edit_cbnv', 'User - Thêm/Sửa CBNV tại Cơ sở', 'Thêm/Sửa CBNV tại cơ sở'), ('165', 'view_document', 'Đtạo - Đ.phối GV - Xem Tài liệu học', 'Quyền Xem Tài liệu học (dùng cho Mama, các CB đào tạo giáo vụ..)');
COMMIT;

-- ----------------------------
--  Table structure for `dra_t1_role`
-- ----------------------------
DROP TABLE IF EXISTS `dra_t1_role`;
CREATE TABLE `dra_t1_role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `role_alias` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `role_description` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  `is_active` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Records of `dra_t1_role`
-- ----------------------------
BEGIN;
INSERT INTO `dra_t1_role` VALUES ('1', 'Admin - IT Quản lý phần mềm', 'admin-it-quan-ly-phan-mem', 'Vai trò cao nhất trong hệ thống. Có đầy đủ tất cả các quyền trong AP. Một số quyền quan trọng chỉ nhân viên có quyền Admin mới có thể thực hiện được. Ví dụ quản lý người dùng..', '1');
COMMIT;

-- ----------------------------
--  Table structure for `dra_t1_role_permission`
-- ----------------------------
DROP TABLE IF EXISTS `dra_t1_role_permission`;
CREATE TABLE `dra_t1_role_permission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `role_alias` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `permission_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=22212 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=FIXED;

-- ----------------------------
--  Records of `dra_t1_role_permission`
-- ----------------------------
BEGIN;
INSERT INTO `dra_t1_role_permission` VALUES ('21717', '0', '0', 'admin-full-quyen', 'role_user_delete'), ('21716', '0', '0', 'admin-full-quyen', 'role_view_list'), ('21715', '0', '0', 'admin-full-quyen', 'role_add'), ('21714', '0', '0', 'admin-full-quyen', 'role_user_add'), ('21713', '0', '0', 'admin-full-quyen', 'user_export'), ('21712', '0', '0', 'admin-full-quyen', 'user_delete'), ('21711', '0', '0', 'admin-full-quyen', 'upload_image_user'), ('21710', '0', '0', 'admin-full-quyen', 'add_edit_dn'), ('1309', '0', '0', 'fsb-it-support', 'role_user_delete'), ('21709', '0', '0', 'admin-full-quyen', 'manage_mama'), ('22019', '0', '0', 'fsb-dao-tao--truong-ban', 'user_view_list'), ('21273', '0', '0', 'fsb-dao-tao--luan-van-tn', 'user_view_list'), ('18050', '0', '0', 'quyenvip-cho-phep-hv-trung-lich-hoc', 'ignore_duppicate_activity'), ('22185', '0', '0', 'fsb-qa', 'user_export'), ('22018', '0', '0', 'fsb-dao-tao--truong-ban', 'slot_view'), ('14642', '0', '0', 'fsb-cbnv', 'slot_view'), ('14641', '0', '0', 'fsb-cbnv', 'view_organization'), ('14640', '0', '0', 'fsb-cbnv', 'view_branch'), ('14639', '0', '0', 'fsb-cbnv', 'view_specialized'), ('14638', '0', '0', 'fsb-cbnv', 'view_department'), ('21272', '0', '0', 'fsb-dao-tao--luan-van-tn', 'send_noti_user_login'), ('22070', '0', '0', 'fsb-dao-tao--truong-phong-', 'user_view_list'), ('21965', '0', '0', 'fsb-dao-tao--fcu-co-so', 'course_view_list'), ('14336', '0', '0', 'quyen-upload-anh-nguoi-dung', 'upload_image_user'), ('14335', '0', '0', 'quyen-upload-anh-nguoi-dung', 'center_search'), ('21232', '0', '0', 'fsb-dao-tao--khao-thi', 'subject_view'), ('19085', '0', '0', 'ho-dao-tao--them-sua-giang-vien', 'add_edit_teacher'), ('19084', '0', '0', 'ho-dao-tao--them-sua-giang-vien', 'user_add'), ('19083', '0', '0', 'ho-dao-tao--them-sua-giang-vien', 'view_template_vbpl'), ('22017', '0', '0', 'fsb-dao-tao--truong-ban', 'subject_view_list'), ('20367', '0', '0', 'admin-full-quyen-van-hanh-tam', 'upload_image_user'), ('20366', '0', '0', 'admin-full-quyen-van-hanh-tam', 'manage_mama'), ('20365', '0', '0', 'admin-full-quyen-van-hanh-tam', 'add_edit_teacher'), ('20364', '0', '0', 'admin-full-quyen-van-hanh-tam', 'add_edit_cbnv'), ('20363', '0', '0', 'admin-full-quyen-van-hanh-tam', 'user_add'), ('20362', '0', '0', 'admin-full-quyen-van-hanh-tam', 'check_edit_user_code_email'), ('20361', '0', '0', 'admin-full-quyen-van-hanh-tam', 'setup_birthday'), ('20360', '0', '0', 'admin-full-quyen-van-hanh-tam', 'user_view_list'), ('20359', '0', '0', 'admin-full-quyen-van-hanh-tam', 'user_import'), ('20358', '0', '0', 'admin-full-quyen-van-hanh-tam', 'user_loginas'), ('20357', '0', '0', 'admin-full-quyen-van-hanh-tam', 'news_delete'), ('20356', '0', '0', 'admin-full-quyen-van-hanh-tam', 'news_view_hidden'), ('20355', '0', '0', 'admin-full-quyen-van-hanh-tam', 'news_add'), ('21231', '0', '0', 'fsb-dao-tao--khao-thi', 'send_noti_user_login'), ('20354', '0', '0', 'admin-full-quyen-van-hanh-tam', 'news_edit'), ('20353', '0', '0', 'admin-full-quyen-van-hanh-tam', 'news_post'), ('20352', '0', '0', 'admin-full-quyen-van-hanh-tam', 'slot_view_list'), ('20351', '0', '0', 'admin-full-quyen-van-hanh-tam', 'slot_view'), ('20350', '0', '0', 'admin-full-quyen-van-hanh-tam', 'slot_add'), ('20349', '0', '0', 'admin-full-quyen-van-hanh-tam', 'syllabus_delete'), ('20348', '0', '0', 'admin-full-quyen-van-hanh-tam', 'syllabus_add'), ('20347', '0', '0', 'admin-full-quyen-van-hanh-tam', 'syllabus_create_plan'), ('20346', '0', '0', 'admin-full-quyen-van-hanh-tam', 'syllabus_ho'), ('20345', '0', '0', 'admin-full-quyen-van-hanh-tam', 'subject_delete'), ('20344', '0', '0', 'admin-full-quyen-van-hanh-tam', 'subject_view_list'), ('20343', '0', '0', 'admin-full-quyen-van-hanh-tam', 'subject_view'), ('20342', '0', '0', 'admin-full-quyen-van-hanh-tam', 'subject_add'), ('20341', '0', '0', 'admin-full-quyen-van-hanh-tam', 'subject_import_credit'), ('20340', '0', '0', 'admin-full-quyen-van-hanh-tam', 'permission_delete'), ('20339', '0', '0', 'admin-full-quyen-van-hanh-tam', 'permission_view_list'), ('20338', '0', '0', 'admin-full-quyen-van-hanh-tam', 'permission_add'), ('20337', '0', '0', 'admin-full-quyen-van-hanh-tam', 'view_organization'), ('20336', '0', '0', 'admin-full-quyen-van-hanh-tam', 'manage_organization'), ('20335', '0', '0', 'admin-full-quyen-van-hanh-tam', 'activity_delete'), ('65', '0', '0', 'backup-co-so-du-lieu', 'backup_database'), ('20334', '0', '0', 'admin-full-quyen-van-hanh-tam', 'activity_delete_series'), ('20333', '0', '0', 'admin-full-quyen-van-hanh-tam', 'room_view_list'), ('22192', '0', '0', 'fsb-tuyen-sinh-truong-phong', 'view_report_finance_general_of_manager'), ('20332', '0', '0', 'admin-full-quyen-van-hanh-tam', 'activity_import'), ('21876', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'user_view_list'), ('21875', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'view_branch'), ('21857', '0', '0', 'admin-it-quan-ly-phan-mem', 'upload_image_user'), ('21856', '0', '0', 'admin-it-quan-ly-phan-mem', 'add_edit_dn'), ('21855', '0', '0', 'admin-it-quan-ly-phan-mem', 'manage_mama'), ('20331', '0', '0', 'admin-full-quyen-van-hanh-tam', 'activity_change'), ('20330', '0', '0', 'admin-full-quyen-van-hanh-tam', 'activity_add'), ('21854', '0', '0', 'admin-it-quan-ly-phan-mem', 'add_edit_teacher'), ('21853', '0', '0', 'admin-it-quan-ly-phan-mem', 'add_edit_cbnv'), ('21852', '0', '0', 'admin-it-quan-ly-phan-mem', 'user_add'), ('21851', '0', '0', 'admin-it-quan-ly-phan-mem', 'check_edit_user_code_email'), ('21850', '0', '0', 'admin-it-quan-ly-phan-mem', 'setup_birthday'), ('20329', '0', '0', 'admin-full-quyen-van-hanh-tam', 'send_noti_student_status'), ('20328', '0', '0', 'admin-full-quyen-van-hanh-tam', 'send_noti_user_login'), ('20327', '0', '0', 'admin-full-quyen-van-hanh-tam', 'send_noti_list_student'), ('21849', '0', '0', 'admin-it-quan-ly-phan-mem', 'user_view_list'), ('21848', '0', '0', 'admin-it-quan-ly-phan-mem', 'user_import'), ('21847', '0', '0', 'admin-it-quan-ly-phan-mem', 'user_loginas'), ('21846', '0', '0', 'admin-it-quan-ly-phan-mem', 'news_delete'), ('21845', '0', '0', 'admin-it-quan-ly-phan-mem', 'news_view_hidden'), ('21844', '0', '0', 'admin-it-quan-ly-phan-mem', 'news_add'), ('21843', '0', '0', 'admin-it-quan-ly-phan-mem', 'news_edit'), ('20326', '0', '0', 'admin-full-quyen-van-hanh-tam', 'send_noti_class'), ('20325', '0', '0', 'admin-full-quyen-van-hanh-tam', 'send_noti_main_class'), ('20324', '0', '0', 'admin-full-quyen-van-hanh-tam', 'send_noti_all_campus'), ('20323', '0', '0', 'admin-full-quyen-van-hanh-tam', 'send_email'), ('20322', '0', '0', 'admin-full-quyen-van-hanh-tam', 'delete_branch'), ('20321', '0', '0', 'admin-full-quyen-van-hanh-tam', 'view_branch'), ('20320', '0', '0', 'admin-full-quyen-van-hanh-tam', 'add_branch'), ('20319', '0', '0', 'admin-full-quyen-van-hanh-tam', 'edit_branch'), ('20318', '0', '0', 'admin-full-quyen-van-hanh-tam', 'course_delete'), ('20317', '0', '0', 'admin-full-quyen-van-hanh-tam', 'course_view_list'), ('22153', '0', '0', 'fsb-mama-full-time', 'subject_view_list'), ('21842', '0', '0', 'admin-it-quan-ly-phan-mem', 'news_post'), ('21841', '0', '0', 'admin-it-quan-ly-phan-mem', 'send_SMS'), ('20316', '0', '0', 'admin-full-quyen-van-hanh-tam', 'course_import'), ('10668', '0', '0', 'fsb-hanh-chinh-book-phong', 'slot_view_list'), ('10667', '0', '0', 'fsb-hanh-chinh-book-phong', 'slot_view'), ('1111', '0', '0', 'thanh-tra-thi', 'center_search'), ('20315', '0', '0', 'admin-full-quyen-van-hanh-tam', 'course_add'), ('20314', '0', '0', 'admin-full-quyen-van-hanh-tam', 'group_delete'), ('20313', '0', '0', 'admin-full-quyen-van-hanh-tam', 'remove_student_group_late'), ('20312', '0', '0', 'admin-full-quyen-van-hanh-tam', 'delete_student_by_group_subject'), ('21193', '0', '0', 'fsb-thu-ngan', 'user_view_list'), ('21840', '0', '0', 'admin-it-quan-ly-phan-mem', 'slot_view_list'), ('20311', '0', '0', 'admin-full-quyen-van-hanh-tam', 'group_member_view'), ('116', '0', '0', 'fsb-nhan-vien', 'room_view_list'), ('117', '0', '0', 'fsb-nhan-vien', 'area_view_list'), ('20310', '0', '0', 'admin-full-quyen-van-hanh-tam', 'group_view_list'), ('21839', '0', '0', 'admin-it-quan-ly-phan-mem', 'slot_view'), ('21838', '0', '0', 'admin-it-quan-ly-phan-mem', 'slot_add'), ('21837', '0', '0', 'admin-it-quan-ly-phan-mem', 'syllabus_delete'), ('21836', '0', '0', 'admin-it-quan-ly-phan-mem', 'syllabus_add'), ('20309', '0', '0', 'admin-full-quyen-van-hanh-tam', 'group_add_member'), ('21835', '0', '0', 'admin-it-quan-ly-phan-mem', 'syllabus_create_plan'), ('21834', '0', '0', 'admin-it-quan-ly-phan-mem', 'syllabus_ho'), ('21230', '0', '0', 'fsb-dao-tao--khao-thi', 'send_noti_list_student'), ('21833', '0', '0', 'admin-it-quan-ly-phan-mem', 'subject_delete'), ('20308', '0', '0', 'admin-full-quyen-van-hanh-tam', 'group_add'), ('20307', '0', '0', 'admin-full-quyen-van-hanh-tam', 'add_student_to_group_subject'), ('20306', '0', '0', 'admin-full-quyen-van-hanh-tam', 'group_import'), ('20305', '0', '0', 'admin-full-quyen-van-hanh-tam', 'area_view_list'), ('21832', '0', '0', 'admin-it-quan-ly-phan-mem', 'subject_view_list'), ('21192', '0', '0', 'fsb-thu-ngan', 'slot_view'), ('21831', '0', '0', 'admin-it-quan-ly-phan-mem', 'subject_view'), ('22210', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'syllabus_add'), ('22209', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'syllabus_create_plan'), ('21830', '0', '0', 'admin-it-quan-ly-phan-mem', 'subject_add'), ('20304', '0', '0', 'admin-full-quyen-van-hanh-tam', 'area_add'), ('20303', '0', '0', 'admin-full-quyen-van-hanh-tam', 'export_student_list_exam'), ('20302', '0', '0', 'admin-full-quyen-van-hanh-tam', 'restudy_export'), ('20301', '0', '0', 'admin-full-quyen-van-hanh-tam', 'grade_book_view'), ('20300', '0', '0', 'admin-full-quyen-van-hanh-tam', 'view_grade_in_group_subject'), ('20299', '0', '0', 'admin-full-quyen-van-hanh-tam', 'view_grade_history'), ('20298', '0', '0', 'admin-full-quyen-van-hanh-tam', 'unlock_grade'), ('20297', '0', '0', 'admin-full-quyen-van-hanh-tam', 'lock_grade'), ('20296', '0', '0', 'admin-full-quyen-van-hanh-tam', 'grade_import'), ('21994', '0', '0', 'fsb-dao-tao--fcu-vip', 'slot_view'), ('22152', '0', '0', 'fsb-mama-full-time', 'subject_view'), ('6888', '0', '0', 'quyen-mo-so-diem', 'unlock_grade'), ('6887', '0', '0', 'quyen-mo-so-diem', 'lock_grade'), ('21829', '0', '0', 'admin-it-quan-ly-phan-mem', 'subject_import_credit'), ('19082', '0', '0', 'ho-dao-tao--them-sua-giang-vien', 'view_template_lvtn'), ('21828', '0', '0', 'admin-it-quan-ly-phan-mem', 'permission_delete'), ('21827', '0', '0', 'admin-it-quan-ly-phan-mem', 'permission_view_list'), ('21826', '0', '0', 'admin-it-quan-ly-phan-mem', 'permission_add'), ('20295', '0', '0', 'admin-full-quyen-van-hanh-tam', 'grade_save'), ('22184', '0', '0', 'fsb-qa', 'manage_mama'), ('20294', '0', '0', 'admin-full-quyen-van-hanh-tam', 'grade_lock_unlock'), ('20293', '0', '0', 'admin-full-quyen-van-hanh-tam', 'import_mark_without_detail'), ('20292', '0', '0', 'admin-full-quyen-van-hanh-tam', 'add_note_lvtn_teacher'), ('20291', '0', '0', 'admin-full-quyen-van-hanh-tam', 'grade_export'), ('20290', '0', '0', 'admin-full-quyen-van-hanh-tam', 'import_update_user_hoso'), ('20289', '0', '0', 'admin-full-quyen-van-hanh-tam', 'import_update_user_bang'), ('22183', '0', '0', 'fsb-qa', 'add_edit_teacher'), ('20288', '0', '0', 'admin-full-quyen-van-hanh-tam', 'post_enrollment_input'), ('21825', '0', '0', 'admin-it-quan-ly-phan-mem', 'view_organization'), ('1308', '0', '0', 'fsb-it-support', 'role_view_list'), ('22182', '0', '0', 'fsb-qa', 'add_edit_cbnv'), ('10666', '0', '0', 'fsb-hanh-chinh-book-phong', 'activity_delete'), ('21824', '0', '0', 'admin-it-quan-ly-phan-mem', 'manage_organization'), ('21191', '0', '0', 'fsb-thu-ngan', 'subject_view_list'), ('10665', '0', '0', 'fsb-hanh-chinh-book-phong', 'activity_delete_series'), ('10664', '0', '0', 'fsb-hanh-chinh-book-phong', 'room_view_list'), ('10663', '0', '0', 'fsb-hanh-chinh-book-phong', 'activity_import'), ('10662', '0', '0', 'fsb-hanh-chinh-book-phong', 'activity_change'), ('10661', '0', '0', 'fsb-hanh-chinh-book-phong', 'activity_add'), ('21823', '0', '0', 'admin-it-quan-ly-phan-mem', 'activity_delete'), ('21822', '0', '0', 'admin-it-quan-ly-phan-mem', 'activity_delete_series'), ('20287', '0', '0', 'admin-full-quyen-van-hanh-tam', 'post_degree_input'), ('20286', '0', '0', 'admin-full-quyen-van-hanh-tam', 'delete_invoice'), ('22151', '0', '0', 'fsb-mama-full-time', 'send_noti_user_login'), ('21821', '0', '0', 'admin-it-quan-ly-phan-mem', 'room_view_list'), ('20285', '0', '0', 'admin-full-quyen-van-hanh-tam', 'update_invoice'), ('20284', '0', '0', 'admin-full-quyen-van-hanh-tam', 'manage_invoice'), ('20283', '0', '0', 'admin-full-quyen-van-hanh-tam', 'insert_finance_manual'), ('20282', '0', '0', 'admin-full-quyen-van-hanh-tam', 'insert_finance_import_excel'), ('20281', '0', '0', 'admin-full-quyen-van-hanh-tam', 'convert_student_fee'), ('21820', '0', '0', 'admin-it-quan-ly-phan-mem', 'activity_import'), ('20280', '0', '0', 'admin-full-quyen-van-hanh-tam', 'view_report_finance_general_of_finance'), ('20279', '0', '0', 'admin-full-quyen-van-hanh-tam', 'view_report_finance_general_of_manager'), ('21819', '0', '0', 'admin-it-quan-ly-phan-mem', 'activity_change'), ('20278', '0', '0', 'admin-full-quyen-van-hanh-tam', 'view_template_vbpl'), ('20277', '0', '0', 'admin-full-quyen-van-hanh-tam', 'manage_template_vbpl'), ('21818', '0', '0', 'admin-it-quan-ly-phan-mem', 'activity_add'), ('20276', '0', '0', 'admin-full-quyen-van-hanh-tam', 'add_dropout_bvlvtn'), ('20275', '0', '0', 'admin-full-quyen-van-hanh-tam', 'add_dropout_phieunop_draft'), ('21817', '0', '0', 'admin-it-quan-ly-phan-mem', 'send_noti_student_status'), ('21816', '0', '0', 'admin-it-quan-ly-phan-mem', 'send_noti_user_login'), ('21815', '0', '0', 'admin-it-quan-ly-phan-mem', 'send_noti_list_student'), ('21814', '0', '0', 'admin-it-quan-ly-phan-mem', 'send_noti_class'), ('21813', '0', '0', 'admin-it-quan-ly-phan-mem', 'send_noti_main_class'), ('21812', '0', '0', 'admin-it-quan-ly-phan-mem', 'send_noti_all_campus'), ('21811', '0', '0', 'admin-it-quan-ly-phan-mem', 'send_email'), ('21810', '0', '0', 'admin-it-quan-ly-phan-mem', 'delete_branch'), ('21809', '0', '0', 'admin-it-quan-ly-phan-mem', 'view_branch'), ('21808', '0', '0', 'admin-it-quan-ly-phan-mem', 'add_branch'), ('21807', '0', '0', 'admin-it-quan-ly-phan-mem', 'edit_branch'), ('21806', '0', '0', 'admin-it-quan-ly-phan-mem', 'course_delete'), ('21805', '0', '0', 'admin-it-quan-ly-phan-mem', 'course_view_list'), ('21804', '0', '0', 'admin-it-quan-ly-phan-mem', 'course_import'), ('21803', '0', '0', 'admin-it-quan-ly-phan-mem', 'course_add'), ('21802', '0', '0', 'admin-it-quan-ly-phan-mem', 'group_delete'), ('21801', '0', '0', 'admin-it-quan-ly-phan-mem', 'remove_student_group_late'), ('21800', '0', '0', 'admin-it-quan-ly-phan-mem', 'delete_student_by_group_subject'), ('21799', '0', '0', 'admin-it-quan-ly-phan-mem', 'group_member_view'), ('21798', '0', '0', 'admin-it-quan-ly-phan-mem', 'group_view_list'), ('21797', '0', '0', 'admin-it-quan-ly-phan-mem', 'group_add_member'), ('21796', '0', '0', 'admin-it-quan-ly-phan-mem', 'group_add'), ('21795', '0', '0', 'admin-it-quan-ly-phan-mem', 'add_student_to_group_subject'), ('21794', '0', '0', 'admin-it-quan-ly-phan-mem', 'group_import'), ('21793', '0', '0', 'admin-it-quan-ly-phan-mem', 'area_view_list'), ('21792', '0', '0', 'admin-it-quan-ly-phan-mem', 'area_add'), ('21791', '0', '0', 'admin-it-quan-ly-phan-mem', 'export_student_list_exam'), ('21790', '0', '0', 'admin-it-quan-ly-phan-mem', 'restudy_export'), ('21789', '0', '0', 'admin-it-quan-ly-phan-mem', 'grade_book_view'), ('21788', '0', '0', 'admin-it-quan-ly-phan-mem', 'view_grade_in_group_subject'), ('21787', '0', '0', 'admin-it-quan-ly-phan-mem', 'view_grade_history'), ('21786', '0', '0', 'admin-it-quan-ly-phan-mem', 'unlock_grade'), ('21785', '0', '0', 'admin-it-quan-ly-phan-mem', 'lock_grade'), ('21784', '0', '0', 'admin-it-quan-ly-phan-mem', 'grade_import'), ('21783', '0', '0', 'admin-it-quan-ly-phan-mem', 'grade_save'), ('21782', '0', '0', 'admin-it-quan-ly-phan-mem', 'grade_lock_unlock'), ('21781', '0', '0', 'admin-it-quan-ly-phan-mem', 'import_mark_without_detail'), ('21780', '0', '0', 'admin-it-quan-ly-phan-mem', 'grade_export'), ('21779', '0', '0', 'admin-it-quan-ly-phan-mem', 'import_update_user_hoso'), ('21778', '0', '0', 'admin-it-quan-ly-phan-mem', 'import_update_user_bang'), ('21777', '0', '0', 'admin-it-quan-ly-phan-mem', 'post_enrollment_input'), ('21776', '0', '0', 'admin-it-quan-ly-phan-mem', 'post_degree_input'), ('21775', '0', '0', 'admin-it-quan-ly-phan-mem', 'delete_invoice'), ('21774', '0', '0', 'admin-it-quan-ly-phan-mem', 'update_invoice'), ('21773', '0', '0', 'admin-it-quan-ly-phan-mem', 'manage_invoice'), ('21772', '0', '0', 'admin-it-quan-ly-phan-mem', 'insert_finance_manual'), ('21771', '0', '0', 'admin-it-quan-ly-phan-mem', 'insert_finance_import_excel'), ('21770', '0', '0', 'admin-it-quan-ly-phan-mem', 'convert_student_fee'), ('21769', '0', '0', 'admin-it-quan-ly-phan-mem', 'view_report_finance_general_of_finance'), ('21768', '0', '0', 'admin-it-quan-ly-phan-mem', 'view_report_finance_general_of_manager'), ('21767', '0', '0', 'admin-it-quan-ly-phan-mem', 'view_template_vbpl'), ('21766', '0', '0', 'admin-it-quan-ly-phan-mem', 'manage_template_vbpl'), ('20274', '0', '0', 'admin-full-quyen-van-hanh-tam', 'add_dropout_gvhdlv'), ('20273', '0', '0', 'admin-full-quyen-van-hanh-tam', 'view_template_lvtn'), ('20272', '0', '0', 'admin-full-quyen-van-hanh-tam', 'manage_template_lvtn'), ('20271', '0', '0', 'admin-full-quyen-van-hanh-tam', 'delete_main_group'), ('20270', '0', '0', 'admin-full-quyen-van-hanh-tam', 'view_main_group'), ('20269', '0', '0', 'admin-full-quyen-van-hanh-tam', 'add_main_group'), ('20268', '0', '0', 'admin-full-quyen-van-hanh-tam', 'edit_main_group'), ('20267', '0', '0', 'admin-full-quyen-van-hanh-tam', 'add_decided_academic'), ('20266', '0', '0', 'admin-full-quyen-van-hanh-tam', 'add_dropout_only'), ('20265', '0', '0', 'admin-full-quyen-van-hanh-tam', 'delete_main_class'), ('20264', '0', '0', 'admin-full-quyen-van-hanh-tam', 'view_group_duppicate'), ('21271', '0', '0', 'fsb-dao-tao--luan-van-tn', 'view_branch'), ('21874', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'course_view_list'), ('20263', '0', '0', 'admin-full-quyen-van-hanh-tam', 'manage_group_duppicate'), ('20262', '0', '0', 'admin-full-quyen-van-hanh-tam', 'student_import'), ('20261', '0', '0', 'admin-full-quyen-van-hanh-tam', 'view_status_student_list'), ('20260', '0', '0', 'admin-full-quyen-van-hanh-tam', 'tranfer_campus'), ('20259', '0', '0', 'admin-full-quyen-van-hanh-tam', 'active_document_lms'), ('20258', '0', '0', 'admin-full-quyen-van-hanh-tam', 'delete_specialized'), ('20257', '0', '0', 'admin-full-quyen-van-hanh-tam', 'view_specialized'), ('20256', '0', '0', 'admin-full-quyen-van-hanh-tam', 'add_specialized'), ('20255', '0', '0', 'admin-full-quyen-van-hanh-tam', 'edit_specialized'), ('20254', '0', '0', 'admin-full-quyen-van-hanh-tam', 'view_department'), ('20253', '0', '0', 'admin-full-quyen-van-hanh-tam', 'manage_deparment'), ('20252', '0', '0', 'admin-full-quyen-van-hanh-tam', 'attendance_export'), ('20251', '0', '0', 'admin-full-quyen-van-hanh-tam', 'attendance_view'), ('20250', '0', '0', 'admin-full-quyen-van-hanh-tam', 'missing_attendance'), ('20249', '0', '0', 'admin-full-quyen-van-hanh-tam', 'attendance_edit'), ('20248', '0', '0', 'admin-full-quyen-van-hanh-tam', 'ignore_attendance_after_3_session'), ('20247', '0', '0', 'admin-full-quyen-van-hanh-tam', 'ignore_attendance'), ('20246', '0', '0', 'admin-full-quyen-van-hanh-tam', 'attendance_take'), ('20245', '0', '0', 'admin-full-quyen-van-hanh-tam', 'assign_mama'), ('21708', '0', '0', 'admin-full-quyen', 'add_edit_teacher'), ('21707', '0', '0', 'admin-full-quyen', 'add_edit_cbnv'), ('21706', '0', '0', 'admin-full-quyen', 'user_add'), ('21705', '0', '0', 'admin-full-quyen', 'check_edit_user_code_email'), ('21704', '0', '0', 'admin-full-quyen', 'setup_birthday'), ('21703', '0', '0', 'admin-full-quyen', 'user_view_list'), ('21702', '0', '0', 'admin-full-quyen', 'user_import'), ('21701', '0', '0', 'admin-full-quyen', 'user_loginas'), ('22181', '0', '0', 'fsb-qa', 'user_view_list'), ('22180', '0', '0', 'fsb-qa', 'slot_view'), ('22179', '0', '0', 'fsb-qa', 'subject_view_list'), ('22178', '0', '0', 'fsb-qa', 'subject_view'), ('22177', '0', '0', 'fsb-qa', 'view_branch'), ('22176', '0', '0', 'fsb-qa', 'course_view_list'), ('22208', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'syllabus_ho'), ('22207', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'subject_delete'), ('22206', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'subject_view_list'), ('22205', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'subject_view'), ('22204', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'subject_add'), ('22203', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'subject_import_credit'), ('10660', '0', '0', 'fsb-hanh-chinh-book-phong', 'send_noti_class'), ('10659', '0', '0', 'fsb-hanh-chinh-book-phong', 'send_email'), ('21700', '0', '0', 'admin-full-quyen', 'news_delete'), ('10658', '0', '0', 'fsb-hanh-chinh-book-phong', 'course_view_list'), ('10657', '0', '0', 'fsb-hanh-chinh-book-phong', 'group_view_list'), ('10656', '0', '0', 'fsb-hanh-chinh-book-phong', 'area_view_list'), ('21699', '0', '0', 'admin-full-quyen', 'news_view_hidden'), ('21698', '0', '0', 'admin-full-quyen', 'news_add'), ('21697', '0', '0', 'admin-full-quyen', 'news_edit'), ('21696', '0', '0', 'admin-full-quyen', 'news_post'), ('21695', '0', '0', 'admin-full-quyen', 'send_SMS'), ('21694', '0', '0', 'admin-full-quyen', 'slot_view_list'), ('21693', '0', '0', 'admin-full-quyen', 'slot_view'), ('21692', '0', '0', 'admin-full-quyen', 'slot_add'), ('21691', '0', '0', 'admin-full-quyen', 'syllabus_delete'), ('21690', '0', '0', 'admin-full-quyen', 'syllabus_add'), ('21689', '0', '0', 'admin-full-quyen', 'syllabus_create_plan'), ('21688', '0', '0', 'admin-full-quyen', 'syllabus_ho'), ('21687', '0', '0', 'admin-full-quyen', 'subject_delete'), ('21686', '0', '0', 'admin-full-quyen', 'subject_view_list'), ('21685', '0', '0', 'admin-full-quyen', 'subject_view'), ('21684', '0', '0', 'admin-full-quyen', 'subject_add'), ('21683', '0', '0', 'admin-full-quyen', 'subject_import_credit'), ('21682', '0', '0', 'admin-full-quyen', 'permission_delete'), ('21681', '0', '0', 'admin-full-quyen', 'permission_view_list'), ('21680', '0', '0', 'admin-full-quyen', 'permission_add'), ('21679', '0', '0', 'admin-full-quyen', 'view_organization'), ('5693', '0', '0', 'fsb-giang-vien', 'subject_view_list'), ('5692', '0', '0', 'fsb-giang-vien', 'subject_view'), ('5691', '0', '0', 'fsb-giang-vien', 'dropout_view_list'), ('5690', '0', '0', 'fsb-giang-vien', 'course_view_list'), ('5689', '0', '0', 'fsb-giang-vien', 'group_member_view'), ('5688', '0', '0', 'fsb-giang-vien', 'group_view_list'), ('5687', '0', '0', 'fsb-giang-vien', 'attendance_export'), ('5686', '0', '0', 'fsb-giang-vien', 'attendance_view'), ('5685', '0', '0', 'fsb-giang-vien', 'missing_attendance'), ('5684', '0', '0', 'fsb-giang-vien', 'attendance_take'), ('21678', '0', '0', 'admin-full-quyen', 'manage_organization'), ('21677', '0', '0', 'admin-full-quyen', 'activity_delete'), ('21676', '0', '0', 'admin-full-quyen', 'activity_delete_series'), ('21675', '0', '0', 'admin-full-quyen', 'room_view_list'), ('21674', '0', '0', 'admin-full-quyen', 'activity_import'), ('21673', '0', '0', 'admin-full-quyen', 'activity_change'), ('21672', '0', '0', 'admin-full-quyen', 'activity_add'), ('21671', '0', '0', 'admin-full-quyen', 'send_noti_student_status'), ('21670', '0', '0', 'admin-full-quyen', 'send_noti_user_login'), ('21669', '0', '0', 'admin-full-quyen', 'send_noti_list_student'), ('21668', '0', '0', 'admin-full-quyen', 'send_noti_class'), ('21667', '0', '0', 'admin-full-quyen', 'send_noti_main_class'), ('21765', '0', '0', 'admin-it-quan-ly-phan-mem', 'add_note_lvtn_teacher'), ('21666', '0', '0', 'admin-full-quyen', 'send_noti_all_campus'), ('21665', '0', '0', 'admin-full-quyen', 'send_email'), ('21190', '0', '0', 'fsb-thu-ngan', 'subject_view'), ('21189', '0', '0', 'fsb-thu-ngan', 'permission_view_list'), ('21188', '0', '0', 'fsb-thu-ngan', 'send_noti_student_status'), ('21187', '0', '0', 'fsb-thu-ngan', 'send_noti_user_login'), ('21186', '0', '0', 'fsb-thu-ngan', 'send_noti_list_student'), ('22020', '0', '0', 'fsb-dao-tao--truong-ban', 'role_view_list'), ('21664', '0', '0', 'admin-full-quyen', 'delete_branch'), ('21663', '0', '0', 'admin-full-quyen', 'view_branch'), ('21662', '0', '0', 'admin-full-quyen', 'add_branch'), ('21661', '0', '0', 'admin-full-quyen', 'edit_branch'), ('21764', '0', '0', 'admin-it-quan-ly-phan-mem', 'add_dropout_bvlvtn'), ('21763', '0', '0', 'admin-it-quan-ly-phan-mem', 'add_dropout_phieunop_draft'), ('21762', '0', '0', 'admin-it-quan-ly-phan-mem', 'add_dropout_gvhdlv'), ('21761', '0', '0', 'admin-it-quan-ly-phan-mem', 'view_template_lvtn'), ('21760', '0', '0', 'admin-it-quan-ly-phan-mem', 'manage_template_lvtn'), ('21185', '0', '0', 'fsb-thu-ngan', 'send_noti_class'), ('21184', '0', '0', 'fsb-thu-ngan', 'send_noti_main_class'), ('21993', '0', '0', 'fsb-dao-tao--fcu-vip', 'subject_view_list'), ('21759', '0', '0', 'admin-it-quan-ly-phan-mem', 'delete_main_group'), ('21660', '0', '0', 'admin-full-quyen', 'course_delete'), ('20842', '0', '0', 'fsb-dean', 'role_add'), ('20841', '0', '0', 'fsb-dean', 'role_user_add'), ('20840', '0', '0', 'fsb-dean', 'user_loginas'), ('20839', '0', '0', 'fsb-dean', 'news_post'), ('20838', '0', '0', 'fsb-dean', 'slot_add'), ('20837', '0', '0', 'fsb-dean', 'permission_delete'), ('1307', '0', '0', 'fsb-it-support', 'role_user_add'), ('1306', '0', '0', 'fsb-it-support', 'center_search'), ('1305', '0', '0', 'fsb-it-support', 'resolve_issue'), ('1304', '0', '0', 'fsb-it-support', 'backup_database'), ('21659', '0', '0', 'admin-full-quyen', 'course_view_list'), ('21658', '0', '0', 'admin-full-quyen', 'course_import'), ('21657', '0', '0', 'admin-full-quyen', 'course_add'), ('21656', '0', '0', 'admin-full-quyen', 'group_delete'), ('21655', '0', '0', 'admin-full-quyen', 'remove_student_group_late'), ('20244', '0', '0', 'admin-full-quyen-van-hanh-tam', 'report_reservation'), ('21270', '0', '0', 'fsb-dao-tao--luan-van-tn', 'view_report_finance_general_of_manager'), ('21758', '0', '0', 'admin-it-quan-ly-phan-mem', 'view_main_group'), ('17049', '0', '0', 'quyen-upload-vban-phap-ly-ho', 'manage_template_vbpl'), ('20243', '0', '0', 'admin-full-quyen-van-hanh-tam', 'report_delay_subject'), ('20242', '0', '0', 'admin-full-quyen-van-hanh-tam', 'view_report_count_student_manage'), ('20241', '0', '0', 'admin-full-quyen-van-hanh-tam', 'report_lv_miss_deadline'), ('21654', '0', '0', 'admin-full-quyen', 'delete_student_by_group_subject'), ('21653', '0', '0', 'admin-full-quyen', 'group_member_view'), ('21652', '0', '0', 'admin-full-quyen', 'group_view_list'), ('21651', '0', '0', 'admin-full-quyen', 'group_add_member'), ('21650', '0', '0', 'admin-full-quyen', 'group_add'), ('21649', '0', '0', 'admin-full-quyen', 'add_student_to_group_subject'), ('21648', '0', '0', 'admin-full-quyen', 'group_import'), ('21647', '0', '0', 'admin-full-quyen', 'area_view_list'), ('21646', '0', '0', 'admin-full-quyen', 'area_add'), ('21645', '0', '0', 'admin-full-quyen', 'export_student_list_exam'), ('21644', '0', '0', 'admin-full-quyen', 'restudy_export'), ('21643', '0', '0', 'admin-full-quyen', 'grade_book_view'), ('21642', '0', '0', 'admin-full-quyen', 'view_grade_in_group_subject'), ('21641', '0', '0', 'admin-full-quyen', 'view_grade_history'), ('21640', '0', '0', 'admin-full-quyen', 'unlock_grade'), ('21639', '0', '0', 'admin-full-quyen', 'lock_grade'), ('21638', '0', '0', 'admin-full-quyen', 'grade_import'), ('21637', '0', '0', 'admin-full-quyen', 'grade_save'), ('21636', '0', '0', 'admin-full-quyen', 'grade_lock_unlock'), ('22123', '0', '0', 'fsb-mama-tong-quan', 'upload_image_user'), ('22122', '0', '0', 'fsb-mama-tong-quan', 'manage_mama'), ('21873', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'grade_book_view'), ('21635', '0', '0', 'admin-full-quyen', 'import_mark_without_detail'), ('21964', '0', '0', 'fsb-dao-tao--fcu-co-so', 'group_member_view'), ('22121', '0', '0', 'fsb-mama-tong-quan', 'user_add'), ('22120', '0', '0', 'fsb-mama-tong-quan', 'user_view_list'), ('22119', '0', '0', 'fsb-mama-tong-quan', 'news_view_hidden'), ('22118', '0', '0', 'fsb-mama-tong-quan', 'news_add'), ('22117', '0', '0', 'fsb-mama-tong-quan', 'news_edit'), ('22116', '0', '0', 'fsb-mama-tong-quan', 'news_post'), ('22115', '0', '0', 'fsb-mama-tong-quan', 'slot_view'), ('22114', '0', '0', 'fsb-mama-tong-quan', 'subject_view_list'), ('22113', '0', '0', 'fsb-mama-tong-quan', 'subject_view'), ('22112', '0', '0', 'fsb-mama-tong-quan', 'send_noti_student_status'), ('22111', '0', '0', 'fsb-mama-tong-quan', 'send_noti_user_login'), ('22110', '0', '0', 'fsb-mama-tong-quan', 'send_noti_list_student'), ('22109', '0', '0', 'fsb-mama-tong-quan', 'send_noti_class'), ('22108', '0', '0', 'fsb-mama-tong-quan', 'send_email'), ('22107', '0', '0', 'fsb-mama-tong-quan', 'course_view_list'), ('22106', '0', '0', 'fsb-mama-tong-quan', 'group_member_view'), ('22105', '0', '0', 'fsb-mama-tong-quan', 'group_view_list'), ('22104', '0', '0', 'fsb-mama-tong-quan', 'restudy_export'), ('22103', '0', '0', 'fsb-mama-tong-quan', 'grade_book_view'), ('22102', '0', '0', 'fsb-mama-tong-quan', 'view_grade_in_group_subject'), ('22101', '0', '0', 'fsb-mama-tong-quan', 'view_report_finance_general_of_manager'), ('22100', '0', '0', 'fsb-mama-tong-quan', 'view_template_vbpl'), ('21992', '0', '0', 'fsb-dao-tao--fcu-vip', 'subject_view'), ('19017', '0', '0', 'fsb-mama-ctv-os', 'course_view_list'), ('19016', '0', '0', 'fsb-mama-ctv-os', 'group_member_view'), ('19015', '0', '0', 'fsb-mama-ctv-os', 'group_view_list'), ('19014', '0', '0', 'fsb-mama-ctv-os', 'grade_book_view'), ('19013', '0', '0', 'fsb-mama-ctv-os', 'grade_export'), ('19012', '0', '0', 'fsb-mama-ctv-os', 'view_template_vbpl'), ('19011', '0', '0', 'fsb-mama-ctv-os', 'view_template_lvtn'), ('19010', '0', '0', 'fsb-mama-ctv-os', 'attendance_export'), ('22175', '0', '0', 'fsb-qa', 'group_member_view'), ('21634', '0', '0', 'admin-full-quyen', 'grade_export'), ('21757', '0', '0', 'admin-it-quan-ly-phan-mem', 'add_main_group'), ('21229', '0', '0', 'fsb-dao-tao--khao-thi', 'send_noti_class'), ('22069', '0', '0', 'fsb-dao-tao--truong-phong-', 'permission_view_list'), ('17062', '0', '0', 'quyen-upload-lvtn-mau-ho', 'user_view_list'), ('22174', '0', '0', 'fsb-qa', 'group_view_list'), ('22173', '0', '0', 'fsb-qa', 'grade_book_view'), ('22172', '0', '0', 'fsb-qa', 'view_grade_in_group_subject'), ('22150', '0', '0', 'fsb-mama-full-time', 'send_noti_list_student'), ('22149', '0', '0', 'fsb-mama-full-time', 'send_noti_class'), ('22148', '0', '0', 'fsb-mama-full-time', 'send_noti_main_class'), ('22147', '0', '0', 'fsb-mama-full-time', 'send_email'), ('22146', '0', '0', 'fsb-mama-full-time', 'course_view_list'), ('22145', '0', '0', 'fsb-mama-full-time', 'group_member_view'), ('22144', '0', '0', 'fsb-mama-full-time', 'group_view_list'), ('22143', '0', '0', 'fsb-mama-full-time', 'grade_book_view'), ('22142', '0', '0', 'fsb-mama-full-time', 'view_grade_in_group_subject'), ('22141', '0', '0', 'fsb-mama-full-time', 'view_grade_history'), ('22140', '0', '0', 'fsb-mama-full-time', 'view_report_finance_general_of_manager'), ('22139', '0', '0', 'fsb-mama-full-time', 'view_template_vbpl'), ('22138', '0', '0', 'fsb-mama-full-time', 'view_template_lvtn'), ('22137', '0', '0', 'fsb-mama-full-time', 'view_decided_academic'), ('22136', '0', '0', 'fsb-mama-full-time', 'view_document'), ('22135', '0', '0', 'fsb-mama-full-time', 'attendance_export'), ('22134', '0', '0', 'fsb-mama-full-time', 'attendance_view'), ('22133', '0', '0', 'fsb-mama-full-time', 'missing_attendance'), ('22132', '0', '0', 'fsb-mama-full-time', 'attendance_edit'), ('21633', '0', '0', 'admin-full-quyen', 'import_update_user_hoso'), ('21632', '0', '0', 'admin-full-quyen', 'import_update_user_bang'), ('21631', '0', '0', 'admin-full-quyen', 'post_enrollment_input'), ('21630', '0', '0', 'admin-full-quyen', 'post_degree_input'), ('21629', '0', '0', 'admin-full-quyen', 'delete_invoice'), ('21628', '0', '0', 'admin-full-quyen', 'update_invoice'), ('21627', '0', '0', 'admin-full-quyen', 'manage_invoice'), ('21626', '0', '0', 'admin-full-quyen', 'insert_finance_manual'), ('21625', '0', '0', 'admin-full-quyen', 'insert_finance_import_excel'), ('21624', '0', '0', 'admin-full-quyen', 'convert_student_fee'), ('21623', '0', '0', 'admin-full-quyen', 'view_report_finance_general_of_finance'), ('21622', '0', '0', 'admin-full-quyen', 'view_report_finance_general_of_manager'), ('21621', '0', '0', 'admin-full-quyen', 'view_template_vbpl'), ('21620', '0', '0', 'admin-full-quyen', 'manage_template_vbpl'), ('21619', '0', '0', 'admin-full-quyen', 'add_note_lvtn_teacher'), ('21618', '0', '0', 'admin-full-quyen', 'add_dropout_bvlvtn'), ('22099', '0', '0', 'fsb-mama-tong-quan', 'view_template_lvtn'), ('20240', '0', '0', 'admin-full-quyen-van-hanh-tam', 'center_search'), ('21756', '0', '0', 'admin-it-quan-ly-phan-mem', 'edit_main_group'), ('21755', '0', '0', 'admin-it-quan-ly-phan-mem', 'add_decided_academic'), ('21948', '0', '0', 'fsb-dao-tao--giao-vu', 'news_delete'), ('21947', '0', '0', 'fsb-dao-tao--giao-vu', 'news_view_hidden'), ('21946', '0', '0', 'fsb-dao-tao--giao-vu', 'news_add'), ('21945', '0', '0', 'fsb-dao-tao--giao-vu', 'news_edit'), ('21944', '0', '0', 'fsb-dao-tao--giao-vu', 'slot_view_list'), ('21943', '0', '0', 'fsb-dao-tao--giao-vu', 'slot_view'), ('21942', '0', '0', 'fsb-dao-tao--giao-vu', 'slot_add'), ('21941', '0', '0', 'fsb-dao-tao--giao-vu', 'syllabus_create_plan'), ('21940', '0', '0', 'fsb-dao-tao--giao-vu', 'subject_view_list'), ('21939', '0', '0', 'fsb-dao-tao--giao-vu', 'subject_view'), ('21938', '0', '0', 'fsb-dao-tao--giao-vu', 'permission_view_list'), ('21937', '0', '0', 'fsb-dao-tao--giao-vu', 'activity_delete'), ('21936', '0', '0', 'fsb-dao-tao--giao-vu', 'activity_delete_series'), ('21935', '0', '0', 'fsb-dao-tao--giao-vu', 'room_view_list'), ('21934', '0', '0', 'fsb-dao-tao--giao-vu', 'activity_import'), ('21933', '0', '0', 'fsb-dao-tao--giao-vu', 'activity_change'), ('21932', '0', '0', 'fsb-dao-tao--giao-vu', 'activity_add'), ('21931', '0', '0', 'fsb-dao-tao--giao-vu', 'send_noti_student_status'), ('21930', '0', '0', 'fsb-dao-tao--giao-vu', 'send_noti_user_login'), ('21929', '0', '0', 'fsb-dao-tao--giao-vu', 'send_noti_list_student'), ('21928', '0', '0', 'fsb-dao-tao--giao-vu', 'send_noti_class'), ('21927', '0', '0', 'fsb-dao-tao--giao-vu', 'send_noti_main_class'), ('21926', '0', '0', 'fsb-dao-tao--giao-vu', 'send_email'), ('21925', '0', '0', 'fsb-dao-tao--giao-vu', 'view_branch'), ('21924', '0', '0', 'fsb-dao-tao--giao-vu', 'course_view_list'), ('21923', '0', '0', 'fsb-dao-tao--giao-vu', 'course_import'), ('21922', '0', '0', 'fsb-dao-tao--giao-vu', 'course_add'), ('21921', '0', '0', 'fsb-dao-tao--giao-vu', 'group_delete'), ('21920', '0', '0', 'fsb-dao-tao--giao-vu', 'delete_student_by_group_subject'), ('21919', '0', '0', 'fsb-dao-tao--giao-vu', 'group_member_view'), ('21918', '0', '0', 'fsb-dao-tao--giao-vu', 'group_view_list'), ('21917', '0', '0', 'fsb-dao-tao--giao-vu', 'group_add_member'), ('21916', '0', '0', 'fsb-dao-tao--giao-vu', 'group_add'), ('21915', '0', '0', 'fsb-dao-tao--giao-vu', 'add_student_to_group_subject'), ('21914', '0', '0', 'fsb-dao-tao--giao-vu', 'group_import'), ('21913', '0', '0', 'fsb-dao-tao--giao-vu', 'grade_book_view'), ('21912', '0', '0', 'fsb-dao-tao--giao-vu', 'view_grade_in_group_subject'), ('21911', '0', '0', 'fsb-dao-tao--giao-vu', 'view_grade_history'), ('21910', '0', '0', 'fsb-dao-tao--giao-vu', 'grade_export'), ('21909', '0', '0', 'fsb-dao-tao--giao-vu', 'import_update_user_hoso'), ('21908', '0', '0', 'fsb-dao-tao--giao-vu', 'import_update_user_bang'), ('21907', '0', '0', 'fsb-dao-tao--giao-vu', 'post_enrollment_input'), ('21906', '0', '0', 'fsb-dao-tao--giao-vu', 'post_degree_input'), ('21905', '0', '0', 'fsb-dao-tao--giao-vu', 'view_template_vbpl'), ('21904', '0', '0', 'fsb-dao-tao--giao-vu', 'add_dropout_bvlvtn'), ('21903', '0', '0', 'fsb-dao-tao--giao-vu', 'add_dropout_phieunop_draft'), ('21902', '0', '0', 'fsb-dao-tao--giao-vu', 'add_dropout_gvhdlv'), ('11522', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'slot_view'), ('11521', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'subject_view_list'), ('11520', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'subject_view'), ('11519', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'add_dropout_gvhdlv'), ('11518', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'activity_import'), ('11517', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'activity_change'), ('11516', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'activity_add'), ('11515', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'course_view_list'), ('11514', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'group_member_view'), ('11513', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'group_view_list'), ('11512', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'area_view_list'), ('11511', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'attendance_view'), ('6886', '0', '0', 'quyen-mo-so-diem', 'grade_lock_unlock'), ('21872', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'view_grade_in_group_subject'), ('21617', '0', '0', 'admin-full-quyen', 'add_dropout_phieunop_draft'), ('22068', '0', '0', 'fsb-dao-tao--truong-phong-', 'send_noti_student_status'), ('22067', '0', '0', 'fsb-dao-tao--truong-phong-', 'send_noti_user_login'), ('22066', '0', '0', 'fsb-dao-tao--truong-phong-', 'send_noti_list_student'), ('21754', '0', '0', 'admin-it-quan-ly-phan-mem', 'add_dropout_only'), ('20836', '0', '0', 'fsb-dean', 'permission_add'), ('20835', '0', '0', 'fsb-dean', 'send_noti_all_campus'), ('20834', '0', '0', 'fsb-dean', 'remove_student_group_late'), ('20833', '0', '0', 'fsb-dean', 'area_add'), ('20832', '0', '0', 'fsb-dean', 'view_decided_academic'), ('20831', '0', '0', 'fsb-dean', 'add_decided_academic'), ('20830', '0', '0', 'fsb-dean', 'manage_deparment'), ('20829', '0', '0', 'fsb-dean', 'ignore_attendance_after_3_session'), ('21871', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'view_grade_history'), ('21870', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'view_template_vbpl'), ('21869', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'view_template_lvtn'), ('21868', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'view_main_group'), ('21228', '0', '0', 'fsb-dao-tao--khao-thi', 'send_noti_main_class'), ('21227', '0', '0', 'fsb-dao-tao--khao-thi', 'send_email'), ('21226', '0', '0', 'fsb-dao-tao--khao-thi', 'export_student_list_exam'), ('21225', '0', '0', 'fsb-dao-tao--khao-thi', 'restudy_export'), ('21224', '0', '0', 'fsb-dao-tao--khao-thi', 'grade_book_view'), ('21223', '0', '0', 'fsb-dao-tao--khao-thi', 'view_grade_in_group_subject'), ('21222', '0', '0', 'fsb-dao-tao--khao-thi', 'view_grade_history'), ('21221', '0', '0', 'fsb-dao-tao--khao-thi', 'unlock_grade'), ('21220', '0', '0', 'fsb-dao-tao--khao-thi', 'lock_grade'), ('21219', '0', '0', 'fsb-dao-tao--khao-thi', 'grade_import'), ('21218', '0', '0', 'fsb-dao-tao--khao-thi', 'grade_save'), ('21217', '0', '0', 'fsb-dao-tao--khao-thi', 'grade_lock_unlock'), ('21216', '0', '0', 'fsb-dao-tao--khao-thi', 'import_mark_without_detail'), ('21215', '0', '0', 'fsb-dao-tao--khao-thi', 'grade_export'), ('21214', '0', '0', 'fsb-dao-tao--khao-thi', 'view_template_vbpl'), ('21213', '0', '0', 'fsb-dao-tao--khao-thi', 'add_dropout_bvlvtn'), ('21212', '0', '0', 'fsb-dao-tao--khao-thi', 'add_dropout_phieunop_draft'), ('22202', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'group_view_list'), ('21616', '0', '0', 'admin-full-quyen', 'add_dropout_gvhdlv'), ('21615', '0', '0', 'admin-full-quyen', 'view_template_lvtn'), ('21614', '0', '0', 'admin-full-quyen', 'manage_template_lvtn'), ('21613', '0', '0', 'admin-full-quyen', 'delete_main_group'), ('21612', '0', '0', 'admin-full-quyen', 'view_main_group'), ('21611', '0', '0', 'admin-full-quyen', 'add_main_group'), ('21610', '0', '0', 'admin-full-quyen', 'edit_main_group'), ('21609', '0', '0', 'admin-full-quyen', 'view_decided_academic'), ('21753', '0', '0', 'admin-it-quan-ly-phan-mem', 'delete_main_class'), ('21867', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'view_decided_academic'), ('21995', '0', '0', 'fsb-dao-tao--fcu-vip', 'user_view_list'), ('5529', '0', '0', 'quyen-them-anh-hoc-vien', 'user_view_list'), ('21608', '0', '0', 'admin-full-quyen', 'add_decided_academic'), ('21607', '0', '0', 'admin-full-quyen', 'add_dropout_only'), ('21606', '0', '0', 'admin-full-quyen', 'delete_main_class'), ('21605', '0', '0', 'admin-full-quyen', 'view_group_duppicate'), ('21604', '0', '0', 'admin-full-quyen', 'manage_group_duppicate'), ('21603', '0', '0', 'admin-full-quyen', 'student_import'), ('18039', '0', '0', 'quyenvip-xoa-lop-mon-sau-khi-da-hoc', 'group_delete'), ('18038', '0', '0', 'quyenvip-xoa-lop-mon-sau-khi-da-hoc', 'remove_student_group_late'), ('5528', '0', '0', 'quyen-them-anh-hoc-vien', 'user_add'), ('21602', '0', '0', 'admin-full-quyen', 'view_status_student_list'), ('21601', '0', '0', 'admin-full-quyen', 'tranfer_campus'), ('21600', '0', '0', 'admin-full-quyen', 'view_document'), ('21599', '0', '0', 'admin-full-quyen', 'manage_document_in_group'), ('21598', '0', '0', 'admin-full-quyen', 'active_document_lms'), ('21597', '0', '0', 'admin-full-quyen', 'delete_specialized'), ('21596', '0', '0', 'admin-full-quyen', 'view_specialized'), ('21595', '0', '0', 'admin-full-quyen', 'add_specialized'), ('21594', '0', '0', 'admin-full-quyen', 'edit_specialized'), ('21593', '0', '0', 'admin-full-quyen', 'view_department'), ('21592', '0', '0', 'admin-full-quyen', 'manage_deparment'), ('21591', '0', '0', 'admin-full-quyen', 'attendance_export'), ('21590', '0', '0', 'admin-full-quyen', 'attendance_view'), ('21589', '0', '0', 'admin-full-quyen', 'missing_attendance'), ('21588', '0', '0', 'admin-full-quyen', 'attendance_edit'), ('21587', '0', '0', 'admin-full-quyen', 'ignore_attendance_after_3_session'), ('21586', '0', '0', 'admin-full-quyen', 'ignore_attendance'), ('21585', '0', '0', 'admin-full-quyen', 'attendance_take'), ('5683', '0', '0', 'fsb-giang-vien', 'center_search'), ('21584', '0', '0', 'admin-full-quyen', 'assign_mama'), ('21583', '0', '0', 'admin-full-quyen', 'report_reservation'), ('21582', '0', '0', 'admin-full-quyen', 'report_delay_subject'), ('21581', '0', '0', 'admin-full-quyen', 'view_report_count_student_manage'), ('21580', '0', '0', 'admin-full-quyen', 'report_lv_miss_deadline'), ('21752', '0', '0', 'admin-it-quan-ly-phan-mem', 'view_group_duppicate'), ('12161', '0', '0', 'admin-backup-csdl', 'delete_main_class'), ('21866', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'view_group_duppicate'), ('21901', '0', '0', 'fsb-dao-tao--giao-vu', 'view_template_lvtn'), ('21900', '0', '0', 'fsb-dao-tao--giao-vu', 'view_main_group'), ('21899', '0', '0', 'fsb-dao-tao--giao-vu', 'add_main_group'), ('21211', '0', '0', 'fsb-dao-tao--khao-thi', 'add_dropout_gvhdlv'), ('21210', '0', '0', 'fsb-dao-tao--khao-thi', 'view_template_lvtn'), ('21209', '0', '0', 'fsb-dao-tao--khao-thi', 'view_decided_academic'), ('21208', '0', '0', 'fsb-dao-tao--khao-thi', 'add_decided_academic'), ('21207', '0', '0', 'fsb-dao-tao--khao-thi', 'add_dropout_only'), ('21206', '0', '0', 'fsb-dao-tao--khao-thi', 'tranfer_campus'), ('22065', '0', '0', 'fsb-dao-tao--truong-phong-', 'send_noti_class'), ('22064', '0', '0', 'fsb-dao-tao--truong-phong-', 'send_noti_main_class'), ('22063', '0', '0', 'fsb-dao-tao--truong-phong-', 'send_email'), ('22062', '0', '0', 'fsb-dao-tao--truong-phong-', 'view_branch'), ('22061', '0', '0', 'fsb-dao-tao--truong-phong-', 'course_delete'), ('22060', '0', '0', 'fsb-dao-tao--truong-phong-', 'course_view_list'), ('22059', '0', '0', 'fsb-dao-tao--truong-phong-', 'course_import'), ('22058', '0', '0', 'fsb-dao-tao--truong-phong-', 'course_add'), ('22057', '0', '0', 'fsb-dao-tao--truong-phong-', 'group_delete'), ('22056', '0', '0', 'fsb-dao-tao--truong-phong-', 'remove_student_group_late'), ('22055', '0', '0', 'fsb-dao-tao--truong-phong-', 'delete_student_by_group_subject'), ('10655', '0', '0', 'fsb-hanh-chinh-book-phong', 'center_search'), ('10654', '0', '0', 'fsb-hanh-chinh-book-phong', 'ignore_duppicate_activity'), ('19009', '0', '0', 'fsb-mama-ctv-os', 'attendance_view'), ('19008', '0', '0', 'fsb-mama-ctv-os', 'missing_attendance'), ('19007', '0', '0', 'fsb-mama-ctv-os', 'attendance_take'), ('19006', '0', '0', 'fsb-mama-ctv-os', 'report_reservation'), ('22131', '0', '0', 'fsb-mama-full-time', 'attendance_take'), ('22171', '0', '0', 'fsb-qa', 'view_grade_history'), ('22170', '0', '0', 'fsb-qa', 'view_report_finance_general_of_manager'), ('21183', '0', '0', 'fsb-thu-ngan', 'send_email'), ('21182', '0', '0', 'fsb-thu-ngan', 'group_view_list'), ('21181', '0', '0', 'fsb-thu-ngan', 'restudy_export'), ('21180', '0', '0', 'fsb-thu-ngan', 'grade_export'), ('18053', '0', '0', 'quyenvip-mien-diem-danh-sau-3-session', 'attendance_edit'), ('18052', '0', '0', 'quyenvip-mien-diem-danh-sau-3-session', 'ignore_attendance_after_3_session'), ('18051', '0', '0', 'quyenvip-mien-diem-danh-sau-3-session', 'ignore_attendance'), ('21179', '0', '0', 'fsb-thu-ngan', 'delete_invoice'), ('21178', '0', '0', 'fsb-thu-ngan', 'manage_invoice'), ('21177', '0', '0', 'fsb-thu-ngan', 'insert_finance_manual'), ('21176', '0', '0', 'fsb-thu-ngan', 'insert_finance_import_excel'), ('21175', '0', '0', 'fsb-thu-ngan', 'convert_student_fee'), ('21174', '0', '0', 'fsb-thu-ngan', 'view_report_finance_general_of_finance'), ('21173', '0', '0', 'fsb-thu-ngan', 'view_report_finance_general_of_manager'), ('21172', '0', '0', 'fsb-thu-ngan', 'view_template_vbpl'), ('21171', '0', '0', 'fsb-thu-ngan', 'view_template_lvtn'), ('21991', '0', '0', 'fsb-dao-tao--fcu-vip', 'room_view_list'), ('21990', '0', '0', 'fsb-dao-tao--fcu-vip', 'send_noti_student_status'), ('21989', '0', '0', 'fsb-dao-tao--fcu-vip', 'send_noti_user_login'), ('21988', '0', '0', 'fsb-dao-tao--fcu-vip', 'send_noti_list_student'), ('21987', '0', '0', 'fsb-dao-tao--fcu-vip', 'send_noti_class'), ('21986', '0', '0', 'fsb-dao-tao--fcu-vip', 'send_noti_main_class'), ('21985', '0', '0', 'fsb-dao-tao--fcu-vip', 'send_email'), ('21984', '0', '0', 'fsb-dao-tao--fcu-vip', 'course_view_list'), ('21983', '0', '0', 'fsb-dao-tao--fcu-vip', 'group_member_view'), ('21982', '0', '0', 'fsb-dao-tao--fcu-vip', 'group_view_list'), ('21981', '0', '0', 'fsb-dao-tao--fcu-vip', 'area_view_list'), ('21980', '0', '0', 'fsb-dao-tao--fcu-vip', 'restudy_export'), ('21979', '0', '0', 'fsb-dao-tao--fcu-vip', 'grade_book_view'), ('21978', '0', '0', 'fsb-dao-tao--fcu-vip', 'view_grade_in_group_subject'), ('21977', '0', '0', 'fsb-dao-tao--fcu-vip', 'view_grade_history'), ('21976', '0', '0', 'fsb-dao-tao--fcu-vip', 'grade_export'), ('21975', '0', '0', 'fsb-dao-tao--fcu-vip', 'view_report_finance_general_of_manager'), ('21974', '0', '0', 'fsb-dao-tao--fcu-vip', 'view_document'), ('21973', '0', '0', 'fsb-dao-tao--fcu-vip', 'view_department'), ('21972', '0', '0', 'fsb-dao-tao--fcu-vip', 'attendance_export'), ('21971', '0', '0', 'fsb-dao-tao--fcu-vip', 'attendance_view'), ('21751', '0', '0', 'admin-it-quan-ly-phan-mem', 'manage_group_duppicate'), ('21963', '0', '0', 'fsb-dao-tao--fcu-co-so', 'group_view_list'), ('21962', '0', '0', 'fsb-dao-tao--fcu-co-so', 'restudy_export'), ('21961', '0', '0', 'fsb-dao-tao--fcu-co-so', 'grade_book_view'), ('21960', '0', '0', 'fsb-dao-tao--fcu-co-so', 'view_grade_in_group_subject'), ('21959', '0', '0', 'fsb-dao-tao--fcu-co-so', 'view_grade_history'), ('21958', '0', '0', 'fsb-dao-tao--fcu-co-so', 'grade_export'), ('21957', '0', '0', 'fsb-dao-tao--fcu-co-so', 'view_document'), ('21956', '0', '0', 'fsb-dao-tao--fcu-co-so', 'view_department'), ('21955', '0', '0', 'fsb-dao-tao--fcu-co-so', 'attendance_export'), ('21954', '0', '0', 'fsb-dao-tao--fcu-co-so', 'attendance_view'), ('21970', '0', '0', 'fsb-dao-tao--fcu-vip', 'missing_attendance'), ('21969', '0', '0', 'fsb-dao-tao--fcu-vip', 'report_reservation'), ('21953', '0', '0', 'fsb-dao-tao--fcu-co-so', 'missing_attendance'), ('21952', '0', '0', 'fsb-dao-tao--fcu-co-so', 'report_reservation'), ('21750', '0', '0', 'admin-it-quan-ly-phan-mem', 'student_import'), ('21749', '0', '0', 'admin-it-quan-ly-phan-mem', 'view_status_student_list'), ('21748', '0', '0', 'admin-it-quan-ly-phan-mem', 'tranfer_campus'), ('21865', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'view_document'), ('21864', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'manage_document_in_group'), ('14637', '0', '0', 'fsb-cbnv', 'center_search'), ('21898', '0', '0', 'fsb-dao-tao--giao-vu', 'edit_main_group'), ('21897', '0', '0', 'fsb-dao-tao--giao-vu', 'view_decided_academic'), ('5527', '0', '0', 'quyen-them-anh-hoc-vien', 'user_import'), ('21205', '0', '0', 'fsb-dao-tao--khao-thi', 'view_department'), ('21204', '0', '0', 'fsb-dao-tao--khao-thi', 'attendance_export'), ('22054', '0', '0', 'fsb-dao-tao--truong-phong-', 'group_member_view'), ('21896', '0', '0', 'fsb-dao-tao--giao-vu', 'add_decided_academic'), ('22053', '0', '0', 'fsb-dao-tao--truong-phong-', 'group_view_list'), ('22052', '0', '0', 'fsb-dao-tao--truong-phong-', 'group_add_member'), ('22051', '0', '0', 'fsb-dao-tao--truong-phong-', 'group_add'), ('22050', '0', '0', 'fsb-dao-tao--truong-phong-', 'add_student_to_group_subject'), ('22049', '0', '0', 'fsb-dao-tao--truong-phong-', 'group_import'), ('22048', '0', '0', 'fsb-dao-tao--truong-phong-', 'restudy_export'), ('22047', '0', '0', 'fsb-dao-tao--truong-phong-', 'grade_book_view'), ('22046', '0', '0', 'fsb-dao-tao--truong-phong-', 'view_grade_in_group_subject'), ('22045', '0', '0', 'fsb-dao-tao--truong-phong-', 'view_grade_history'), ('22044', '0', '0', 'fsb-dao-tao--truong-phong-', 'unlock_grade'), ('22043', '0', '0', 'fsb-dao-tao--truong-phong-', 'lock_grade'), ('22042', '0', '0', 'fsb-dao-tao--truong-phong-', 'grade_lock_unlock'), ('22041', '0', '0', 'fsb-dao-tao--truong-phong-', 'grade_export'), ('22040', '0', '0', 'fsb-dao-tao--truong-phong-', 'view_report_finance_general_of_manager'), ('21747', '0', '0', 'admin-it-quan-ly-phan-mem', 'view_document'), ('21746', '0', '0', 'admin-it-quan-ly-phan-mem', 'manage_document_in_group'), ('21745', '0', '0', 'admin-it-quan-ly-phan-mem', 'active_document_lms'), ('21744', '0', '0', 'admin-it-quan-ly-phan-mem', 'delete_specialized'), ('21743', '0', '0', 'admin-it-quan-ly-phan-mem', 'view_specialized'), ('21742', '0', '0', 'admin-it-quan-ly-phan-mem', 'add_specialized'), ('21741', '0', '0', 'admin-it-quan-ly-phan-mem', 'edit_specialized'), ('21740', '0', '0', 'admin-it-quan-ly-phan-mem', 'view_department'), ('21739', '0', '0', 'admin-it-quan-ly-phan-mem', 'manage_deparment'), ('21738', '0', '0', 'admin-it-quan-ly-phan-mem', 'attendance_export'), ('21737', '0', '0', 'admin-it-quan-ly-phan-mem', 'attendance_view'), ('21736', '0', '0', 'admin-it-quan-ly-phan-mem', 'missing_attendance'), ('21735', '0', '0', 'admin-it-quan-ly-phan-mem', 'attendance_edit'), ('21734', '0', '0', 'admin-it-quan-ly-phan-mem', 'ignore_attendance_after_3_session'), ('21733', '0', '0', 'admin-it-quan-ly-phan-mem', 'ignore_attendance'), ('21895', '0', '0', 'fsb-dao-tao--giao-vu', 'view_group_duppicate'), ('21894', '0', '0', 'fsb-dao-tao--giao-vu', 'manage_group_duppicate'), ('21893', '0', '0', 'fsb-dao-tao--giao-vu', 'student_import'), ('21892', '0', '0', 'fsb-dao-tao--giao-vu', 'view_status_student_list'), ('21891', '0', '0', 'fsb-dao-tao--giao-vu', 'tranfer_campus'), ('22039', '0', '0', 'fsb-dao-tao--truong-phong-', 'view_template_vbpl'), ('22038', '0', '0', 'fsb-dao-tao--truong-phong-', 'view_template_lvtn'), ('22037', '0', '0', 'fsb-dao-tao--truong-phong-', 'delete_main_group'), ('22036', '0', '0', 'fsb-dao-tao--truong-phong-', 'view_main_group'), ('22035', '0', '0', 'fsb-dao-tao--truong-phong-', 'view_decided_academic'), ('22034', '0', '0', 'fsb-dao-tao--truong-phong-', 'view_group_duppicate'), ('22033', '0', '0', 'fsb-dao-tao--truong-phong-', 'manage_group_duppicate'), ('22032', '0', '0', 'fsb-dao-tao--truong-phong-', 'view_document'), ('22031', '0', '0', 'fsb-dao-tao--truong-phong-', 'view_specialized'), ('22030', '0', '0', 'fsb-dao-tao--truong-phong-', 'view_department'), ('22029', '0', '0', 'fsb-dao-tao--truong-phong-', 'attendance_export'), ('21203', '0', '0', 'fsb-dao-tao--khao-thi', 'attendance_view'), ('21202', '0', '0', 'fsb-dao-tao--khao-thi', 'missing_attendance'), ('21201', '0', '0', 'fsb-dao-tao--khao-thi', 'attendance_edit'), ('22169', '0', '0', 'fsb-qa', 'view_template_vbpl'), ('21890', '0', '0', 'fsb-dao-tao--giao-vu', 'view_document'), ('21889', '0', '0', 'fsb-dao-tao--giao-vu', 'view_specialized'), ('21170', '0', '0', 'fsb-thu-ngan', 'view_main_group'), ('22168', '0', '0', 'fsb-qa', 'view_template_lvtn'), ('22130', '0', '0', 'fsb-mama-full-time', 'assign_mama'), ('22016', '0', '0', 'fsb-dao-tao--truong-ban', 'view_branch'), ('21269', '0', '0', 'fsb-dao-tao--luan-van-tn', 'view_template_vbpl'), ('6735', '0', '0', 'quyen-full-notification---tin-tuc', 'news_delete'), ('6734', '0', '0', 'quyen-full-notification---tin-tuc', 'news_view_hidden'), ('6733', '0', '0', 'quyen-full-notification---tin-tuc', 'news_add'), ('6732', '0', '0', 'quyen-full-notification---tin-tuc', 'news_edit'), ('6731', '0', '0', 'quyen-full-notification---tin-tuc', 'news_post'), ('6730', '0', '0', 'quyen-full-notification---tin-tuc', 'send_noti_list_student'), ('6729', '0', '0', 'quyen-full-notification---tin-tuc', 'send_noti_student_status'), ('6728', '0', '0', 'quyen-full-notification---tin-tuc', 'send_noti_user_login'), ('6727', '0', '0', 'quyen-full-notification---tin-tuc', 'send_noti_class'), ('6726', '0', '0', 'quyen-full-notification---tin-tuc', 'send_noti_main_class'), ('6725', '0', '0', 'quyen-full-notification---tin-tuc', 'send_noti_all_campus'), ('21268', '0', '0', 'fsb-dao-tao--luan-van-tn', 'add_note_lvtn_teacher'), ('11510', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'report_reservation'), ('11509', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'report_delay_subject'), ('11508', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'view_report_count_student_manage'), ('11507', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'report_lv_miss_deadline'), ('6753', '0', '0', 'quyen-full-quyen-tin-tuc', 'news_delete'), ('6752', '0', '0', 'quyen-full-quyen-tin-tuc', 'news_view_hidden'), ('6751', '0', '0', 'quyen-full-quyen-tin-tuc', 'news_add'), ('6750', '0', '0', 'quyen-full-quyen-tin-tuc', 'news_edit'), ('6749', '0', '0', 'quyen-full-quyen-tin-tuc', 'news_post'), ('6748', '0', '0', 'quyen-full-quyen-tin-tuc', 'center_search'), ('2676', '0', '0', 'quyen-full-quyen-notification', 'send_email'), ('2677', '0', '0', 'quyen-full-quyen-notification', 'send_noti_all_campus'), ('2678', '0', '0', 'quyen-full-quyen-notification', 'send_noti_class'), ('2679', '0', '0', 'quyen-full-quyen-notification', 'send_noti_user_login'), ('2680', '0', '0', 'quyen-full-quyen-notification', 'send_noti_student_status'), ('2681', '0', '0', 'quyen-full-quyen-notification', 'send_noti_list_student'), ('22098', '0', '0', 'fsb-mama-tong-quan', 'view_decided_academic'), ('22097', '0', '0', 'fsb-mama-tong-quan', 'view_document'), ('22028', '0', '0', 'fsb-dao-tao--truong-phong-', 'attendance_view'), ('22027', '0', '0', 'fsb-dao-tao--truong-phong-', 'missing_attendance'), ('22026', '0', '0', 'fsb-dao-tao--truong-phong-', 'report_reservation'), ('22096', '0', '0', 'fsb-mama-tong-quan', 'view_department'), ('22095', '0', '0', 'fsb-mama-tong-quan', 'attendance_export'), ('22094', '0', '0', 'fsb-mama-tong-quan', 'attendance_view'), ('21888', '0', '0', 'fsb-dao-tao--giao-vu', 'view_department'), ('21200', '0', '0', 'fsb-dao-tao--khao-thi', 'assign_mama'), ('21199', '0', '0', 'fsb-dao-tao--khao-thi', 'report_reservation'), ('21198', '0', '0', 'fsb-dao-tao--khao-thi', 'report_delay_subject'), ('21732', '0', '0', 'admin-it-quan-ly-phan-mem', 'attendance_take'), ('21169', '0', '0', 'fsb-thu-ngan', 'view_decided_academic'), ('21887', '0', '0', 'fsb-dao-tao--giao-vu', 'attendance_export'), ('21886', '0', '0', 'fsb-dao-tao--giao-vu', 'attendance_view'), ('21885', '0', '0', 'fsb-dao-tao--giao-vu', 'missing_attendance'), ('11506', '0', '0', 'fsb-dao-tao--giao-vu-ctv', 'center_search'), ('22093', '0', '0', 'fsb-mama-tong-quan', 'missing_attendance'), ('22092', '0', '0', 'fsb-mama-tong-quan', 'attendance_edit'), ('22082', '0', '0', 'fsb-giam-doc-co-so', 'view_report_finance_general_of_manager'), ('22081', '0', '0', 'fsb-giam-doc-co-so', 'view_template_vbpl'), ('22080', '0', '0', 'fsb-giam-doc-co-so', 'view_template_lvtn'), ('22079', '0', '0', 'fsb-giam-doc-co-so', 'view_decided_academic'), ('22078', '0', '0', 'fsb-giam-doc-co-so', 'view_document'), ('22077', '0', '0', 'fsb-giam-doc-co-so', 'view_specialized'), ('22076', '0', '0', 'fsb-giam-doc-co-so', 'view_department'), ('22075', '0', '0', 'fsb-giam-doc-co-so', 'report_reservation'), ('21168', '0', '0', 'fsb-thu-ngan', 'view_specialized'), ('22015', '0', '0', 'fsb-dao-tao--truong-ban', 'course_view_list'), ('22025', '0', '0', 'fsb-dao-tao--truong-phong-', 'report_delay_subject'), ('21267', '0', '0', 'fsb-dao-tao--luan-van-tn', 'add_dropout_bvlvtn'), ('21266', '0', '0', 'fsb-dao-tao--luan-van-tn', 'add_dropout_phieunop_draft'), ('21884', '0', '0', 'fsb-dao-tao--giao-vu', 'report_reservation'), ('21883', '0', '0', 'fsb-dao-tao--giao-vu', 'report_delay_subject'), ('10669', '0', '0', 'fsb-hanh-chinh-book-phong', 'user_view_list'), ('22167', '0', '0', 'fsb-qa', 'view_main_group'), ('19081', '0', '0', 'ho-dao-tao--them-sua-giang-vien', 'center_search'), ('17061', '0', '0', 'quyen-upload-lvtn-mau-ho', 'manage_template_lvtn'), ('17060', '0', '0', 'quyen-upload-lvtn-mau-ho', 'center_search'), ('21731', '0', '0', 'admin-it-quan-ly-phan-mem', 'assign_mama'), ('21730', '0', '0', 'admin-it-quan-ly-phan-mem', 'report_reservation'), ('21729', '0', '0', 'admin-it-quan-ly-phan-mem', 'report_delay_subject'), ('22166', '0', '0', 'fsb-qa', 'view_decided_academic'), ('22165', '0', '0', 'fsb-qa', 'view_document'), ('22164', '0', '0', 'fsb-qa', 'view_specialized'), ('22163', '0', '0', 'fsb-qa', 'view_department'), ('22162', '0', '0', 'fsb-qa', 'attendance_export'), ('22161', '0', '0', 'fsb-qa', 'attendance_view'), ('20239', '0', '0', 'admin-full-quyen-van-hanh-tam', 'ignore_duppicate_activity'), ('21728', '0', '0', 'admin-it-quan-ly-phan-mem', 'view_report_count_student_manage'), ('21265', '0', '0', 'fsb-dao-tao--luan-van-tn', 'add_dropout_gvhdlv'), ('21264', '0', '0', 'fsb-dao-tao--luan-van-tn', 'view_template_lvtn'), ('21263', '0', '0', 'fsb-dao-tao--luan-van-tn', 'view_main_group'), ('21262', '0', '0', 'fsb-dao-tao--luan-van-tn', 'view_decided_academic'), ('21882', '0', '0', 'fsb-dao-tao--giao-vu', 'view_report_count_student_manage'), ('21881', '0', '0', 'fsb-dao-tao--giao-vu', 'report_lv_miss_deadline'), ('21579', '0', '0', 'admin-full-quyen', 'configuration_delete'), ('21578', '0', '0', 'admin-full-quyen', 'config_view_list'), ('21727', '0', '0', 'admin-it-quan-ly-phan-mem', 'report_lv_miss_deadline'), ('21726', '0', '0', 'admin-it-quan-ly-phan-mem', 'configuration_delete'), ('20828', '0', '0', 'admin-it-support', 'role_view_list'), ('21725', '0', '0', 'admin-it-quan-ly-phan-mem', 'config_view_list'), ('21261', '0', '0', 'fsb-dao-tao--luan-van-tn', 'add_decided_academic'), ('21260', '0', '0', 'fsb-dao-tao--luan-van-tn', 'add_dropout_only'), ('22201', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'group_add'), ('20827', '0', '0', 'admin-it-support', 'manage_mama'), ('20826', '0', '0', 'admin-it-support', 'add_edit_teacher'), ('21167', '0', '0', 'fsb-thu-ngan', 'view_department'), ('16374', '0', '0', 'fsb-qa-fE', 'slot_view'), ('16373', '0', '0', 'fsb-qa-fE', 'view_branch'), ('16372', '0', '0', 'fsb-qa-fE', 'course_view_list'), ('16371', '0', '0', 'fsb-qa-fE', 'group_view_list'), ('16370', '0', '0', 'fsb-qa-fE', 'view_grade_in_group_subject'), ('16369', '0', '0', 'fsb-qa-fE', 'grade_export'), ('16368', '0', '0', 'fsb-qa-fE', 'attendance_view'), ('16367', '0', '0', 'fsb-qa-fE', 'view_status_student_list'), ('16366', '0', '0', 'fsb-qa-fE', 'view_specialized'), ('16365', '0', '0', 'fsb-qa-fE', 'view_department'), ('16364', '0', '0', 'fsb-qa-fE', 'center_search'), ('22091', '0', '0', 'fsb-mama-tong-quan', 'ignore_attendance'), ('21863', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'active_document_lms'), ('21862', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'view_department'), ('22014', '0', '0', 'fsb-dao-tao--truong-ban', 'group_member_view'), ('22013', '0', '0', 'fsb-dao-tao--truong-ban', 'group_view_list'), ('22012', '0', '0', 'fsb-dao-tao--truong-ban', 'grade_book_view'), ('22011', '0', '0', 'fsb-dao-tao--truong-ban', 'view_grade_in_group_subject'), ('22010', '0', '0', 'fsb-dao-tao--truong-ban', 'view_grade_history'), ('22009', '0', '0', 'fsb-dao-tao--truong-ban', 'view_report_finance_general_of_manager'), ('22008', '0', '0', 'fsb-dao-tao--truong-ban', 'view_template_vbpl'), ('22007', '0', '0', 'fsb-dao-tao--truong-ban', 'view_template_lvtn'), ('22006', '0', '0', 'fsb-dao-tao--truong-ban', 'view_decided_academic'), ('22005', '0', '0', 'fsb-dao-tao--truong-ban', 'view_status_student_list'), ('22004', '0', '0', 'fsb-dao-tao--truong-ban', 'view_document'), ('22003', '0', '0', 'fsb-dao-tao--truong-ban', 'view_specialized'), ('22002', '0', '0', 'fsb-dao-tao--truong-ban', 'view_department'), ('22001', '0', '0', 'fsb-dao-tao--truong-ban', 'attendance_view'), ('22000', '0', '0', 'fsb-dao-tao--truong-ban', 'report_reservation'), ('21999', '0', '0', 'fsb-dao-tao--truong-ban', 'report_delay_subject'), ('21998', '0', '0', 'fsb-dao-tao--truong-ban', 'view_report_count_student_manage'), ('21997', '0', '0', 'fsb-dao-tao--truong-ban', 'report_lv_miss_deadline'), ('21996', '0', '0', 'fsb-dao-tao--truong-ban', 'center_search'), ('12160', '0', '0', 'admin-backup-csdl', 'resolve_issue'), ('12159', '0', '0', 'admin-backup-csdl', 'backup_database'), ('21166', '0', '0', 'fsb-thu-ngan', 'attendance_export'), ('21165', '0', '0', 'fsb-thu-ngan', 'attendance_view'), ('22160', '0', '0', 'fsb-qa', 'missing_attendance'), ('22159', '0', '0', 'fsb-qa', 'report_reservation'), ('19005', '0', '0', 'fsb-mama-ctv-os', 'report_delay_subject'), ('19004', '0', '0', 'fsb-mama-ctv-os', 'center_search'), ('22129', '0', '0', 'fsb-mama-full-time', 'report_reservation'), ('22128', '0', '0', 'fsb-mama-full-time', 'report_delay_subject'), ('22090', '0', '0', 'fsb-mama-tong-quan', 'attendance_take'), ('22089', '0', '0', 'fsb-mama-tong-quan', 'assign_mama'), ('22088', '0', '0', 'fsb-mama-tong-quan', 'report_reservation'), ('22024', '0', '0', 'fsb-dao-tao--truong-phong-', 'view_report_count_student_manage'), ('22023', '0', '0', 'fsb-dao-tao--truong-phong-', 'report_lv_miss_deadline'), ('21968', '0', '0', 'fsb-dao-tao--fcu-vip', 'report_delay_subject'), ('21967', '0', '0', 'fsb-dao-tao--fcu-vip', 'center_search'), ('21951', '0', '0', 'fsb-dao-tao--fcu-co-so', 'report_delay_subject'), ('21950', '0', '0', 'fsb-dao-tao--fcu-co-so', 'center_search'), ('21197', '0', '0', 'fsb-dao-tao--khao-thi', 'report_lv_miss_deadline'), ('21196', '0', '0', 'fsb-dao-tao--khao-thi', 'center_search'), ('21880', '0', '0', 'fsb-dao-tao--giao-vu', 'config_view_list'), ('21879', '0', '0', 'fsb-dao-tao--giao-vu', 'center_search'), ('21724', '0', '0', 'admin-it-quan-ly-phan-mem', 'configuration_add'), ('21723', '0', '0', 'admin-it-quan-ly-phan-mem', 'center_search'), ('6724', '0', '0', 'quyen-full-notification---tin-tuc', 'send_email'), ('20825', '0', '0', 'admin-it-support', 'add_edit_cbnv'), ('21164', '0', '0', 'fsb-thu-ngan', 'report_reservation'), ('21722', '0', '0', 'admin-it-quan-ly-phan-mem', 'resolve_issue'), ('22191', '0', '0', 'fsb-tuyen-sinh-truong-phong', 'view_template_vbpl'), ('22190', '0', '0', 'fsb-tuyen-sinh-truong-phong', 'view_template_lvtn'), ('22189', '0', '0', 'fsb-tuyen-sinh-truong-phong', 'view_status_student_list'), ('20824', '0', '0', 'admin-it-support', 'setup_birthday'), ('21721', '0', '0', 'admin-it-quan-ly-phan-mem', 'rename_student_login'), ('20823', '0', '0', 'admin-it-support', 'user_view_list'), ('20822', '0', '0', 'admin-it-support', 'user_import'), ('20821', '0', '0', 'admin-it-support', 'user_loginas'), ('20820', '0', '0', 'admin-it-support', 'news_delete'), ('20819', '0', '0', 'admin-it-support', 'news_view_hidden'), ('20818', '0', '0', 'admin-it-support', 'news_add'), ('20817', '0', '0', 'admin-it-support', 'news_edit'), ('20816', '0', '0', 'admin-it-support', 'news_post'), ('20815', '0', '0', 'admin-it-support', 'slot_view_list'), ('20814', '0', '0', 'admin-it-support', 'slot_view'), ('20813', '0', '0', 'admin-it-support', 'slot_add'), ('20812', '0', '0', 'admin-it-support', 'syllabus_delete'), ('20811', '0', '0', 'admin-it-support', 'syllabus_add'), ('20810', '0', '0', 'admin-it-support', 'syllabus_create_plan'), ('20809', '0', '0', 'admin-it-support', 'syllabus_ho'), ('20808', '0', '0', 'admin-it-support', 'subject_delete'), ('20807', '0', '0', 'admin-it-support', 'subject_view_list'), ('20806', '0', '0', 'admin-it-support', 'subject_view'), ('20805', '0', '0', 'admin-it-support', 'subject_add'), ('20804', '0', '0', 'admin-it-support', 'subject_import_credit'), ('20803', '0', '0', 'admin-it-support', 'permission_delete'), ('20802', '0', '0', 'admin-it-support', 'permission_view_list'), ('20801', '0', '0', 'admin-it-support', 'permission_add'), ('20800', '0', '0', 'admin-it-support', 'view_organization'), ('20799', '0', '0', 'admin-it-support', 'manage_organization'), ('20798', '0', '0', 'admin-it-support', 'activity_delete');
INSERT INTO `dra_t1_role_permission` VALUES ('20797', '0', '0', 'admin-it-support', 'activity_delete_series'), ('20796', '0', '0', 'admin-it-support', 'room_view_list'), ('20795', '0', '0', 'admin-it-support', 'activity_import'), ('20794', '0', '0', 'admin-it-support', 'activity_change'), ('20793', '0', '0', 'admin-it-support', 'activity_add'), ('20792', '0', '0', 'admin-it-support', 'send_noti_student_status'), ('20791', '0', '0', 'admin-it-support', 'send_noti_user_login'), ('20790', '0', '0', 'admin-it-support', 'send_noti_list_student'), ('20789', '0', '0', 'admin-it-support', 'send_noti_class'), ('20788', '0', '0', 'admin-it-support', 'send_noti_main_class'), ('20787', '0', '0', 'admin-it-support', 'send_noti_all_campus'), ('20786', '0', '0', 'admin-it-support', 'send_email'), ('20785', '0', '0', 'admin-it-support', 'delete_branch'), ('20784', '0', '0', 'admin-it-support', 'view_branch'), ('20783', '0', '0', 'admin-it-support', 'add_branch'), ('20782', '0', '0', 'admin-it-support', 'edit_branch'), ('20781', '0', '0', 'admin-it-support', 'course_delete'), ('20780', '0', '0', 'admin-it-support', 'course_view_list'), ('20779', '0', '0', 'admin-it-support', 'course_import'), ('20778', '0', '0', 'admin-it-support', 'course_add'), ('20777', '0', '0', 'admin-it-support', 'group_delete'), ('20776', '0', '0', 'admin-it-support', 'remove_student_group_late'), ('20775', '0', '0', 'admin-it-support', 'delete_student_by_group_subject'), ('20774', '0', '0', 'admin-it-support', 'group_member_view'), ('20773', '0', '0', 'admin-it-support', 'group_view_list'), ('20772', '0', '0', 'admin-it-support', 'group_add_member'), ('20771', '0', '0', 'admin-it-support', 'group_add'), ('20770', '0', '0', 'admin-it-support', 'add_student_to_group_subject'), ('20769', '0', '0', 'admin-it-support', 'group_import'), ('20768', '0', '0', 'admin-it-support', 'area_view_list'), ('20767', '0', '0', 'admin-it-support', 'area_add'), ('20766', '0', '0', 'admin-it-support', 'export_student_list_exam'), ('20765', '0', '0', 'admin-it-support', 'restudy_export'), ('20764', '0', '0', 'admin-it-support', 'grade_book_view'), ('20763', '0', '0', 'admin-it-support', 'view_grade_in_group_subject'), ('20762', '0', '0', 'admin-it-support', 'view_grade_history'), ('20761', '0', '0', 'admin-it-support', 'unlock_grade'), ('20760', '0', '0', 'admin-it-support', 'lock_grade'), ('20759', '0', '0', 'admin-it-support', 'grade_import'), ('20758', '0', '0', 'admin-it-support', 'grade_save'), ('20757', '0', '0', 'admin-it-support', 'grade_lock_unlock'), ('20756', '0', '0', 'admin-it-support', 'import_mark_without_detail'), ('20755', '0', '0', 'admin-it-support', 'grade_export'), ('20754', '0', '0', 'admin-it-support', 'import_update_user_hoso'), ('20753', '0', '0', 'admin-it-support', 'import_update_user_bang'), ('20752', '0', '0', 'admin-it-support', 'post_enrollment_input'), ('20751', '0', '0', 'admin-it-support', 'post_degree_input'), ('20750', '0', '0', 'admin-it-support', 'delete_invoice'), ('20749', '0', '0', 'admin-it-support', 'update_invoice'), ('20748', '0', '0', 'admin-it-support', 'manage_invoice'), ('20747', '0', '0', 'admin-it-support', 'insert_finance_manual'), ('20746', '0', '0', 'admin-it-support', 'insert_finance_import_excel'), ('20745', '0', '0', 'admin-it-support', 'convert_student_fee'), ('20744', '0', '0', 'admin-it-support', 'view_report_finance_general_of_finance'), ('20743', '0', '0', 'admin-it-support', 'view_report_finance_general_of_manager'), ('20742', '0', '0', 'admin-it-support', 'view_template_vbpl'), ('20741', '0', '0', 'admin-it-support', 'manage_template_vbpl'), ('20740', '0', '0', 'admin-it-support', 'add_dropout_bvlvtn'), ('20739', '0', '0', 'admin-it-support', 'add_dropout_phieunop_draft'), ('20738', '0', '0', 'admin-it-support', 'add_dropout_gvhdlv'), ('20737', '0', '0', 'admin-it-support', 'view_template_lvtn'), ('20736', '0', '0', 'admin-it-support', 'manage_template_lvtn'), ('20735', '0', '0', 'admin-it-support', 'delete_main_group'), ('20734', '0', '0', 'admin-it-support', 'view_main_group'), ('20733', '0', '0', 'admin-it-support', 'add_main_group'), ('20732', '0', '0', 'admin-it-support', 'edit_main_group'), ('20731', '0', '0', 'admin-it-support', 'view_decided_academic'), ('20730', '0', '0', 'admin-it-support', 'add_decided_academic'), ('20729', '0', '0', 'admin-it-support', 'add_dropout_only'), ('20728', '0', '0', 'admin-it-support', 'delete_main_class'), ('20727', '0', '0', 'admin-it-support', 'view_group_duppicate'), ('20726', '0', '0', 'admin-it-support', 'manage_group_duppicate'), ('20725', '0', '0', 'admin-it-support', 'student_import'), ('20724', '0', '0', 'admin-it-support', 'view_status_student_list'), ('20723', '0', '0', 'admin-it-support', 'tranfer_campus'), ('20722', '0', '0', 'admin-it-support', 'manage_document_in_group'), ('20721', '0', '0', 'admin-it-support', 'active_document_lms'), ('20720', '0', '0', 'admin-it-support', 'delete_specialized'), ('20719', '0', '0', 'admin-it-support', 'view_specialized'), ('20718', '0', '0', 'admin-it-support', 'add_specialized'), ('20717', '0', '0', 'admin-it-support', 'edit_specialized'), ('20716', '0', '0', 'admin-it-support', 'view_department'), ('20715', '0', '0', 'admin-it-support', 'manage_deparment'), ('20714', '0', '0', 'admin-it-support', 'attendance_export'), ('20713', '0', '0', 'admin-it-support', 'attendance_view'), ('20712', '0', '0', 'admin-it-support', 'missing_attendance'), ('20711', '0', '0', 'admin-it-support', 'attendance_edit'), ('20710', '0', '0', 'admin-it-support', 'ignore_attendance_after_3_session'), ('20709', '0', '0', 'admin-it-support', 'ignore_attendance'), ('20708', '0', '0', 'admin-it-support', 'attendance_take'), ('20707', '0', '0', 'admin-it-support', 'assign_mama'), ('20706', '0', '0', 'admin-it-support', 'report_reservation'), ('20705', '0', '0', 'admin-it-support', 'report_delay_subject'), ('20704', '0', '0', 'admin-it-support', 'view_report_count_student_manage'), ('20703', '0', '0', 'admin-it-support', 'report_lv_miss_deadline'), ('21577', '0', '0', 'admin-full-quyen', 'configuration_add'), ('21576', '0', '0', 'admin-full-quyen', 'center_search'), ('21575', '0', '0', 'admin-full-quyen', 'resolve_issue'), ('22200', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'view_document'), ('22199', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'manage_document_in_group'), ('22198', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'view_specialized'), ('22197', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'view_department'), ('21966', '0', '0', 'fsb-dao-tao--fcu-co-so', 'user_view_list'), ('21949', '0', '0', 'fsb-dao-tao--giao-vu', 'role_view_list'), ('21877', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'add_edit_teacher'), ('21858', '0', '0', 'admin-it-quan-ly-phan-mem', 'user_export'), ('21718', '0', '0', 'admin-full-quyen', 'role_delete'), ('21574', '0', '0', 'admin-full-quyen', 'rename_student_login'), ('21286', '0', '0', 'test-cac-quyen', 'subject_view_list'), ('21285', '0', '0', 'test-cac-quyen', 'subject_view'), ('21284', '0', '0', 'test-cac-quyen', 'view_template_lvtn'), ('21283', '0', '0', 'test-cac-quyen', 'center_search'), ('22196', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'report_reservation'), ('22195', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'report_delay_subject'), ('22194', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'center_search'), ('16340', '0', '0', 'ho-quyen-them-xoa-giang-vien', 'user_view_list'), ('16341', '0', '0', 'ho-quyen-them-xoa-giang-vien', 'add_edit_teacher'), ('16342', '0', '0', 'ho-quyen-them-xoa-giang-vien', 'upload_image_user'), ('21861', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'attendance_view'), ('21860', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'view_report_count_student_manage'), ('19379', '0', '0', 'quyen-hoc-lieu-active-de-show-hv-tai-co-so', 'active_document_lms'), ('19377', '0', '0', 'quyen-hoc-lieu-them-sua-hoc-lieu-tai-cs', 'manage_document_in_group'), ('16375', '0', '0', 'fsb-qa-fE', 'user_view_list'), ('22022', '0', '0', 'fsb-dao-tao--truong-phong-', 'center_search'), ('22021', '0', '0', 'fsb-dao-tao--truong-phong-', 'ignore_duppicate_activity'), ('22074', '0', '0', 'fsb-giam-doc-co-so', 'view_report_count_student_manage'), ('22073', '0', '0', 'fsb-giam-doc-co-so', 'report_lv_miss_deadline'), ('22087', '0', '0', 'fsb-mama-tong-quan', 'report_delay_subject'), ('22086', '0', '0', 'fsb-mama-tong-quan', 'view_report_count_student_manage'), ('19018', '0', '0', 'fsb-mama-ctv-os', 'slot_view'), ('22127', '0', '0', 'fsb-mama-full-time', 'view_report_count_student_manage'), ('22126', '0', '0', 'fsb-mama-full-time', 'report_lv_miss_deadline'), ('22158', '0', '0', 'fsb-qa', 'report_delay_subject'), ('22157', '0', '0', 'fsb-qa', 'view_report_count_student_manage'), ('22188', '0', '0', 'fsb-tuyen-sinh-truong-phong', 'view_document'), ('22187', '0', '0', 'fsb-tuyen-sinh-truong-phong', 'missing_attendance'), ('19086', '0', '0', 'ho-dao-tao--them-sua-giang-vien', 'user_delete'), ('19087', '0', '0', 'ho-dao-tao--them-sua-giang-vien', 'user_export'), ('21163', '0', '0', 'fsb-thu-ngan', 'report_delay_subject'), ('21162', '0', '0', 'fsb-thu-ngan', 'view_report_count_student_manage'), ('21161', '0', '0', 'fsb-thu-ngan', 'report_lv_miss_deadline'), ('21160', '0', '0', 'fsb-thu-ngan', 'center_search'), ('20702', '0', '0', 'admin-it-support', 'center_search'), ('22085', '0', '0', 'fsb-mama-tong-quan', 'report_lv_miss_deadline'), ('21259', '0', '0', 'fsb-dao-tao--luan-van-tn', 'view_group_duppicate'), ('21258', '0', '0', 'fsb-dao-tao--luan-van-tn', 'view_specialized'), ('22156', '0', '0', 'fsb-qa', 'report_lv_miss_deadline'), ('22155', '0', '0', 'fsb-qa', 'center_search'), ('21257', '0', '0', 'fsb-dao-tao--luan-van-tn', 'view_department'), ('21256', '0', '0', 'fsb-dao-tao--luan-van-tn', 'report_reservation'), ('21255', '0', '0', 'fsb-dao-tao--luan-van-tn', 'report_delay_subject'), ('21254', '0', '0', 'fsb-dao-tao--luan-van-tn', 'view_report_count_student_manage'), ('21253', '0', '0', 'fsb-dao-tao--luan-van-tn', 'report_lv_miss_deadline'), ('19672', '0', '0', 'quyen-Export-user-file-excel', 'user_export'), ('21573', '0', '0', 'admin-full-quyen', 'ignore_duppicate_activity'), ('21720', '0', '0', 'admin-it-quan-ly-phan-mem', 'ignore_duppicate_activity'), ('21572', '0', '0', 'admin-full-quyen', 'backup_database'), ('21719', '0', '0', 'admin-it-quan-ly-phan-mem', 'backup_database'), ('20368', '0', '0', 'admin-full-quyen-van-hanh-tam', 'view_dropout'), ('21252', '0', '0', 'fsb-dao-tao--luan-van-tn', 'center_search'), ('20392', '0', '0', 'it_tEst', 'view_decided_academic'), ('21859', '0', '0', 'fsb-dao-tao--dieu-phoi-giang-vien', 'center_search'), ('21195', '0', '0', 'quyen-xEm-cac-quyet-dinh-hoc-vu', 'view_decided_academic'), ('20843', '0', '0', 'fsb-dean', 'role_user_delete'), ('20844', '0', '0', 'fsb-dean', 'role_delete'), ('21878', '0', '0', 'fsb-dao-tao--giao-vu', 'ignore_duppicate_activity'), ('22072', '0', '0', 'fsb-giam-doc-co-so', 'center_search'), ('22084', '0', '0', 'fsb-mama-tong-quan', 'center_search'), ('22125', '0', '0', 'fsb-mama-full-time', 'center_search'), ('21194', '0', '0', 'fsb-thu-ngan', 'role_view_list'), ('21233', '0', '0', 'fsb-dao-tao--khao-thi', 'subject_view_list'), ('21274', '0', '0', 'fsb-dao-tao--luan-van-tn', 'add_edit_teacher'), ('22071', '0', '0', 'fsb-dao-tao--truong-phong-', 'role_view_list'), ('22083', '0', '0', 'fsb-giam-doc-co-so', 'view_branch'), ('22124', '0', '0', 'fsb-mama-tong-quan', 'user_export'), ('22154', '0', '0', 'fsb-mama-full-time', 'manage_mama'), ('22186', '0', '0', 'fsb-qa', 'role_view_list'), ('22193', '0', '0', 'fsb-tuyen-sinh-truong-phong', 'user_view_list'), ('22211', '0', '0', 'ho-r-d-them-sua-mon-syllabus-', 'syllabus_delete');
COMMIT;

-- ----------------------------
--  Table structure for `dra_t1_user_role`
-- ----------------------------
DROP TABLE IF EXISTS `dra_t1_user_role`;
CREATE TABLE `dra_t1_user_role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_login` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `role_id` int(11) NOT NULL,
  `role_alias` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=408 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Records of `dra_t1_user_role`
-- ----------------------------
BEGIN;
INSERT INTO `dra_t1_user_role` VALUES ('383', 'duongbtt2', '0', 'quyen-full-quyen-tin-tuc'), ('390', 'huongnh6', '0', 'ho-dao-tao--them-sua-giang-vien'), ('391', 'dongtv8', '0', 'admin-full-quyen'), ('392', 'thangnv', '0', 'admin-full-quyen'), ('393', 'dongtv8', '0', 'admin-it-quan-ly-phan-mem'), ('394', 'thangnv', '0', 'quyen-them-anh-hoc-vien'), ('297', 'thangnv', '12', 'admin'), ('310', 'thangnv', '18', 'quan-tri-he-thong'), ('378', 'thangnv', '0', 'admin-it-quan-ly-phan-mem'), ('405', 'yenpt18', '0', 'test-cac-quyen'), ('406', 'binhvv', '0', 'admin-full-quyen'), ('407', 'huongnh6', '0', 'fsb-dao-tao--dieu-phoi-giang-vien'), ('322', 'thangnv', '41', 'xoa-lop'), ('324', 'thangnv', '19', 'backup-co-so-du-lieu'), ('404', 'huongnh6', '0', 'fsb-dao-tao--giao-vu'), ('368', 'hiennv24', '32', 'ho-r-d-them-sua-mon-syllabus-'), ('335', 'nganlt', '32', 'ho-r-d-them-sua-mon-syllabus-'), ('400', 'yenmtb', '0', 'ho-dao-tao--them-sua-giang-vien'), ('399', 'hienatt', '0', 'ho-dao-tao--them-sua-giang-vien'), ('379', 'binhvv', '12', 'admin-it-quan-ly-phan-mem'), ('389', 'hongnt23', '0', 'ho-dao-tao--them-sua-giang-vien'), ('381', 'trangutn', '0', 'quyen-full-quyen-tin-tuc'), ('398', 'phuongvm3', '0', 'ho-dao-tao--them-sua-giang-vien'), ('397', 'huongnh6', '0', 'quyen-upload-lvtn-mau-ho'), ('401', 'nghialc2', '0', 'ho-r-d-them-sua-mon-syllabus-'), ('388', 'vannth22', '0', 'ho-dao-tao--them-sua-giang-vien'), ('384', 'minhntt3', '0', 'quyen-full-quyen-tin-tuc');
COMMIT;

-- ----------------------------
--  Table structure for `dra_t1_user_role_history`
-- ----------------------------
DROP TABLE IF EXISTS `dra_t1_user_role_history`;
CREATE TABLE `dra_t1_user_role_history` (
  `id` int(11) NOT NULL,
  `user_login` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `role_id` int(11) NOT NULL,
  `role_alias` varchar(200) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Records of `dra_t1_user_role_history`
-- ----------------------------
BEGIN;
INSERT INTO `dra_t1_user_role_history` VALUES ('208', 'ngaltt', '14', 'fsb-giao-vu'), ('209', 'trangttp', '14', 'fsb-giao-vu'), ('210', 'huongpt', '14', 'fsb-giao-vu'), ('211', 'binhvv', '12', 'admin'), ('215', 'chamnt', '37', 'fsb-hanh-chinh'), ('216', 'hungnv3', '12', 'admin'), ('219', 'datvt', '18', 'quan-tri-he-thong'), ('220', 'datvt', '24', 'fsb-truong-bo-mon--ban-dao-tao'), ('222', 'phuongntm', '14', 'fsb-giao-vu'), ('225', 'quangdv', '12', 'admin'), ('226', 'phonglv', '40', 'fsb-thu-ngan'), ('227', 'khoamk', '14', 'fsb-giao-vu'), ('228', 'duyendt', '14', 'fsb-giao-vu'), ('229', 'huongpt', '41', 'xoa-lop'), ('230', 'ngaltt', '41', 'xoa-lop'), ('231', 'datdt', '40', 'fsb-thu-ngan'), ('263', 'nghiatt', '14', 'fsb-giao-vu'), ('233', 'truclt', '12', 'admin'), ('234', 'hailq', '14', 'fsb-giao-vu'), ('235', 'tralt', '42', 'fsb-csd-mama'), ('237', 'hantv', '14', 'fsb-giao-vu'), ('238', 'duydt', '42', 'fsb-csd-mama'), ('239', 'namvx', '29', 'fsb-qa'), ('240', 'huonghtt', '14', 'fsb-giao-vu'), ('241', 'anhmt', '14', 'fsb-giao-vu'), ('242', 'lamdtt', '14', 'fsb-giao-vu'), ('243', 'duantc', '14', 'fsb-giao-vu'), ('244', 'namvx', '14', 'fsb-giao-vu'), ('245', 'yenltn', '37', 'fsb-hanh-chinh'), ('248', 'ngaltt', '43', 'kiem-tra-kich-thuoc-lop'), ('249', 'binhvv', '43', 'kiem-tra-kich-thuoc-lop'), ('251', 'manhtd', '37', 'fsb-hanh-chinh'), ('252', 'thaovtp', '42', 'fsb-csd-mama'), ('253', 'hapth', '42', 'fsb-csd-mama'), ('254', 'hienvt', '42', 'fsb-csd-mama'), ('255', 'hangntt6', '42', 'fsb-csd-mama'), ('256', 'duongttt', '14', 'fsb-giao-vu'), ('257', 'quynhnk', '14', 'fsb-giao-vu'), ('258', 'sro.hn', '42', 'fsb-csd-mama'), ('259', 'tuyennv', '13', 'quan-ly-tin-tuc'), ('264', 'trungnb', '14', 'fsb-giao-vu'), ('261', 'hailt', '29', 'fsb-qa'), ('262', 'trangttp', '13', 'quan-ly-tin-tuc'), ('265', 'huyendtt', '14', 'fsb-giao-vu'), ('266', 'minh', '12', 'admin'), ('267', 'danhvv', '37', 'fsb-hanh-chinh'), ('268', 'haontt', '29', 'fsb-qa'), ('269', 'datdt', '13', 'quan-ly-tin-tuc'), ('270', 'duyendt', '41', 'xoa-lop'), ('271', 'hoangld', '41', 'xoa-lop'), ('273', 'thaonp', '14', 'fsb-giao-vu'), ('277', '', '12', 'admin'), ('321', 'hungh', '41', 'xoa-lop'), ('308', 'hungh', '13', 'quan-ly-tin-tuc'), ('297', 'thangnv', '12', 'admin'), ('305', 'giangnt', '37', 'fsb-hanh-chinh'), ('293', 'hungh', '25', 'fsb-giao-vu-ctv'), ('295', 'hungh', '12', 'admin'), ('303', 'vannth3', '14', 'fsb-giao-vu'), ('301', 'haith', '27', 'fsb-bao-ve'), ('302', 'vanpd', '27', 'fsb-bao-ve'), ('359', 'minhnt', '39', 'fsb-xem-thong-tin--bao-cao-academic'), ('306', 'chungnt', '37', 'fsb-hanh-chinh'), ('309', 'hungh', '18', 'quan-tri-he-thong'), ('310', 'thangnv', '18', 'quan-tri-he-thong'), ('311', 'hungh', '32', 'fsb-r-d-ho'), ('312', 'thangnv', '32', 'fsb-r-d-ho'), ('315', 'thangnv', '30', 'thanh-tra-thi'), ('316', 'hungh', '30', 'thanh-tra-thi'), ('317', 'thangnv', '24', 'fsb-truong-bo-mon--ban-dao-tao'), ('318', 'hungh', '24', 'fsb-truong-bo-mon--ban-dao-tao'), ('319', 'hungh', '39', 'fsb-xem-thong-tin--bao-cao-academic'), ('320', 'thangnv', '39', 'fsb-xem-thong-tin--bao-cao-academic'), ('322', 'thangnv', '41', 'xoa-lop'), ('323', 'hungh', '19', 'backup-co-so-du-lieu'), ('324', 'thangnv', '19', 'backup-co-so-du-lieu'), ('327', 'hadh', '40', 'fsb-thu-ngan'), ('328', 'phuongvm', '26', 'fsb-khao-thi'), ('357', 'hungh', '38', 'fsb-it-support'), ('373', 'hn.mama', '47', 'fsb-csd-mama-ctv-os'), ('368', 'hiennv24', '32', 'fsb-r-d-ho'), ('335', 'nganlt', '32', 'fsb-r-d-ho'), ('336', 'minhnt', '14', 'fsb-giao-vu'), ('376', 'luutt2', '29', 'fsb-qa'), ('363', 'hungpd2', '45', 'fsb-csd-mama-tong-quan'), ('342', 'tuyetna2', '29', 'fsb-qa'), ('374', 'quyenct', '47', 'fsb-csd-mama-ctv-os'), ('361', 'thaobp', '42', 'fsb-csd-mama'), ('347', 'trangutn', '45', 'fsb-csd-mama-tong-quan'), ('360', 'huongnh', '39', 'fsb-xem-thong-tin--bao-cao-academic'), ('358', 'hadh', '37', 'fsb-hanh-chinh'), ('354', 'nguyenh', '39', 'fsb-xem-thong-tin--bao-cao-academic'), ('364', 'ap', '46', 'fsb-xem-lich-phong'), ('367', 'minhnt', '24', 'fsb-truong-bo-mon--ban-dao-tao'), ('369', 'gv.hiennv', '17', 'fsb-giang-vien'), ('370', 'gv.huongdtt', '17', 'fsb-giang-vien'), ('371', 'dongtv', '12', 'admin'), ('375', 'hoantk15', '45', 'fsb-csd-mama-tong-quan');
COMMIT;

-- ----------------------------
--  Table structure for `fu_activity`
-- ----------------------------
DROP TABLE IF EXISTS `fu_activity`;
CREATE TABLE `fu_activity` (
  `id` bigint(10) unsigned NOT NULL AUTO_INCREMENT,
  `day` date NOT NULL,
  `slot` tinyint(3) unsigned NOT NULL DEFAULT '1',
  `room_id` int(11) NOT NULL DEFAULT '1',
  `groupid` varchar(500) COLLATE utf8_unicode_ci DEFAULT NULL,
  `groupid2` bigint(10) unsigned DEFAULT NULL,
  `course_slot` smallint(5) unsigned DEFAULT NULL,
  `leader_login` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `mama` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `lastmodifier_login` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `repeat_id` bigint(10) NOT NULL DEFAULT '0',
  `done` tinyint(1) NOT NULL DEFAULT '0',
  `create_time` datetime NOT NULL,
  `lastmodified_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `description` text COLLATE utf8_unicode_ci,
  `room_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `psubject_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `short_subject_name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `psubject_code` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `session_description` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `tutor_login` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `pterm_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `term_id` int(11) NOT NULL,
  `group_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `course_id` int(11) NOT NULL,
  `psubject_id` int(11) NOT NULL,
  `session_type` int(11) NOT NULL,
  `psyllabus_id` int(11) NOT NULL,
  `area_id` int(11) NOT NULL,
  `area_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `department_id` int(11) NOT NULL,
  `noi_dung` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `nv_sinh_vien` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `hoc_lieu_mon` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `nv_giang_vien` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `tai_lieu_tk` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `tu_hoc` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `tl_buoi_hoc` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `muc_tieu` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `custom_edit` int(11) NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `international` int(11) NOT NULL DEFAULT '0',
  `is_attend` int(11) NOT NULL,
  `attend_by` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `index_all` (`room_id`,`term_id`,`course_id`,`psubject_id`,`psyllabus_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Table structure for `fu_activity_change`
-- ----------------------------
DROP TABLE IF EXISTS `fu_activity_change`;
CREATE TABLE `fu_activity_change` (
  `oldid` bigint(10) unsigned NOT NULL,
  `day` date NOT NULL,
  `slot` tinyint(3) unsigned NOT NULL DEFAULT '1',
  `room_id` int(11) NOT NULL DEFAULT '1',
  `groupid` bigint(10) unsigned DEFAULT NULL,
  `groupid2` bigint(10) unsigned DEFAULT NULL,
  `course_slot` tinyint(3) unsigned DEFAULT NULL,
  `leader_login` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `lastmodifier_login` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `repeat_id` bigint(10) NOT NULL DEFAULT '0',
  `description` text COLLATE utf8_unicode_ci,
  `reason` tinyint(5) DEFAULT '0',
  `reason_comment` text COLLATE utf8_unicode_ci,
  `mover_login` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `lastmodified_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Table structure for `fu_activity_groups`
-- ----------------------------
DROP TABLE IF EXISTS `fu_activity_groups`;
CREATE TABLE `fu_activity_groups` (
  `activity_id` bigint(10) NOT NULL,
  `groupid` bigint(10) NOT NULL,
  `term_id_cache` int(11) NOT NULL,
  `group_name` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `session_type_group` int(11) NOT NULL,
  `international` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`activity_id`,`groupid`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Table structure for `fu_activity_leaders`
-- ----------------------------
DROP TABLE IF EXISTS `fu_activity_leaders`;
CREATE TABLE `fu_activity_leaders` (
  `activity_id` bigint(10) NOT NULL,
  `leader_login` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`activity_id`,`leader_login`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Table structure for `fu_area`
-- ----------------------------
DROP TABLE IF EXISTS `fu_area`;
CREATE TABLE `fu_area` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `campus_id` int(11) NOT NULL DEFAULT '0',
  `area_name` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `display_order` int(11) NOT NULL,
  `inactive` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `area_name` (`area_name`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Records of `fu_area`
-- ----------------------------
BEGIN;
INSERT INTO `fu_area` VALUES ('1', '0', 'Giảng Đường', '0', '0');
COMMIT;

-- ----------------------------
--  Table structure for `fu_campus`
-- ----------------------------
DROP TABLE IF EXISTS `fu_campus`;
CREATE TABLE `fu_campus` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `campus_name` varchar(200) NOT NULL DEFAULT '',
  `campus_code` varchar(25) NOT NULL DEFAULT '',
  `description` text,
  `db_config_file_name` varchar(200) NOT NULL COMMENT 'Name of database configuration file',
  `database_name` varchar(200) NOT NULL,
  `brand_code` varchar(50) NOT NULL,
  `brand_name` varchar(100) NOT NULL,
  `province_id` int(11) NOT NULL,
  `province_name` varchar(100) NOT NULL,
  `training_program` varchar(100) NOT NULL,
  `education_type` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `deleted_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=73 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Records of `fu_campus`
-- ----------------------------
BEGIN;
INSERT INTO `fu_campus` VALUES ('2', 'Hà Nội', 'scots_hn', 'scots_hn', 'scots_hn', 'scots_hn', 'HN', 'Hà Nội', '423', 'Hà Nội', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'), ('1', 'HO', 'scots_rdho', 'scots_rdho', 'scots_rdho', 'scots_rdho', 'HO', 'HO', '423', 'Hà Nội', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00');
COMMIT;

-- ----------------------------
--  Table structure for `fu_department`
-- ----------------------------
DROP TABLE IF EXISTS `fu_department`;
CREATE TABLE `fu_department` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type` tinyint(4) NOT NULL DEFAULT '1',
  `department_code` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `department_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `campus_id` int(11) NOT NULL,
  `dean` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `associate_dean` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `customization` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Records of `fu_department`
-- ----------------------------
BEGIN;
INSERT INTO `fu_department` VALUES ('1', '1', 'Kindy', 'Kindy', '0', '', '', ''), ('2', '1', 'Kids', 'Kids', '0', '', '', ''), ('3', '1', 'AcademicEnglish', 'Academic English', '0', '', '', ''), ('4', '1', 'IELTS Starter', 'IELTS Starter', '0', '', '', ''), ('5', '1', 'IELTS Foundation', 'IELTS Foundation', '0', '', '', ''), ('6', '1', 'IELTS 5.0', 'IELTS 5.0', '0', '', '', ''), ('7', '1', 'IELTS 6.0', 'IELTS 6.0', '0', '', '', ''), ('8', '1', 'IELTS 7.0', 'IELTS 7.0', '0', '', '', ''), ('9', '1', 'IELTS OD Flex-time', 'IELTS OD Flex-time', '0', '', '', '');
COMMIT;

-- ----------------------------
--  Table structure for `fu_group`
-- ----------------------------
DROP TABLE IF EXISTS `fu_group`;
CREATE TABLE `fu_group` (
  `lastmodifier_login` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `id` bigint(10) unsigned NOT NULL AUTO_INCREMENT,
  `type` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT '1. student 2. teacher 3. old-exam 4. old-shortlist 5. leaders 6. staffs 7. new-exam',
  `body_id` int(11) NOT NULL DEFAULT '0',
  `group_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `psubject_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `pterm_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `psubject_code` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `num_of_credit` int(11) NOT NULL,
  `slot` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `syllabus_id` int(11) NOT NULL,
  `attendance_required` int(11) NOT NULL,
  `number_student` int(11) NOT NULL,
  `finished` int(11) NOT NULL,
  `is_lock` int(11) NOT NULL,
  `lock_type` int(11) NOT NULL,
  `lock_deadline` int(11) NOT NULL,
  `grade_lock_list` varchar(200) COLLATE utf8_unicode_ci NOT NULL COMMENT '12,23,45...danh sach cac grade bi lock',
  `approved` int(11) NOT NULL,
  `approved_grade_list` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `pterm_id` int(11) NOT NULL,
  `block_id` int(11) NOT NULL,
  `block_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `psubject_id` int(11) NOT NULL,
  `ptime_table` varchar(2000) COLLATE utf8_unicode_ci NOT NULL,
  `grade_hide_list` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `done_session` int(11) NOT NULL,
  `total_session` int(11) NOT NULL,
  `is_started` int(11) NOT NULL,
  `status` varchar(200) COLLATE utf8_unicode_ci NOT NULL COMMENT 'PLAN | START | WAIT | DONE | UNFINISH_GRADE',
  `skill_code` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `hide_grade_for_student` tinyint(4) NOT NULL COMMENT '0: show 1:hide',
  `is_locked` tinyint(4) NOT NULL COMMENT '0: unlock 1:lock',
  `department_id` int(11) NOT NULL,
  `TypeCode` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `availability` int(11) NOT NULL,
  `international` int(11) NOT NULL DEFAULT '0',
  `grade_show_student` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `lock_grade` int(11) NOT NULL,
  `link_cam_grade_pdf` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  `is_import_final` int(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `index_all` (`body_id`,`syllabus_id`,`pterm_id`,`psubject_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Table structure for `fu_group_member`
-- ----------------------------
DROP TABLE IF EXISTS `fu_group_member`;
CREATE TABLE `fu_group_member` (
  `id` bigint(10) unsigned NOT NULL AUTO_INCREMENT,
  `groupid` int(11) NOT NULL DEFAULT '0',
  `member_login` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `date` date DEFAULT NULL,
  `note` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `attend_time` int(11) NOT NULL,
  `fee_status` int(11) NOT NULL,
  `fee_code` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `current_status` int(11) NOT NULL,
  `skill_code` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `period_id` int(11) NOT NULL,
  `period_fee_status` int(11) NOT NULL,
  `fee_due_date` date NOT NULL,
  `fee_submit_date` date NOT NULL,
  `lock_date` date NOT NULL,
  `curriculum_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `group_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `subject_code` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `period_ordering` int(11) NOT NULL,
  `full_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `study_status` int(11) NOT NULL,
  `group_member_status` int(11) NOT NULL,
  `IsCancelled` int(11) DEFAULT '0',
  `TypeCode` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_code` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_hoc_lai` int(11) NOT NULL,
  `ignore_attendance` int(11) NOT NULL,
  `quyet_dinh_mien_diem_danh` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `file_quyet_dinh_mien_diem_danh` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `check_support` int(11) NOT NULL,
  `pendding_subject_status` int(11) NOT NULL,
  `note_pendding_subject` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `is_delete` tinyint(4) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `groupid_2` (`groupid`,`member_login`) USING BTREE,
  KEY `groupid` (`groupid`) USING BTREE,
  KEY `member_login` (`member_login`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Table structure for `fu_physical_slot`
-- ----------------------------
DROP TABLE IF EXISTS `fu_physical_slot`;
CREATE TABLE `fu_physical_slot` (
  `slot_id` int(11) NOT NULL,
  `slot_start` time DEFAULT NULL,
  `slot_end` time DEFAULT NULL,
  `id` int(11) NOT NULL,
  PRIMARY KEY (`slot_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=FIXED;

-- ----------------------------
--  Table structure for `fu_repeat`
-- ----------------------------
DROP TABLE IF EXISTS `fu_repeat`;
CREATE TABLE `fu_repeat` (
  `id` bigint(10) unsigned NOT NULL AUTO_INCREMENT,
  `startday` date NOT NULL,
  `endday` date NOT NULL,
  `create_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `type` tinyint(4) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=FIXED;

-- ----------------------------
--  Table structure for `fu_room`
-- ----------------------------
DROP TABLE IF EXISTS `fu_room`;
CREATE TABLE `fu_room` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `area_id` int(11) NOT NULL DEFAULT '0',
  `room_name` varchar(25) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `room_type` varchar(25) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `description` varchar(60) COLLATE utf8_unicode_ci DEFAULT NULL,
  `capacity` int(11) NOT NULL DEFAULT '0',
  `is_internal` int(11) NOT NULL,
  `valid_from` date NOT NULL,
  `is_deleted` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Records of `fu_room`
-- ----------------------------
BEGIN;
INSERT INTO `fu_room` VALUES ('1', '1', 'PH01', '1', 'Phòng học', '20', '0', '2021-11-21', '0'), ('2', '1', 'PH02', '1', 'Phòng học', '30', '0', '2021-11-21', '0'), ('3', '1', 'PH03', '1', 'Phòng học', '30', '0', '2021-11-21', '0');
COMMIT;

-- ----------------------------
--  Table structure for `fu_slot`
-- ----------------------------
DROP TABLE IF EXISTS `fu_slot`;
CREATE TABLE `fu_slot` (
  `slot_id` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `slot_start` time DEFAULT NULL,
  `slot_end` time DEFAULT NULL,
  `id` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `ord` int(11) NOT NULL,
  PRIMARY KEY (`slot_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=FIXED;

-- ----------------------------
--  Records of `fu_slot`
-- ----------------------------
BEGIN;
INSERT INTO `fu_slot` VALUES ('1', '08:30:00', '15:30:00', '1', '1'), ('2', '13:30:00', '16:30:00', '2', '2'), ('3', '18:00:00', '21:00:00', '3', '3');
COMMIT;

-- ----------------------------
--  Table structure for `fu_subject`
-- ----------------------------
DROP TABLE IF EXISTS `fu_subject`;
CREATE TABLE `fu_subject` (
  `lastmodifier_login` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `department_id` int(11) NOT NULL DEFAULT '0',
  `subject_name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `subject_name_en` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `short_name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `subject_code` varchar(25) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `num_of_credit` int(11) NOT NULL,
  `textbook` text COLLATE utf8_unicode_ci,
  `campus_id` int(11) NOT NULL,
  `campus_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `level` int(11) NOT NULL,
  `skill_code` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `subject_credit` int(11) NOT NULL,
  `ordering` int(11) NOT NULL,
  `is_grade` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `idxSubjectCode` (`subject_code`) USING BTREE,
  KEY `skill_code` (`skill_code`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Records of `fu_subject`
-- ----------------------------
BEGIN;
INSERT INTO `fu_subject` VALUES ('binhvv', '1', '1', 'EngLish For Kindy', 'EngLish For Kindy', '', 'ENT001', '0', null, '0', '', '0', '', '0', '0', '0');
COMMIT;

-- ----------------------------
--  Table structure for `fu_term`
-- ----------------------------
DROP TABLE IF EXISTS `fu_term`;
CREATE TABLE `fu_term` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `campus_id` bigint(20) NOT NULL,
  `term_name` varchar(25) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `short_name` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `ordering` int(11) NOT NULL,
  `startday` date NOT NULL,
  `endday` date NOT NULL,
  `is_locked` int(11) NOT NULL COMMENT '0: Unlock, 1: Lock',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Table structure for `fu_user`
-- ----------------------------
DROP TABLE IF EXISTS `fu_user`;
CREATE TABLE `fu_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_pass` varchar(100) COLLATE utf8_unicode_ci DEFAULT '',
  `user_level` int(11) DEFAULT '0',
  `user_login` varchar(100) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `nick_name` varchar(100) COLLATE utf8_unicode_ci DEFAULT '',
  `user_surname` varchar(100) COLLATE utf8_unicode_ci DEFAULT '',
  `user_middlename` varchar(100) COLLATE utf8_unicode_ci DEFAULT '',
  `user_givenname` varchar(100) COLLATE utf8_unicode_ci DEFAULT '',
  `user_code` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `user_DOB` date DEFAULT NULL,
  `user_email` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_address` text COLLATE utf8_unicode_ci,
  `user_telephone` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8_unicode_ci,
  `created_date` date DEFAULT NULL,
  `gender` int(11) DEFAULT NULL,
  `user_image` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `is_delete` int(11) DEFAULT '0' COMMENT '0 active, 1 deactive, 2 learn temp',
  `nationality` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `passport_no` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `qegree_qualification` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `major` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `type_of_contract` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `legal_documents` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `bank_account` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `individual_taxpayer` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `teaching_apability` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `available_teaching_days` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `user_login` (`user_login`) USING BTREE,
  UNIQUE KEY `user_code` (`user_code`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Records of `fu_user`
-- ----------------------------
BEGIN;
INSERT INTO `fu_user` VALUES ('1', '9af5291cebd255a031caec879b1f1f97', '1', 'binhvv', 'Tim Berner', 'Vũ', 'Văn', 'Bình', 'binhvv', '1990-12-25', 'oshn.binhvv@fsb.edu.vn', '', '0981036486', null, '2020-01-02', '1', '', '0', '', '', '', '', '', '', '', '', '', ''), ('2', 'cf0047632f3c989609fdea4c1acf3040', '2', 'gv.binhvv', 'BinhVV', 'Vũ', 'Văn', 'Bình', 'gv.binhvv', '2021-11-01', 'binhvvsoftware@gmail.com', '', '098 103 6486', null, null, '1', '', '0', 'Việt Nam', 'Việt Nam', 'HS,BD,MD', 'CNTT', 'full_time', '0981036486', '0981036486', '0981036486', 'Kindy,Kids,Teens', 'Monday,Tuesday,Wednesday,Thursday,Friday,Saturday'), ('3', '7ab84a58da8deffeeb758fbda0dd6882', '2', 'gv.minhvv', 'MinhVV', 'Vũ', 'Văn', 'Minh', 'gv.minhvv', '2021-11-06', 'gv.minhvv@gmail.com', '', '098 590 0051', null, null, '1', '', '0', 'Việt Nam', '0985900051', 'BD,MD,TC', 'CNTT', 'part_time', '0985900051', '0985900051', '0985900051', 'Kids,Teens', 'Tuesday,Wednesday,Thursday'), ('4', 'fb752f742ca71df497701cf88ecf4d14', '2', 'gv.phuongnh', 'PhuongNH', 'Nguyễn', 'Hà', 'Phương', 'gv.phuongnh', '2021-11-05', 'gv.phuongnh@gmail.com', '', '033 352 8271', null, null, '1', '', '1', 'Việt Nam', '0333528271', 'BD,MD', 'CNTT', 'part_time', '0333528271', '0333528271', '0333528271', 'Kids,Teens', 'Monday,Tuesday,Friday');
COMMIT;

-- ----------------------------
--  Table structure for `fu_user_level`
-- ----------------------------
DROP TABLE IF EXISTS `fu_user_level`;
CREATE TABLE `fu_user_level` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `number` int(11) NOT NULL,
  `name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `description` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Records of `fu_user_level`
-- ----------------------------
BEGIN;
INSERT INTO `fu_user_level` VALUES ('1', '1', 'Staff', ''), ('2', '2', 'Teacher', '');
COMMIT;

-- ----------------------------
--  Table structure for `session_type`
-- ----------------------------
DROP TABLE IF EXISTS `session_type`;
CREATE TABLE `session_type` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order` int(11) NOT NULL,
  `session_type` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Records of `session_type`
-- ----------------------------
BEGIN;
INSERT INTO `session_type` VALUES ('1', '1', 'Theory (Lý thuyết)'), ('2', '2', 'Practice (Thực hành)');
COMMIT;

-- ----------------------------
--  Table structure for `syllabus_document`
-- ----------------------------
DROP TABLE IF EXISTS `syllabus_document`;
CREATE TABLE `syllabus_document` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_id` int(11) DEFAULT '0',
  `group_id` int(11) DEFAULT '0',
  `syllabus_id` int(11) DEFAULT '0',
  `syllabus_code` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `document_name` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `document_link` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `document_file` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `is_ho` int(11) DEFAULT '0',
  `document_type` int(11) DEFAULT '0' COMMENT '3: Text Book, 4 Other Materials,5 Slide, 6 Syllabus',
  `create_by` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `document_status` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique` (`subject_id`,`document_name`,`document_type`,`syllabus_code`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

-- ----------------------------
--  Records of `syllabus_document`
-- ----------------------------
BEGIN;
INSERT INTO `syllabus_document` VALUES ('3', '1', '0', '1', 'ENT001_2021', 'Bài tập về nhà 1', '', 'Screen_Shot_2021-11-25_at_11.16.54.png_1638090007.png', '1', '3', '', '0'), ('4', '1', '0', '1', 'ENT001_2021', 'Bài tập về nhà 2', '', 'Screen_Shot_2021-11-25_at_11.41.47.png_1638090007.png', '1', '3', '', '0');
COMMIT;

-- ----------------------------
--  Table structure for `syllabus_plan_document`
-- ----------------------------
DROP TABLE IF EXISTS `syllabus_plan_document`;
CREATE TABLE `syllabus_plan_document` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_id` int(11) DEFAULT '0',
  `group_id` int(11) DEFAULT '0',
  `syllabus_id` int(11) DEFAULT '0',
  `syllabus_code` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `syllabus_plan_id` int(11) DEFAULT NULL,
  `document_name` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `document_link` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `document_file` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `is_ho` int(11) DEFAULT '0',
  `document_type` varchar(100) DEFAULT '0' COMMENT ' ',
  `create_by` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `document_status` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique` (`subject_id`,`document_name`,`document_type`,`syllabus_code`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8;

-- ----------------------------
--  Records of `syllabus_plan_document`
-- ----------------------------
BEGIN;
INSERT INTO `syllabus_plan_document` VALUES ('7', '1', '0', '1', 'ENT001_2021', '1', 'Tài liệu học tập bài 1', '', '1.jpg_1638089119.jpg', '1', 'materials', '', '0'), ('8', '1', '0', '1', 'ENT001_2021', '1', 'Tài liệu học tập bài 2', '', '2.jpg_1638089119.jpg', '1', 'materials', '', '0'), ('9', '1', '0', '1', 'ENT001_2021', '1', 'Bài tập về nhà 1', '', 'Screen_Shot_2021-11-25_at_11.16.54.png_1638089157.png', '1', 'homeworks', '', '0'), ('10', '1', '0', '1', 'ENT001_2021', '1', 'Bài tập về nhà 2', '', 'Screen_Shot_2021-11-25_at_11.41.47.png_1638089157.png', '1', 'homeworks', '', '0');
COMMIT;

-- ----------------------------
--  Table structure for `system_log`
-- ----------------------------
DROP TABLE IF EXISTS `system_log`;
CREATE TABLE `system_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `object_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `actor` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `log_time` datetime NOT NULL,
  `action` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `description` varchar(5000) COLLATE utf8_unicode_ci NOT NULL,
  `object_id` int(11) NOT NULL,
  `brief` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `from_ip` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `relation_login` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `relation_id` int(11) NOT NULL,
  `data_request` mediumtext COLLATE utf8_unicode_ci,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Table structure for `t7_configuration`
-- ----------------------------
DROP TABLE IF EXISTS `t7_configuration`;
CREATE TABLE `t7_configuration` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `module_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `module_title` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `variable_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `variable_title` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `variable_value` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `variable_comment` varchar(400) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Table structure for `t7_grade`
-- ----------------------------
DROP TABLE IF EXISTS `t7_grade`;
CREATE TABLE `t7_grade` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `campus_id` int(11) NOT NULL,
  `grade_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `grade_group_id` int(11) NOT NULL,
  `syllabus_id` int(11) NOT NULL,
  `syllabus_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `subject_id` int(11) NOT NULL,
  `subject_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `weight` float NOT NULL,
  `minimum_required` float NOT NULL,
  `course_session` int(11) NOT NULL,
  `allow_resit` int(11) NOT NULL,
  `is_final_exam` int(11) NOT NULL,
  `master_grade` int(11) NOT NULL,
  `substitute_grade` int(11) NOT NULL,
  `is_locked` int(11) NOT NULL,
  `day_to_lock` int(11) NOT NULL,
  `grade_type` int(11) NOT NULL COMMENT 'Co the khong dung reserved',
  `pgrade_group_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `duration` int(11) NOT NULL,
  `phuctra` int(11) NOT NULL,
  `inactive` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `index_all` (`syllabus_id`,`subject_id`,`grade_group_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Table structure for `t7_grade_group`
-- ----------------------------
DROP TABLE IF EXISTS `t7_grade_group`;
CREATE TABLE `t7_grade_group` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `grade_group_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `syllabus_id` int(11) NOT NULL,
  `syllabus_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `weight` float NOT NULL,
  `minimum_required` float NOT NULL,
  `subject_id` int(11) NOT NULL,
  `subject_name` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `number_grade` int(11) NOT NULL,
  `campus_id` int(11) NOT NULL,
  `ordering` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `index_all` (`syllabus_id`,`subject_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Records of `t7_grade_group`
-- ----------------------------
BEGIN;
INSERT INTO `t7_grade_group` VALUES ('1', 'Gradegroup 1', '1', 'EngLish For Kindy 2021', '0', '0', '1', 'EngLish For Kindy', '0', '0', '0'), ('2', 'Gradegroup 2', '1', 'EngLish For Kindy 2021', '0', '0', '1', 'EngLish For Kindy', '0', '0', '0');
COMMIT;

-- ----------------------------
--  Table structure for `t7_grade_syllabus`
-- ----------------------------
DROP TABLE IF EXISTS `t7_grade_syllabus`;
CREATE TABLE `t7_grade_syllabus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `syllabus_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `subject_id` int(11) NOT NULL,
  `subject_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `created_date` date NOT NULL,
  `last_modified` date NOT NULL,
  `is_locked` int(11) NOT NULL,
  `author` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `number_grade` int(11) NOT NULL,
  `number_group` int(11) NOT NULL,
  `campus_id` int(11) NOT NULL,
  `attendance_cutoff` int(11) NOT NULL,
  `lock_type` int(11) NOT NULL COMMENT 'Lock tu dong hay lock bang tay',
  `num_of_session` int(11) NOT NULL,
  `minimum_required` float NOT NULL,
  `num_of_credit` int(11) NOT NULL,
  `fee_amount` int(11) NOT NULL,
  `subject_code` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `status` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `syllabus_code` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  `inactive` int(11) NOT NULL COMMENT 'còn có hiệu lực không? mặc định 0 là đang có hiệu lực và 1 là bị vô hiệu hóa',
  `duyet` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `index_all` (`subject_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Records of `t7_grade_syllabus`
-- ----------------------------
BEGIN;
INSERT INTO `t7_grade_syllabus` VALUES ('1', 'EngLish For Kindy 2021', '1', 'EngLish For Kindy', '2021-11-28', '2021-11-28', '0', '', '0', '2', '0', '10', '0', '8', '5', '0', '0', 'ENT001', '', 'ENT001_2021', '0', '0');
COMMIT;

-- ----------------------------
--  Table structure for `t7_syllabus_plan`
-- ----------------------------
DROP TABLE IF EXISTS `t7_syllabus_plan`;
CREATE TABLE `t7_syllabus_plan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `syllabus_id` int(11) NOT NULL,
  `syllabus_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `subject_name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `subject_id` int(11) NOT NULL,
  `subject_code` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `course_session` int(11) NOT NULL,
  `description` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `guide` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `campus_id` int(11) NOT NULL,
  `session_type` int(11) NOT NULL,
  `tutor_required` int(11) NOT NULL,
  `syllabus_code` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  `noi_dung` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `nv_sinh_vien` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `hoc_lieu_mon` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `nv_giang_vien` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `tai_lieu_tk` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `tu_hoc` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `tl_buoi_hoc` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `muc_tieu` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `index_all` (`syllabus_id`,`subject_id`,`session_type`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- ----------------------------
--  Records of `t7_syllabus_plan`
-- ----------------------------
BEGIN;
INSERT INTO `t7_syllabus_plan` VALUES ('1', '1', 'EngLish For Kindy 2021', 'EngLish For Kindy', '1', 'ENT001', '1', 'Theory (Lý thuyết)', '', '0', '1', '0', 'ENT001_2021', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', '', '', '', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', 'Các phương pháp xác định chi phí \r\n1.	Phương pháp xác định chi phí đầy đủ\r\n2.	Phương pháp xác định chi phí biến đổi\r\n'), ('2', '1', 'EngLish For Kindy 2021', 'EngLish For Kindy', '1', 'ENT001', '2', 'Theory (Lý thuyết)', '', '0', '1', '0', 'ENT001_2021', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', '', '', '', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', 'Các phương pháp xác định chi phí \r\n1.	Phương pháp xác định chi phí đầy đủ\r\n2.	Phương pháp xác định chi phí biến đổi\r\n'), ('3', '1', 'EngLish For Kindy 2021', 'EngLish For Kindy', '1', 'ENT001', '3', 'Theory (Lý thuyết)', '', '0', '1', '0', 'ENT001_2021', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', '', '', '', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', 'Các phương pháp xác định chi phí \r\n1.	Phương pháp xác định chi phí đầy đủ\r\n2.	Phương pháp xác định chi phí biến đổi\r\n'), ('4', '1', 'EngLish For Kindy 2021', 'EngLish For Kindy', '1', 'ENT001', '4', 'Theory (Lý thuyết)', '', '0', '1', '0', 'ENT001_2021', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', '', '', '', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', 'Các phương pháp xác định chi phí \r\n1.	Phương pháp xác định chi phí đầy đủ\r\n2.	Phương pháp xác định chi phí biến đổi\r\n'), ('5', '1', 'EngLish For Kindy 2021', 'EngLish For Kindy', '1', 'ENT001', '5', 'Theory (Lý thuyết)', '', '0', '1', '0', 'ENT001_2021', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', '', '', '', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', 'Các phương pháp xác định chi phí \r\n1.	Phương pháp xác định chi phí đầy đủ\r\n2.	Phương pháp xác định chi phí biến đổi\r\n'), ('6', '1', 'EngLish For Kindy 2021', 'EngLish For Kindy', '1', 'ENT001', '6', 'Theory (Lý thuyết)', '', '0', '1', '0', 'ENT001_2021', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', '', '', '', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', 'Các phương pháp xác định chi phí \r\n1.	Phương pháp xác định chi phí đầy đủ\r\n2.	Phương pháp xác định chi phí biến đổi\r\n'), ('7', '1', 'EngLish For Kindy 2021', 'EngLish For Kindy', '1', 'ENT001', '7', 'Theory (Lý thuyết)', '', '0', '1', '0', 'ENT001_2021', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', '', '', '', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', 'Các phương pháp xác định chi phí \r\n1.	Phương pháp xác định chi phí đầy đủ\r\n2.	Phương pháp xác định chi phí biến đổi\r\n'), ('8', '1', 'EngLish For Kindy 2021', 'EngLish For Kindy', '1', 'ENT001', '8', 'Theory (Lý thuyết)', '', '0', '1', '0', 'ENT001_2021', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', '', '', '', 'Đọc hiểu báo cáo tài chính (tiếp)\r\nHiệu quả kinh doanh của doanh nghiệp\r\n', '', 'Các phương pháp xác định chi phí \r\n1.	Phương pháp xác định chi phí đầy đủ\r\n2.	Phương pháp xác định chi phí biến đổi\r\n');
COMMIT;

SET FOREIGN_KEY_CHECKS = 1;
