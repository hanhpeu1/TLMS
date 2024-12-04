<table id="table_question_flextime"
       class="table_question <?php if ((isset($obiObservation->observation_template) && ($obiObservation->observation_template == 0 || $obiObservation->observation_template == 1)) || !isset($obiObservation->observation_template)) echo "hidden"; ?>"
       style="border-collapse:collapse;margin-left:5.75pt" cellspacing="0">
    <tr style="height:27pt">
        <td colspan="2" style="width:542pt;border-style:solid;border-width:1pt;"
            bgcolor="#D9D9D9">
            <p class="s7" style="padding-top: 6pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">I.
                PERSONAL AND PROFESSIONAL QUALITIES</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;"
            bgcolor="#D9D9D9">
            <p class="s7" style="padding-top: 6pt;padding-left: 21pt;text-indent: 0pt;text-align: left;">
                Score</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;"
            bgcolor="#D9D9D9">
            <p class="s9" style="padding-top: 6pt;padding-left: 4pt;text-indent: 0pt;text-align: left;">
                Actual Score</p>
        </td>
    </tr>

    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p class="s7" style="padding-top: 5pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">1. Attendance & Preparation</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 4pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">The teacher shows up at least 15 minutes before class, gets things ready and starts the lesson on time.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 3pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                        <textarea style="height:70pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                  name="flex_time_cau_hoi_1" id="flex_time_cau_hoi_1"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->flex_time_cau_hoi_1 ?>"><?php echo $obiObservation->flex_time_cau_hoi_1 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">The teacher shows up late and fails to begin the class on time.</p>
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
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">2. Dress code</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 2pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher is properly dressed or wears Scots uniform; has tidy/neat hair style & uses simple makeup and undistracting accessories.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                         <textarea style="height:110pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                   name="flex_time_cau_hoi_2" id="flex_time_cau_hoi_2"
                                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                   value="<?php echo $obiObservation->flex_time_cau_hoi_2 ?>"><?php echo $obiObservation->flex_time_cau_hoi_2 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                The teacher wears pajamas, or something too revealing; disheveled hair; heavy unprofessional makeup; excessive jewelry or something that will distract the student(s) <i>(e.g. nose/tongue rings or exaggerated facial accessories, visible tattoos, etc.)</i></p>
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
               style="padding-top: 9pt;padding-left: 3pt;padding-right: 8pt;text-indent: 0pt;text-align: left;">3. Teaching voice</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">The teacher’s voice level is loud, clear and appropriate speed for the level taught.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 1pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:80pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                 name="flex_time_cau_hoi_3" id="flex_time_cau_hoi_3"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->flex_time_cau_hoi_3 ?>"><?php echo $obiObservation->flex_time_cau_hoi_3 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher’s voice level is poor & weak. The speech rate is not appropriate <i>(i.e. too fast)</i> for the level taught.</p>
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
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">4. Conduct</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The teacher demonstrates a high level of enthusiasm; is able to stimulate and motivate the students.
                </br>
                The teacher is friendly and smiles all the time.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:90pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                 name="flex_time_cau_hoi_4" id="flex_time_cau_hoi_4"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->flex_time_cau_hoi_4 ?>"><?php echo $obiObservation->flex_time_cau_hoi_4 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The teacher demonstrates a low level of enthusiasm; often sounds monotoned; lacks emotion and doesn't smile.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>



    <!-- Cau Hoi -->
    <tr>
        <td colspan="4" style="width:140pt;border-style:solid;border-width:1pt;"
            bgcolor="#D9D9D9">
            <p class="s7" style="padding-top: 4pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">II.
                CLASSROOM PROCEDURE &amp; TEACHING METHODS</p>
        </td>
    </tr>


    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">5. Time management</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher completes the entire lesson for every student within the class time, balance time spending for each student in teaching, checking and correcting their work.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:150pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                  name="flex_time_cau_hoi_5" id="flex_time_cau_hoi_5"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->flex_time_cau_hoi_5 ?>"><?php echo $obiObservation->flex_time_cau_hoi_5 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher covers most of the learning stages within the time; with no time for the wrap-up/review. Students sometimes have to wait for their turns.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>

        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">The teacher does not follow the student book/ teaching material for most of the lesson; unable to cover all learning activities within the class's time. Students always have to wait for their turns. </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">0</p>
        </td>

    </tr>
    <!-- Cau Hoi -->
    <tr>
        <td style="width:165pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">6. Body language</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher shows good use of body language <i>(i.e. gestures, actions, facial expressions)</i> to support language instructions throughout the lesson, allowing the students to both comprehend the target language and enjoy the lesson.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:180pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                  name="flex_time_cau_hoi_6" id="flex_time_cau_hoi_6"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->flex_time_cau_hoi_6 ?>"><?php echo $obiObservation->flex_time_cau_hoi_6 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher uses body language sparingly to support language instructions throughout the lesson. However, the teacher is still able to convey meaning to the students effectively.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>

        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">The teacher neglects the use of body language  to support language instructions. As a result, students has trouble comprehending the target language and show disinterest in the lesson.</p>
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
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">7. Giving instructions</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The teacher gives clear, simple, and intelligent instructions; using <i>actions/ teaching tools/ modeling/ writing down key words.</i> Students are very clear on what to do on tasks.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:135pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                  name="flex_time_cau_hoi_7" id="flex_time_cau_hoi_7"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->flex_time_cau_hoi_7 ?>"><?php echo $obiObservation->flex_time_cau_hoi_7 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Instructions are unclear or complicated for some tasks, but the students have an idea of what to do most of the time.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">nstructions are generally unclear or over complicated; the students have difficulty following most tasks/activities as a result.</p>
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
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">8. Error correction</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 11pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher takes an effort to correct most or all errors in a timely manner; provides practicable feedback on student's pronunciation, use of vocabulary, and/or sentence patterns. Students are able to adjust their language accordingly.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:205pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                 name="flex_time_cau_hoi_8" id="flex_time_cau_hoi_8"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->flex_time_cau_hoi_8 ?>"><?php echo $obiObservation->flex_time_cau_hoi_8 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher corrects errors frequently, however, seldomly models correct language or encourages students. Students continue to make the same pronunciation, vocabulary, or grammar errors after correction.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                The teacher rarely or never gives timely practicable feedback on student's pronunciation, use of vocabulary, and/or sentence patterns <i>(i.e. corrects less than 3 errors throughout the lesson, and does so without modeling correct language or praising student for his/her effort).</i> The teacher shows little patience or rapport with the students.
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
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">9. Elicitation techniques</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">The teacher tries to elicit target language from the students most of the time. He/she reduces the teacher talking time & the students are able to produce the target language under the teacher's guidance.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:135pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                 name="flex_time_cau_hoi_9" id="flex_time_cau_hoi_9"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->flex_time_cau_hoi_9 ?>"><?php echo $obiObservation->flex_time_cau_hoi_9 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 11pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher tries to elicit target language from the students but asks mostly 'yes-no' questions, or the students only repeat after the teacher.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher does not elicit language from the students, mostly lectures in delivery of the target language.</p>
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
            <p class="s7" style="padding-top: 10pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">10. Board writing & Use of teaching tools</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The teacher has organized and clear board writing <i>(i.e. for notes of the target structures/vocabulary)</i>, and/or effective use of teaching tools.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:120pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                  name="flex_time_cau_hoi_10" id="flex_time_cau_hoi_10"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->flex_time_cau_hoi_10 ?>"><?php echo $obiObservation->flex_time_cau_hoi_10 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher has limited use of teaching tools/board writing; uses very sparingly (0-1 time) or in a mostly unclear manner <i>(i.e. jumbled board writing)</i>.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr style="height:17pt">
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                The teacher has no use of teaching tools and/or board writing.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 1pt;text-indent: 0pt;text-align: center;">0</p>
        </td>
    </tr>


    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2" bgcolor="#D9D9D9">
            <p class="s7"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 30pt;text-indent: 0pt;text-align: left;">11. Practice opportunity to students</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 11pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher gives time to each student fairly. Students can maximize their chances of learning, practicing, and speaking. </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                        <textarea style="height:90pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                  name="flex_time_cau_hoi_11" id="flex_time_cau_hoi_11"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->flex_time_cau_hoi_11 ?>"><?php echo $obiObservation->flex_time_cau_hoi_11 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher sometimes neglects the individual student and just gives him/her fewer opportunities/time than others in the class.</p>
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
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">12. Collaboration with the Academic Team</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The teacher most of the time coordinates & communicates effectively with the Academic Team in the center to ensure students' target is achievable. The teacher has a pleasant and polite attitude towards the staff's center.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:150pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                  name="flex_time_cau_hoi_12" id="flex_time_cau_hoi_12"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->flex_time_cau_hoi_12 ?>"><?php echo $obiObservation->flex_time_cau_hoi_12 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher sometimes communicates with the Academic Team to update about student's studying progress. The teacher has a pleasant and polite attitute towards the TA.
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
                The teacher never communicates actively with the Academic Team or shows a pleasant and polite attitude toward them.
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
            <p class="s7" style="padding-top: 10pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">13. Classroom Management</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 7pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher clearly establishes and makes effective use of classroom rules & routines. She/he knows how to deal with misbehaving/distracted students and students are all attentive to class activities.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:140pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                  name="flex_time_cau_hoi_13" id="flex_time_cau_hoi_13"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->flex_time_cau_hoi_13 ?>"><?php echo $obiObservation->flex_time_cau_hoi_13 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher has and utilizes classroom rules & routines but sometimes fails to reinforce those when the students are inattentive or misbehaved.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                There is no application of classroom rules and routines; students' disciplinary issues are not addressed.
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
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">14. Bookwork checking</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 7pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher frequently checks students' bookwork <i>i.e. coursebook and worksheets</i> (if any) to make sure students are on the right pages; important contents are noted down and exercises are finished.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:135pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                  name="flex_time_cau_hoi_14" id="flex_time_cau_hoi_14"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->flex_time_cau_hoi_14 ?>"><?php echo $obiObservation->flex_time_cau_hoi_14 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher rarely checks students' bookwork. Students stay on the wrong pages, do not note down important contents and do not finish exercises.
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
                The teacher never checks students' bookwork and exercise completions.</p>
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
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">15. Giving & managing homework</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                - The teacher checks students' completion of the supplementary worksheets/workbook pages and rewards the students with good work and give a warning to the ones who do not complete any work. Cambridge test-related exercises are carefully corrected. The teacher explicitly instructs students on homework assignments for the following lesson.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:245pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                 name="flex_time_cau_hoi_15" id="flex_time_cau_hoi_15"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->flex_time_cau_hoi_15 ?>"><?php echo $obiObservation->flex_time_cau_hoi_15 ?></textarea>
        </td>
    </tr>

    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                - The teacher checks students' completion of the supplementary worksheets/workbook pages and rewards the students with good work and give a warning to the ones who do not complete any work. Cambridge test-related exercises are not corrected. The teacher hasn't instructed students on homework assignments for the following lesson.
                 </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                - The teacher neither checks students' completion of the supplementary worksheets/workbook pages nor rewards the students with good work & gives a warning to the ones who do not complete any work. Cambridge test-related exercises are not corrected. The teacher has not instructed students on homework assignments for the following lesson.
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
                16. Comments on Eco</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher writes professional, detailed, and personalized comments on students' performance <b>after every lesson</b>. Comments are completed within 24 hours after the lesson.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:115pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                 name="flex_time_cau_hoi_16" id="flex_time_cau_hoi_16"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->flex_time_cau_hoi_16 ?>"><?php echo $obiObservation->flex_time_cau_hoi_16 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10">
                The teacher writes detailed comments on students' performance yet repeated.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr style="height:17pt">
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                The teacher forgets to give students comments.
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
                17. Students' Feedback</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Students are satisfied with the teacher's teaching style and level of support.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:100pt" class='form-control input-info flex_time_cau_hoi' type="text"
                                 name="flex_time_cau_hoi_17" id="flex_time_cau_hoi_17"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->flex_time_cau_hoi_17 ?>"><?php echo $obiObservation->flex_time_cau_hoi_17 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Students need more support from the teacher. Students are unsatisfied with teachers in some points.
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr style="height:17pt">
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                Students are unsatisfied with teachers.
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
                TOTAL</p>
        </td>
        <td style=" border-style:solid;border-width:1pt;;text-indent: 0pt;text-align: center;vertical-align: middle;"
            bgcolor="#CCCCCC">
            <p class="s7">
                30</p>
        </td>
        <td style=" border-style:solid;border-width:1pt;vertical-align: middle;"
            bgcolor="#CCCCCC">
            <p id="span_actual_score_flextime" class="s9"
               style="padding-top: 1pt;text-indent: 0pt;text-align: center;">
                <?php echo $obiObservation->actual_score ?></p>
        </td>
    </tr>
</table>