<?php
include "observation.processor.php";
$menu_array = array("../index.php", "observation_showlist.php");
$aut        = getAuthorised();
print_header(array($title_scots, $title_observation, _('Report')), 'sortable', $aut[1]);
$campus_id = $_REQUEST["campus_id"];

if (!empty($campus_id)) {
    $sql   = "select count(*) from observation_teacher where avg_ranking='1' and campus_id ='$campus_id' and status = 1";
    $star1 = $database->excute_query_get_one_result($sql);
    $sql   = "select count(*) from observation_teacher where avg_ranking='2' and campus_id ='$campus_id' and status = 1";
    $star2 = $database->excute_query_get_one_result($sql);
    $sql   = "select count(*) from observation_teacher where avg_ranking='3' and campus_id ='$campus_id' and status = 1";
    $star3 = $database->excute_query_get_one_result($sql);
    $sql   = "select count(*) from observation_teacher where avg_ranking='4' and campus_id ='$campus_id' and status = 1";
    $star4 = $database->excute_query_get_one_result($sql);
    $sql   = "select count(*) from observation_teacher where avg_ranking='5' and campus_id ='$campus_id' and status = 1";
    $star5 = $database->excute_query_get_one_result($sql);
} else {
    if ($checkPermissionConnectAllData) {
        $sql   = "select count(*) from observation_teacher where avg_ranking='1' and status = 1";
        $star1 = $database->excute_query_get_one_result($sql);
        $sql   = "select count(*) from observation_teacher where avg_ranking='2' and status = 1";
        $star2 = $database->excute_query_get_one_result($sql);
        $sql   = "select count(*) from observation_teacher where avg_ranking='3' and status = 1";
        $star3 = $database->excute_query_get_one_result($sql);
        $sql   = "select count(*) from observation_teacher where avg_ranking='4' and status = 1";
        $star4 = $database->excute_query_get_one_result($sql);
        $sql   = "select count(*) from observation_teacher where avg_ranking='5' and status = 1";
       $star5 = $database->excute_query_get_one_result($sql);
    }
}

echo $msg;
?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

    <style>
        .sortheader {
            color: white;
        }
    </style>
    <script type="text/javascript">


        function dosearch() {
            var form = document.group_filter;
            form.submit();
        }

    </script>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
        google.charts.load("current", {packages: ["corechart"]});
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data = google.visualization.arrayToDataTable([
                ['Task', 'Hours per Day'],
                ['5 star', <?php echo $star5;?>],
                ['4 star', <?php echo $star4;?>],
                ['3 star', <?php echo $star3;?>],
                ['2 star', <?php echo $star2;?>],
                ['1 star', <?php echo $star1;?>]
            ]);

            var options = {
                title: 'Teacher Qualilty Report',
                is3D: true,
            };

            var chart = new google.visualization.PieChart(document.getElementById('piechart_3d'));
            chart.draw(data, options);
        }
    </script>
    <center>
        <div class="title-title">
            <div class="icon">
                <ul>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 576 512" data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 576 512" data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li class="li-center">
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 576 512" data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 576 512" data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 576 512" data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                </ul>
            </div>
            <h2 class="title-primary">REPORT TEACHER OBSERVATION</h2>
        </div>


        <form method='get' name="group_filter" action='report.php' style="width: 95%">
            <div class="mt-5 mb-3 row">
                <?php
                $userLogin = $_SESSION['UserName'];
                if ($checkPermissionConnectAllData) {
                    $sql              = "SELECT a.id, a.campus_name FROM fu_campus a where a.is_deleted < 1 ";
                    $dataCampusOfUser = $database->excute_query_return_array_list($sql);
                } else {
                    $sql              = "SELECT a.id, a.campus_name FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.user_login='$userLogin' and a.is_deleted < 1 ";
                    $dataCampusOfUser = $database->excute_query_return_array_list($sql);
                }


                ?>
                <div class="col-sm-3">
                    <div class="row">
                        <label for="" class="col-sm-4 col-form-label">Campus: </label>
                        <div class="col-sm-8">
                            <?
                            echo "<select class='form-select' name='campus_id'  id='campus_id' onchange='dosearch();'><option value='0' selected=selected >Select</option>";
                            foreach ($dataCampusOfUser as $key => $campusOfUser) {
                                echo "<option value='" . $campusOfUser->id . "' " . ($_REQUEST['campus_id'] == $campusOfUser->id ? "selected=selected" : "") . ">" . $campusOfUser->campus_name . "</option>";
                            }
                            echo "</select>";
                            ?>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="id" id="id">
                <input type="hidden" name="action" id="action">
            </div>
        </form>
        <br/>
        <br/>
        <div id="piechart_3d" style="width: 900px; height: 500px;"></div>
    </center>

    </br>
    </br>
    </br>
<?php

print_footer();
?>