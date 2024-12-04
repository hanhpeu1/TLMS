<table id="table_question_online"
       class="table_question <?php if ((isset($obiObservation->observation_template) && $obiObservation->observation_template == 1) || !isset($obiObservation->observation_template)) echo "hidden"; ?>"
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
                shows up at least 5 minutes before class and starts the lesson on time.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 3pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                        <textarea style="height:70pt" class='form-control input-info online_cau_hoi' type="text"
                                  name="online_cau_hoi_1" id="online_cau_hoi_1"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->online_cau_hoi_1 ?>"><?php echo $obiObservation->online_cau_hoi_1 ?></textarea>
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
                The teacher is properly dressed; has tidy/neat hair style & uses simple makeup and undistracting
                accessories.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                         <textarea style="height:110pt" class='form-control input-info online_cau_hoi' type="text"
                                   name="online_cau_hoi_2" id="online_cau_hoi_2"
                                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                   value="<?php echo $obiObservation->online_cau_hoi_2 ?>"><?php echo $obiObservation->online_cau_hoi_2 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">
                The teacher wears pajamas, or something too revealing; disheveled hair; heavy unprofessional makeup;
                excessive jewelry or something that will distract the student(s) <i>(e.g. nose/tongue rings or
                    exaggerated facial accessories, etc.);</i> eats food</p>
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
               style="padding-top: 9pt;padding-left: 3pt;padding-right: 8pt;text-indent: 0pt;text-align: left;">3.
                Background & teaching space</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">Clean, light
                and bright background; enough light on the teacher's face; quiet environment. The teacher does not leave
                his/her seat or camera during class time.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 1pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:95pt" class='form-control input-info online_cau_hoi' type="text"
                                 name="online_cau_hoi_3" id="online_cau_hoi_3"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->online_cau_hoi_3 ?>"><?php echo $obiObservation->online_cau_hoi_3 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">Dim light
                and a noisy environment. The teacher leaves the camera sometimes during class time.</p>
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
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">4. Computer &
                Internet connection</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">There is
                a stable Internet connection with no network/video/audio problems. The teacher is well-equipped for the
                lesson <i>(i.e. the teacher has already downloaded the PowerPoint teaching slides/installed the IWB
                    teaching application onto his/her computer.)</i></p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:135pt" class='form-control input-info online_cau_hoi' type="text"
                                 name="online_cau_hoi_4" id="online_cau_hoi_4"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->online_cau_hoi_4 ?>"><?php echo $obiObservation->online_cau_hoi_4 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">There is
                a stable Internet connection with no network/video/audio problems. The teacher is well-equipped for the
                lesson <i>(i.e. the teacher has already downloaded the PowerPoint teaching slides/installed the IWB
                    teaching application onto his/her computer.)</i></p>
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
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">5. Mute & Chat box</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The
                teacher has a strong sense to mute students' microphones when the students' background environment
                becomes noisy <i>(student(s) talk to others, eat something, parents talks beside student(s), student(s)
                    like to answer questions first, etc)</i>. The teacher locks the chat box in case of students sending
                materials not related to the class.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="2">
                       <textarea style="height:150pt" class='form-control input-info online_cau_hoi' type="text"
                                 name="online_cau_hoi_5" id="online_cau_hoi_5"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->online_cau_hoi_5 ?>"><?php echo $obiObservation->online_cau_hoi_5 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher does not mute students' microphones or lock the chat box when class environment becomes
                noisy or the student(s) send materials unrelated to the class, to the extent that it affects the
                student(s) who are speaking and/or the quality of class.</p>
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
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">6. Conduct</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The
                teacher demonstrates a high level of enthusiasm; is able to stimulate and motivate the student(s) and
                smiles all the time.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:130pt" class='form-control input-info online_cau_hoi' type="text"
                                  name="online_cau_hoi_6" id="online_cau_hoi_6"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->online_cau_hoi_6 ?>"><?php echo $obiObservation->online_cau_hoi_6 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The
                teacher demonstrates an average level of enthusiasm; makes some effort to motivate the student(s) and
                often smiles.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>

        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">The teacher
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
            <p class="s7" style="padding-top: 4pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">II.
                CLASSROOM PROCEDURE &amp; TEACHING METHODS</p>
        </td>
    </tr>
    <!-- Cau Hoi -->
    <tr>
        <td style="width:140pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3" bgcolor="#D9D9D9">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">7. Time management</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The
                teacher completes the entire lesson within the class time & covers all the learning stages indicated in
                the PPT Teaching slides/IWB Teaching application.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:162pt" class='form-control input-info online_cau_hoi' type="text"
                                  name="online_cau_hoi_7" id="online_cau_hoi_7"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->online_cau_hoi_7 ?>"><?php echo $obiObservation->online_cau_hoi_7 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher covers most of the learning stages within the time; skips 01 or 02 slides/activities in the
                PPT slides/Teaching application with no time for the wrap up/review.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">The teacher does not follow the
                PPT teaching slides/Teaching application for most of the lesson; unable to cover all learning stages
                and/or skip more than 03 slides/activities within the class's time. Spends more than 10 minutes on
                greetings and warm-up/homework checking activity.</p>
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
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">8. Body language & T.P.R</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 11pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher shows good use of body language <i>(i.e. gestures, T.P.R., facial expressions)</i> to
                support language instructions throughout the lesson, allowing the student(s) to both comprehend the
                target language and enjoy the lesson.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:162pt" class='form-control input-info online_cau_hoi' type="text"
                                 name="online_cau_hoi_8" id="online_cau_hoi_8"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->online_cau_hoi_8 ?>"><?php echo $obiObservation->online_cau_hoi_8 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher uses body language sparingly to support language instructions throughout the lesson.
                However, the teacher is still able to convey meaning to the student(s) effectively.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher
                neglects the use of body language to support language instructions. As a result, student(s) has trouble
                comprehending the target language and show disinterest in the lesson.</p>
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
            <p class="s7" style="padding-top: 9pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">9. Giving
                instructions</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">The teacher
                gives clear, simple, and intelligent instructions; <i>using T.P.R./teaching tools/modeling with
                    TA/writing down key words</i>. Student(s) are very clear on what to do on tasks.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:135pt" class='form-control input-info online_cau_hoi' type="text"
                                 name="online_cau_hoi_9" id="online_cau_hoi_9"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->online_cau_hoi_9 ?>"><?php echo $obiObservation->online_cau_hoi_9 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 11pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                Instructions are unclear or complicated for some tasks, but the student(s) have an idea of what to do
                most of the time.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">Instructions
                are generally unclear or over complicated; the student(s) have difficulty following most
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
            <p class="s7" style="padding-top: 10pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">10. Error
                Correction</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The
                teacher takes an effort to correct most or all errors in a timely manner; provides practicable feedback
                on student's pronunciation, use of vocabulary, and/or sentence patterns. Student(s) are able to adjust
                their language accordingly.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:205pt" class='form-control input-info online_cau_hoi' type="text"
                                  name="online_cau_hoi_10" id="online_cau_hoi_10"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->online_cau_hoi_10 ?>"><?php echo $obiObservation->online_cau_hoi_10 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher corrects errors frequently, however, seldomly models correct language or encourages
                students. Student(s) continue to make the same pronunciation, vocabulary, or grammar errors after
                correction.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr style="height:17pt">
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">
                The teacher rarely or never gives timely practicable feedback on student's pronunciation, use of
                vocabulary, and/or sentence patterns <i>(i.e. corrects less than 3 errors throughout the lesson, and
                    does so without modeling correct language or praising student(s) for their effort)</i>. The teacher
                shows little patience or rapport with the student(s).</p>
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
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 30pt;text-indent: 0pt;text-align: left;">11.
                Elicitation</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 11pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher tries to elicit target language from the student(s) most of the time and the student(s) are
                able to produce the target language under the teacher's guidance.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:132pt" class='form-control input-info online_cau_hoi' type="text"
                                  name="online_cau_hoi_11" id="online_cau_hoi_11"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->online_cau_hoi_11 ?>"><?php echo $obiObservation->online_cau_hoi_11 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher
                tries to elicit target language from the student(s) but asks mostly 'yes-no' questions, or the
                student(s) only repeat after the teacher.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The teacher
                does not elicit language from the student(s), mostly lectures in delivery of the target language.</p>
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
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">12. Activity delivery</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The
                teacher delivers <i>enough pictures, web-based games, songs, real objects or other teaching tools to
                    fully achieve the learning objectives </i>or to enhance the students' memorization of the target
                vocabulary and sentence patterns.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:150pt" class='form-control input-info online_cau_hoi' type="text"
                                  name="online_cau_hoi_12" id="online_cau_hoi_12"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->online_cau_hoi_12 ?>"><?php echo $obiObservation->online_cau_hoi_12 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher delivers <i>only one or two pictures, songs, games, real objects or other teaching tools</i>
                to achieve the learning objectives or to enhance the students' memorization of the target vocabulary and
                sentence patterns.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;text-align: left;">The
                teacher delivers no pictures, songs, games, real objects or other teaching tools to achieve the learning
                objectives.</p>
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
            <p class="s7" style="padding-top: 10pt;padding-left: 3pt;text-indent: 0pt;text-align: left;">13. Rewards and
                Practice opportunity for students</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 7pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher gives enough rewards <i>(e.g. on ClassDojo)</i>, giving practice or speaking opportunities
                to students fairly. There is <i>interaction and role play, pair work between students and students</i>,
                so that students can maximize their chances of speaking. </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:160pt" class='form-control input-info online_cau_hoi' type="text"
                                  name="online_cau_hoi_13" id="online_cau_hoi_13"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->online_cau_hoi_13 ?>"><?php echo $obiObservation->online_cau_hoi_13 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">The
                teacher sometimes forget to give student(s) rewards after his/her speaking; neglects the individual
                student and just give him/her fewer opportunities than others to speak in class.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">The teacher forgets to give
                rewards to students; neglects the individual student, just giving him/her 1-2 opportunities to
                speak.</p>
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
            <p class="s7" style="padding-left: 3pt;text-indent: 0pt;text-align: left;">14. Collaboration with TA</p>
            <p class="s7"
               style="padding-left: 3pt;text-indent: 0pt;text-align: left;color:red;font-weight: bold">(Mark
                2 in case there is no TA in class)</p>
        </td>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 7pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher most of the time coordinates & communicates effectively with the TA to ensure the students'
                understanding of class instructions, the target vocabulary and sentence patterns or to monitor &
                maintain class discipline. The teacher has a pleasant and polite attitute towards the TA.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                        <textarea style="height:175pt" class='form-control input-info online_cau_hoi' type="text"
                                  name="online_cau_hoi_14" id="online_cau_hoi_14"
                                  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                  value="<?php echo $obiObservation->online_cau_hoi_14 ?>"><?php echo $obiObservation->online_cau_hoi_14 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;padding-right: 10pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                The teacher sometimes communicates with the TA to ensure the students' understanding of class
                instructions, the target vocabulary and sentence patterns or to monitor & maintain class discipline .
                The teacher has a pleasant and polite attitute towards the TA.</p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p style="text-indent: 0pt;text-align: left;"><br/></p>
            <p class="s10" style="text-indent: 0pt;text-align: center;">1</p>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10" style="padding-left: 3pt;padding-right: 11pt;text-indent: 0pt;text-align: left;">The teacher
                rarely communicates with the TA or show a pleasant and polite attitute towards the TA.</p>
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
                <b>- For Kids 1-5 classes: </b> The teacher checks students' grades and task completion on E-Scots Learning system prior to the lesson; rewards the students with good work and gives a warning to the ones who don't complete any work. Cambridge test-related exercises are carefully corrected. The teacher explicitly instructs students on homework assignments for the following lesson.</br>
                <b>- For other classes: </b> The teacher checks students' completion of the supplementary worksheets/workbook pages and rewards the students with good work and give a warning to the ones who do not complete any work. Cambridge test-related exercises are carefully corrected. The teacher explicitly instructs students on homework assignments for the following lesson.</br>

            </p>
        </td>
        <td style="width:70pt;border-style:solid;border-width:1pt;vertical-align: middle;">
            <p class="s10" style="padding-top: 8pt;text-indent: 0pt;text-align: center;">2</p>
        </td>
        <td style="width:76pt;border-style:solid;border-width:1pt;vertical-align: middle;"
            rowspan="3">
                       <textarea style="height:460pt" class='form-control input-info online_cau_hoi' type="text"
                                 name="online_cau_hoi_15" id="online_cau_hoi_15"
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                 value="<?php echo $obiObservation->online_cau_hoi_15 ?>"><?php echo $obiObservation->online_cau_hoi_15 ?></textarea>
        </td>
    </tr>
    <tr>
        <td style="width:450pt;border-style:solid;border-width:1pt;">
            <p class="s10"
               style="padding-top: 1pt;padding-left: 3pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
                <b>- For Kids 1-5 classes: </b> The teacher checks students' grades & task completion on E-Scots prior to the lesson; rewards the students with good work and gives a warning to the ones who don't complete any work. Cambridge test-related exercises are not corrected. The teacher hasn't instructed students on homework assignments for the following lesson.</br>
                <b>- For other classes: </b> The teacher checks students' completion of the supplementary worksheets/workbook pages and rewards the students with good work and give a warning to the ones who do not complete any work. Cambridge test-related exercises are not corrected. The teacher hasn't instructed students on homework assignments for the following lesson.</br>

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
                <b>- For other classes: </b> The teacher neither checks students' completion of the supplementary worksheets/workbook pages nor rewards the students with good work & gives a warning to the ones who do not complete any work. Cambridge test-related exercises are not corrected. The teacher has not instructed students on homework assignments for the following lesson.</br>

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
            <p id="span_actual_score_online" class="s9"
               style="padding-top: 1pt;text-indent: 0pt;text-align: center;">
                <?php echo $obiObservation->actual_score ?></p>
        </td>
    </tr>
</table>