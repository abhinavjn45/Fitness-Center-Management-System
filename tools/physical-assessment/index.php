<?php 
    require_once '../../includes/config.php';
    require_once '../../includes/fpdf/fpdf.php';

    session_start();

    if (!isset($_SESSION['admin_unique_id'])) {
        header('Location: http://localhost/fitlads/user-auth/login/');
        exit;
    } else {
        $allowed_roles = [1, 2];
        $logged_admin_unique_id = $_SESSION['admin_unique_id'];

            $get_logged_admin_details = "SELECT * FROM admins WHERE admin_unique_id = '$logged_admin_unique_id' AND admin_status = '1'";
            $run_logged_admin_details = mysqli_query($con, $get_logged_admin_details);
            $count_logged_admin_details = mysqli_num_rows($run_logged_admin_details);
                if ($count_logged_admin_details <= 0) {
                    header('Location: http://localhost/fitlads/user-auth/logout/');
                    exit;
                } else {
                    $row_logged_admin_details = mysqli_fetch_array($run_logged_admin_details);
                        $logged_admin_role = $row_logged_admin_details['admin_role'];
                        $logged_admin_fullname = $row_logged_admin_details['admin_fullname'];
                        $logged_admin_profile_photo = $row_logged_admin_details['admin_passport_photo'];

                        if (!in_array($logged_admin_role, $allowed_roles)) {
                            header('Location: http://localhost/fitlads/error-pages/access-denied/');
                            exit;
                        } else {
                            $err_msg = "";
                            if (isset($_POST['save_assessment'])) {
                                $member_unique_id = $_POST['member_unique_id'];
                                $cardiorespiratory_fitness = $_POST['cardiorespiratory_fitness'];
                                $muscle_strength = $_POST['muscle_strength'];
                                $muscle_endurance = $_POST['muscle_endurance'];
                                $waist_circumference = $_POST['waist_circumference'];
                                $flexibility = $_POST['flexibility'];
                                $agility = $_POST['agility'];
                                $speed = $_POST['speed'];
                                $power = $_POST['power'];
                                $balance = $_POST['balance'];
                                $motor_skills = $_POST['motor_skills'];
                                $pacer_test = $_POST['pacer_test'];

                                $average_1 = number_format(($muscle_strength + $muscle_endurance + $power) / 3, 2);
                                $average_2 = number_format(($speed + $agility) / 2, 2);
                                $average_3 = number_format(($motor_skills + $balance) / 2, 2);
                                $average_4 = number_format(($cardiorespiratory_fitness + $pacer_test) / 2, 2);

                                $final_average = number_format(($average_1 + $average_2 + $average_3 + $average_4) / 4, 2);

                                $now = date('Y-m-d H:i:s');

                                $insert_assessment = "INSERT INTO `assessment_battery`(`assessment_id`, `assessment_for_member`, `cardiorespiratory_fitness`, `muscle_strength`, `muscle_endurance`, `waist_circumference`, `flexibility`, `agility`, `speed`, `power`, `balance`, `motor_skills`, `pacer_test`, `average_1`, `average_2`, `average_3`, `average_4`, `final_average`, `assessment_is_deleted`, `assessment_taken_by`, `assessment_taken_on`) VALUES (NULL,'$member_unique_id','$cardiorespiratory_fitness','$muscle_strength','$muscle_endurance','$waist_circumference','$flexibility','$agility','$speed','$power','$balance','$motor_skills','$pacer_test','$average_1','$average_2','$average_3','$average_4','$final_average','0','$logged_admin_unique_id',NOW())";
                                if ($run_insert_assessment = mysqli_query($con, $insert_assessment)) {
                                    echo "
                                        <script>
                                            alert('Final Assessment Score: $final_average');
                                            window.open('http://localhost/fitlads/tools/physical-assessment', '_self');
                                        </script>
                                    ";
                                } else {
                                    $err_msg = "
                                        <div class='alert alert-warning alert-dismissible fade show'>
                                            <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                <span aria-hidden='true'>×</span>
                                            </button>
                                            <strong>Oops!</strong> Something Went Wrong, Please Try Again!.
                                        </div>
                                    ";
                                }
                            }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Physical Assessment | FitLads Youth Fitness Club</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="../../images/favicon.png">
    <!-- Pignose Calender -->
    <link href="../../plugins/pg-calendar/css/pignose.calendar.min.css" rel="stylesheet">
    <!-- Chartist -->
    <link rel="stylesheet" href="../../plugins/chartist/css/chartist.min.css">
    <link rel="stylesheet" href="../../plugins/chartist-plugin-tooltips/css/chartist-plugin-tooltip.css">
    <!-- Custom Stylesheet -->
    <link href="../../css/style.css" rel="stylesheet">
    <link href="../../plugins/sweetalert/css/sweetalert.css" rel="stylesheet">

</head>

<body>

    <!-- Preloader Starts Here -->
    <?php 
        require_once '../../includes/elements/preloader.php';
    ?>
    <!-- Preloader Ends Here -->

    
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!-- Navbar Header Starts Here -->
            <?php 
                require_once '../../includes/elements/nav_header.php';
            ?>
        <!-- Navbar Header Ends Here -->

        <!-- Header Starts Here -->
            <?php 
                require_once '../../includes/elements/header.php';
            ?>
        <!-- Header Ends Here -->

        <!-- Sidebar Starts Here -->
            <?php 
                require_once '../../includes/elements/sidebar.php';
            ?>
        <!-- Sidebar Ends Here -->

        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">

            <div class="row page-titles mx-0">
                <div class="col p-md-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="http://localhost/fitlads/">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Other Tools</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Physical Assessment</a></li>
                    </ol>
                </div>
            </div>

            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Physical Assessment</h4>
                                <p class="text-muted m-b-15 f-s-12">Fields with <span class="text-danger">*</span> are required.</p>
                                <div class="basic-form">
                                    <?php echo $err_msg; ?>
                                    <form method="post">
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label for="member_unique_id">Member: <span class="text-danger">*</span></label>
                                                <select name="member_unique_id" id="member_unique_id" class="form-control" required>
                                                    <?php
                                                        $get_all_members = "SELECT * FROM members WHERE membership_status = '1' AND member_is_deleted = '0' ORDER BY member_fullname, member_unique_id ASC";
                                                        $run_all_members = mysqli_query($con, $get_all_members);
                                                        $count_all_members = mysqli_num_rows($run_all_members);
                                                            if ($count_all_members <= 0) {
                                                                echo "<option disabled selected>No Member Available!</option>";
                                                            } else {
                                                                echo "<option disabled selected>Select Member</option>";
                                                                while ($row_all_members = mysqli_fetch_array($run_all_members)) {
                                                                    $member_unique_id = $row_all_members['member_unique_id'];
                                                                    $member_fullname = $row_all_members['member_fullname'];

                                                                    echo "<option value='$member_unique_id'>$member_fullname ($member_unique_id)</option>";
                                                                }
                                                            }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="cardiorespiratory_fitness">Cardiorespiratory Fitness: <span class="text-danger">*</span></label>
                                                <select name="cardiorespiratory_fitness" id="cardiorespiratory_fitness" class="form-control" required>
                                                    <option disabled selected>Give Scores</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="8">8</option>
                                                    <option value="9">9</option>
                                                    <option value="10">10</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="muscle_strength">Muscle Strength: <span class="text-danger">*</span></label>
                                                <select name="muscle_strength" id="muscle_strength" class="form-control" required>
                                                    <option disabled selected>Give Scores</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="8">8</option>
                                                    <option value="9">9</option>
                                                    <option value="10">10</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="muscle_endurance">Muscle Endurance: <span class="text-danger">*</span></label>
                                                <select name="muscle_endurance" id="muscle_endurance" class="form-control" required>
                                                    <option disabled selected>Give Scores</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="8">8</option>
                                                    <option value="9">9</option>
                                                    <option value="10">10</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="waist_circumference">Waist Circumference: <span class="text-danger">*</span></label>
                                                <input type="text" name="waist_circumference" id="waist_circumference" class="form-control" placeholder="Enter Waist Circumference" required>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="flexibility">Flexibility: <span class="text-danger">*</span></label>
                                                <select name="flexibility" id="flexibility" class="form-control" required>
                                                    <option disabled selected>Give Scores</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="8">8</option>
                                                    <option value="9">9</option>
                                                    <option value="10">10</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="agility">Agility: <span class="text-danger">*</span></label>
                                                <select name="agility" id="agility" class="form-control" required>
                                                    <option disabled selected>Give Scores</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="8">8</option>
                                                    <option value="9">9</option>
                                                    <option value="10">10</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="speed">Speed: <span class="text-danger">*</span></label>
                                                <select name="speed" id="speed" class="form-control" required>
                                                    <option disabled selected>Give Scores</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="8">8</option>
                                                    <option value="9">9</option>
                                                    <option value="10">10</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="power">Power: <span class="text-danger">*</span></label>
                                                <select name="power" id="power" class="form-control" required>
                                                    <option disabled selected>Give Scores</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="8">8</option>
                                                    <option value="9">9</option>
                                                    <option value="10">10</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="balance">Balance: <span class="text-danger">*</span></label>
                                                <select name="balance" id="balance" class="form-control" required>
                                                    <option disabled selected>Give Scores</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="8">8</option>
                                                    <option value="9">9</option>
                                                    <option value="10">10</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="motor_skills">Motor Skills: <span class="text-danger">*</span></label>
                                                <select name="motor_skills" id="motor_skills" class="form-control" required>
                                                    <option disabled selected>Give Scores</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="8">8</option>
                                                    <option value="9">9</option>
                                                    <option value="10">10</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="pacer_test">FitLdas Pacer Test: <span class="text-danger">*</span></label>
                                                <select name="pacer_test" id="pacer_test" class="form-control" required>
                                                    <option disabled selected>Give Scores</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="8">8</option>
                                                    <option value="9">9</option>
                                                    <option value="10">10</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <input type="submit" value="Save Assessment" class="btn btn-primary btn-block" name="save_assessment" id="save_assessment">
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #/ container -->
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
        
        
        <!--**********************************
            Footer start
        ***********************************-->
        <div class="footer">
            <div class="copyright">
                <p>Copyright &copy; Designed & Developed by <a href="https://themeforest.net/user/quixlab">Quixlab</a> 2018</p>
            </div>
        </div>
        <!--**********************************
            Footer end
        ***********************************-->
    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!--**********************************
        Scripts
    ***********************************-->
    <script src="../../plugins/common/common.min.js"></script>
    <script src="../../js/custom.min.js"></script>
    <script src="../../js/settings.js"></script>
    <script src="../../js/gleek.js"></script>
    <script src="../../js/styleSwitcher.js"></script>

    <!-- Chartjs -->
    <script src="../../plugins/chart.js/Chart.bundle.min.js"></script>
    <!-- Circle progress -->
    <script src="../../plugins/circle-progress/circle-progress.min.js"></script>
    <!-- Datamap -->
    <script src="../../plugins/d3v3/index.js"></script>
    <script src="../../plugins/topojson/topojson.min.js"></script>
    <script src="../../plugins/datamaps/datamaps.world.min.js"></script>
    <!-- Morrisjs -->
    <script src="../../plugins/raphael/raphael.min.js"></script>
    <script src="../../plugins/morris/morris.min.js"></script>
    <!-- Pignose Calender -->
    <script src="../../plugins/moment/moment.min.js"></script>
    <script src="../../plugins/pg-calendar/js/pignose.calendar.min.js"></script>
    <!-- ChartistJS -->
    <script src="../../plugins/chartist/js/chartist.min.js"></script>
    <script src="../../plugins/chartist-plugin-tooltips/js/chartist-plugin-tooltip.min.js"></script>

    <script src="../../plugins/sweetalert/js/sweetalert.min.js"></script>
    <script src="../../plugins/sweetalert/js/sweetalert.init.js"></script>

    <script src="../../js/dashboard/dashboard-1.js"></script>

</body>

</html>
<?php } } } ?>