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
                            if (!isset($_GET['member_unique_id'])) {
                                header('Location: http://localhost/fitlads/members/all-members/');
                                exit;
                            } else {
                                $member_unique_id = $_GET['member_unique_id'];
                                if (isset($_GET['view'])) {
                                    $view = $_GET['view'];
                                } else { 
                                    $view = "";
                                }
                                $get_member_details = "SELECT * FROM members WHERE member_unique_id = '$member_unique_id' AND member_is_deleted = '0'";
                                $run_member_details = mysqli_query($con, $get_member_details);
                                $count_member_details = mysqli_num_rows($run_member_details);
                                    if ($count_member_details <= 0) {
                                        header('Location: http://localhost/fitlads/members/all-members/');
                                        exit;
                                    } else {
                                        $err_msg = "";
                                        $row_member_details = mysqli_fetch_array($run_member_details);
                                            $member_id = $row_member_details['member_id'];
                                            $member_fullname = ucwords($row_member_details['member_fullname']);
                                            $member_passport_photo = $row_member_details['member_passport_photo'];
                                            $member_gender = $row_member_details['member_gender'];
                                            
                                            $member_dob = date('d-m-Y', strtotime($row_member_details['member_date_of_birth']));
                                                $birth = new DateTime($row_member_details['member_date_of_birth']);
                                                $today = new DateTime();
                                                $age = $birth->diff($today)->y;
                                            $member_current_school = ucwords($row_member_details['member_current_school']);
                                            $member_current_class = ucwords($row_member_details['member_current_class']);

                                            if (!empty($row_member_details['member_involved_in_sports'])) {
                                                $member_sports = ucwords($row_member_details['member_involved_in_sports']);
                                            } else {
                                                $member_sports = "N/A";
                                            }
                                            
                                            $member_permanent_address = ucwords($row_member_details['member_permanent_address']);
                                            $member_id_proof = $row_member_details['member_id_proof'];
                                            $guardian_fullname = ucwords($row_member_details['guardian_fullname']);
                                            $guardian_email = strtolower($row_member_details['guardian_email']);
                                            $guardian_phone = $row_member_details['guardian_phone'];
                                            $guardian_relation = $row_member_details['guardian_legal_relation_with_member'];
                                            $guardian_occupation = ucwords($row_member_details['guardian_occupation']);
                                            $guardian_permanent_address = ucwords($row_member_details['guardian_permanent_address']);
                                            $guardian_passport_photo = $row_member_details['guardian_passport_photo'];
                                            $guardian_id_proof = $row_member_details['guardian_id_proof'];
                                            $emergency_1_fullname = ucwords($row_member_details['emergency_1_fullname']);
                                            $emergency_1_phone = $row_member_details['emergency_1_phone'];
                                            $emergency_1_relation = $row_member_details['emergency_1_relation_with_member'];
                                            $emergency_1_id_proof = $row_member_details['emergency_1_id_proof'];
                                            $emergency_2_fullname = ucwords($row_member_details['emergency_2_fullname']);
                                            $emergency_2_phone = $row_member_details['emergency_2_phone'];
                                            $emergency_2_relation = $row_member_details['emergency_2_relation_with_member'];
                                            $emergency_2_id_proof = $row_member_details['emergency_2_id_proof'];
                                            $initial_weight = $row_member_details['initial_weight'];
                                            $initial_height = $row_member_details['initial_height'];
                                            $initial_bmi = $row_member_details['initial_bmi'];

                                            $get_current_bmi = "SELECT * FROM bmi_history WHERE bmi_for_member = '$member_unique_id' ORDER BY bmi_history_id DESC LIMIT 0,1";
                                            $run_current_bmi = mysqli_query($con, $get_current_bmi);
                                            $count_current_bmi = mysqli_num_rows($run_current_bmi);
                                                if ($count_current_bmi <= 0) {
                                                    $current_weight = $initial_weight;
                                                    $current_height = $initial_height;
                                                    $current_bmi = $initial_bmi;
                                                } else {
                                                    $row_current_bmi = mysqli_fetch_array($run_current_bmi);
                                                        $current_weight = $row_current_bmi['bmi_weight'];
                                                        $current_height = $row_current_bmi['bmi_height'];
                                                        $current_bmi = $row_current_bmi['calculated_bmi'];
                                                }

                                            if (!empty($row_member_details['member_allergies'])) {
                                                $allergies = ucwords($row_member_details['member_allergies']);
                                            } else {
                                                $allergies = "N/A";
                                            }

                                            if (!empty($row_member_details['member_existing_health_issues'])) {
                                                $existing_health_issues = ucwords($row_member_details['member_existing_health_issues']);
                                            } else {
                                                $existing_health_issues = "N/A";
                                            }

                                            if (!empty($row_member_details['member_physical_limitations'])) {
                                                $physical_limitations = ucwords($row_member_details['member_physical_limitations']);
                                            } else {
                                                $physical_limitations = "N/A";
                                            }

                                            if (!empty($row_member_details['member_current_medications'])) {
                                                $medications = ucwords($row_member_details['member_current_medications']);
                                            } else {
                                                $medications = "N/A";
                                            }

                                            $membership_program = $row_member_details['member_program'];
                                                $get_program_details = "SELECT * FROM programs WHERE program_id = '$membership_program'";
                                                $run_program_details = mysqli_query($con, $get_program_details);
                                                $row_program_details = mysqli_fetch_array($run_program_details);
                                                    $program_name = $row_program_details['program_name'];

                                            $membership_status = $row_member_details['membership_status'];
                                                if ($membership_status == 0) {
                                                    $membership_status_display = "<span class='badge badge-sm badge-danger'>Inactive</span>";
                                                } elseif ($membership_status == 1) {
                                                    $membership_status_display = "<span class='badge badge-sm badge-success'>Active</span>";
                                                } elseif ($membership_status == 2) {
                                                    $membership_status_display = "<span class='badge badge-sm badge-warning'>Pending</span>";
                                                }

                                            $membership_start_date = date('d M, Y', strtotime($row_member_details['membership_start_date']));
                                            $membership_end_date = date('d M, Y', strtotime($row_member_details['membership_end_date']));
                                            $member_added_on = date('d M, Y h:i A', strtotime($row_member_details['member_added_on']));

                                            if (isset($_POST['edit_details'])) {
                                                $edit_member_fullname = $_POST['edit_member_fullname'];
                                                $edit_member_gender = $_POST['edit_member_gender'];
                                                $edit_member_dob = $_POST['edit_member_dob'];
                                                $edit_current_school = $_POST['edit_member_current_school'];
                                                $edit_current_class = $_POST['edit_member_current_class'];
                                                $edit_member_current_sports = $_POST['edit_member_current_sports'];
                                                $edit_member_permanent_address = $_POST['edit_member_permanent_address'];

                                                $edit_guardian_fullname = $_POST['edit_guardian_fullname'];
                                                $edit_guardian_phone = $_POST['edit_guardian_phone'];
                                                $edit_relation_with_member = $_POST['edit_relation_with_member'];
                                                $edit_guardian_occupation = $_POST['edit_guardian_occupation'];
                                                $edit_guardian_permanent_address = $_POST['edit_guardian_permanent_address'];

                                                $edit_emergency_1_fullname = $_POST['edit_emergency_1_fullname'];
                                                $edit_emergency_1_phone = $_POST['edit_emergency_1_phone'];
                                                $edit_emergency_1_relation_with_member = $_POST['edit_emergency_1_relation_with_member'];

                                                $edit_emergency_2_fullname = $_POST['edit_emergency_2_fullname'];
                                                $edit_emergency_2_phone = $_POST['edit_emergency_2_phone'];
                                                $edit_emergency_2_relation_with_member = $_POST['edit_emergency_2_relation_with_member'];

                                                $edit_member_allergies = $_POST['edit_member_allergies'];
                                                $edit_existing_health_issues = $_POST['edit_existing_health_issues'];
                                                $edit_physical_limitations = $_POST['edit_physical_limitations'];
                                                $edit_medications = $_POST['edit_medications'];

                                                $now = date('Y-m-d H:i:s');

                                                $update_member_details = "UPDATE `members` SET `member_fullname`='$edit_member_fullname',`member_gender`='$edit_member_gender',`member_date_of_birth`='$edit_member_dob',`member_current_school`='$edit_current_school',`member_current_class`='$edit_current_class',`member_involved_in_sports`='$edit_member_current_sports',`member_permanent_address`='$edit_member_permanent_address',`guardian_fullname`='$edit_guardian_fullname',`guardian_phone`='$edit_guardian_phone',`guardian_legal_relation_with_member`='$edit_relation_with_member',`guardian_permanent_address`='$edit_guardian_permanent_address',`guardian_occupation`='$edit_guardian_occupation',`emergency_1_fullname`='$edit_emergency_1_fullname',`emergency_1_phone`='$edit_emergency_1_phone',`emergency_1_relation_with_member`='$edit_emergency_1_relation_with_member',`emergency_2_fullname`='$emergency_2_fullname',`emergency_2_phone`='$emergency_2_phone',`emergency_2_relation_with_member`='$emergency_2_relation',`member_allergies`='$edit_member_allergies',`member_existing_health_issues`='$edit_existing_health_issues',`member_physical_limitations`='$edit_physical_limitations',`member_current_medications`='$edit_medications',`member_updated_on`='$now' WHERE member_unique_id = '$member_unique_id'";
                                                if ($run_update_member_details = mysqli_query($con, $update_member_details)) {
                                                    echo "
                                                        <script>
                                                            alert('Changes Saved Successfully!');
                                                            window.open('http://localhost/fitlads/members/member-profile/?member_unique_id=$member_unique_id', '_self');
                                                        </script>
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
    <title><?php echo $member_fullname . "'s"; ?> Profile | FitLads Youth Fitness Club</title>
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
                        <li class="breadcrumb-item"><a href="http://localhost/fitlads/members/all-members/">All Members</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)"><?php echo $member_fullname . "'s"; ?> Profile</a></li>
                    </ol>
                </div>
            </div>

            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-4 col-xl-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="media align-items-center mb-4">
                                    <img class="mr-3" src="../../images/passport-photos/members/<?php echo $member_passport_photo; ?>" width="100%" height="100px" alt="">
                                </div>
                                <h5 class="card-title text-center"><?php echo $member_fullname; ?></h5>
                                <p class="card-text text-center"><?php echo $member_unique_id; ?></p>
                                
                                <div class="basic-list-group" style="margin: 0; padding: 0;">
                                    <div class="list-group">
                                        <a href="http://localhost/fitlads/members/member-profile/?member_unique_id=<?php echo $member_unique_id; ?>" class="list-group-item list-group-item-action <?php if (!isset($_GET['view'])) {echo "active";} ?>">Member Details</a>
                                        <a href="http://localhost/fitlads/members/member-profile/?member_unique_id=<?php echo $member_unique_id; ?>&view=payment-history" class="list-group-item list-group-item-action <?php if ($view == 'payment-history') {echo "active";} ?>">Payment History</a>
                                        <a href="http://localhost/fitlads/members/member-profile/?member_unique_id=<?php echo $member_unique_id; ?>&view=bmi-history" class="list-group-item list-group-item-action <?php if ($view == 'bmi-history') {echo "active";} ?>">BMI History</a>
                                        <a href="http://localhost/fitlads/members/member-profile/?member_unique_id=<?php echo $member_unique_id; ?>&view=assessment-history" class="list-group-item list-group-item-action <?php if ($view == 'assessment-history') {echo "active";} ?>">Assessment History</a>
                                        <a href="http://localhost/fitlads/members/member-profile/?member_unique_id=<?php echo $member_unique_id; ?>&view=edit-details" class="list-group-item list-group-item-action <?php if ($view == 'edit-details') {echo "active";} ?>">Edit Details</a>
                                        <a href="http://localhost/fitlads/members/member-profile/?member_unique_id=<?php echo $member_unique_id; ?>&view=change-password" class="list-group-item list-group-item-action <?php if ($view == 'change-password') {echo "active";} ?>">Change Password</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8 col-xl-9">
                        <div class="card">
                            <div class="card-body">
                                <?php 
                                    if (!isset($_GET['view'])) {
                                        require_once '../../includes/member-profile/details/index.php';
                                    }

                                    if ($view == 'payment-history') {
                                        require_once '../../includes/member-profile/payment-history/index.php';
                                    }

                                    if ($view == 'edit-details') {
                                        require_once '../../includes/member-profile/edit-details/index.php';
                                    }

                                    if ($view == 'bmi-history') {
                                        require_once '../../includes/member-profile/bmi-history/index.php';
                                    }

                                    if ($view == 'assessment-history') {
                                        require_once '../../includes/member-profile/assessment-history/index.php';
                                    }
                                ?>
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

    <?php
        if ($view == 'bmi-history') {
            echo "
                <script>
                    // Dashboard 1 Morris-chart
                    $(function () {
                        'use strict';

                        var chartData = $json_send_data;

                        Morris.Area({
                            element: 'morris-area-chart',
                            data: chartData,
                            xkey: 'date',
                            ykeys: ['averageMin', 'bmi', 'averageMax'],
                            labels: ['Healthy Minimum', 'Actual BMI', 'Healthy Maximum'],
                            pointSize: 5,
                            fillOpacity: 0,
                            pointStrokeColors: ['#ff0000', '#4d7cff', '#00ff00'],
                            behaveLikeLine: true,
                            gridLineColor: 'transparent',
                            lineWidth: 3,
                            hideHover: 'auto',
                            lineColors: ['#ff0000', '#4d7cff', '#00ff00'],
                            resize: true,
                            parseTime: false
                        });
                    });
                </script>
            ";
        }

        if ($view == 'assessment-history') {
            echo "
                <script>
                    // Dashboard 1 Morris-chart
                    $(function () {
                        'use strict';

                        var chartData = $json_send_data;

                        Morris.Area({
                            element: 'morris-area-chart',
                            data: chartData,
                            xkey: 'date',
                            ykeys: ['average1', 'average2', 'average3', 'average4', 'finalAverage'],
                            labels: ['Average 1', 'Average 2', 'Average 3', 'Average 4', 'Assessment Score'],
                            pointSize: 5,
                            fillOpacity: 0,
                            pointStrokeColors: ['#FF5733', '#33FF57', '#3357FF', '#4d7cff', '#00ff00'],
                            behaveLikeLine: true,
                            gridLineColor: 'transparent',
                            lineWidth: 3,
                            hideHover: 'auto',
                            lineColors: ['#FF5733', '#33FF57', '#3357FF', '#4d7cff', '#00ff00'],
                            resize: true,
                            parseTime: false
                        });
                    });
                </script>
            ";
        }
    ?>

</body>

</html>
<?php } } } } } ?>