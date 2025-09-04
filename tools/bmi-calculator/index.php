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
                            if (isset($_POST['calculate_bmi'])) {
                                $member_unique_id = $_POST['member_unique_id'];
                                $member_weight = $_POST['member_weight'];
                                $member_height = $_POST['member_height'];

                                $height_in_meters = $member_height / 100;
                                $calculated_bmi = number_format($member_weight / ($height_in_meters * $height_in_meters), 2);

                                $now = date('Y-m-d H:i:s');

                                $insert_bmi = "INSERT INTO `bmi_history`(`bmi_history_id`, `bmi_for_member`, `bmi_weight`, `bmi_height`, `calculated_bmi`, `bmi_status`, `bmi_is_deleted`, `bmi_calculated_by`, `bmi_calculated_on`) VALUES (NULL,'$member_unique_id','$member_weight','$member_height','$calculated_bmi','1','0','$logged_admin_unique_id','$now')";
                                if ($run_insert_bmi = mysqli_query($con, $insert_bmi)) {
                                    echo "
                                        <script>
                                            alert('Calculated BMI: $calculated_bmi kg/m2');
                                            window.open('http://localhost/fitlads/tools/bmi-calculator', '_self');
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
    <title>BMI Calculator | FitLads Youth Fitness Club</title>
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
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">BMI Calculator</a></li>
                    </ol>
                </div>
            </div>

            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Calculate BMI</h4>
                                <p class="text-muted m-b-15 f-s-12">Fields with <span class="text-danger">*</span> are required.</p>
                                <div class="basic-form">
                                    <?php echo $err_msg; ?>
                                    <form method="post">
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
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
                                                <label for="member_weight">Weight (in KGs): <span class="text-danger">*</span></label>
                                                <input type="number" step="0.1" name="member_weight" id="member_weight" class="form-control" required>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="member_height">Height (in CMs): <span class="text-danger">*</span></label>
                                                <input type="number" step="1" name="member_height" id="member_height" class="form-control" required>
                                            </div>
                                        </div>
                                        
                                        <input type="submit" value="Calculate" class="btn btn-primary btn-block" name="calculate_bmi" id="calculate_bmi">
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