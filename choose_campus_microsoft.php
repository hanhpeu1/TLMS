<?php
session_start();
include "resource.inc";

if (empty($_SESSION['pending_user_email']) || $_SESSION['pending_sso'] !== 'microsoft') {
    header('Location: /login.php');
    exit;
}

$error = '';
if (!empty($_GET['error'])) {
    $error = trim($_GET['error']);
}

$sql = "SELECT id, campus_name FROM fu_campus WHERE is_deleted = 0 ORDER BY id ASC";
$campusList = $database->excute_query_return_array_list($sql);
$selectedCampus = 0;
$needRole = !empty($_SESSION['pending_need_role']);
$needCampus = !empty($_SESSION['pending_need_campus']);
$currentUserLevel = isset($_SESSION['pending_user_level']) ? trim($_SESSION['pending_user_level']) : '';
$currentStaffType = isset($_SESSION['pending_staff_type']) ? (int)$_SESSION['pending_staff_type'] : 0;
if (!$needRole && !$needCampus) {
    header('Location: /index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Choose Campus</title>
    <link href="./css/login/vendors.bundle.css" rel="stylesheet" type="text/css">
    <link href="./css/login/style.bundle.css" rel="stylesheet" type="text/css">
    <style>
        .campus-combobox {
            position: relative;
        }
        .campus-combobox input {
            width: 100%;
            height: 42px;
            border: 1px solid #e2e5ec;
            border-radius: 4px;
            padding: 0 12px;
            color: #495057;
        }
        .campus-combobox-list {
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            right: 0;
            max-height: 260px;
            overflow-y: auto;
            background: #fff;
            border: 1px solid #e2e5ec;
            border-radius: 4px;
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15);
            z-index: 999;
            display: none;
            margin: 0;
            padding: 4px 0;
            list-style: none;
        }
        .campus-combobox-list li {
            padding: 10px 12px;
            cursor: pointer;
        }
        .campus-combobox-list li:hover,
        .campus-combobox-list li.active {
            background: #f5f6fa;
        }
        .campus-combobox-list li.hidden {
            display: none;
        }
        .field-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #495057;
        }
    </style>
</head>
<body>
<div class="container" style="max-width: 620px; margin: 80px auto;">
    <div class="card" style="padding: 32px; box-shadow: 0 .5rem 1rem rgba(0,0,0,.15);">
        <h3 style="margin-bottom: 20px;">Thiết lập tài khoản</h3>
        <p style="margin-bottom: 20px;">
            Tài khoản <strong><?php echo htmlspecialchars($_SESSION['pending_user_email']); ?></strong>
            <?php if ($needRole && $needCampus) { ?>
                chưa có đủ thông tin. Vui lòng chọn quyền và chi nhánh để tiếp tục.
            <?php } elseif ($needRole) { ?>
                chưa có quyền. Vui lòng chọn quyền để tiếp tục.
            <?php } else { ?>
                chưa có chi nhánh. Vui lòng chọn chi nhánh để tiếp tục.
            <?php } ?>
        </p>
        <?php if (!empty($error)) { ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>
        <form method="post" action="/save_campus_microsoft.php">
            <?php if ($needRole) { ?>
            <div class="form-group" style="margin-bottom: 20px;">
                <label class="field-label" for="user_level">Quyền truy cập</label>
                <select name="user_level" id="user_level" class="form-control">
                    <option value="">Vui lòng chọn quyền</option>
                    <option value="2" <?php echo $currentUserLevel === '2' ? 'selected' : ''; ?>>Teacher</option>
                    <option value="1" <?php echo $currentUserLevel === '1' ? 'selected' : ''; ?>>Staff</option>
                </select>
            </div>
            <div class="form-group" id="staff_type_group" style="margin-bottom: 20px; display: none;">
                <label class="field-label" for="staff_type">Loại Staff</label>
                <select name="staff_type" id="staff_type" class="form-control">
                    <option value="">Vui lòng chọn loại Staff</option>
                    <option value="1" <?php echo $currentStaffType === 1 ? 'selected' : ''; ?>>AS</option>
                    <option value="2" <?php echo $currentStaffType === 2 ? 'selected' : ''; ?>>AF</option>

                </select>
            </div>
            <?php } else { ?>
                <input type="hidden" name="user_level" id="user_level" value="<?php echo htmlspecialchars($currentUserLevel); ?>">
                <input type="hidden" name="staff_type" id="staff_type" value="<?php echo (int)$currentStaffType; ?>">
                <div id="staff_type_group" style="display:none;"></div>
            <?php } ?>
            <?php if ($needCampus) { ?>
            <div class="form-group campus-combobox" style="margin-bottom: 20px;">
                <label class="field-label" for="campus_search">Chi nhánh</label>
                <input type="text" id="campus_search" value="Vui lòng chọn chi nhánh" autocomplete="off">
                <input type="hidden" name="campus_id" id="campus_id" value="<?php echo (int)$selectedCampus; ?>">
                <ul id="campus_list" class="campus-combobox-list">
                    <?php foreach ($campusList as $campus) { ?>
                        <li data-id="<?php echo (int)$campus->id; ?>" data-name="<?php echo htmlspecialchars(strtolower($campus->campus_name), ENT_QUOTES); ?>">
                            <?php echo htmlspecialchars($campus->campus_name); ?>
                        </li>
                    <?php } ?>
                </ul>
            </div>
            <?php } else { ?>
                <input type="hidden" name="campus_id" id="campus_id" value="0">
                <input type="hidden" id="campus_search" value="">
                <ul id="campus_list" class="campus-combobox-list" style="display:none;"></ul>
            <?php } ?>
            <button type="submit" class="btn btn-primary btn-block">Xác nhận</button>
        </form>
    </div>
</div>
<script>
    (function () {
        var input = document.getElementById('campus_search');
        var hidden = document.getElementById('campus_id');
        var list = document.getElementById('campus_list');
        var items = list.querySelectorAll('li');
        var userLevel = document.getElementById('user_level');
        var staffTypeGroup = document.getElementById('staff_type_group');
        var staffType = document.getElementById('staff_type');
        var defaultText = 'Vui lòng chọn chi nhánh';

        function toggleStaffType() {
            if (userLevel.value === '1') {
                staffTypeGroup.style.display = 'block';
            } else {
                staffTypeGroup.style.display = 'none';
                staffType.value = '';
            }
        }

        function openList() {
            list.style.display = 'block';
        }

        function closeList() {
            list.style.display = 'none';
        }

        function filterList(keyword) {
            var normalized = keyword.toLowerCase();
            items.forEach(function (item) {
                var name = item.getAttribute('data-name');
                if (!normalized || name.indexOf(normalized) !== -1) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        }

        if (input && list) {
            input.addEventListener('focus', function () {
                if (input.value === defaultText) {
                    input.value = '';
                }
                openList();
                filterList(input.value);
            });

            input.addEventListener('input', function () {
                hidden.value = '';
                openList();
                filterList(input.value);
            });

            items.forEach(function (item) {
                item.addEventListener('click', function () {
                    input.value = item.textContent.trim();
                    hidden.value = item.getAttribute('data-id');
                    closeList();
                });
            });

            document.addEventListener('click', function (e) {
                if (!list.parentNode.contains(e.target)) {
                    if (!hidden.value && !input.value.trim()) {
                        input.value = defaultText;
                    }
                    closeList();
                }
            });
        }

        if (userLevel && staffTypeGroup && staffType) {
            userLevel.addEventListener('change', toggleStaffType);
            toggleStaffType();
        }
    })();
</script>
</body>
</html>
