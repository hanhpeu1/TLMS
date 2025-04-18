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
    .online_cau_hoi_new_2025, .online_cau_hoi_new_2025_teacher{
        font-weight: bold;
        height: 50px;
    }
    .active_star{
        color: red;
        font-weight: bold;
        font-size: 15px !important;
    }
    .px--5{
        padding: 5px;
    }
</style>
<table id="table_question_online-new"
       class="table_question" cellspacing="0">
    <tr>
        <th colspan="6" >FOR R&D USE ONLY</th>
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
        <td rowspan="5" class="category" >LESSON ASSESSMENT<br>preferably assess before observation</td>
        <td><strong>1. Lesson Objectives</strong></td>
        <td>
            <strong>0 Point</strong>
            | Fails to identify clear and appropriate lesson aims/outcomes; objectives are vague, unrealistic, or misaligned with students’ needs and course goals.</td>
        <td>
            <strong>1 Point</strong>
            | Attempts to set lesson aims/outcomes, but they may lack clarity, specificity, or full alignment with students’ needs; objectives are partially met.
        </td>
        <td>
            <strong>2 Points </strong>
            | Clearly identifies and states appropriate lesson aims/outcomes, ensuring they are realistic, specific, and aligned with students' needs and course goals.</td>
        <td class="px--5">
            <input class='form-control input-info online_cau_hoi_new_2025 text-center' type="text"
                      name="lesson_objective" id="lesson_objective"
                      oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                      value="<?php echo $obiObservation->lesson_objective ?>">
        </td>
    </tr>
    <tr>
        <td><strong>2. Lesson Sequence</strong></td>
        <td>
            <strong>0 Point</strong>
            | Activities are disorganized or randomly sequenced, leading to confusion and failure to achieve lesson aims.</td>
        <td>
            <strong>1 Point</strong>
            | Activities are somewhat structured but may lack smooth transitions or logical progression, affecting lesson flow and aim achievement.
        </td>
        <td>
            <strong>2 Points </strong>
            | Orders activities logically to ensure lesson aims are met, with smooth transitions and a clear, structured progression that enhances student learning.</td>
        <td class="px--5">
            <input class='form-control input-info online_cau_hoi_new_2025 text-center' type="text"
                   name="lesson_sequence" id="lesson_sequence"
                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                   value="<?php echo $obiObservation->lesson_sequence ?>">
        </td>
    </tr>
    <tr>
        <td><strong>3. Activities</strong></td>
        <td>
            <strong>0 Point</strong>
            | Activities are inappropriate for the lesson aims, student level, or classroom environment. They lack clear objectives, do not engage students, or create confusion. Activities may also be unsafe or unsuitable for the physical classroom space.</td>
        <td>
            <strong>1 Point</strong>
            | Some activities are appropriate but may not fully support lesson aims, student needs, or classroom conditions. Limited variety in activity types may lead to reduced engagement or effectiveness. Minor safety or logistical concerns may arise.
        </td>
        <td>
            <strong>2 Points </strong>
            | Activities are well-matched to lesson aims, student proficiency levels, and classroom conditions. They include a variety of engaging tasks that encourage participation, ensuring a balance of interaction patterns. Activities are physically and logistically appropriate, considering.</td>
        <td class="px--5">
            <input class='form-control input-info online_cau_hoi_new_2025 text-center' type="text"
                   name="activitie" id="activitie"
                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                   value="<?php echo $obiObservation->activitie ?>">
        </td>

    </tr>
    <tr>
        <td><strong>4. Time Allocation</strong></td>
        <td>
            <strong>0 Point</strong>
            | Poor time allocation; lesson stages are rushed or drag on, leading to unfinished tasks or lost engagement.</td>
        <td>
            <strong>1 Point</strong>
            | Attempts to allocate time appropriately but may struggle with pacing, causing some activities to feel rushed or overly extended.
        </td>
        <td>
            <strong>2 Points </strong>
            | Allocates appropriate timing for different lesson stages, ensuring a well-paced, structured lesson where all planned activities are completed effectively.

        </td>
        <td class="px--5">
            <input class='form-control input-info online_cau_hoi_new_2025 text-center' type="text"
                   name="time_allocation" id="time_allocation"
                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                   value="<?php echo $obiObservation->time_allocation ?>">
        </td>

    </tr>
    <tr>
        <td><strong>5. Teaching Aids & Materials</strong></td>
        <td>
            <strong>0 Point</strong>
            | Teaching materials (e.g., worksheets, PPT slides, technical aids) are cluttered, unclear, or poorly formatted, hindering comprehension and engagement. Frequent spelling/grammatical errors and possible copyright* violations. Materials are costly, impractical, or not reusable. </td>
        <td>
            <strong>1 Point</strong>
            | Teaching materials are somewhat clear but lack consistency in formatting, readability, or engagement. Minor errors or copyright concerns. Some materials may be costly or difficult to reuse. Technical issues occur, but partial solutions minimize disruptions.
        </td>
        <td>
            <strong>2 Points </strong>
            | Well-designed, copyright-compliant teaching aids (including technical aids) enhance learning. Clear, visually appealing, cost-effective, accessible, and reusable materials improve comprehension and engagement. Free of errors. Technical elements function smoothly, with backup options ensuring uninterrupted lessons.
        </td>
        <td class="px--5">
            <input class='form-control input-info online_cau_hoi_new_2025 text-center' type="text"
                   name="teaching_aids_material" id="teaching_aids_material"
                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                   value="<?php echo $obiObservation->teaching_aids_material ?>">
        </td>

    </tr>
    <tr>
        <td colspan="5" class="total">Total</td>
        <td style="text-align: center; font-weight: bold; font-size: 16px !important;" ><span class="total_for_r_d_use_only" style="font-size: 16px!important;">
                <?php echo $obiObservation->rd_only_core ? $obiObservation->rd_only_core : 0  ?>
            </span>/10</td>
    </tr>
    <tr>
        <td colspan="6"></td>
    </tr>
    <tr>
        <th colspan="6">
            FOR TEACHERS' OBSERVERS ONLY</th>
    </tr>
    <tr>
        <td rowspan="2"  class="category">TEACHER PROFESSIONALISM</td>
        <td><strong>
                1. Professional Demeanor and Attitude</strong></td>
        <td>
            <strong>0 Point</strong>
            | Unsatisfactory: Lacks professionalism, appears unapproachable or uncooperative, struggles with classroom management, and does not meet Scots code of conduct.
        </td>
        <td>
            <strong>1 Point</strong>
            | Displays professionalism but inconsistently, manages the classroom with some gaps in proactiveness, and does not always maintain a polished Scots code of conduct.
        </td>
        <td>
            <strong>2 Points </strong>
            | Exemplary: Consistently demonstrates professionalism, maintains a positive and approachable demeanor, effectively manages the classroom with proactiveness, and fully adheres to the Scots code of conduct.</td>
        <td class="px--5">
            <input class='form-control input-info online_cau_hoi_new_2025_teacher text-center' type="text"
                   name="professional_demeanor_and_attitude" id="professional_demeanor_and_attitude"
                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                   value="<?php echo $obiObservation->professional_demeanor_and_attitude ?>">
        </td>
    </tr>
    <tr>
        <td><strong>
                2. Class Preparation and Readiness</strong></td>
        <td>
            <strong>0 Point</strong>
            | Fail to show up at least 15 minutes before class, get things ready, and start the lesson on time.</td>
        <td>
            <strong>1 Point</strong>
            | Arrives before class but less than 15 minutes early, with partial preparation
        </td>
        <td>
            <strong>2 Points </strong>
            | Arrives at least 15 minutes early, fully prepared, and starts on time.</td>
        <td class="px--5">
            <input class='form-control input-info online_cau_hoi_new_2025_teacher text-center' type="text"
                   name="class_preparation_and_readiness" id="class_preparation_and_readiness"
                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                   value="<?php echo $obiObservation->class_preparation_and_readiness ?>">
        </td>

    </tr>
    <tr>
        <td rowspan="8" class="category">
            TEACHER PROFESSIONAL PRACTICE</td>
        <td><strong>
                3. Language Proficiency </strong></td>
        <td>
            <strong>0 Point</strong>
            | Use incorrect grammar and vocabulary frequently, leading to misunderstandings; lacks confidence in delivering instructions and explanations.
        </td>
        <td>
            <strong>1 Point</strong>
            | Use language mostly accurately but may have occasional grammar or pronunciation errors that slightly affect clarity; instructions and explanations are somewhat clear but may require repetition.
        </td>
        <td>
            <strong>2 Points </strong>
            | Use clear, accurate English suited to students' levels. Adjust language to enhance comprehension and engagement.</td>
        <td class="px--5">
            <input class='form-control input-info online_cau_hoi_new_2025_teacher text-center' type="text"
                   name="language_proficiency" id="language_proficiency"
                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                   value="<?php echo $obiObservation->language_proficiency ?>">
        </td>

    </tr>
    <tr>
        <td><strong>
                4. Lesson Aim Achievement </strong></td>
        <td>
            <strong>0 Point</strong>
            | The learning process is poorly managed, resulting in lesson aims not being met; activities lack clear objectives, and only one grouping method is used, restricting student interaction and engagement.</td>
        <td>
            <strong>1 Point</strong>
            | Attempts to manage the learning process, but some lesson aims are not fully achieved. Activities partially align with objectives, and while some grouping variation is present, it is not effectively utilized to enhance learning.
        </td>
        <td>
            <strong>2 Points </strong>
            | Manage learning effectively to meet lesson aims. Structure activities to align with objectives and student needs. Use diverse grouping strategies (pair / group work...). </td>
        <td class="px--5">
            <input class='form-control input-info online_cau_hoi_new_2025_teacher text-center' type="text"
                   name="lesson_aim_achievement" id="lesson_aim_achievement"
                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                   value="<?php echo $obiObservation->lesson_aim_achievement ?>">
        </td>

    </tr>
    <tr>
        <td><strong>
                5. Class Management </strong></td>
        <td>
            <strong>0 Point</strong>
            | Fails to monitor student participation or address disruptions effectively; lacks control, leading to disengagement or off-task behavior.</td>
        <td>
            <strong>1 Point</strong>
            | Attempts to monitor student participation but struggles with consistency; interventions may be delayed or ineffective, resulting in occasional loss of engagement or control.
        </td>
        <td>
            <strong>2 Points </strong>
            | Monitor student participation, and provides timely interventions when necessary; balance authority with approachability, fostering student engagement and respect. </td>
        <td class="px--5">
            <input class='form-control input-info online_cau_hoi_new_2025_teacher text-center' type="text"
                   name="class_management" id="class_management"
                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                   value="<?php echo $obiObservation->class_management ?>">
        </td>

    </tr>
    <tr>
        <td><strong>
                6. Class Engagement </strong></td>
        <td>
            <strong>0 Point</strong>
            | Show little enthusiasm or fails to engage students; students are mostly passive or disengaged.</td>
        <td>
            <strong>1 Point</strong>
            | Show some enthusiasm but struggles to fully motivate students; engagement is inconsistent, with some students participating actively while others remain disengaged.
        </td>
        <td>
            <strong>2 Points </strong>
            | Monitor student participation, and provides timely interventions when necessary; balance authority with approachability, fostering student engagement and respect. </td>
        <td class="px--5">
            <input class='form-control input-info online_cau_hoi_new_2025_teacher text-center' type="text"
                   name="class_engagement" id="class_engagement"
                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                   value="<?php echo $obiObservation->class_engagement ?>">
        </td>

    </tr>
    <tr>
        <td><strong>
                7. Time Management</strong>
            <p style="font-weight: 100"><strong>Note:</strong>
                If time allocation in the lesson plan is unrealistic or poorly structured, this should be considered when scoring time management, and the teacher’s score may be adjusted accordingly.</p>
        </td>
        <td>
            <strong>0 Point</strong>
            | Fail to manage lesson timing effectively, resulting in unfinished activities or rushed explanations.</td>
        <td>
            <strong>1 Point</strong>
            | Attempt to manage time but struggles to maintain a smooth learning pace; some activities may be cut short or extended unnecessarily
        </td>
        <td>
            <strong>2 Points </strong>
            | Maintain a suitable pace, complete the lesson on time, and cover all activities in the teaching slides/application. </td>
        <td class="px--5">
            <input class='form-control input-info online_cau_hoi_new_2025_teacher text-center' type="text"
                   name="time_management" id="time_management"
                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                   value="<?php echo $obiObservation->time_management ?>">
        </td>
    </tr>
    <tr>
        <td><strong>
                8. Giving Instructions</strong>
        </td>
        <td>
            <strong>0 Point</strong>
            | Instructions are unclear or too complex, lacking demonstrations and checks, leading to confusion.</td>
        <td>
            <strong>1 Point</strong>
            | Instructions are somewhat clear but inconsistent; demonstrations and checks are attempted but not always effective, and inconsistently used (ICQ, CCQ).
        </td>
        <td>
            <strong>2 Points </strong>
            | Instructions are clear and concise, with effective demonstrations and checks to ensure understanding using ICQ, CCQ, modeling,... </td>
        <td class="px--5">
            <input class='form-control input-info online_cau_hoi_new_2025_teacher text-center' type="text"
                   name="giving_instruction" id="giving_instruction"
                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                   value="<?php echo $obiObservation->giving_instruction ?>">
        </td>
    </tr>
    <tr>
        <td><strong>
                9. Elicitation Techniques</strong>
        </td>
        <td>
            <strong>0 Point</strong>
            | Rarely ask questions or only uses basic yes/no questions without checking understanding
        </td>
        <td>
            <strong>1 Point</strong>
            | Use some questioning techniques but inconsistently; may not always check students’ comprehension effectively
        </td>
        <td>
            <strong>2 Points </strong>
            | Use a range of questions effectively for the purpose of elicitation & checking understanding (CCQ, ICQ) </td>
        <td class="px--5">
            <input class='form-control input-info online_cau_hoi_new_2025_teacher text-center' type="text"
                   name="elicitation_techniques" id="elicitation_techniques"
                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                   value="<?php echo $obiObservation->elicitation_techniques ?>">
        </td>

    </tr>
    <tr>
        <td><strong>
                10. Feedback and Error correction</strong>
        </td>
        <td>
            <strong>0 Point</strong>
            | Rarely give meaningful feedback or correct errors effectively; lack awareness of when to focus on accuracy or fluency.
        </td>
        <td>
            <strong>1 Point</strong>
            | Provide some feedback but inconsistently; show some awareness of accuracy vs. fluency but apply corrections ineffectively.
        </td>
        <td>
            <strong>2 Points </strong>
            | Correct most errors promptly; give constructive feedback using various techniques; effectively balance accuracy and fluency correction.</td>
        <td class="px--5">
            <input class='form-control input-info online_cau_hoi_new_2025_teacher text-center' type="text"
                   name="feedback_and_error_correction" id="feedback_and_error_correction"
                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                   value="<?php echo $obiObservation->feedback_and_error_correction ?>">
        </td>

    </tr>
    <tr>
        <td colspan="5" class="total">Total</td>
        <td style="text-align: center; font-weight: bold; font-size: 16px !important;" ><span class="total_for_teacher_observer_only" style="font-size: 16px!important;"><?php echo $obiObservation->actual_score ? $obiObservation->actual_score : 0  ?></span>/20</td>
    </tr>
    <tr>
        <th colspan="7">
            STAR CONVERSION</th>
    </tr>
    <tr>
        <td colspan="2" class="13-15">
            <strong <?php echo $obiObservation->ranking == 3 ? 'class="active_star"' : '' ?>> ★★★ | 13 - 15 points</strong></td>
        <td colspan="2" class="16-18">
            <strong <?php echo $obiObservation->ranking == 4 ? 'class="active_star"' : '' ?>> ★★★★ | 16 - 18 points</strong></td>
        <td colspan="2" class="19-20">
            <strong <?php echo $obiObservation->ranking == 5 ? 'class="active_star"' : '' ?>> ★★★★★ | 19 - 20 points</strong></td>
    </tr>
    <tr>
        <td colspan="6"></td>
    </tr>
    <tr>
        <th colspan="7">
            OBSERVER'S FEEDBACK & COMMENTS</th>
    </tr>
    <tr>
        <td colspan="3">
            <div class="form-group">
                <label for="strengths" style="font-weight: bold">
                    Strengths</label>
                <textarea spellcheck="false" style="height:100pt" row="5" class='form-control input-info' type="text"
                          name="strength_comment"
                          value="<?php echo $obiObservation->strength_comment ?>"><?php echo $obiObservation->strength_comment ?></textarea>
            </div>
        </td>
        <td colspan="3">
            <label for="improvements" style="font-weight: bold">
                Improvements</label>
            <textarea spellcheck="false" style="height:100pt" row="5" class='form-control input-info' type="text"
                      name="improvement_comment"
                      value="<?php echo $obiObservation->improvement_comment ?>"><?php echo $obiObservation->improvement_comment ?></textarea>

        </td>
    </tr>
