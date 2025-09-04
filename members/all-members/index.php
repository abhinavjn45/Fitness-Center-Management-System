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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>All Members | FitLads Youth Fitness Club</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="../../images/favicon.png">
    <!-- Pignose Calender -->
    <link href="../../plugins/pg-calendar/css/pignose.calendar.min.css" rel="stylesheet">
    <!-- Chartist -->
    <link rel="stylesheet" href="../../plugins/chartist/css/chartist.min.css">
    <link rel="stylesheet" href="../../plugins/chartist-plugin-tooltips/css/chartist-plugin-tooltip.css">
    <!-- Custom Stylesheet -->
    <link href="../../plugins/tables/css/datatable/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="../../css/style.css" rel="stylesheet">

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
                        <li class="breadcrumb-item"><a href="http://localhost/fitlads/members/all-members/">Members</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">All Members</a></li>
                    </ol>
                </div>
            </div>

            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">All Members</h4>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered zero-configuration">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Passport Photo</th>
                                                <th>Unique ID</th>
                                                <th>Full Name</th>
                                                <th>Gender</th>
                                                <th>Guardian Full Name</th>
                                                <th>Phone Number</th>
                                                <th>Membership Program / Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                $get_all_members = "SELECT * FROM members WHERE member_is_deleted = '0' ORDER BY member_fullname ASC";
                                                $run_all_members = mysqli_query($con, $get_all_members);
                                                $count_all_members = mysqli_num_rows($run_all_members);
                                                    if ($count_all_members <= 0) {
                                                        echo "<tr><td colspan='9'>No Data Available to Display!</td></tr>";
                                                    } else {
                                                        $i = "";
                                                        while ($row_all_members = mysqli_fetch_array($run_all_members)) {
                                                            $i++;
                                                            $member_photo = $row_all_members['member_passport_photo'];
                                                            $member_unique_id = $row_all_members['member_unique_id'];
                                                            $member_fullname = ucwords($row_all_members['member_fullname']);
                                                            $member_gender = $row_all_members['member_gender'];
                                                            $member_guardian_fullname = ucwords($row_all_members['guardian_fullname']);
                                                            $phone_number = $row_all_members['guardian_phone'];
                                                            $member_program = $row_all_members['member_program'];
                                                                $get_this_program = "SELECT * FROM programs WHERE program_id = '$member_program'";
                                                                $run_this_program = mysqli_query($con, $get_this_program);
                                                                $row_this_program = mysqli_fetch_array($run_this_program);
                                                                    $program_name = $row_this_program['program_name'];
                                                            $membership_status = $row_all_members['membership_status'];
                                                                if ($membership_status == 0) {
                                                                    $membership_status_display = "<span class='badge badge-sm badge-danger'>Inactive</span>";
                                                                } elseif ($membership_status == 1) {
                                                                    $membership_status_display = "<span class='badge badge-sm badge-success'>Active</span>";
                                                                } elseif ($membership_status == 2) {
                                                                    $membership_status_display = "<span class='badge badge-sm badge-warning'>Pending</span>";
                                                                }

                                                            echo "
                                                                <tr>
                                                                    <td>$i</td>
                                                                    <td><img src='../../images/passport-photos/members/$member_photo' class='img-circle' width='60px' height='60px'></td>
                                                                    <td>$member_unique_id</td>
                                                                    <td>$member_fullname</td>
                                                                    <td>$member_gender</td>
                                                                    <td>$member_guardian_fullname</td>
                                                                    <td>$phone_number</td>
                                                                    <td>$program_name / $membership_status_display</td>
                                                                    <td>
                                                                        <a href='../member-profile/?member_unique_id=$member_unique_id' class='btn btn-sm btn-primary'><i class='fa fa-eye'></i></a>
                                                                        <a href='../../includes/onchange/check-membership-status/?member_unique_id=$member_unique_id' class='btn btn-sm btn-secondary'><i class='fa fa-refresh'></i></a>
                                                                    </td>
                                                                </tr>
                                                            ";
                                                        }
                                                    }
                                            ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>#</th>
                                                <th>Passport Photo</th>
                                                <th>Unique ID</th>
                                                <th>Full Name</th>
                                                <th>Gender</th>
                                                <th>Guardian Full Name</th>
                                                <th>Phone Number</th>
                                                <th>Membership Program / Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </tfoot>
                                    </table>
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

    <script src="../../js/dashboard/dashboard-1.js"></script>

    <script src="../../plugins/tables/js/jquery.dataTables.min.js"></script>
    <script src="../../plugins/tables/js/datatable/dataTables.bootstrap4.min.js"></script>
    <script src="../../plugins/tables/js/datatable-init/datatable-basic.min.js"></script>

</body>

</html>
<?php } } } ?>