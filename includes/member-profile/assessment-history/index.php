<h5 class="card-title">Assessment History</h5>
<p class="card-text">All the previous Assessment Scores of the member are here!</p>

<ul class="nav nav-pills mb-3">
    <li class="nav-item"><a href="#chart-view" class="nav-link active" data-toggle="tab" aria-expanded="false">Chart View</a>
    </li>
    <li class="nav-item"><a href="#list-view" class="nav-link" data-toggle="tab" aria-expanded="false">List View</a>
    </li>
</ul>

<div class="tab-content br-n pn">
    <div id="chart-view" class="tab-pane active">
        <div id="morris-area-chart"></div>
    </div>
    <div id="list-view" class="tab-pane">
        <div class="table-responsive">
            <table class="table table-striped table-bordered zero-configuration">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Assessment Score</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $i = "";
                        $get_assessments = "SELECT * FROM assessment_battery WHERE assessment_for_member = '$member_unique_id' AND assessment_is_deleted = '0' ORDER BY assessment_taken_on ASC";
                        $run_assessments = mysqli_query($con, $get_assessments);
                        $count_assessments = mysqli_num_rows($run_assessments);
                            if ($count_assessments >= 1) {
                                while ($row_assessments = mysqli_fetch_array($run_assessments)) {
                                    $i++;
                                    $assessment_id = $row_assessments['assessment_id'];
                                    $cardiorespiratory_fitness = $row_assessments['cardiorespiratory_fitness'];
                                    $muscle_strength = $row_assessments['muscle_strength'];
                                    $muscle_endurance = $row_assessments['muscle_endurance'];
                                    $waist_circumference = $row_assessments['waist_circumference'];
                                    $flexibility = $row_assessments['flexibility'];
                                    $agility = $row_assessments['agility'];
                                    $speed = $row_assessments['speed'];
                                    $power = $row_assessments['power'];
                                    $balance = $row_assessments['balance'];
                                    $motor_skills = $row_assessments['motor_skills'];
                                    $pacer_test = $row_assessments['pacer_test'];
                                    $average_1 = $row_assessments['average_1'];
                                    $average_2 = $row_assessments['average_2'];
                                    $average_3 = $row_assessments['average_3'];
                                    $average_4 = $row_assessments['average_4'];
                                    $final_average = $row_assessments['final_average'];
                                    $assessment_taken_on = $row_assessments['assessment_taken_on'];
                                        $assessment_taken_on_display = date('d M, Y', strtotime($assessment_taken_on));

                                    echo "
                                        <tr>
                                            <td>$i</td>
                                            <td>$assessment_taken_on_display</td>
                                            <td>$final_average</td>
                                        </tr>
                                    ";

                                    $send_data[] = [
                                        "date" => date('d-m-Y', strtotime($assessment_taken_on)),
                                        "average1" => $average_1,
                                        "average2" => $average_2,
                                        "average3" => $average_3,
                                        "average4" => $average_4,
                                        "finalAverage" => $final_average
                                    ];
                                }
                                $json_send_data = json_encode($send_data);
                            } else {
                                echo "<tr><td colspan='3'>No Data Available to Display!</td></tr>";
                            }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Assessment Score</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>