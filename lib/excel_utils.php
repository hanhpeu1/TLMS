<?php
function convert_number_to_letter($number) {
    return chr($number + 65);
}
function convert_number_to_column_name($number) {
    //$number_list = array()
    $the_first_run = true;
    do {
        $num = $number%26;
        if(!$the_first_run) {
           $num--;
        }
       $the_first_run = false;
        $number = (int) ($number/26);
        $column_letters[] = convert_number_to_letter($num);
    } while($number != 0);
    $column_name = implode("", array_reverse($column_letters));
    return $column_name;
}
?>
