<?php

require_once "../core/grab_globals.inc.php";
include "../core/config.inc.php";
include "../core/dbsys.inc";
include "../core/functions.inc";
include "../core/fu_auth.inc";
$aut = getAuthorised();
print_header(array($title_scots, 'Group', 'Move'), '', $aut[1]);

if ($aut[0] == 1) {
    $id = get_form_var('id', 'int');
    $id2 = get_form_var('id2', 'int');
    if (isset($id) and is_numeric($id)) {
        $res = sql_query("select id,body_id,group_name from fu_group where id=$id and type=1");
        if ($res and ( sql_count($res) > 0)) {
            if (isset($id2) and is_numeric($id2)) {
                if (sql_query1("select count(*) from fu_course where id=$id2") > 0) {
                    $row = sql_row_keyed($res, 0);
                    // move grade 
                    // create mapping
                    // grade in old course
                    $res = sql_query("select id,name from fu_course_grade where course_id=" . $row['body_id']);
                    $ng = sql_count($res);
                    for ($i = 0; ($row = sql_row_keyed($res, $i)); $i++) {
                        $g[$i] = $row;
                    }
                    // grade in new course
                    $res = sql_query("select * from fu_course_grade where course_id=$id2");
                    $ng2 = sql_count($res);
                    for ($i = 0; ($row = sql_row_keyed($res, $i)); $i++) {
                        $g2[$row['name']] = $row['id'];
                    }
                    if ($ng == $ng2) {
                        // if mapping is ok then move
                        $ok = 1;
                        for ($i = 0; $g[$i]; $i++) {
                            if (is_numeric($g2[$g[$i]['name']])) {
                                $map[$g[$i]['id']] = $g2[$g[$i]['name']];
                            } else {
                                $ok = 0;
                                break;
                            }
                        }
                        if ($ok == 1) {
                            // move the grades
                            for ($i = 0; $g[$i]; $i++) {
                                sql_query("update fu_grade set course_grade_id=" . $map[$g[$i]['id']] . " where groupid=$id and course_grade_id=" . $g[$i]['id']);
                            }
                            // move the group
                            sql_query("update fu_group set body_id=$id2 where id=$id");
                            echo "<p>Group moved to new course!<p>";
                        } else {
                            echo "<p><font color='red'>Cannot automatically match grades from old course to new course.</font><p>";
                        }
                    } else {
                        echo "<p><font color='red'>The new course that the group is moved to has different number of grades ($ng2 instead of $ng)</font><p>";
                    }
                } else {
                    echo "<p><font color='red'>Cannot move to un-existed course!</font></p>";
                }
            } else {
                echo "<h2>Move <a href='../group/index.php?id=" . $row['id'] . "'>" . $row['group_name'] . "</a> to new course</h2>\n"
                . "<table><caption>Select new course to move to...</caption><thead><tr><th>Courses in the same term</th></tr></thead><tbody>";
                // term_id
                $row = sql_row_keyed($res, 0);
                sql_free($res);
                $res = sql_query("select term_id,campus_id from fu_course where id=" . $row['body_id']);
                $row = sql_row_keyed($res, 0);
                sql_free($res);
                // courses
                $res = sql_query("select C.id, S.subject_name as subject_name from fu_course C, fu_subject S where S.id=C.subject_id and C.term_id=" . $row['term_id'] . " and C.campus_id=" . $row['campus_id']);
                for ($i = 0; ($row = sql_row_keyed($res, $i)); $i++) {
                    echo "<tr><td><a href='move.php?id=$id&id2=" . $row['id'] . "'>" . $row['subject_name'] . "</a></td></tr>";
                }
                echo "</tbody></table>";
            }
        } else {
            echo "<p>Please select a student group to move.</p>";
        }
    } else {
        echo "<p>Please select a group to move.</p>";
    }
} else {
    echo "<h2>Access denied!</h2>";
}
print_footer();
?>