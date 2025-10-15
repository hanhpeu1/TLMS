<?php
include "user.processor.php";
$aut        = getAuthorised();
$menu_array = array("../index.php", "list_staff.php");
print_header(array($title_scots, $title_user_list_menu, $title_edit), '', $aut[1]);
checkPermissionAndExit("user_add");
user_edit::pageload();
$login = get_form_var('login', 'string');
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script>
    $(function () {
        $("#user_DOB").datepicker({
            dateFormat: "dd/mm/yy",
            changeMonth: true,
            changeYear: true, yearRange: "1960:2022"
        });

        $("#start_of_work").datepicker({
            dateFormat: "dd/mm/yy",
            changeMonth: true,
            changeYear: true, yearRange: "2000:2025"
        });

        $("#user_telephone").keypress(function (event) {
            var ew = event.which;
            if (48 <= ew && ew <= 57)
                return true;
            return false;
        });

        $("#user_telephone").bind('keyup', function (e) {
            var numberPhone = $("#user_telephone").val();
            numberPhone = numberPhone.replace(/(\d{3})(\d{3})(\d{4})/, "$1 $2 $3");
            $("#user_telephone").val(numberPhone);
        });
    });

    function changeUserLevel() {
        var user_level = document.getElementById("user_level");
        if (user_level.value == "1") {
            document.getElementById("user_image").parentNode.parentNode.style.display = "none";
            document.getElementById("nick_name").parentNode.parentNode.style.display = "none";
            document.getElementById("nationality").parentNode.parentNode.style.display = "none";
            document.getElementById("passport_no").parentNode.parentNode.style.display = "none";
            document.getElementById("qegree_qualification").parentNode.parentNode.style.display = "none";
            document.getElementById("major").parentNode.parentNode.style.display = "none";
            document.getElementById("legal_documents").parentNode.parentNode.style.display = "none";
            document.getElementById("teaching_apability").parentNode.parentNode.style.display = "none";
            document.getElementById("available_teaching_days").parentNode.parentNode.style.display = "none";
            document.getElementById("type_of_teaching_contract").parentNode.parentNode.style.display = "none";
            document.getElementById("campus_in_charge").parentNode.parentNode.style.display = "none";
            document.getElementById("start_of_work").parentNode.parentNode.style.display = "none";
            document.getElementById("teaching_certificate").parentNode.parentNode.style.display = "none";
            document.getElementById("row-staff_type").removeAttribute("style");

            var checkboxesCampus = document.getElementsByClassName('campus');
            for (var i = 0; i < checkboxesCampus.length; i++) {
                if (checkboxesCampus[i].type == 'checkbox') {
                    checkboxesCampus[i].checked = false;
                }
            }
        } else {
            document.getElementById("user_image").parentNode.parentNode.removeAttribute("style");
            document.getElementById("nick_name").parentNode.parentNode.removeAttribute("style");
            document.getElementById("row-staff_type").style.display = "none";
            document.getElementById("nationality").parentNode.parentNode.removeAttribute("style");
            document.getElementById("passport_no").parentNode.parentNode.removeAttribute("style");
            document.getElementById("qegree_qualification").parentNode.parentNode.removeAttribute("style");
            document.getElementById("major").parentNode.parentNode.removeAttribute("style");
            document.getElementById("legal_documents").parentNode.parentNode.removeAttribute("style");
            document.getElementById("teaching_apability").parentNode.parentNode.removeAttribute("style");
            document.getElementById("available_teaching_days").parentNode.parentNode.removeAttribute("style");
            document.getElementById("type_of_teaching_contract").parentNode.parentNode.removeAttribute("style");
            document.getElementById("campus_in_charge").parentNode.parentNode.removeAttribute("style");
            document.getElementById("start_of_work").parentNode.parentNode.removeAttribute("style");
            document.getElementById("teaching_certificate").parentNode.parentNode.removeAttribute("style");
            var checkboxesCampus = document.getElementsByClassName('campus');
            for (var i = 0; i < checkboxesCampus.length; i++) {
                if (checkboxesCampus[i].type == 'checkbox') {
                    checkboxesCampus[i].checked = true;
                }
            }
        }
    }

    function changeTypeOfTeachingContact() {
        var type_of_teaching_contract = document.getElementById("type_of_teaching_contract");
        if (type_of_teaching_contract.value == "5" || type_of_teaching_contract.value == "6" || type_of_teaching_contract.value == "7") {
            document.getElementById("nick_name").parentNode.parentNode.style.display = "none";
            document.getElementById("user_DOB").parentNode.parentNode.style.display = "none";
            document.getElementById("nationality").parentNode.parentNode.style.display = "none";
            document.getElementById("passport_no").parentNode.parentNode.style.display = "none";
            document.getElementById("legal_documents").parentNode.parentNode.style.display = "none";
            document.getElementById("major").parentNode.parentNode.style.display = "none";
            document.getElementById("teaching_certificate").parentNode.parentNode.style.display = "none";
            document.getElementById("available_teaching_days").parentNode.parentNode.style.display = "none";

        } else {
            document.getElementById("nick_name").parentNode.parentNode.removeAttribute("style");
            document.getElementById("user_DOB").parentNode.parentNode.removeAttribute("style");
            document.getElementById("nationality").parentNode.parentNode.removeAttribute("style");
            document.getElementById("passport_no").parentNode.parentNode.removeAttribute("style");
            document.getElementById("legal_documents").parentNode.parentNode.removeAttribute("style");
            document.getElementById("major").parentNode.parentNode.removeAttribute("style");
            document.getElementById("teaching_certificate").parentNode.parentNode.removeAttribute("style");
            document.getElementById("available_teaching_days").parentNode.parentNode.removeAttribute("style");
        }
    }

    function dosubmit(action) {
        var form = document.user_add;
        var user_level = form.user_level.value;
        var user_login = form.user_login.value;
        var user_pass = form.user_pass.value;
        var user_surname = form.user_surname.value;
        var user_givenname = form.user_givenname.value;
        var user_email = form.user_email.value;
        var user_telephone = form.user_telephone.value;

        if (user_level == 1) {
            if (user_login == "") {
                alert("You must enter User Login!!!");
                form.user_login.focus();
                return false;
            }

            if (user_email == "") {
                alert("You must enter Email !!!");
                form.user_email.focus();
                return false;
            }

            if (user_surname == "") {
                alert("You must enter Surname!!!");
                form.user_surname.focus();
                return false;
            }
            if (user_givenname == "") {
                alert("You must enter user_givenname!!!");
                form.user_givenname.focus();
                return false;
            }

            if (user_telephone == "") {
                alert("You must enter Phone !!!");
                form.user_telephone.focus();
                return false;
            }
        }

        if (user_level == 2) {
            var type_of_teaching_contract = form.type_of_teaching_contract.value;
            var start_of_work = form.start_of_work.value;
            var nationality = form.nationality.value;
            var passport_no = form.passport_no.value;
            var legal_documents = form.legal_documents.value;
            var major = form.major.value;
            var teaching_certificate = form.teaching_certificate.value;
            var campus_in_charge = form.campus_in_charge.value;
            if (type_of_teaching_contract == "" || type_of_teaching_contract == 0) {
                alert("You must enter User type_of_teaching_contract!!!");
                form.type_of_teaching_contract.focus();
                return false;
            }
            if (start_of_work == "") {
                alert("You must enter start_of_work!!!");
                form.start_of_work.focus();
                return false;
            }

            if (user_login == "") {
                alert("You must enter User Login!!!");
                form.user_login.focus();
                return false;
            }

            if (user_email == "") {
                alert("You must enter Email !!!");
                form.user_email.focus();
                return false;
            }

            if (user_surname == "") {
                alert("You must enter Surname!!!");
                form.user_surname.focus();
                return false;
            }
            if (user_givenname == "") {
                alert("You must enter user_givenname!!!");
                form.user_givenname.focus();
                return false;
            }

            if (user_DOB == "" && type_of_teaching_contract != "5" && type_of_teaching_contract != "6" && type_of_teaching_contract != "7") {
                alert("You must enter user_DOB!!!");
                form.user_DOB.focus();
                return false;
            }

            if (user_telephone == "") {
                alert("You must enter Phone !!!");
                form.user_telephone.focus();
                return false;
            }

            if ((nationality == "" || nationality == 0) && type_of_teaching_contract != "5" && type_of_teaching_contract != "6" && type_of_teaching_contract != "7"){
                alert("You must enter nationality !!!");
                form.nationality.focus();
                return false;
            }
            if (passport_no == "" && type_of_teaching_contract != "5" && type_of_teaching_contract != "6" && type_of_teaching_contract != "7") {
                alert("You must enter passport_no !!!");
                form.passport_no.focus();
                return false;
            }
            if (legal_documents == "" && type_of_teaching_contract != "5" && type_of_teaching_contract != "6" && type_of_teaching_contract != "7") {
                alert("You must enter legal_documents !!!");
                form.legal_documents.focus();
                return false;
            }
            if (major == "" && type_of_teaching_contract != "5" && type_of_teaching_contract != "6" && type_of_teaching_contract != "7") {
                alert("You must enter major !!!");
                form.major.focus();
                return false;
            }
            if (teaching_certificate == "" && type_of_teaching_contract != "5" && type_of_teaching_contract != "6" && type_of_teaching_contract != "7") {
                alert("You must enter teaching_certificate !!!");
                form.teaching_certificate.focus();
                return false;
            }
            if (campus_in_charge == "" || campus_in_charge == 0) {
                alert("You must enter campus_in_charge !!!");
                form.campus_in_charge.focus();
                return false;
            }
        }

        form.action.value = action;
        form.submit();
    }
