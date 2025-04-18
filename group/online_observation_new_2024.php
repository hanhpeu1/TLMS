<p style="color:red; font-weight: bold"><?php echo $title_online_note; ?></p>
<table id="table_question_online"
       class="table_question"
       style="border-collapse:collapse;margin-left:5.75pt" cellspacing="0">
    <tr style="height:27pt">
        <td colspan="2" style="width:542pt;border-style:solid;border-width:1pt;"
            bgcolor="#D9D9D9">
            <p class="s7" style="padding-top: 6pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">PROFESSIONAL ATTITUDE</p>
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
            <p class="s7" style="padding-top: 5pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">1. Dresscode</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 4pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                Fails to adhere to Scots standards for dress code and personal hygiene.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 3pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                        <textarea style="height:60pt" class='form-control input-info online_cau_hoi' type="text"
                                  name="online_cau_hoi_1" id="online_cau_hoi_1"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->online_cau_hoi_1 ?>"><?php echo $obiObservation->online_cau_hoi_1 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                Adheres adequately to Scots standards for dress code and personal hygiene.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 1pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                2. Punctuality
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 2pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Fails to show up at least 15 minutes before class, get things ready, and start the lesson on time.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                         <textarea style="height:90pt" class='form-control input-info online_cau_hoi' type="text"
                                   name="online_cau_hoi_2" id="online_cau_hoi_2"
                                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                   value="<?php echo $obiObservation->online_cau_hoi_2 ?>"><?php echo $obiObservation->online_cau_hoi_2 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                Shows up at least 15 minutes before class, gets things ready and starts the lesson on time.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>

    <tr>
        <td colspan="4" style="width:140pt;border-style:solid;border-width:1pt;"
            bgcolor="#D9D9D9">
            <p class="s7" style="padding-top: 4pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                PROFESSIONAL KNOWLEDGE
            </p>
        </td>
    </tr>
    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p class="s7"
               style="padding-top: 9pt;padding-left: 3pt;padding-right: 8pt;text-indent: 0pt;text-align: left;">
                3. Understanding teaching materials
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                Demonstrates basic knowledge and understanding of the lesson content and goals.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 1pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:80pt" class='form-control input-info online_cau_hoi' type="text"
                                 name="online_cau_hoi_3" id="online_cau_hoi_3"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->online_cau_hoi_3 ?>"><?php echo $obiObservation->online_cau_hoi_3 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                Expertly applies knowledge of the teaching content and strategies to achieve lesson goals.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
    </tr>

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                4. Information and Communication Technology
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Possesses basic ICT tools usage knowledge.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:90pt" class='form-control input-info online_cau_hoi' type="text"
                                 name="online_cau_hoi_4" id="online_cau_hoi_4"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->online_cau_hoi_4 ?>"><?php echo $obiObservation->online_cau_hoi_4 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Effectively uses ICT to make selected content relevant and meaningful.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
    </tr>

    <tr>
        <td colspan="4" style="width:140pt;border-style:solid;border-width:1pt;"
            bgcolor="#D9D9D9">
            <p class="s7" style="padding-top: 4pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                PROFESSIONAL PRACTICE
            </p>
        </td>
    </tr>

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                5. Time management
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Allocate time for various activities ineffectively.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:80pt" class='form-control input-info online_cau_hoi' type="text"
                                 name="online_cau_hoi_5" id="online_cau_hoi_5"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->online_cau_hoi_5 ?>"><?php echo $obiObservation->online_cau_hoi_5 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Implements provided content and activities timely.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
    </tr>
    <!-- Cau Hoi -->


    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                6. Use teaching strategies
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Includes basic teaching strategies.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:80pt" class='form-control input-info online_cau_hoi' type="text"
                                 name="online_cau_hoi_6" id="online_cau_hoi_6"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->online_cau_hoi_6 ?>"><?php echo $obiObservation->online_cau_hoi_6 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Applies a wide range of relevant teaching strategies to develop knowledge, skills, problem solving and critical thinking.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
    </tr>
    <!-- Cau Hoi -->

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                7. Use effective non-verbal communication
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Uses few non-verbal communication techniques to encourage student participation.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:80pt" class='form-control input-info online_cau_hoi' type="text"
                                 name="online_cau_hoi_7" id="online_cau_hoi_7"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->online_cau_hoi_7 ?>"><?php echo $obiObservation->online_cau_hoi_7 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Uses a wide range of effective non-verbal communication strategies to support student understanding and participation.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
    </tr>
    <!-- Cau Hoi -->

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                8. Use effective verbal communication
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Uses few verbal communication techniques to encourage student participation.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:80pt" class='form-control input-info online_cau_hoi' type="text"
                                 name="online_cau_hoi_8" id="online_cau_hoi_8"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->online_cau_hoi_8 ?>"><?php echo $obiObservation->online_cau_hoi_8 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Uses a wide range of effective verbal communication strategies to support student understanding and participation.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
    </tr>
    <!-- Cau Hoi -->

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                9. Support student participation
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Occasionally supports student participation and engagement in classroom activities.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:80pt" class='form-control input-info online_cau_hoi' type="text"
                                 name="online_cau_hoi_9" id="online_cau_hoi_9"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->online_cau_hoi_9 ?>"><?php echo $obiObservation->online_cau_hoi_9 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Demonstrates a wide range of inclusive and supportive interactions to motivate all students in classroom activities.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
    </tr>
    <!-- Cau Hoi -->

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                10. Manage classroom activities
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Provides basic rules and routines to manage student behavior and classroom activities.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:80pt" class='form-control input-info online_cau_hoi' type="text"
                                 name="online_cau_hoi_10" id="online_cau_hoi_10"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->online_cau_hoi_10 ?>"><?php echo $obiObservation->online_cau_hoi_10 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Maintains orderly and effective rules and routines to create an environment where student behavior is well managed and all tasks are covered.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
    </tr>
    <!-- Cau Hoi -->

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">
                11. Provide feedback to students on their learning
            </p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Provides some written/spoken feedback for students regarding homework and classroom performance.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:80pt" class='form-control input-info online_cau_hoi' type="text"
                                 name="online_cau_hoi_11" id="online_cau_hoi_11"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->online_cau_hoi_11 ?>"><?php echo $obiObservation->online_cau_hoi_11 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Provides detailed and timely written/spoken feedback for students regarding homework and classroom performance.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
    </tr>
    <!-- Cau Hoi -->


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
                20</p>
        </td>
        <td style=" border-style:solid;border-width:1pt;vertical-align: middle;"
            bgcolor="#CCCCCC">
            <p id="span_actual_score_online" class="s9"
               style="padding-top: 1pt;text-indent: 0pt;text-align: center;">
                <?php echo $obiObservation->actual_score ?></p>
        </td>
    </tr>
</table>
