<table id="table_question_online-new" class="table_question" cellspacing="0">
    <tbody>
    <tr>
        <th colspan="6">
            FOR OBSERVERS OF TEACHERS ONLY</th>
    </tr>
    <tr>
        <th colspan="">Category</th>
        <th>Criteria</th>
        <th>Needs Improvement</th>
        <th>Developing</th>
        <th>Achieved</th>
        <th>Points</th>
    </tr>
    <tr>
        <td rowspan="2" class="category">TEACHER PROFESSIONALISM</td>
        <td><strong>
                1. Professionalism</strong></td>
        <td>
            <strong>0 Points</strong> | <strong>Follows few</strong>
            of Scots internal rules (dress code, phone use, physical activity level, late arrival, etc.)
        </td>
        <td>
            <strong>1 Point</strong> | <strong>Follows most</strong>
            of Scots internal rules (dress code, phone use, physical activity level, late arrival, etc.)
        </td>
        <td>
            <strong>2 Points </strong> | <strong>Follows all</strong>
            of Scots internal rules (dress code, phone use, physical activity level, late arrival, etc.)
        </td>
        <td class="px--5">
            <p class="text-center"><?php echo $obiObservation->professional_demeanor_and_attitude ?></p>
        </td>
    </tr>
    <tr>
        <td><strong>
                2. Technology and Resources</strong></td>
        <td>
            <strong>0 Point</strong> | <strong>Does not use</strong>
            Smartboard or resources effectively; resources are <strong>not useful or are distracting</strong>.</td>
        <td>
            <strong>1 Point</strong> | <strong>Sometimes uses</strong>
            some Smartboard and resources but <strong>not always effectively.</strong>
        </td>
        <td>
            <strong>2 Points </strong>
            | Make use of Smartboard, resources and technical aids <strong>very effectively.</strong>
        </td>
        <td class="px--5">
            <p class="text-center"><?php echo $obiObservation->technology_and_resources ?></p>
        </td>

    </tr>
    <tr>
        <td rowspan="8" class="category">
            TEACHER PROFESSIONAL PRACTICE
        </td>
        <td>
            <strong>3. Class Management</strong>
        </td>
        <td>
            <strong>0 Points</strong>
            | Teacher is <strong>unable to manage</strong> students behavior.
        </td>
        <td>
            <strong>1 Point</strong>
            | Teacher is <strong>sometimes able to manage</strong> students behavior.
        </td>
        <td>
            <strong>2 Points</strong>
            | Student behavior is <strong>well managed</strong> by teacher.
        </td>
        <td class="px--5">
            <p class="text-center"><?php echo $obiObservation->class_management ?></p>

        </td>

    </tr>
    <tr>
        <td><strong>4. Teaching Methodology</strong></td>
        <td>
            <strong>0 Points</strong>
            | Teacher <strong>rarely uses correct methodology</strong>
            (NSS, WH questions, leading questions)
        </td>
        <td>
            <strong>1 Point</strong>
            | Teacher <strong>sometimes</strong> uses correct methodology
            (NSS, WH questions, leading questions)
        </td>
        <td>
            <strong>2 Points</strong>
            | Teacher <strong>often</strong> uses correct methodology
            (NSS, WH questions, leading questions)
        </td>
        <td class="px--5">
            <p class="text-center"><?php echo $obiObservation->teaching_methodology ?></p>
        </td>

    </tr>
    <tr>
        <td>
            <strong>5. Communication and Instructions</strong>
        </td>
        <td>
            <strong>0 Points</strong>
            | Instructions and language are <strong>not effective or misunderstood.</strong>
        </td>
        <td>
            <strong>1 Point</strong>
            | Instructions and language are <strong>fairly effective and sometimes understood</strong>.
        </td>
        <td>
            <strong>2 Points</strong>
            | Instructions and language are <strong>very effective and easily understood</strong>.
        </td>
        <td class="px--5">
            <p class="text-center"><?php echo $obiObservation->communication_and_instructions ?></p>
        </td>

    </tr>
    <tr>
        <td><strong>
                6. Elicitation Techniques </strong></td>
        <td>
            <strong>0 Points</strong>
            | Teacher talk time is high, student talk time is low.
            <strong>Little/no use of ICQ/CCQ/FFQs</strong>.
        </td>
        <td>
            <strong>1 Point</strong>
            | Teacher talk time is medium, student talk time is medium.
            <strong>Some use of ICQ/CCQ/FFQs</strong>.
        </td>
        <td>
            <strong>2 Points</strong>
            | Teacher talk time is low, student talk time is high.
            <strong>ICQ/CCQ/FFQs are used often and effectively</strong>.
        </td>
        <td class="px--5">
            <p class="text-center"><?php echo $obiObservation->elicitation_techniques; ?></p>
        </td>

    </tr>
    <tr>
        <td><strong>
                <strong>7. Feedback and Error correction</strong>
        </td>
        <td>
            <strong>0 Points</strong>
            | <strong>Little/no correction</strong> of student mistakes
            (pronunciation, annunciation, accent, grammar)
        </td>
        <td>
            <strong>1 Point</strong>
            | <strong>Some correction</strong> of student mistakes
            (pronunciation, annunciation, accent, grammar)
        </td>
        <td>
            <strong>2 Points</strong>
            | <strong>Consistent, frequent </strong>correction of student mistakes
            (pronunciation, annunciation, accent, grammar)
        </td>
        <td class="px--5">
            <p class="text-center"><?php echo $obiObservation->feedback_and_error_correction ?></p>
        </td>
    </tr>
    <tr>
        <td><strong>8. Student Engagement</strong>
        </td>
        <td>
            <strong>0 Points</strong>
            | <strong>Most</strong> students are <strong>not engaged</strong> or interested in the lesson
            + <strong>No Pair/Group work</strong>
        </td>
        <td>
            <strong>1 Point</strong>
            | <strong>Some</strong> students are engaged and interested in the lesson
            + <strong>Occasional Pair/Group work</strong>
        </td>
        <td>
            <strong>2 Points</strong>
            | <strong>Most/All</strong> students are engaged and interested in the lesson
            + <strong>Pair/Group work used often and well</strong>.
        </td>
        <td class="px--5">
            <p class="text-center"><?php echo $obiObservation->student_engagement ?></p>
        </td>

    </tr>
    <tr>
        <td><strong>
                9. Time Management</strong>
        </td>
        <td>
            <strong>0 Points</strong>
            | Time is <strong>poorly managed</strong>;
            Many activities are <strong>incomplete.</strong>
        </td>
        <td>
            <strong>1 Point</strong>
            | Time is managed <strong>fairly well</strong>;
            some activities are <strong>rushed/incomplete</strong>.
        </td>
        <td>
            <strong>2 Points</strong>
            | Time is <strong>well managed</strong>;
            all activities are <strong>completed successfully.</strong>
        </td>
        <td class="px--5">
            <p class="text-center"><?php echo $obiObservation->time_management ?></p>
        </td>

    </tr>
    <tr>
        <td><strong>10. Lesson goal Achievement</strong>
        </td>
        <td>
            <strong>0 Points</strong>
            | Lesson goals are <strong>not achieved</strong>
            or demonstrated by most of the students.
        </td>
        <td>
            <strong>1 Point</strong>
            | Lesson goals are achieved
            and demonstrated <strong>by more than half</strong> of the students.
        </td>
        <td>
            <strong>2 Points</strong>
            | Lesson goals are achieved
            and demonstrated by <strong>most/all </strong>students.
        </td>
        <td class="px--5">
            <p class="text-center"><?php echo $obiObservation->lesson_goal_achievement ?></p>
        </td>

    </tr>
    <tr>
        <td colspan="5" class="total">Total</td>
        <td style="text-align: center; font-weight: bold; font-size: 16px !important;"><span
                    class="total_for_teacher_observer_only"
                    style="font-size: 16px!important;"><?php echo $obiObservation->actual_score ? $obiObservation->actual_score : 0 ?></span>/20
        </td>
    </tr>
    <tr>
        <th colspan="7">
            STAR CONVERSION
        </th>
    </tr>
    <tr>
        <td colspan="2" class="13-15">
            <strong <?php echo $obiObservation->ranking == 3 ? 'class="active_star"' : '' ?>> ★★★ | 13 - 15
                points</strong></td>
        <td colspan="2" class="16-18">
            <strong <?php echo $obiObservation->ranking == 4 ? 'class="active_star"' : '' ?>> ★★★★ | 16 - 18
                points</strong></td>
        <td colspan="2" class="19-20">
            <strong <?php echo $obiObservation->ranking == 5 ? 'class="active_star"' : '' ?>> ★★★★★ | 19 - 20
                points</strong></td>
    </tr>
    <tr>
        <td colspan="6" style="height: 20px;"></td>
    </tr>

    <tr>
        <th colspan="7">
            OBSERVER'S FEEDBACK &amp; COMMENTS
        </th>
    </tr>

    <tr>
        <td colspan="3" style="vertical-align: unset">
            <div class="form-group">
                <div style="font-weight: bold">
                    Successes:
                </div>
                <div style="
                padding: 5px;
                text-align: justify;
                font-weight: 600;
                ">
                    <?php echo nl2br(htmlspecialchars($obiObservation->strength_comment)) ?>
                </div>
            </div>
        </td>
        <td colspan="3" style="vertical-align: unset">
            <div class="form-group">
                <div for="improvements" style="font-weight: bold">
                    Opportunities:
                </div>
                <div style="
                    padding: 5px;
                    text-align: justify;
                    font-weight: 600;

                ">
                    <?php echo nl2br(htmlspecialchars($obiObservation->improvement_comment)) ?>
                </div>
            </div>
        </td>
    </tr>
    </tbody>
