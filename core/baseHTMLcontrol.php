<?php

$includelink = "<script src='./openwysiwyg_v1.4.7/scripts/wysiwyg.js' type='text/javascript' language='javascript'></script>";
$includelink .= "<script src='./openwysiwyg_v1.4.7/scripts/wysiwyg-settings.js' type='text/javascript' language='javascript'></script>";

class baseHTMLcontrol {

    function genHiddenField($name, $value = "", $strjavascript = '', $strstyle = '') {
        $v = stripslashes($value);
        $rethtml = "\n<input type=\"hidden\" name=\"$name\" id = \"$name\" size=\"$size\" value=\"$v\" $strjavascript $strstyle/>";
        echo $rethtml;
    }

    function genInputTextBox($name, $value = "", $strjavascript = '', $strstyle = '', $mode = 'edit', $maxlength = '', $size = '25', $valid = '') {
        if ($mode == 'edit') {
            $v = stripslashes($value);
            if ($maxlength == '')
                $rethtml = "\n<input type=\"text\" name=\"$name\" id = \"$name\" size=\"$size\" value=\"$v\" $strjavascript $strstyle/>";
            else
                $rethtml = "\n<input type=\"text\" name=\"$name\" id = \"$name\" size=\"$size\" maxlength=\"$maxlength\" value=\"$v\" $strjavascript $strstyle/>";

            if ($valid != '')
                $rethtml .= "<script>AddRequire('" . $name . "','" . $valid . "');</script>";
            echo $rethtml;
        }
        else {
            echo stripslashes($value);
        }
    }

    function genDateTimeLabel($value = '') {
        $v = $value;
        if ($value != '')
            $v = strftime(_DATE_FORMAT, common::convertLoadTimetoTimeStamp($value));
        echo $v;
    }

    function genInputDateTime($name, $value = '', $showclendar = '', $attribute = '', $mode = 'edit', $default = false, $valid = '') {
        //ham nay se sua lai de cho phep su dung
        $rethtml = "<input type=text name=\"$name\" id=\"$name\" value=\"$value\">";
        echo $rethtml;
    }

    function genInputDateTimeNew($name, $value = '', $showclendar = '', $disable = '', $mode = 'edit', $default = false, $valid = '') {
        if ($mode == 'edit') {
            $v = $value;
            if ($default) {
                $v = strftime(_DATE_FORMAT, common::convertLoadTimetoTimeStamp($value, true));
            } else {
                if ($value != '')
                    $v = strftime(_DATE_FORMAT, common::convertLoadTimetoTimeStamp($value));
            }
            $rethtml = "<input type=\"text\" name=\"$name\" id = \"$name\" value=\"$v\" style=\"width:80;\" " . $disable . "/>";

            if ($showclendar != -1)
                $rethtml .= "<IMG onclick=\"showChooser(this,'" . $name . "','" . "chooser_of_" . $name . "', 1920, 2020, Date.patterns.ShortDatePattern, false);\"
						src=\"./images/calendar.gif\"> 
						<DIV class=\"dateChooser select-free\" id='" . "chooser_of_" . $name . "'  
						style=\"DISPLAY: none; VISIBILITY: hidden; WIDTH: 160px\"></DIV>";


            if ($valid != '')
                $rethtml .= "<script>AddUSDate('" . $name . "','" . $valid . "');</script>";
            echo $rethtml;
        }

        else {
            $v = $value;
            if ($value != '')
                $v = strftime(_DATE_FORMAT, common::convertLoadTimetoTimeStamp($value));
            else
                $v = "__/__/_____";
            echo $v;
        }
    }

