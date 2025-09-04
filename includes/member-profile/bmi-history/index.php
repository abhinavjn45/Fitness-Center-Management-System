<h5 class="card-title">BMI History</h5>
<p class="card-text">All the previous BMI Tests of the member are here!</p>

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
                        <th>Weight</th>
                        <th>Height</th>
                        <th>BMI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $i = "";
                        $get_first_bmi = "SELECT * FROM members WHERE member_unique_id = '$member_unique_id'";
                        $run_first_bmi = mysqli_query($con, $get_first_bmi);
                        $row_first_bmi = mysqli_fetch_array($run_first_bmi);
                            $i++;
                            $first_date = $row_first_bmi['member_added_on'];
                                $first_date_display = date('d M, Y', strtotime($first_date));
                            $first_weight = $row_first_bmi['initial_weight'];
                            $first_height = $row_first_bmi['initial_height'];
                            $first_bmi = $row_first_bmi['initial_bmi'];

                                $first_date_obj = new DateTime($first_date);
                                $first_age = $birth->diff($first_date_obj)->y;

                                $first_min_max = "SELECT * FROM average_bmi WHERE bmi_age = '$first_age'";
                                $run_first_min_max = mysqli_query($con, $first_min_max);
                                $row_first_min_max = mysqli_fetch_array($run_first_min_max);
                                    if ($member_gender == 'Male') {
                                        $first_min = $row_first_min_max['male_min'];
                                        $first_max = $row_first_min_max['male_max'];
                                    } elseif ($member_gender == 'Female') {
                                        $first_min = $row_first_min_max['female_min'];
                                        $first_max = $row_first_min_max['female_max'];
                                    }

                            echo "
                                <tr>
                                    <td>$i</td>
                                    <td>$first_date_display</td>
                                    <td>$first_weight kg</td>
                                    <td>$first_height cm</td>
                                    <td>$first_bmi kg/m<sup>2</sup></td>
                            ";
                            
                            $send_data[] = [
                                "date" => date('d-m-Y', strtotime($first_date)),
                                "averageMin" => $first_min,
                                "bmi" => $first_bmi,
                                "averageMax" => $first_max
                            ];


                        $get_all_bmis = "SELECT * FROM bmi_history WHERE bmi_for_member = '$member_unique_id' ORDER by bmi_calculated_on ASC";
                        $run_all_bmis = mysqli_query($con, $get_all_bmis);
                        $count_all_bmis = mysqli_num_rows($run_all_bmis);
                            if ($count_all_bmis >= 1) {
                                while ($row_all_bmis = mysqli_fetch_array($run_all_bmis)) {
                                    $i++;
                                    $calculated_date = $row_all_bmis['bmi_calculated_on'];
                                        $calculated_date_display = date('d M, Y', strtotime($calculated_date));
                                    $bmi_weight = $row_all_bmis['bmi_weight'];
                                    $bmi_height = $row_all_bmis['bmi_height'];
                                    $calculated_bmi = $row_all_bmis['calculated_bmi'];
                                        $calculated_date_obj = new DateTime($calculated_date);

                                        $age_on_date = $birth->diff($calculated_date_obj)->y;

                                        $get_average_min_max = "SELECT * FROM average_bmi WHERE bmi_age = '$age_on_date'";
                                        $run_average_min_max = mysqli_query($con, $get_average_min_max);
                                        $row_average_min_max = mysqli_fetch_array($run_average_min_max);
                                            if ($member_gender == 'Male') {
                                                $min_bmi = $row_average_min_max['male_min'];
                                                $max_bmi = $row_average_min_max['male_max'];
                                            } elseif ($member_gender == 'Female') {
                                                $min_bmi = $row_average_min_max['female_min'];
                                                $max_bmi = $row_average_min_max['female_max'];
                                            }

                                    echo "
                                        <tr>
                                            <td>$i</td>
                                            <td>$calculated_date_display</td>
                                            <td>$bmi_weight kg</td>
                                            <td>$bmi_height cm</td>
                                            <td>$calculated_bmi kg/m<sup>2</sup></td>
                                        </tr>
                                    ";

                                    array_push($send_data, ["date" => date('d-m-Y', strtotime($calculated_date)), "averageMin" => $min_bmi, "bmi" => $calculated_bmi, "averageMax" => $max_bmi]);
                                }
                            }

                            $json_send_data = json_encode($send_data);
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Weight</th>
                        <th>Height</th>
                        <th>BMI</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>