</table>

<!--<div>-->
<!--    <p>Bản đánh giá này bao gồm 2 phần: (1) Đánh giá tài liệu giảng dạy; (2) Đánh giá giáo viên/ This assessment form includes of 2 parts: (1) Lesson assessment; (2) Teacher Professionalism & Teacher Professional Practice</p>-->
<!--    <p>-->
<!--        (1) Đánh giá tài liệu giảng dạy (Lesson Assessment) ưu tiên đánh giá trước khi dự giờ giảng dạy giáo viên. Một số mô tả như thiết kế hoạt động phù hợp bối cảnh lớp học có thể được đánh giá trong lúc dự giờ. </p>-->
<!--    <p>(2) Đánh giá giáo viên (Teacher Professionalism & Teacher Professional Practice) sẽ được hoàn thành đồng thời khi dự giờ. Quy đổi sao cho giáo viên chỉ dựa vào điểm của form (2). Kết quả đánh giá form (1) được R&D sử dụng để đánh giá, nâng cấp bài dạy, chương trình-->
<!--    </p>-->
<!--</div>-->
<style>
    #table_question_online-new {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }

    #table_question_online-new th, #table_question_online-new td {
        border: 1px solid black;
        padding: 10px;
        text-align: left;
    }

    #table_question_online-new td {
        vertical-align: middle;
    }

    #table_question_online-new th {
        background-color: rgb(217, 217, 217);
    }

    #table_question_online-new .category {
        background-color: rgb(217, 217, 217);
        font-weight: bold;
    }

    #table_question_online-new .total {
        font-weight: bold;
    }

    .online_cau_hoi_new_2025, .online_cau_hoi_new_2025_teacher {
        font-weight: bold;
        height: 50px;
    }

    .active_star {
        color: red;
        font-weight: bold;
        font-size: 15px !important;
    }

    .px--5 {
        padding: 5px;
    }
</style>
