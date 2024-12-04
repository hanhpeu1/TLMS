<table id="table_question_offline"
       class="table_question <?php if ((isset($obiObservation->observation_template) && $obiObservation->observation_template == 0)) echo "hidden"; ?>"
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
            <p class="s7" style="padding-top: 5pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">1.
                Attendance</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 4pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">The teacher
                shows up at least 15 minutes before class and starts the lesson on time.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 3pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                        <textarea style="height:70pt" class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_1" id="offline_cau_hoi_1"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_1 ?>"><?php echo $obiObservation->offline_cau_hoi_1 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">The teacher
                shows up late and fails to begin the class on time.</p>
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
                The teacher is properly dressed/wears Scots uniform; has tidy/neat hair style & uses simple makeup and
                undistracting accessories.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                         <textarea style="height:110pt" class='form-control input-info offline_cau_hoi' type="text"
                                   name="offline_cau_hoi_2" id="offline_cau_hoi_2"
                                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                   value="<?php echo $obiObservation->offline_cau_hoi_2 ?>"><?php echo $obiObservation->offline_cau_hoi_2 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher
                wears pajamas, or something too revealing; disheveled hair; heavy unprofessional makeup; excessive
                jewelry or something that will distract the student(s) <i>(e.g. nose/tongue rings or exaggerated facial
                    accessories, etc.)</i></p>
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
                3. Teaching voice</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">The teacher’s
                voice level is loud, clear and appropriate speed for the level taught.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 1pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:65pt" class='form-control input-info offline_cau_hoi' type="text"
                                 name="offline_cau_hoi_3" id="offline_cau_hoi_3"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->offline_cau_hoi_3 ?>"><?php echo $obiObservation->offline_cau_hoi_3 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">


                The teacher’s voice level is poor & weak. The speech rate is not appropriate <i>(i.e. too fast) </i>for
                the level taught.</p>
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
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">4. Conduct</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The
                teacher demonstrates a high level of enthusiasm; is able to stimulate and motivate the students and
                smiles all the time.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:120pt" class='form-control input-info offline_cau_hoi' type="text"
                                 name="offline_cau_hoi_4" id="offline_cau_hoi_4"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->offline_cau_hoi_4 ?>"><?php echo $obiObservation->offline_cau_hoi_4 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The
                teacher demonstrates an average level of enthusiasm; makes some effort to motivate the students and
                often smiles.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher
                demonstrates a low level of enthusiasm; often sounds monotoned; lacks emotion and doesn't smile.</p>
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
                II. TEACHING METHODS & CLASSROOM MANAGEMENT</p>
        </td>
    </tr>
    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">5. Time management</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The
                teacher completes the entire lesson within the class time & covers all the activities indicated in the
                PPT Teaching slides/IWB Teaching application.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:162pt" class='form-control input-info offline_cau_hoi' type="text"
                                 name="offline_cau_hoi_5" id="offline_cau_hoi_5"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->offline_cau_hoi_5 ?>"><?php echo $obiObservation->offline_cau_hoi_5 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher covers most of the learning stages within the time; skips 1 or 2 slides/activities in the
                PPT slides/IWB Teaching application with no time for the wrap up/review.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">

                The teacher does not follow the PPT teaching slides/Teaching application for most of the lesson; unable
                to cover all learning activities and/or skip more than 3 slides/activities within the class's time.</p>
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
                6. Body language & T.P.R</p>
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
                        <textarea style="height:168pt" class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_6" id="offline_cau_hoi_6"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_6 ?>"><?php echo $obiObservation->offline_cau_hoi_6 ?></textarea>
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
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The
                teacher gives clear, simple, and intelligent instructions; using T.P.R./teaching tools/modeling/writing
                down key words. Students are very clear on what to do on tasks.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:132pt" class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_7" id="offline_cau_hoi_7"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_7 ?>"><?php echo $obiObservation->offline_cau_hoi_7 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Instructions are unclear or complicated for some tasks, but the students have an idea of what to do most
                of the time.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                Instructions are generally unclear or over complicated; the students have difficulty following most
                tasks/activities as a result.</p>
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
                The teacher takes an effort to correct most or all errors in a timely manner; provides practicable
                feedback on student's pronunciation, use of vocabulary, and/or sentence patterns. Students are able to
                adjust their language accordingly.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:205pt" class='form-control input-info offline_cau_hoi' type="text"
                                 name="offline_cau_hoi_8" id="offline_cau_hoi_8"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->offline_cau_hoi_8 ?>"><?php echo $obiObservation->offline_cau_hoi_8 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher corrects errors frequently, however, seldomly models correct language or encourages
                students. Students continue to make the same pronunciation, vocabulary, or grammar errors after
                correction.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                The teacher rarely or never gives timely practicable feedback on student's pronunciation, use of
                vocabulary, and/or sentence patterns <i>(i.e. corrects less than 3 errors throughout the lesson, and
                    does so without modeling correct language or praising student for his/her effort)</i>. The teacher
                shows little patience or rapport with the students.</p>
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
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">9. Elicitation
                techniques</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">The teacher
                tries to elicit target language from the students most of the time. He/she reduces the teacher talking
                time & the students are able to produce the target language under the teacher's guidance.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:145pt" class='form-control input-info offline_cau_hoi' type="text"
                                 name="offline_cau_hoi_9" id="offline_cau_hoi_9"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->offline_cau_hoi_9 ?>"><?php echo $obiObservation->offline_cau_hoi_9 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 11pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher tries to elicit target language from the students but asks mostly 'yes-no' questions, or the
                students only repeat after the teacher.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher
                does not elicit language from the students, mostly lectures in delivery of the target language.</p>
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
                10. Boardwork & Use of flashcards or teaching tools</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher has organized and clear board writing <i>(i.e. for system of students' rewarding stars/points and notes of the target structures/vocabulary)</i>, and/or effective use of teaching tools/flashcards; at least two different teaching tools are used during class time.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:135pt" class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_10" id="offline_cau_hoi_10"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_10 ?>"><?php echo $obiObservation->offline_cau_hoi_10 ?></textarea>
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
            rowspan="3" bgcolor="#D9D9D9">
            <p class="s7"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 30pt;text-indent: 0pt;text-align: left;">11. Activity delivery</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 11pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The teacher delivers enough pictures, web-based games, songs and follows up pairwork or groupwork activities to fully achieve the learning objectives and maintain the students' engagement.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:148pt" class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_11" id="offline_cau_hoi_11"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_11 ?>"><?php echo $obiObservation->offline_cau_hoi_11 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher uses pictures, songs, games or pairwork/groupwork but sparingly </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher delivers no pictures, songs, games, no application of pairwork/groupwork to engage and maintain interest throughout the lesson.</p>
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
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">12. Rewards and Practice opportunity to students</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The teacher gives enough rewards, giving practice or speaking opportunities to students fairly. Students can maximize their chances of speaking. </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:134pt" class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_12" id="offline_cau_hoi_12"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_12 ?>"><?php echo $obiObservation->offline_cau_hoi_12 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The teacher sometimes forgets to give student/s rewards after his/her speaking; neglects the individual student and just give him/her fewer opportunities than others to speak in class.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher forgets to give rewards to students; neglects the individual student, just giving him/her 1-2 opportunities to speak.</p>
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
                13. Collaboration with the Teaching Assistant</p>
            <p class="s7"
               style="padding-left: 3pt;text-indent: 0pt;text-align: left;color:red;font-weight: bold">(Mark 2 in case there is no TA in class.)</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 7pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The teacher most of the time coordinates & communicates effectively with the TA to ensure the students' understanding of class instructions, the target vocabulary and sentence patterns or to monitor & maintain class discipline. The teacher has a pleasant and polite attitute towards the TA.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:175pt" class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_13" id="offline_cau_hoi_13"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_13 ?>"><?php echo $obiObservation->offline_cau_hoi_13 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The teacher sometimes communicates with the TA to ensure the students' understanding of class instructions, the target vocabulary and sentence patterns or to monitor & maintain class discipline. The teacher has a pleasant and polite attitute towards the TA.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">The teacher rarely communicates with the TA or show a pleasant and polite attitute towards the TA.</p>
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
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">14. Classroom Management</p>

        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 7pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher clearly establishes and makes effective use of classroom rules & routines. She/he knows how to deal with misbehaving/distracted students and students are all attentive to class activities.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:175pt" class='form-control input-info offline_cau_hoi' type="text"
                                  name="offline_cau_hoi_14" id="offline_cau_hoi_14"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->offline_cau_hoi_14 ?>"><?php echo $obiObservation->offline_cau_hoi_14 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher has and utilize classroom rules & routines but sometimes fails to reinforce those when the students are too noisy, inattentive or misbehaved.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 11pt;text-indent: 0pt;text-align: left;">
                There is no application of classroom rules and routines; students' disciplinary issues are not addressed.</p>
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
                15. Giving & managing homework</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <b>- For Kids 1-5 classes: </b>The teacher checks students' grades and task completion on E-Scots Learning system prior to the lesson; rewards the students with good work and gives a warning to the ones who don't complete any work. Cambridge test-related exercises are carefully corrected. The teacher explicitly instructs students on homework assignments for the following lesson.</br>
                <b>- For other classes: </b>The teacher checks students' completion of the supplementary worksheets/workbook pages and rewards the students with good work and give a warning to the ones who do not complete any work. Cambridge test-related exercises are carefully corrected. The teacher explicitly instructs students on homework assignments for the following lesson.</br>
            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:460pt" class='form-control input-info offline_cau_hoi' type="text"
                                 name="offline_cau_hoi_15" id="offline_cau_hoi_15"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->offline_cau_hoi_15 ?>"><?php echo $obiObservation->offline_cau_hoi_15 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">

                <b>- For Kids 1-5 classes: </b> The teacher checks students' grades & task completion on E-Scots prior to the lesson; rewards the students with good work and gives a warning to the ones who don't complete any work. Cambridge test-related exercises are not corrected. The teacher hasn't instructed students on homework assignments for the following lesson.</br>
                <b>- For other classes: </b>  The teacher checks students' completion of the supplementary worksheets/workbook pages and rewards the students with good work and give a warning to the ones who do not complete any work. Cambridge test-related exercises are not corrected. The teacher hasn't instructed students on homework assignments for the following lesson.</br>

            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr style="height:17pt">
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                <b>- For Kids 1-5 classes: </b> The teacher neither checks students' grades & task completion on E-Scots nor rewards the students with good work & gives a warning to the ones who don't complete any work. Homework exercises are not corrected. The teacher hasn't instructed students on homework assignments for the following lesson.</br>
                <b>- For other classes: </b>  The teacher neither checks students' completion of the supplementary worksheets/workbook pages nor rewards the students with good work & gives a warning to the ones who do not complete any work. Cambridge test-related exercises are not corrected. The teacher has not instructed students on homework assignments for the following lesson.</br>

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
            <p id="span_actual_score_offline" class="s9"
               style="padding-top: 1pt;text-indent: 0pt;text-align: center;">
                <?php echo $obiObservation->actual_score ?></p>
        </td>
    </tr>
</table>
