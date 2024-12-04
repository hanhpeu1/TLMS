<table id="table_question_offline"
       class="table_question <?php if ((isset($obiObservation->observation_template) && ($obiObservation->observation_template == 0 || $obiObservation->observation_template == 2))) echo "hidden"; ?>"
       style="border-collapse:collapse;margin-left:5.75pt" cellspacing="0">
    <tr style="height:27pt">
        <td colspan="2" style="width:542pt;border-style:solid;border-width:1pt;"
            bgcolor="#D9D9D9">
            <p class="s7"
               style="padding-top: 6pt;padding-left: 3pt;text-indent: 0pt;text-align: left;"><?php echo $title_offline_group_1; ?></p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;"
            bgcolor="#D9D9D9">
            <p class="s7" style="padding-top: 6pt;padding-left: 21pt;text-indent: 0pt;text-align: left;">
                <?php echo $title_grade_standard; ?>
            </p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;"
            bgcolor="#D9D9D9">
            <p class="s9" style="padding-top: 6pt;padding-left: 4pt;text-indent: 0pt;text-align: left;">
                <?php echo $title_grade_actual; ?>
            </p>
        </td>
    </tr>

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p class="s7"
               style="padding-top: 5pt;padding-left: 3pt;text-indent: 0pt;text-align: left;"><?php echo $offline_cau_hoi_1; ?></p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 4pt;padding-left: 3pt;text-indent: 0pt;text-align: left;"><?php echo $offline_cau_hoi_1_tra_loi_a; ?></p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 3pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                        <textarea style="height:<?php echo $offline_cau_hoi_1_height; ?>"
                                  class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_1" id="offline_cau_hoi_1"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_1 ?>"><?php echo $obiObservation->offline_cau_hoi_1 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;"><?php echo $offline_cau_hoi_1_tra_loi_b; ?></p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 1pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7"
               style="padding-left: 3pt;text-indent: 0pt;text-align: left;"><?php echo $offline_cau_hoi_2; ?></p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 2pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_2_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                         <textarea style="height:<?php echo $offline_cau_hoi_2_height; ?>"
                                   class='form-control input-info offline_cau_hoi' type="text"
                                   name="offline_cau_hoi_2" id="offline_cau_hoi_2"
                                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                   value="<?php echo $obiObservation->offline_cau_hoi_2 ?>"><?php echo $obiObservation->offline_cau_hoi_2 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_2_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p class="s7"
               style="padding-top: 9pt;padding-left: 3pt;padding-right: 8pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_3; ?>
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_3_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 1pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:<?php echo $offline_cau_hoi_3_height; ?>"
                                 class='form-control input-info offline_cau_hoi' type="text"
                                 name="offline_cau_hoi_3" id="offline_cau_hoi_3"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->offline_cau_hoi_3 ?>"><?php echo $obiObservation->offline_cau_hoi_3 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_3_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7"
               style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;"><?php echo $offline_cau_hoi_4; ?></p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_4_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:<?php echo $offline_cau_hoi_4_height; ?>"
                                 class='form-control input-info offline_cau_hoi' type="text"
                                 name="offline_cau_hoi_4" id="offline_cau_hoi_4"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->offline_cau_hoi_4 ?>"><?php echo $obiObservation->offline_cau_hoi_4 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;"><?php echo $offline_cau_hoi_4_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>
    <!-- Cau Hoi -->
    <tr>
        <td colspan="4" style="width:140pt;border-style:solid;border-width:1pt;"
            bgcolor="#D9D9D9">
            <p class="s7" style="padding-top: 4pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $title_offline_group_2; ?>
            </p>
        </td>
    </tr>
    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7"
               style="padding-left: 3pt;text-indent: 0pt;text-align: left;"><?php echo $offline_cau_hoi_5; ?></p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_5_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:<?php echo $offline_cau_hoi_5_height; ?>"
                                 class='form-control input-info offline_cau_hoi' type="text"
                                 name="offline_cau_hoi_5" id="offline_cau_hoi_5"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->offline_cau_hoi_5 ?>"><?php echo $obiObservation->offline_cau_hoi_5 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_5_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_5_tra_loi_c; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_6; ?>
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_6_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:<?php echo $offline_cau_hoi_6_height; ?>"
                                  class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_6" id="offline_cau_hoi_6"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_6 ?>"><?php echo $obiObservation->offline_cau_hoi_6 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_6_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>

        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_6_tra_loi_c; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">0</p>
        </td>

    </tr>

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7"
               style="padding-left: 3pt;text-indent: 0pt;text-align: left;"><?php echo $offline_cau_hoi_7; ?></p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_7_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:<?php echo $offline_cau_hoi_7_height; ?>"
                                  class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_7" id="offline_cau_hoi_7"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_7 ?>"><?php echo $obiObservation->offline_cau_hoi_7 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_7_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_7_tra_loi_c; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>


    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7"
               style="padding-left: 3pt;text-indent: 0pt;text-align: left;"><?php echo $offline_cau_hoi_8; ?></p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 11pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_8_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:<?php echo $offline_cau_hoi_8_height; ?>"
                                 class='form-control input-info offline_cau_hoi' type="text"
                                 name="offline_cau_hoi_8" id="offline_cau_hoi_8"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->offline_cau_hoi_8 ?>"><?php echo $obiObservation->offline_cau_hoi_8 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_8_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_8_tra_loi_c; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>


    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_9; ?>
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_9_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:<?php echo $offline_cau_hoi_9_height; ?>"
                                 class='form-control input-info offline_cau_hoi' type="text"
                                 name="offline_cau_hoi_9" id="offline_cau_hoi_9"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->offline_cau_hoi_9 ?>"><?php echo $obiObservation->offline_cau_hoi_9 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 11pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_9_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_9_tra_loi_c; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>


    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-top: 10pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_10; ?>
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_10_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:<?php echo $offline_cau_hoi_10_height; ?>"
                                  class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_10" id="offline_cau_hoi_10"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_10 ?>"><?php echo $obiObservation->offline_cau_hoi_10 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_10_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr style="height:17pt">
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_10_tra_loi_c; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 1pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>


    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p class="s7"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 30pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_11; ?>
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 11pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_11_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:<?php echo $offline_cau_hoi_11_height; ?>"
                                  class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_11" id="offline_cau_hoi_11"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_11 ?>"><?php echo $obiObservation->offline_cau_hoi_11 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_11_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_11_tra_loi_c; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>


    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_12; ?>
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_12_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:<?php echo $offline_cau_hoi_12_height; ?>"
                                  class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_12" id="offline_cau_hoi_12"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_12 ?>"><?php echo $obiObservation->offline_cau_hoi_12 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_12_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_12_tra_loi_c; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>


    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-top: 10pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_13; ?>
            </p>
            <p class="s7"
               style="padding-left: 3pt;text-indent: 0pt;text-align: left;color:red;font-weight: bold">
                <?php echo $offline_cau_hoi_13_des; ?>
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 7pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_13_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:<?php echo $offline_cau_hoi_13_height; ?>"
                                  class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_13" id="offline_cau_hoi_13"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_13 ?>"><?php echo $obiObservation->offline_cau_hoi_13 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_13_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_13_tra_loi_c; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>


    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7"
               style="padding-left: 3pt;text-indent: 0pt;text-align: left;"><?php echo $offline_cau_hoi_14; ?></p>

        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 7pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_14_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:<?php echo $offline_cau_hoi_14_height; ?>"
                                  class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_14" id="offline_cau_hoi_14"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_14 ?>"><?php echo $obiObservation->offline_cau_hoi_14 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_14_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 11pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_14_tra_loi_c; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>


    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_15; ?>
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_15_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:<?php echo $offline_cau_hoi_15_height; ?>"
                                 class='form-control input-info offline_cau_hoi' type="text"
                                 name="offline_cau_hoi_15" id="offline_cau_hoi_15"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->offline_cau_hoi_15 ?>"><?php echo $obiObservation->offline_cau_hoi_15 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_15_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr style="height:17pt">
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_15_tra_loi_c; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 1pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_16; ?></p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_16_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:<?php echo $offline_cau_hoi_16_height; ?>"
                                 class='form-control input-info offline_cau_hoi' type="text"
                                 name="offline_cau_hoi_16" id="offline_cau_hoi_16"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->offline_cau_hoi_16 ?>"><?php echo $obiObservation->offline_cau_hoi_16 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_16_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr style="height:17pt">
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_16_tra_loi_c; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 1pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_17; ?>
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_17_tra_loi_a; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:<?php echo $offline_cau_hoi_17_height; ?>"
                                 class='form-control input-info offline_cau_hoi' type="text"
                                 name="offline_cau_hoi_17" id="offline_cau_hoi_17"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->offline_cau_hoi_17 ?>"><?php echo $obiObservation->offline_cau_hoi_17 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <?php echo $offline_cau_hoi_17_tra_loi_b; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr style="height:17pt">
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <?php echo $offline_cau_hoi_17_tra_loi_c; ?>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 1pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>
    <tr style="height:17pt">
        <td colspan="2"
            style=" border-style:solid;border-width:1pt;;text-indent: 0pt;text-align: center;vertical-align: middle;"
            bgcolor="#CCCCCC">
            <p class="s7">
                <?php echo $title_total; ?>
            </p>
        </td>
        <td style=" border-style:solid;border-width:1pt;;text-indent: 0pt;text-align: center;vertical-align: middle;"
            bgcolor="#CCCCCC">
            <p class="s7">
                30</p>
        </td>
        <td style=" border-style:solid;border-width:1pt;vertical-align: middle;"
            bgcolor="#CCCCCC">
            <p id="span_actual_score_offline" class="s9"
               style="padding-top: 1pt;text-indent: 0pt;text-align: center;">
                <?php echo $obiObservation->actual_score ?></p>
        </td>
    </tr>
</table>
