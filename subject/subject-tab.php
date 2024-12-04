<?php
/** Print subject menu * */
subject_menu();

/** When user click syllabuses item. Print syllabus list * */
if (isset($_GET['view_child']) && $_GET['view_child'] == 1) {
    get_syllabus_list();
}

/** Get syllabus list * */
function get_syllabus_list()
{
    global $ds, $database;
    $subject_id = $_REQUEST['id'];
    $checkPermissionConnectAllData = checkPermission("conect_all_data");
    if ($checkPermissionConnectAllData) {
        syllabus::GetSyllabusList("subject_id = $subject_id", $ds, $database);
    } else {
        syllabus::GetSyllabusList("subject_id = $subject_id and inactive != 1", $ds, $database);
    }

    print_syllabus_list($ds);
}

/** Print the result * */
function print_syllabus_list($ds)
{
    global $title_add;
    echo "<ul class='syllabus'>";
    foreach ($ds as $list) {
        echo "<li id='syllabus-" . $list->id . "'><a title = 'Edit " . $list->syllabus_name . "' href='subject.add.php?id=" . $_GET['id'] . "&syllabus_id=" . $list->id . "'>" . $list->syllabus_name . "</a></li>";
    }
    if (checkPermission("syllabus_add")) {
        echo "<li id='add_syllabus'><a class='form-btn-link-add' title='Create new syllabus' href='subject.add.php?id=" . $_GET['id'] . "&add_syllabus=1'>$title_add +</a></li>";
    }
    echo "</ul></div><div class='clear'></div><hr />";
}

function subject_menu()
{
    global $title_level_list_syllabus, $title_level_list_class;
    echo "<ul class='syllabus_list'>
                <li id='choose_syllabus'><a href='subject.add.php?id=" . $_GET['id'] . "&view_child=1' title='View Syllabuses'>" . $title_level_list_syllabus . "</a></li>
                <li id='choose_group'><a href='subject.add.php?id=" . $_GET['id'] . "&view_child=2' title='View Groups'>" . $title_level_list_class . "</a></li>
        </ul>";
}

/** When select a field in dropdown list, display the results * */
if ($_REQUEST['view_child'] == 2) {
    /** Get all course * */
    echo "<h4>" . _("List Class") . ":</h4><ul id='group_list'>";
    $strGroup = sql_query("SELECT * FROM fu_group WHERE psubject_id = " . $_GET['id']);
    for ($l = 0; ($group_list = sql_row_keyed($strGroup, $l)); $l++) {
        echo "<li><a href='../group/group_add.php?id=" . $group_list['id'] . "'>" . $group_list['group_name'] . "</a></li>";
    }
    echo "</ul>";
}
/** Print the syllabus content * */
syllabus_edit::pageload();
syllabusplan_list::pageload();
gradegroup_list::pageload();
grade_list::pageload();

// When user click plus button, show blank form to create new syllabus.
if (isset($_REQUEST['add_syllabus'])) {
    include 'syllabus_form.php';
}

// When user choose a syllabus, show everything!
if (isset($_REQUEST['syllabus_id'])) {
    include 'syllabus_form.php';
    ?>
    <div id="taskgroup">
        <ul>
            <li id="totask1">
                <a class="text-uppercase"
                   href="subject.add.php?id=<?php echo $_GET['id'] ?>&syllabus_id=<?php echo $_GET['syllabus_id'] ?>&task=1"><?php echo $title_schedule_plan; ?></a>
            </li>
            <li id="totask3">
                <a class="text-uppercase"
                   href="subject.add.php?id=<?php echo $_GET['id'] ?>&syllabus_id=<?php echo $_GET['syllabus_id'] ?>&task=3"><?php echo $title_coursebook_resource; ?></a>
            </li>
            </li>
        </ul>
    </div>
    <?php
    include 'syllabus_plan_form.php';
    include 'textbook_form.php';

}
?>