    function genDropDownList($name, $selectedvalue, &$arrayoption, $text = 'text', $value = 'value', $strjavascript = '', $strstyle = '', $viewheader = 0, $mode = "edit") {

        if ($mode == "edit") {
            $rethtml = "<select name=" . $name . " id=" . $name . " " . $strjavascript . " " . $strstyle . ">";
            if ($viewheader != 0) {
                if ($name == "user_level")
                    $rethtml .= "<option value=''>" . _('Select') . "</option>";
                else if ($name == "study_status")
                    $rethtml .= "<option value=''>" . _('Tình trạng sinh viên') . "</option>";
                else if ($name == "user_curri")
                    $rethtml .= "<option value=''>" . _('Khóa') . "</option>";
                else if ($name == "all_class")
                    $rethtml .= "<option value=''>" . _('Lớp học hiện tại') . "</option>";
                else if ($name == "all_kind_student")
                    $rethtml .= "<option value=''>" . _('Quốc tịch') . "</option>";
                else
                    $rethtml .= "<option value=''>" . _('Select') . "</option>";
            }


            if (is_array($arrayoption)) {
                foreach ($arrayoption as $optionfield) {

                    if (trim($optionfield->$value) != null && trim($optionfield->$value) != '') {
                        $rethtml .= "<option value=\"" . $optionfield->$value . "\" " . ($optionfield->$value == $selectedvalue ? 'selected' : '') . ">" . $optionfield->$text . "</option>";
                    }
                }
            }
            $rethtml .= "</select>";
        } else {
            if (is_array($arrayoption)) {
                foreach ($arrayoption as $optionfield) {
                    if ($optionfield->$value == $selectedvalue)
                        $rethtml = $optionfield->$text;
                }
            }
        }
        echo $rethtml;
    }

    function genDropDownListSearch($name, $selectedvalue, &$arrayoption, $text = 'text', $value = 'value', $strjavascript = '', $strstyle = '', $viewheader = 0, $mode = "edit") {
        if ($mode == "edit") {
            $rethtml = "<select name=" . $name . " id=" . $name . " " . $strjavascript . " " . $strstyle . ">";
            if ($viewheader != 0)
                $rethtml .= "<option value=''> ----Tất cả----</option>";


            if (is_array($arrayoption)) {
                foreach ($arrayoption as $optionfield) {
                    $rethtml .= "<option value=\"" . $optionfield->$value . "\" " . (trim($optionfield->$value) == trim($selectedvalue) ? 'selected' : '') . ">" . $optionfield->$text . "</option>";
                }
            }
            $rethtml .= "</select>";
        } else {
            if (is_array($arrayoption)) {
                foreach ($arrayoption as $optionfield) {
                    if ($optionfield->$value == $selectedvalue)
                        $rethtml = $optionfield->$text;
                }
            }
        }
        echo $rethtml;
    }

    function genDropDownListUnit($name, $selectedvalue, &$arrayoption, $text = 'text', $value = 'value', $strjavascript = '', $strstyle = '', $viewheader = 0, $mode = "edit") {
        if ($mode == "edit") {
            $rethtml = "<select name=" . $name . " id=" . $name . " " . $strjavascript . " " . $strstyle . ">";
            if ($viewheader != 0)
                $rethtml .= "<option value=''> ----Tất cả----</option>";


            if (is_array($arrayoption)) {
                foreach ($arrayoption as $optionfield) {
                    $rethtml .= "<option value=\"" . $optionfield->$value . "\" " . (trim($optionfield->$value) == trim($selectedvalue) ? 'selected' : '') . ">" . $optionfield->$text . "</option>";
                }
            }
            $rethtml .= "</select>";
        } else {
            if (is_array($arrayoption)) {
                foreach ($arrayoption as $optionfield) {
                    if ($optionfield->$value == $selectedvalue)
                        $rethtml = $optionfield->$text;
                }
            }
        }
        echo $rethtml;
    }

    function genSpecialDropDownList($name, $selectedvalue, &$arrayoption, $text = 'text', $value = 'value', $strjavascript = '', $strstyle = '', $viewheader = 0, $mode = "edit", $isactive = 'active') {
        if ($mode == "edit") {
            $rethtml = "<select name=" . $name . " id=" . $name . " " . $strjavascript . " " . $strstyle . ">";
            if ($viewheader != 0)
                $rethtml .= "<option value=''> </option>";


            if (is_array($arrayoption)) {
                foreach ($arrayoption as $optionfield) {
                    if (($optionfield->$isactive == 1) || ($optionfield->$value == $selectedvalue))
                        $rethtml .= "<option value=\"" . $optionfield->$value . "\" " . ($optionfield->$value == $selectedvalue ? 'selected' : '') . ">" . $optionfield->$text . ($optionfield->$isactive == 0 ? " (De-actived)" : "") . "</option>";
                }
            }
            $rethtml .= "</select>";
        }

        else {
            if (is_array($arrayoption)) {
                foreach ($arrayoption as $optionfield) {
                    if ($optionfield->$value == $selectedvalue)
                        $rethtml = $optionfield->$text;
                }
            }
        }
        echo $rethtml;
    }