</script>
<style>
    .read_only {
        border: 1px solid #999999;
        background-color: #cccccc;
        color: #666666;
    }
</style>
<div class="title-title">
    <div class="icon">
        <ul>
            <li>
                <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                     data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 576 512" data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                </svg>
                <!-- <i class="fas fa-star"></i> -->
            </li>
            <li>
                <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                     data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 576 512" data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                </svg>
                <!-- <i class="fas fa-star"></i> -->
            </li>
            <li class="li-center">
                <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                     data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 576 512" data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                </svg>
                <!-- <i class="fas fa-star"></i> -->
            </li>
            <li>
                <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                     data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 576 512" data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                </svg>
                <!-- <i class="fas fa-star"></i> -->
            </li>
            <li>
                <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                     data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 576 512" data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                </svg>
                <!-- <i class="fas fa-star"></i> -->
            </li>
        </ul>
    </div>
    <h2 class="title-primary"><?php echo $title_user_update; ?></h2>
</div>
<div style="text-align:center">
    <strong style="font-size: 20px; color: #0e9042;"><?php echo $msg; ?></strong>
</div>
<form name="user_add" id="user_edit" action='edit_staff.php' method='post' enctype="multipart/form-data"
      class="form_add needs-validation">
    <?php
    $sql       = "SELECT CONCAT(TRIM(user_surname),' ', TRIM(user_middlename),' ', TRIM(user_givenname)) as full_name, user_code, user_login FROM fu_user  order by user_code asc";
    $cbnv_list = $database->excute_query_return_array_list($sql);
    $arrayList = $fieldCBNVArray;
    foreach ($arrayList as $objList) {
        $htmlRender    = &$objList;
        $styleRequeire = '';
        $renderName    = $htmlRender->name;
        if ($renderName == "user_login" || $renderName == "user_givenname" || $renderName == 'user_surname'
                || $renderName == "gender" || $renderName == "user_email" || $renderName == "user_pass" || $renderName == "user_telephone"
                || $renderName == "type_of_teaching_contract" || $renderName == "start_of_work" || $renderName == "nationality" || $renderName == "passport_no"
                || $renderName == "legal_documents" || $renderName == "major" || $renderName == "teaching_certificate" || $renderName == "user_DOB"
                || $renderName == "qegree_qualification" || $renderName == "teaching_apability" || $renderName == "available_teaching_days"
        ) {
            $styleRequeire = "<span style='color:red'> (*) </span>";
        }

        $styleLevel = $obj_user->user_level == 1 && (
                $htmlRender->name == 'nationality' || $htmlRender->name == 'passport_no' || $htmlRender->name == 'nick_name' || $htmlRender->name == 'qegree_qualification'
        ) ? " style='display:none;' " : "";

        $styleRow = (($obj_user->user_level == 2 && $htmlRender->name == "staff_type")
                || ($obj_user->user_level == 1 && ($htmlRender->name == "type_of_teaching_contract" || $htmlRender->name == "start_of_work"
                                || $htmlRender->name == "nationality" || $htmlRender->name == "passport_no" || $htmlRender->name == "legal_documents"
                                || $htmlRender->name == "major" || $htmlRender->name == "teaching_certificate" || $htmlRender->name == "nick_name" || $htmlRender->name == "user_image"
                        ))
                || ($obj_user->user_level == 2 && ($obj_user->type_of_teaching_contract == 5 || $obj_user->type_of_teaching_contract == 6 || $obj_user->type_of_teaching_contract == 7) && ($htmlRender->name == "nationality" || $htmlRender->name == "passport_no" || $htmlRender->name == "legal_documents"
                                || $htmlRender->name == "major" || $htmlRender->name == "teaching_certificate" || $htmlRender->name == "nick_name" || $htmlRender->name == "user_DOB"))
        )
                ? "style='display: none;'" : "";
        echo "<div  id = 'row-$htmlRender->name' $styleRow class='mb-3 row'><label for='' class='col-sm-3 col-form-label'>" . $htmlRender->label . $styleRequeire . "</label>";
        echo "<div class='col-sm-9'>";
        switch ($htmlRender->name) {
            case 'user_level':
                baseHTMLcontrol::genDropDownList($htmlRender->name, $obj_user->user_level, $role->result, "name", "number", "onchange='changeUserLevel();'", "class='form-select'");
                break;
            case 'staff_type':
                $staff_type_list = array(
                        (object)array('name' => 'Select', 'value' => 0),
                        (object)array('name' => 'AS', 'value' => 1),
                        (object)array('name' => 'AF', 'value' => 2),
                        (object)array('name' => 'CM', 'value' => 3),
                );

                baseHTMLcontrol::genDropDownList($htmlRender->name, $obj_user->staff_type, $staff_type_list, "name", "value", "", "class='form-select'");
                break;
            case 'user_image':
                echo "<img src='" . $obj_user->user_image . "' width='150px'>";
                echo "<input class='form-control' type='file' name='user_image' id='user_image' />";
                break;
            case 'gender':
                baseHTMLcontrol::genDropDownList($htmlRender->name, $obj_user->gender, $gender_list, "name", "value", "", "class='form-select'");
                break;
            case 'type_of_teaching_contract':
                baseHTMLcontrol::genDropDownList($htmlRender->name, $obj_user->type_of_teaching_contract, $type_of_teaching_contract_list, "name", "value", "onchange='changeTypeOfTeachingContact();'", "class='form-select'");
                break;
            case 'nationality':
                baseHTMLcontrol::genDropDownList($htmlRender->name, $obj_user->nationality, $nationality_list, "name", "value", "", "class='form-select'");
                break;

            case 'qegree_qualification':
                $qegree_qualification_array = explode(",", $obj_user->qegree_qualification);

                echo "<input class='form-check-input' type='checkbox' id='qegree_qualification' " . (in_array('HS', $qegree_qualification_array) ? 'checked' : '') . " name='qegree_qualification[]' value='HS'> <span style='padding-left: 10px'>$title_user_qegree_qualification_Highschool</span> ";
                echo "<input class='form-check-input' style='margin-left:15px;' type='checkbox' " . (in_array('BD', $qegree_qualification_array) ? 'checked' : '') . " name='qegree_qualification[]' value='BD'> <span style='padding-left: 10px'>$title_user_qegree_qualification_Bachelor_degree</span> ";
                echo "<input class='form-check-input' style='margin-left:15px;' type='checkbox' " . (in_array('MD', $qegree_qualification_array) ? 'checked' : '') . " name='qegree_qualification[]' value='MD'> <span style='padding-left: 10px'>$title_user_qegree_qualification_Master_degree</span> ";
                echo "<input class='form-check-input' style='margin-left:15px;' type='checkbox' " . (in_array('TC', $qegree_qualification_array) ? 'checked' : '') . " name='qegree_qualification[]' value='TC'> <span style='padding-left: 10px'>$title_user_qegree_qualification_Teaching_certificate</span> ";
                break;
            case 'user_login':
                baseHTMLcontrol::genInputTextbox($htmlRender->name, $obj_user->user_login, "", "class='form-control'", "edit");
                break;
            case 'user_pass':
                $name = $htmlRender->name;
                baseHTMLcontrol::genInputTextbox($htmlRender->name, '', "", "class='form-control'");
                break;
            case 'user_DOB':
                $name = $htmlRender->name;
                baseHTMLcontrol::genInputTextbox($htmlRender->name, common::convertDateNguoc($obj_user->$name), "", "class='form-control'");
                break;
            case 'passport_no':
            case 'legal_documents':
                if (!$checkPermissionConnectAllData) {
                    continue;
                }
                $name = $htmlRender->name;
                baseHTMLcontrol::genInputTextbox($htmlRender->name, $obj_user->$name, "", "class='form-control'");
                break;
            default :
                $name = $htmlRender->name;
                baseHTMLcontrol::genInputTextbox($htmlRender->name, $obj_user->$name, "", "class='form-control'");
                break;
        }
        echo "</div>";
        echo "</div>";
    }
    ?>
    </div>

    <div class="mb-3 row" <? if ($obj_user->user_level == 2) {
        echo "style='display:none;'";
    } ?>>
        <label for="" class="col-sm-3 col-form-label"><?php echo $title_user_type_of_contract; ?></label>
        <div class="col-sm-9">
            <input class="form-check-input" type="radio" name="type_of_contract"
                   value="full_time" <? if ($obj_user->type_of_contract == 'full_time') {
                echo "checked";
            } ?>>
            <label class="form-check-label" for="flexRadioDefault1">
                Full-time
            </label>
            <input class="form-check-input" type="radio" name="type_of_contract"
                   value="part_time" <? if ($obj_user->type_of_contract == 'part_time') {
                echo "checked";
            } ?>>
            <label class="form-check-label" for="flexRadioDefault1">
                Part-time
            </label>
        </div>
    </div>

    <div class="mb-3 row" <? if ($obj_user->user_level == 1) {
        echo "style='display:none;'";
    } ?>>
        <label for="" class="col-sm-3 col-form-label"><?php echo $title_user_teaching_apability; ?><span
                    style='color:red'> (*) </span></label>
        <div class="col-sm-9">
            <?php $teaching_apability_array = explode(",", $obj_user->teaching_apability); ?>
            <input class="form-check-input" type="checkbox" id="teaching_apability" name="teaching_apability[]"
                   value="Kindy" <? if (in_array('Kindy', $teaching_apability_array)) {
                echo "checked";
            } ?> >
            <label class="form-check-label" for="flexCheckDefault">
                Kindy
            </label>
            <input class="form-check-input" type="checkbox" name="teaching_apability[]"
                   value="Kids" <? if (in_array('Kids', $teaching_apability_array)) {
                echo "checked";
            } ?> >
            <label class="form-check-label" for="flexCheckDefault">
                Kids
            </label>
            <input class="form-check-input" type="checkbox" name="teaching_apability[]"
                   value="Teens" <? if (in_array('Teens', $teaching_apability_array)) {
                echo "checked";
            } ?>>
            <label class="form-check-label" for="flexCheckDefault">
                Teens/Academic
            </label>
            <input class="form-check-input" type="checkbox" name="teaching_apability[]"
                   value="IELTS" <? if (in_array('IELTS', $teaching_apability_array)) {
                echo "checked";
            } ?>>
            <label class="form-check-label" for="flexCheckDefault">
                IELTS
            </label>
        </div>
    </div>

    <div class="mb-3 row" <? if ($obj_user->user_level == 1) {
        echo "style='display:none;'";
    } ?>>
        <label for="" class="col-sm-3 col-form-label"><?php echo $title_user_available_teaching_days; ?><span
                    style='color:red'> (*) </span></label>
        <div class="col-sm-9">
            <?php $available_teaching_days_array = explode(",", $obj_user->available_teaching_days); ?>
            <input type="checkbox" id="available_teaching_days" class="form-check-input"
                   name="available_teaching_days[]" <? if (in_array('Monday', $available_teaching_days_array)) {
                echo "checked";
            } ?> value="Monday">
            <label class="form-check-label" for="flexCheckDefault">
                <?php echo $tille_day_name_Monday; ?>
            </label>
            <input type="checkbox" class="form-check-input"
                   name="available_teaching_days[]" <? if (in_array('Tuesday', $available_teaching_days_array)) {
                echo "checked";
            } ?> value="Tuesday">
            <label class="form-check-label" for="flexCheckDefault">
                <?php echo $tille_day_name_Tuesday; ?>
            </label>
            <input type="checkbox" class="form-check-input"
                   name="available_teaching_days[]" <? if (in_array('Wednesday', $available_teaching_days_array)) {
                echo "checked";
            } ?> value="Wednesday">
            <label class="form-check-label" for="flexCheckDefault">
                <?php echo $tille_day_name_Wednesday; ?>
            </label>
            <input type="checkbox" class="form-check-input"
                   name="available_teaching_days[]" <? if (in_array('Thursday', $available_teaching_days_array)) {
                echo "checked";
            } ?> value="Thursday">
            <label class="form-check-label" for="flexCheckDefault">
                <?php echo $tille_day_name_Thursday; ?>
            </label>
            <input type="checkbox" class="form-check-input"
                   name="available_teaching_days[]" <? if (in_array('Friday', $available_teaching_days_array)) {
                echo "checked";
            } ?> value="Friday">
            <label class="form-check-label" for="flexCheckDefault">
                <?php echo $tille_day_name_Friday; ?>
            </label>
            <input type="checkbox" class="form-check-input"
                   name="available_teaching_days[]" <? if (in_array('Saturday', $available_teaching_days_array)) {
                echo "checked";
            } ?> value="Saturday">
            <label class="form-check-label" for="flexCheckDefault">
                <?php echo $tille_day_name_Saturday; ?>
            </label>
            <input type="checkbox" class="form-check-input"
                   name="available_teaching_days[]" <? if (in_array('Sunday', $available_teaching_days_array)) {
                echo "checked";
            } ?> value="Sunday">
            <label class="form-check-label" for="flexCheckDefault">
                <?php echo $tille_day_name_Sunday; ?>
            </label>

        </div>
    </div>

    <div class="mb-3 row" <? if ($obj_user->user_level == 1) {
        echo "style='display:none;'";
    } ?>>
        <label for="" class="col-sm-3 col-form-label"><?php echo $title_user_campus_in_charge; ?><span
                    style='color:red'>*</span></label>
        <div class="col-sm-9">
            <?
            $sql            = "SELECT * FROM fu_campus  where is_deleted < 1 order by id asc ";
            $dataListCampus = $database->excute_query_return_array_list($sql);
            echo "<select name='campus_in_charge' class='form-select' id='campus_in_charge'><option value=''  selected=selected>Chọn</option>";
            foreach ($dataListCampus as $iCampus) {
                echo "<option value='" . $iCampus->id . "' " . ($obj_user->campus_in_charge == $iCampus->id ? "selected=selected" : "") . ">" . $iCampus->campus_name . "</option>";
            }
            echo "</select>";
            ?>
        </div>
    </div>


    <div class="mb-3 row">
        <label for="" class="col-sm-3 col-form-label"><?php echo $title_user_working_location; ?><span
                    style='color:red'>*</span></label>
        <div class="col-sm-9">
            <?php
            $sql            = "SELECT * FROM fu_campus   where is_deleted < 1 order by id asc";
            $dataListCampus = $database->excute_query_return_array_list($sql);

            $sql              = "SELECT * FROM fu_user_campus where user_login='$login' ";
            $dataCampusOfUser = $database->excute_query_return_array_list($sql);
            $aryCampusID      = array();
            foreach ($dataCampusOfUser as $campusOfUser) {
                array_push($aryCampusID, $campusOfUser->campus_id);
            }
            foreach ($dataListCampus as $iCampus) {
                ?>
                <div class="form-check">
                    <input type="checkbox" class="campus form-check-input" id="campus" name="campus[]"
                           value="<?php echo $iCampus->id; ?>" <?php if (in_array($iCampus->id, $aryCampusID)) echo "checked"; ?>>
                    <label class="form-check-label" for="flexCheckDefault">
                        <?php echo $iCampus->campus_name; ?>
                    </label>
                </div>
                <?php
            }
            ?>
        </div>
    </div>

    <input type="hidden" name="action" value="">
    <input type="hidden" name="is_delete" value="0">
    <input type="hidden" name="isInsert" value="0">
    <input name='save' class="form-btn-link-add" type='button' value='<?php echo "Save" ?>'
           onclick="dosubmit('dosave_user_staff')"/>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ẩn các trường không có dữ liệu trong vòng lặp
            <?php
            foreach ($arrayList as $objList) {
                $htmlRender = $objList;
                $renderName = $htmlRender->name;
                echo "var row" . $renderName . " = document.getElementById('row-" . $renderName . "');\n";
                if (in_array($renderName, ['qegree_qualification', 'teaching_apability', 'available_teaching_days'])) {
                    // Đối với checkbox groups
                    echo "if (row" . $renderName . " && !row" . $renderName . ".querySelector('input[type=\"checkbox\"]:checked')) {\n";
                    echo "  row" . $renderName . ".style.display = 'none';\n";
                    echo "}\n";
                } elseif ($renderName == 'user_image') {
                    // Đối với user_image, kiểm tra src của img
                    echo "if (row" . $renderName . " && row" . $renderName . ".querySelector('img').src.trim() === '') {\n";
                    echo "  row" . $renderName . ".style.display = 'none';\n";
                    echo "}\n";
                } else {
                    // Đối với input/select khác, đặc biệt xử lý select để ẩn nếu chưa chọn option (value rỗng hoặc mặc định)
                    echo "if (row" . $renderName . ") {\n";
                    echo "  var input = row" . $renderName . ".querySelector('input, select');\n";
                    echo "  if (input) {\n";
                    echo "    var val = input.value.trim();\n";
                    echo "    if (val === '' || val === '0') {  // Ẩn nếu rỗng hoặc 0 (chưa chọn)\n";
                    echo "      row" . $renderName . ".style.display = 'none';\n";
                    echo "    }\n";
                    echo "  }\n";
                    echo "}\n";
                }
            }
            ?>

            // Ẩn type_of_contract nếu không có checked
            var typeContractRow = document.querySelector('div.mb-3.row:has(input[name="type_of_contract"])');
            if (typeContractRow && !document.querySelector('input[name="type_of_contract"]:checked')) {
                typeContractRow.style.display = 'none';
            }

            // Ẩn teaching_apability nếu không có checked
            var teachingRow = document.querySelector('div.mb-3.row:has(input[name="teaching_apability[]"])');
            if (teachingRow && !document.querySelector('input[name="teaching_apability[]"]:checked')) {
                teachingRow.style.display = 'none';
            }

            // Ẩn available_teaching_days nếu không có checked
            var availableRow = document.querySelector('div.mb-3.row:has(input[name="available_teaching_days[]"])');
            if (availableRow && !document.querySelector('input[name="available_teaching_days[]"]:checked')) {
                availableRow.style.display = 'none';
            }

            // Ẩn campus_in_charge nếu value rỗng (chưa chọn)
            var campusChargeRow = document.querySelector('div.mb-3.row:has(#campus_in_charge)');
            if (campusChargeRow && document.getElementById('campus_in_charge').value === '') {
                campusChargeRow.style.display = 'none';
            }

            // Ẩn working_location nếu không có checked
            var workingRow = document.querySelector('div.mb-3.row:has(input[name="campus[]"])');
            if (workingRow && !document.querySelector('input[name="campus[]"]:checked')) {
                workingRow.style.display = 'none';
            }
        });
    </script>
</form>

<?php
print_footer();
?>