</table>
<div>
    <p>* The Academic Supervisor is required to discuss in person with the teacher on how to improve his/her teaching right after the lesson observation.</p>
    <p>* Within 24 hours after the observation or no later than the next lesson, AS prints out the report PDF file and gives it to the teacher for writing feedback and signature.</p>
</div>
<!--<div>-->
<!--    <p>Bản đánh giá này bao gồm 2 phần: (1) Đánh giá tài liệu giảng dạy; (2) Đánh giá giáo viên/ This assessment form includes of 2 parts: (1) Lesson assessment; (2) Teacher Professionalism & Teacher Professional Practice</p>-->
<!--    <p>-->
<!--        (1) Đánh giá tài liệu giảng dạy (Lesson Assessment) ưu tiên đánh giá trước khi dự giờ giảng dạy giáo viên. Một số mô tả như thiết kế hoạt động phù hợp bối cảnh lớp học có thể được đánh giá trong lúc dự giờ. </p>-->
<!--    <p>(2) Đánh giá giáo viên (Teacher Professionalism & Teacher Professional Practice) sẽ được hoàn thành đồng thời khi dự giờ. Quy đổi sao cho giáo viên chỉ dựa vào điểm của form (2). Kết quả đánh giá form (1) được R&D sử dụng để đánh giá, nâng cấp bài dạy, chương trình</p>-->
<!--</div>-->