    function genCheckBox($name, $checked, $strjavascript = '', $strstyle = '', $mode = 'edit') {
        if ($mode == 'edit') {
            $c = $checked ? 'checked="true"' : '';
            $rethtml = "\n<input type=\"checkbox\" name=\"$name\" id = \"$name\" value=\"1\" $c  " . $strjavascript . " " . $strstyle . "/>";
            echo $rethtml;
        } else {
            $c = $checked ? 'checked="true"' : '';
            $rethtml = "\n<input type=\"checkbox\" name=\"$name\" id = \"$name\" value=\"1\" $c  " . $strjavascript . " " . $strstyle . " disabled/>";
            echo $rethtml;
        }
    }

    function genCheckBoxListVertical($name, &$arrayoption, $text = 'text', $value = 'value', $mode = 'edit') {

        $rethtml = "<table width=100%>";
        if (is_array($arrayoption)) {
            foreach ($arrayoption as $optionfield) {
                if ($mode == 'edit') {
                    $rethtml .= "<tr><td>" . $optionfield->$text . "</td><td><input type=\"checkbox\" name=\"" . $name . "[]\" value=\"" . $optionfield->$value . "\" " . ($optionfield->$value ? 'checked' : '') . "/></td></tr>";
                } else {
                    $rethtml .= "<tr><td>" . $optionfield->$text . "</td><td>" . $optionfield->$value ? 'X' : '' . "</td></tr>";
                }
            }
        }
        $rethtml = "<table>";
        echo $rethtml;
    }

    function genCustomRadioBox($name, $value, $dbvalue, $strjavascript = '', $strstyle = '', $mode = 'edit') {
        if ($mode == 'edit') {
            $c = '';
            if ($value == $dbvalue)
                $c = 'checked="true"';
            $rethtml = "\n<input type=\"radio\" name=\"$name\" value=\"$value\" $strjavascript $c  " . $strstyle . "/>";
        }
        else {
            $c = '';
            if ($value == $dbvalue)
                $c = 'checked="true"';
            $rethtml = "\n<input type=\"radio\" name=\"$name\" value=\"$value\" $strjavascript $c  " . $strstyle . " disabled/>";
        }
        echo $rethtml;
    }

    function genCustomCheckBox($name, $value, $dbvalue, $strjavascript = '', $strstyle = '', $mode = 'edit') {
        if ($mode == 'edit') {
            $c = '';
            if ($value == $dbvalue)
                $c = 'checked="true"';
            $rethtml = "\n<input type=\"checkbox\" name=\"$name\" value=\"$value\" $strjavascript $c  " . $strstyle . "/>";
        }
        else {
            $c = '';
            if ($value == $dbvalue)
                $c = 'checked="true"';
            $rethtml = "\n<input type=\"checkbox\" name=\"$name\" value=\"$value\" $strjavascript $c  " . $strstyle . " disabled/>";
        }
        echo $rethtml;
    }

    function genRadioBox($name, $value, $checked, $strjavascript = '', $strstyle = '', $mode = "edit") {
        if ($mode == 'edit') {
            $c = $checked ? 'checked="true"' : '';
            $rethtml = "\n<input type=\"radio\" name=\"$name\" value=\"$value\" $strjavascript $c/>";
            echo $rethtml;
        } else {
            $c = $checked ? 'checked="true"' : '';
            $rethtml = "\n<input type=\"radio\" name=\"$name\" value=\"$value\" $strjavascript $c disabled/>";
            echo $rethtml;
        }
    }

    function genButton($name, $type = "submit", $value, $javascript, $css) {
        $rehtml = "<input name='" . $name . "' type=" . $type . " value='" . $value . "' " . $javascript . " " . $css . " />";
        echo $rehtml;
    }

    function genRadioListVertical($name, $selectedvalue, &$arrayoption, $text = 'text', $value = 'value', $mode = "edit") {
        $rethtml = "<table width=100%>";
        if (is_array($arrayoption)) {
            foreach ($arrayoption as $optionfield) {
                if ($mode == "edit") {
                    $rethtml .= "<tr><td>" . $optionfield->$text . "</td><td><input type=\"radio\" name=\"$name\" value=\"" . $optionfield->$value . "\" " . ($optionfield->$value == $selectedvalue ? 'checked' : '') . "/></td></tr>";
                } else {
                    $rethtml .= "<tr><td>" . $optionfield->$text . "</td><td><input type=\"radio\" name=\"$name\" value=\"" . $optionfield->$value . "\" " . ($optionfield->$value == $selectedvalue ? 'checked' : '') . " disabled/></td></tr>";
                }
            }
        }
        $rethtml .= "</table>";
        echo $rethtml;
    }

    function genRadioListHorizontal($name, $selectedvalue, &$arrayoption, $text = 'text', $value = 'value', $mode = "edit") {
        $rethtml = "";
        if (is_array($arrayoption)) {
            foreach ($arrayoption as $optionfield) {
                if ($mode == "edit") {

                    $rethtml .= "<input type=\"radio\" name=\"$name\" value=\"" . $optionfield->$value . "\" " . ($optionfield->$value == $selectedvalue ? 'checked' : '') . "/>" . $optionfield->$text;
                } else {
                    $rethtml .= "<input type=\"radio\" name=\"$name\" value=\"" . $optionfield->$value . "\" " . ($optionfield->$value == $selectedvalue ? 'checked' : '') . " disabled/>" . $optionfield->$text;
                }
            }
        }
        echo $rethtml;
    }

    function genEditorArea($name, $textvalue = "", $strjavascript = '', $strstyle = '', $mode = "edit") {
        global $includelink;
        if ($mode == "edit") {

            if (!$textvalue)
                $textvalue .= "";
            $rethtml .= "\n<textarea rows='4' width='100%' id=\"" . $name . "\" name=\"" . $name . "\" $strjavascript $strstyle $strclass>" . stripslashes($textvalue) . "</textarea>";
            $DefineArea = "<script>arrayofTextBox=arrayofTextBox +','+'" . $name . "'</script>";

            $rethtml .= $DefineArea;
        }

        else {
            $textvalue1 = str_replace("\n", "<br>", $textvalue);
            $rethtml = "\n<textarea id=\"" . $name . "\" name=\"" . $name . "\" $strjavascript style='display:none;'>" . $textvalue . "</textarea>";
            $rethtml .= "<span>" . stripslashes($textvalue1) . "</span>";
        }
        echo $rethtml;
    }

    function genInputPassWord($name, $value = "", $strjavascript = '', $strstyle = '', $mode = 'edit', $maxlength = '', $size = '25', $valid = '') {
        if ($mode == 'edit') {
            $v = stripslashes($value);
            if ($maxlength == '')
                $rethtml = "\n<input type=\"password\" name=\"$name\" id = \"$name\" size=\"$size\" value=\"$v\" $strjavascript $strstyle/>";
            else
                $rethtml = "\n<input type=\"password\" name=\"$name\" id = \"$name\" size=\"$size\" maxlength=\"$maxlength\" value=\"$v\" $strjavascript $strstyle/>";

            if ($valid != '')
                $rethtml .= "<script>AddRequire('" . $name . "','" . $valid . "');</script>";
            echo $rethtml;
        }
        else {
            echo stripslashes($value);
        }
    }

    function genEditorArea1($name, $textvalue = "", $strjavascript = '', $strstyle = '', $mode = "edit") {
        //<script type="text/javascript" src="./fckeditor/fckeditor.js"></script>
        //$strjavascript.= " onkeypress='taHeight(this)'";
        $strjavascript .= " onload='taHeight(this)'";
        $strjavascript .= " onKeyUp='taHeight(this)'";
        if ($mode == "edit") {
            $rethtml = "<script type='text/javascript'>WYSIWYG.attach($name);</script>";
            $rethtml .= "\n<textarea id=\"" . $name . "\" name=\"" . $name . "\" $strjavascript $strstyle $strclass>" . stripslashes($textvalue) . "</textarea>";
        } else {
            //echo $textvalue;
            $textvalue1 = str_replace("\n", "<br>", $textvalue);
            //$textvalue1 = str_replace("<br>", "\r", $textvalue);
            $rethtml = "\n<textarea id=\"" . $name . "\" name=\"" . $name . "\" $strjavascript style='display:none;'>" . $textvalue . "</textarea>";
            $rethtml .= "<span>" . stripslashes($textvalue1) . "</span>";
        }
        echo $rethtml;
    }

    function genNonEditText($value, $htmlencode = true) {
        if ($htmlencode)
            echo stripslashes($value);
        else
            echo $value;
    }

}

?>