<script type="text/javascript">
    $(document).ready(function () {
        $(".online_cau_hoi_new_2025").on("change keyup paste", function () {
            var total = 0;
            $(".online_cau_hoi_new_2025").each(function () {
                if (!isNaN(parseInt($(this).val())) && parseInt($(this).val()) > 2) {
                    alert("You must enter Score Valid !!!");
                    $(this).val(0)
                    return;
                }

                let idInput = $(this).attr('id');

                if (!isNaN(parseInt($(this).val()))) {
                    total += parseInt($(this).val());
                }
            });
            $('.total_for_r_d_use_only').html(total)
            $('#rd_only_core').val(total)
        })
        $(".online_cau_hoi_new_2025_teacher").on("change keyup paste", function () {
            var total = 0;
            $(".online_cau_hoi_new_2025_teacher").each(function () {
                if (!isNaN(parseInt($(this).val())) && parseInt($(this).val()) > 2) {
                    alert("You must enter Score Valid !!!");
                    $(this).val(0)
                    return;
                }

                let idInput = $(this).attr('id');

                if (!isNaN(parseInt($(this).val()))) {
                    total += parseInt($(this).val());
                }
            });
            $('.13-15 strong, .16-18 strong, .19-20 strong').removeClass('active_star');
            if (total < 13) {
                $("#view_ranking").html("2");
                $("#ranking").val("2");
                $("#rating").val("1 - 12 points");
            } else if (total >= 13 && total <= 15) {
                $('.13-15 strong').addClass('active_star');
                $("#ranking").val("3");
                $("#rating").val("13 - 15 points");
            } else if (total >= 16 && total <= 18) {
                $('.16-18 strong').addClass('active_star');
                $("#ranking").val("4");
                $("#rating").val("16 - 18 points");
            } else if (total >= 19) {
                $('.19-20 strong').addClass('active_star');
                $("#ranking").val("5");
                $("#rating").val("19 - 20 points");
            }

            $('.total_for_teacher_observer_only').html(total)
            $('#actual_score').val(total)
        })
    })
</script>
