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
                            if (isset($_POST['add_member'])) {
                                $member_fullname = mysqli_real_escape_string($con, ucwords($_POST['member_fullname']));
                                $member_gender = $_POST['member_gender'];
                                $member_dob = $_POST['member_dob'];
                                    $member_dob_reg_form = date('d-m-Y', strtotime($member_dob));
                                $member_permanent_address = mysqli_real_escape_string($con, ucwords($_POST['member_permanent_address']));
                                $member_current_school = mysqli_real_escape_string($con, ucwords($_POST['member_current_school']));
                                $member_current_class = ucwords($_POST['member_current_class']);
                                $member_current_sports = mysqli_real_escape_string($con, ucwords($_POST['member_current_sports']));

                                $guardian_fullname = mysqli_real_escape_string($con, ucwords($_POST['guardian_fullname']));
                                $relation_with_member = $_POST['relation_with_member'];
                                $guardian_phone = $_POST['guardian_phone'];
                                $guardian_permanent_address = mysqli_real_escape_string($con, ucwords($_POST['guardian_permanent_address']));
                                $guardian_email = strtolower($_POST['guardian_email']);
                                $guardian_occupation = mysqli_real_escape_string($con, ucwords($_POST['guardian_occupation']));
                                
                                $emergency_1_fullname = mysqli_real_escape_string($con, ucwords($_POST['emergency_1_fullname']));
                                $emergency_1_phone = $_POST['emergency_1_phone'];
                                $emergency_1_relation_with_member = $_POST['emergency_1_relation_with_member'];
                                $emergency_2_fullname = mysqli_real_escape_string($con, ucwords($_POST['emergency_2_fullname']));
                                $emergency_2_phone = $_POST['emergency_2_phone'];
                                $emergency_2_relation_with_member = $_POST['emergency_2_relation_with_member'];

                                $member_weight = $_POST['member_weight'];
                                $member_height = $_POST['member_height'];
                                $member_allergies = mysqli_real_escape_string($con, ucwords($_POST['member_allergies']));
                                $member_existing_health_issues = mysqli_real_escape_string($con, ucwords($_POST['member_existing_health_issues']));
                                $member_physical_limitations = mysqli_real_escape_string($con, ucwords($_POST['member_physical_limitations']));
                                $member_current_medications = mysqli_real_escape_string($con, ucwords($_POST['member_current_medications']));

                                $member_membership_program = $_POST['member_membership_program'];
                                    $get_program_details = "SELECT * FROM programs WHERE program_id = '$member_membership_program'";
                                    $run_program_details = mysqli_query($con, $get_program_details);
                                    $row_program_details = mysqli_fetch_array($run_program_details);
                                        $selected_program_name = $row_program_details['program_name'];
                                        $selected_program_fees = $row_program_details['program_fees'];
                                $membership_start_date = $_POST['membership_start_date'];
                                $membership_duration = $_POST['membership_duration'];

                                $check_member_already = "SELECT * FROM members WHERE member_fullname = '$member_fullname' AND guardian_email = '$guardian_email'";
                                $run_check_member_already = mysqli_query($con, $check_member_already);
                                $count_check_member_already = mysqli_num_rows($run_check_member_already);
                                    if ($count_check_member_already <= 0) {
                                        $get_last_unique_id = "SELECT * FROM members ORDER BY member_id DESC LIMIT 0,1";
                                        $run_last_unique_id = mysqli_query($con, $get_last_unique_id);
                                        $count_last_unique_id = mysqli_num_rows($run_last_unique_id);
                                            if ($count_last_unique_id <= 0) {
                                                $new_member_unique_id = "FIT" . date('y') . "20001";
                                            } else {
                                                $row_last_unique_id = mysqli_fetch_array($run_last_unique_id);
                                                    $last_unique_id = $row_last_unique_id['member_unique_id'];
                                                    $last_unique_id_substr = (int) substr($last_unique_id, -4);
                                                    $formatter_unique_id = sprintf("%04d", $last_unique_id_substr);
                                                    $new_member_unique_id = "FIT" . date('y') . "2" . sprintf("%04d", $formatter_unique_id+1);
                                            }

                                        $actual_password = bin2hex(random_bytes(8));
                                        $login_password = password_hash($actual_password ,PASSWORD_DEFAULT);

                                        // To Calculate BMI
                                        $height_in_meters = $member_height / 100;
                                        $initial_bmi = number_format($member_weight / ($height_in_meters * $height_in_meters), 2);

                                        // To Calculate Membership End Date
                                        $membership_end_date = date('Y-m-d', strtotime($membership_start_date . ' +' . $membership_duration . ' months'));
                                        
                                        $now = date('Y-m-d H:i:s');

                                        $add_new_member = "INSERT INTO `members`(`member_id`, `member_unique_id`, `member_fullname`, `member_gender`, `member_date_of_birth`, `member_current_school`, `member_current_class`, `member_involved_in_sports`, `member_permanent_address`, `member_id_proof`, `member_passport_photo`, `guardian_fullname`, `guardian_email`, `guardian_phone`, `login_password`, `guardian_legal_relation_with_member`, `guardian_permanent_address`, `guardian_occupation`, `guardian_id_proof`, `guardian_passport_photo`, `emergency_1_fullname`, `emergency_1_phone`, `emergency_1_relation_with_member`, `emergency_1_id_proof`, `emergency_2_fullname`, `emergency_2_phone`, `emergency_2_relation_with_member`, `emergency_2_id_proof`, `initial_weight`, `initial_height`, `member_allergies`, `member_existing_health_issues`, `member_physical_limitations`, `member_current_medications`, `initial_bmi`, `member_program`, `membership_duration`, `membership_start_date`, `membership_end_date`, `membership_status`, `member_is_deleted`, `member_created_by`, `member_added_on`, `member_updated_on`) VALUES (NULL,'$new_member_unique_id','$member_fullname','$member_gender','$member_dob','$member_current_school','$member_current_class','$member_current_sports','$member_permanent_address','[value-10]','[value-11]','$guardian_fullname','$guardian_email','$guardian_phone','$login_password','$relation_with_member','$guardian_permanent_address','$guardian_occupation','[value-19]','[value-20]','$emergency_1_fullname','$emergency_1_phone','$emergency_1_relation_with_member','[value-24]','$emergency_2_fullname','$emergency_2_phone','$emergency_2_relation_with_member','[value-28]','$member_weight','$member_height','$member_allergies','$member_existing_health_issues','$member_physical_limitations','$member_current_medications','$initial_bmi','$member_membership_program','$membership_duration','$membership_start_date','$membership_end_date','1','0','$logged_admin_unique_id','$now',NULL)";
                                        if ($run_add_new_member = mysqli_query($con, $add_new_member)) {
                                            $member_passport_photo = $_FILES['member_passport_photo']['name'];
                                            $member_passport_photo_tmpName = $_FILES['member_passport_photo']['tmp_name'];
                                            $member_passport_photo_ext = pathinfo($member_passport_photo, PATHINFO_EXTENSION);
                                            $member_passport_photo_new_name = $new_member_unique_id . "_passport_photo." . $member_passport_photo_ext;
                                            $member_passport_photo_dir = "../../images/passport-photos/members/" . $member_passport_photo_new_name;

                                            $member_id_proof = $_FILES['member_id_proof']['name'];
                                            $member_id_proof_tmpName = $_FILES['member_id_proof']['tmp_name'];
                                            $member_id_proof_ext = pathinfo($member_id_proof, PATHINFO_EXTENSION);
                                            $member_id_proof_new_name = $new_member_unique_id . "_id_proof." . $member_id_proof_ext;
                                            $member_id_proof_dir = "../../images/id-proofs/members/" . $member_id_proof_new_name;

                                            $guardian_passport_photo = $_FILES['guardian_passport_photo']['name'];
                                            $guardian_passport_photo_tmpName = $_FILES['guardian_passport_photo']['tmp_name'];
                                            $guardian_passport_photo_ext = pathinfo($guardian_passport_photo, PATHINFO_EXTENSION);
                                            $guardian_passport_photo_new_name = $new_member_unique_id . "_guardian_passport_photo." . $guardian_passport_photo_ext;
                                            $guardian_passport_photo_dir = "../../images/passport-photos/guardians/" . $guardian_passport_photo_new_name;

                                            $guardian_id_proof = $_FILES['guardian_id_proof']['name'];
                                            $guardian_id_proof_tmpName = $_FILES['guardian_id_proof']['tmp_name'];
                                            $guardian_id_proof_ext = pathinfo($guardian_id_proof, PATHINFO_EXTENSION);
                                            $guardian_id_proof_new_name = $new_member_unique_id . "_guardian_id_proof." . $guardian_id_proof_ext;
                                            $guardian_id_proof_dir = "../../images/id-proofs/guardians/" . $guardian_id_proof_new_name;

                                            $emergency_1_id_proof = $_FILES['emergency_1_id_proof']['name'];
                                            $emergency_1_id_proof_tmpName = $_FILES['emergency_1_id_proof']['tmp_name'];
                                            $emergency_1_id_proof_ext = pathinfo($emergency_1_id_proof, PATHINFO_EXTENSION);
                                            $emergency_1_id_proof_new_name = $new_member_unique_id . "_emergency_1_id_proof." . $emergency_1_id_proof_ext;
                                            $emergency_1_id_proof_dir = "../../images/id-proofs/emergency1/" . $emergency_1_id_proof_new_name;

                                            $emergency_2_id_proof = $_FILES['emergency_2_id_proof']['name'];
                                            $emergency_2_id_proof_tmpName = $_FILES['emergency_2_id_proof']['tmp_name'];
                                            $emergency_2_id_proof_ext = pathinfo($emergency_2_id_proof, PATHINFO_EXTENSION);
                                            $emergency_2_id_proof_new_name = $new_member_unique_id . "_emergency_2_id_proof." . $emergency_2_id_proof_ext;
                                            $emergency_2_id_proof_dir = "../../images/id-proofs/emergency2/" . $emergency_2_id_proof_new_name;

                                            if (move_uploaded_file($member_passport_photo_tmpName, $member_passport_photo_dir) && move_uploaded_file($member_id_proof_tmpName, $member_id_proof_dir) && move_uploaded_file($guardian_passport_photo_tmpName, $guardian_passport_photo_dir) && move_uploaded_file($guardian_id_proof_tmpName, $guardian_id_proof_dir) && move_uploaded_file($emergency_1_id_proof_tmpName, $emergency_1_id_proof_dir) && move_uploaded_file($emergency_2_id_proof_tmpName, $emergency_2_id_proof_dir)) {

                                                $update_photos = "UPDATE `members` SET `member_id_proof`='$member_id_proof_new_name',`member_passport_photo`='$member_passport_photo_new_name',`guardian_id_proof`='$guardian_id_proof_new_name',`guardian_passport_photo`='$guardian_passport_photo_new_name',`emergency_1_id_proof`='$emergency_1_id_proof_new_name',`emergency_2_id_proof`='$emergency_2_id_proof_new_name' WHERE member_unique_id = '$new_member_unique_id'";
                                                if ($run_update_photos = mysqli_query($con, $update_photos)) {
                                                    
                                                    // To Generate Registration Form Copy
                                                    require_once '../../includes/pdf-generator/registration_form_copy.php';

                                                    if (file_exists('../../images/registration-forms/' . $registration_form_name)) {
        
                                                        // To Generate Invoice
                                                        $invoice_date = date('d M, Y', strtotime($membership_start_date));
                                                        $total = $selected_program_fees * $membership_duration;
                                                        $discount = $_POST['discount_amount'];
                                                        $payment_mode = $_POST['payment_mode'];

                                                        require_once '../../includes/pdf-generator/invoice.php';

                                                        if (file_exists('../../images/invoices/' . $invoice_name)) {
                                                            $now = date('Y-m-d H:i:s');
                                                            $insert_invoice = "INSERT INTO `invoices`(`invoice_id`, `invoice_number`, `invoice_for_member`, `invoice_date`, `invoice_file`, `invoice_status`, `invoice_created_by`, `invoice_created_on`, `invoice_updated_on`) VALUES (NULL,'$new_invoice_number','$new_member_unique_id','$membership_start_date','$invoice_name','1','$logged_admin_unique_id','$now',NULL)";
                                                            if ($run_insert_invoice = mysqli_query($con, $insert_invoice)) {
                                                                // To Send Email
                                                                require_once '../../includes/mail-templates/new_member.php';

                                                                if ($mail->send()) {
                                                                    $err_msg = "
                                                                        <div class='alert alert-success alert-dismissible fade show'>
                                                                            <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                                                <span aria-hidden='true'>×</span>
                                                                            </button>
                                                                            <strong>Done!</strong> New Member Added Successfully!.
                                                                        </div>
                                                                    ";
                                                                } else {
                                                                    unlink('../../images/invoices/' . $invoice_name);
                                                                    unlink('../../images/registration-forms/' . $registration_form_name);
                                                                    unlink($member_id_proof_dir);
                                                                    unlink($member_passport_photo_dir);
                                                                    unlink($guardian_id_proof_dir);
                                                                    unlink($guardian_passport_photo_dir);
                                                                    unlink($emergency_1_id_proof_dir);
                                                                    unlink($emergency_2_id_proof_dir);

                                                                    $delete_after_mail = "DELETE FROM members WHERE member_unique_id = '$new_member_unique_id'";
                                                                    if ($run_delete_after_mail = mysqli_query($con, $delete_after_mail)) {
                                                                        $err_msg = "
                                                                            <div class='alert alert-warning alert-dismissible fade show'>
                                                                                <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                                                    <span aria-hidden='true'>×</span>
                                                                                </button>
                                                                                <strong>Oops!</strong> Unable to Send Email to the Member, Please Add the member again!.
                                                                            </div>
                                                                        ";
                                                                    } else {
                                                                        $err_msg = "
                                                                            <div class='alert alert-danger alert-dismissible fade show'>
                                                                                <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                                                    <span aria-hidden='true'>×</span>
                                                                                </button>
                                                                                <strong>Oops!</strong> There are critical errors on the Website, Please Contact the Developer!.
                                                                            </div>
                                                                        ";
                                                                    }
                                                                }
                                                            } else {
                                                                unlink('../../images/registration-forms/' . $registration_form_name);
                                                                unlink($member_id_proof_dir);
                                                                unlink($member_passport_photo_dir);
                                                                unlink($guardian_id_proof_dir);
                                                                unlink($guardian_passport_photo_dir);
                                                                unlink($emergency_1_id_proof_dir);
                                                                unlink($emergency_2_id_proof_dir);

                                                                $delete_after_invoice_insert = "DELETE FROM members WHERE member_unique_id = '$new_member_unique_id'";
                                                                if ($run_delete_after_invoice_insert = mysqli_query($con, $delete_after_invoice_insert)) {
                                                                    $err_msg = "
                                                                        <div class='alert alert-warning alert-dismissible fade show'>
                                                                            <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                                                <span aria-hidden='true'>×</span>
                                                                            </button>
                                                                            <strong>Oops!</strong> Unable to Insert Invoice, Please Add the member again!.
                                                                        </div>
                                                                    ";
                                                                } else {
                                                                    $err_msg = "
                                                                        <div class='alert alert-danger alert-dismissible fade show'>
                                                                            <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                                                <span aria-hidden='true'>×</span>
                                                                            </button>
                                                                            <strong>Oops!</strong> There are critical errors on the Website, Please Contact the Developer!.
                                                                        </div>
                                                                    ";
                                                                }
                                                            }
                                                        } else {
                                                            unlink('../../images/registration-forms/' . $registration_form_name);
                                                            unlink($member_id_proof_dir);
                                                            unlink($member_passport_photo_dir);
                                                            unlink($guardian_id_proof_dir);
                                                            unlink($guardian_passport_photo_dir);
                                                            unlink($emergency_1_id_proof_dir);
                                                            unlink($emergency_2_id_proof_dir);

                                                            $delete_after_invoice = "DELETE FROM members WHERE member_unique_id = '$new_member_unique_id'";
                                                            if ($run_delete_after_invoice = mysqli_query($con, $delete_after_invoice)) {
                                                                $err_msg = "
                                                                    <div class='alert alert-warning alert-dismissible fade show'>
                                                                        <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                                            <span aria-hidden='true'>×</span>
                                                                        </button>
                                                                        <strong>Oops!</strong> Unable to Generate Invoice, Please Add the member again!.
                                                                    </div>
                                                                ";
                                                            } else {
                                                                $err_msg = "
                                                                    <div class='alert alert-danger alert-dismissible fade show'>
                                                                        <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                                            <span aria-hidden='true'>×</span>
                                                                        </button>
                                                                        <strong>Oops!</strong> There are critical errors on the Website, Please Contact the Developer!.
                                                                    </div>
                                                                ";
                                                            }
                                                        }
                                                    } else {
                                                        unlink($member_id_proof_dir);
                                                        unlink($member_passport_photo_dir);
                                                        unlink($guardian_id_proof_dir);
                                                        unlink($guardian_passport_photo_dir);
                                                        unlink($emergency_1_id_proof_dir);
                                                        unlink($emergency_2_id_proof_dir);

                                                        $delete_after_copy = "DELETE FROM members WHERE member_unique_id = '$new_member_unique_id'";
                                                        if ($run_delete_after_copy = mysqli_query($con, $delete_after_copy)) {
                                                            $err_msg = "
                                                                <div class='alert alert-warning alert-dismissible fade show'>
                                                                    <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                                        <span aria-hidden='true'>×</span>
                                                                    </button>
                                                                    <strong>Oops!</strong> Unable to Generate Form Copy, Please Add the member again!.
                                                                </div>
                                                            ";
                                                        } else {
                                                            $err_msg = "
                                                                <div class='alert alert-danger alert-dismissible fade show'>
                                                                    <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                                        <span aria-hidden='true'>×</span>
                                                                    </button>
                                                                    <strong>Oops!</strong> There are critical errors on the Website, Please Contact the Developer!.
                                                                </div>
                                                            ";
                                                        }
                                                    }
                                                } else {
                                                    $delete_after_photos = "DELETE FROM members WHERE member_unique_id = '$new_member_unique_id'";
                                                    if ($run_delete_after_photos = mysqli_query($con, $delete_after_photos)) {
                                                        $err_msg = "
                                                            <div class='alert alert-warning alert-dismissible fade show'>
                                                                <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                                    <span aria-hidden='true'>×</span>
                                                                </button>
                                                                <strong>Oops!</strong> Unable to Update Photos, Please Add the member again!.
                                                            </div>
                                                        ";
                                                    } else {
                                                        $err_msg = "
                                                            <div class='alert alert-danger alert-dismissible fade show'>
                                                                <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                                    <span aria-hidden='true'>×</span>
                                                                </button>
                                                                <strong>Oops!</strong> There are critical errors on the Website, Please Contact the Developer!.
                                                            </div>
                                                        ";
                                                    }
                                                }
                                            } else {
                                                $delete_after_photos_upload = "DELETE FROM members WHERE member_unique_id = '$new_member_unique_id'";
                                                if ($run_delete_after_photos_upload = mysqli_query($con, $delete_after_photos_upload)) {
                                                    $err_msg = "
                                                        <div class='alert alert-warning alert-dismissible fade show'>
                                                            <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                                <span aria-hidden='true'>×</span>
                                                            </button>
                                                            <strong>Oops!</strong> Unable to Upload Photos, Please Add the member again!.
                                                        </div>
                                                    ";
                                                } else {
                                                    $err_msg = "
                                                        <div class='alert alert-danger alert-dismissible fade show'>
                                                            <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                                <span aria-hidden='true'>×</span>
                                                            </button>
                                                            <strong>Oops!</strong> There are critical errors on the Website, Please Contact the Developer!.
                                                        </div>
                                                    ";
                                                }
                                            }
                                        } else {
                                            $err_msg = "
                                                <div class='alert alert-warning alert-dismissible fade show'>
                                                    <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                        <span aria-hidden='true'>×</span>
                                                    </button>
                                                    <strong>Opps!</strong> Unable to add new Member, Please try again!.
                                                </div>
                                            ";
                                        }
                                    } else {
                                        $err_msg = "
                                            <div class='alert alert-warning alert-dismissible fade show'>
                                                <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                    <span aria-hidden='true'>×</span>
                                                </button>
                                                <strong>Opps!</strong> Another Member with same Email Exists!.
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
    <title>Add New Member | FitLads Youth Fitness Club</title>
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
                        <li class="breadcrumb-item"><a href="http://localhost/fitlads/members/all-members/">Members</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Add New Member</a></li>
                    </ol>
                </div>
            </div>

            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Add New Member</h4>
                                <p class="text-muted m-b-15 f-s-12">Fields with <span class="text-danger">*</span> are required.</p>
                                <div class="basic-form">
                                    <?php echo $err_msg; ?>
                                    <form method="post" enctype="multipart/form-data">
                                        <h5>Member Details</h5>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="member_fullname">Fullname: <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" placeholder="Enter Member Fullname" name="member_fullname" id="member_fullname" required>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="member_gender">Gender: <span class="text-danger">*</span></label>
                                                <select name="member_gender" id="member_gender" class="form-control" required>
                                                    <option disabled selected>Select Gender</option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                    <option value="Other">Other</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="member_dob">Date of Birth: <span class="text-danger">*</span></label>
                                                <input type="date" name="member_dob" id="member_dob" class="form-control" required>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label for="member_permanent_address">Permanent Address: <span class="text-danger">*</span></label>
                                                <input type="text" name="member_permanent_address" id="member_permanent_address" class="form-control" placeholder="Enter Member Permanent Address" required>
                                            </div>
                                            <div class="form-group col-md-5">
                                                <label for="member_current_school">Current School: <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" placeholder="Enter Member Current School" name="member_current_school" id="member_current_school" required>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="member_current_class">Current Class: <span class="text-danger">*</span></label>
                                                <select name="member_current_class" id="member_current_class" class="form-control" required>
                                                    <option disabled selected>Select Current Class</option>
                                                    <option value="Nursery">Nursery</option>
                                                    <option value="LKG">LKG</option>
                                                    <option value="HKG">HKG</option>
                                                    <option value="1st">1st</option>
                                                    <option value="2nd">2nd</option>
                                                    <option value="3rd">3rd</option>
                                                    <option value="4th">4th</option>
                                                    <option value="5th">5th</option>
                                                    <option value="6th">6th</option>
                                                    <option value="7th">7th</option>
                                                    <option value="8th">8th</option>
                                                    <option value="9th">9th</option>
                                                    <option value="10th">10th</option>
                                                    <option value="11th">11th</option>
                                                    <option value="12th">12th</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="member_current_sports">Currently Involced in any Sports Activities (if any):</label>
                                                <input type="text" name="member_current_sports" id="member_current_sports" class="form-control" placeholder="Enter Current Sports Activities" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="member_passport_photo">Passport Photo: <span class="text-danger">*</span></label>
                                                <input type="file" class="form-control" name="member_passport_photo" id="member_passport_photo" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="member_id_proof">ID Proof: <span class="text-danger">*</span></label>
                                                <input type="file" class="form-control" name="member_id_proof" id="member_id_proof" required>
                                            </div>
                                        </div>
                                        
                                        <hr>
                                        
                                        <h5>Gaurdian Details</h5>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="guardian_fullname">Fullname: <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" placeholder="Enter Guardian Fullname" name="guardian_fullname" id="guardian_fullname" required>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="relation_with_member">Relation with Member: <span class="text-danger">*</span></label>
                                                <select name="relation_with_member" id="relation_with_member" class="form-control" required>
                                                    <option disabled selected>Select Relation with Member</option>
                                                    <option value="Father">Father</option>
                                                    <option value="Mother">Mother</option>
                                                    <option value="Legal Guardian">Legal Guardian</option>
                                                    <option value="Guardian">Guardian</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="guardian_phone">Phone Number: <span class="text-danger">*</span></label>
                                                <input type="tel" pattern="[0-9]{10}" name="guardian_phone" id="guardian_phone" placeholder="Enter Guardian Phone Number" class="form-control" required>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label for="guardian_permanent_address">Permanent Address: <span class="text-danger">*</span></label>
                                                <input type="text" name="guardian_permanent_address" id="guardian_permanent_address" class="form-control" placeholder="Enter Guardian Permanent Address" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="guardian_email">Email Address: <span class="text-danger">*</span></label>
                                                <input type="email" class="form-control" placeholder="Enter Guardian Email Address" name="guardian_email" id="guardian_email" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="guardian_occupation">Occupation: <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" placeholder="Enter Guardian Occupation" name="guardian_occupation" id="guardian_occupation" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="guardian_passport_photo">Passport Photo: <span class="text-danger">*</span></label>
                                                <input type="file" class="form-control" name="guardian_passport_photo" id="guardian_passport_photo" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="guardian_id_proof">ID Proof: <span class="text-danger">*</span></label>
                                                <input type="file" class="form-control" name="guardian_id_proof" id="guardian_id_proof" required>
                                            </div>
                                        </div>

                                        <hr>
  
                                        <h5>Emergency Contact Details</h5>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="emergency_1_fullname">Emergency Contact 1 Fullname: <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" placeholder="Enter Emergency 1 Fullname" name="emergency_1_fullname" id="emergency_1_fullname" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="emergency_2_fullname">Emergency Contact 2 Fullname: <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" placeholder="Enter Emergency 2 Fullname" name="emergency_2_fullname" id="emergency_2_fullname" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="emergency_1_phone">Emergency Contact 1 Phone Number: <span class="text-danger">*</span></label>
                                                <input type="tel" pattern="[0-9]{10}" name="emergency_1_phone" id="emergency_1_phone" placeholder="Enter Emergency 1 Phone Number" class="form-control" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="emergency_2_phone">Emergency Contact 2 Phone Number: <span class="text-danger">*</span></label>
                                                <input type="tel" pattern="[0-9]{10}" name="emergency_2_phone" id="emergency_2_phone" placeholder="Enter Emergency 2 Phone Number" class="form-control" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="emergency_1_relation_with_member">Emergency Contact 1 Relation with Member: <span class="text-danger">*</span></label>
                                                <select name="emergency_1_relation_with_member" id="emergency_1_relation_with_member" class="form-control" required>
                                                    <option disabled selected>Select Relation with Member</option>
                                                    <option value="Father">Father</option>
                                                    <option value="Mother">Mother</option>
                                                    <option value="Legal Guardian">Legal Guardian</option>
                                                    <option value="Guardian">Guardian</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="emergency_2_relation_with_member">Emergency Contact 2 Relation with Member: <span class="text-danger">*</span></label>
                                                <select name="emergency_2_relation_with_member" id="emergency_2_relation_with_member" class="form-control" required>
                                                    <option disabled selected>Select Relation with Member</option>
                                                    <option value="Father">Father</option>
                                                    <option value="Mother">Mother</option>
                                                    <option value="Legal Guardian">Legal Guardian</option>
                                                    <option value="Guardian">Guardian</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="emergency_1_id_proof">Emergency Contact 1 ID Proof: <span class="text-danger">*</span></label>
                                                <input type="file" class="form-control" name="emergency_1_id_proof" id="emergency_1_id_proof" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="emergency_2_id_proof">Emergency Contact 2 ID Proof: <span class="text-danger">*</span></label>
                                                <input type="file" class="form-control" name="emergency_2_id_proof" id="emergency__id_proof" required>
                                            </div>
                                        </div>
                                        
                                        <hr>

                                        <h5>Medical Details</h5>
                                        <div class="form-row">
                                            <div class="form-group col-md-3">
                                                <label for="member_weight">Weight (in KGs): <span class="text-danger">*</span></label>
                                                <input type="number" min="1" step="0.1" class="form-control" placeholder="Enter Member Weight (in KGs)" name="member_weight" id="member_weight" required>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="member_height">Height (in CMs): <span class="text-danger">*</span></label>
                                                <input type="number" min="1" step="1" class="form-control" placeholder="Enter Member Height (in CMs)" name="member_height" id="member_height" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="member_allergies">Allergies (if any):</label>
                                                <input type="text" class="form-control" placeholder="Enter Member Allergies (if any)" name="member_allergies" id="member_allergies">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="member_existing_health_issues">Existing Health Issues (if any):</label>
                                                <input type="text" class="form-control" placeholder="Enter Member Existing Health Issues (if any)" name="member_existing_health_issues" id="member_existing_health_issues">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="member_physical_limitations">Physical Limitations (if any):</label>
                                                <input type="text" class="form-control" placeholder="Enter Member Physical Limitations (if any)" name="member_physical_limitations" id="member_physical_limitations">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="member_current_medications">Current Medications (if any):</label>
                                                <input type="text" class="form-control" placeholder="Enter Member Current Medications (if any)" name="member_current_medications" id="member_current_medications">
                                            </div>
                                        </div>
                                        
                                        <hr>

                                        <h5>Membership Details</h5>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="member_membership_program">Membership Program: <span class="text-danger">*</span></label>
                                                <select name="member_membership_program" id="member_membership_program" class="form-control" required>
                                                    <?php 
                                                        $get_all_programs = "SELECT * FROM programs WHERE program_status = '1' ORDER BY program_name ASC";
                                                        $run_all_programs = mysqli_query($con, $get_all_programs);
                                                        $count_all_programs = mysqli_num_rows($run_all_programs);
                                                            if ($count_all_programs <= 0) {
                                                                echo "<option disabled selected>No Programs Available!</option>";
                                                            } else {
                                                                echo "<option disabled selected>Select a Membership Program!</option>";
                                                                while ($row_all_programs = mysqli_fetch_array($run_all_programs)) {
                                                                    $program_id = $row_all_programs['program_id'];
                                                                    $program_name = $row_all_programs['program_name'];

                                                                    echo "<option value='$program_id'>$program_name</option>";
                                                                }
                                                            }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="membership_start_date">Start Date: <span class="text-danger">*</span></label>
                                                <input type="date" name="membership_start_date" id="membership_start_date" class="form-control" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="membership_duration">Duration (in Months): <span class="text-danger">*</span></label>
                                                <input type="number" min="1" step="1" class="form-control" placeholder="Enter Membership Duration (in Months)" name="membership_duration" id="membership_duration" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="discount_amount">Discount Amount (in &#8377;): <span class="text-danger">*</span></label>
                                                <input type="number" min="0" step="1" class="form-control" placeholder="Enter Discount Amount (in &#8377;)" name="discount_amount" id="discount_amount" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="payment_mode">Payment Mode: <span class="text-danger">*</span></label>
                                                <select name="payment_mode" id="payment_mode" class="form-control" required>
                                                    <option disabled selected>Select Payment Mode</option>
                                                    <option value="Cash">Cash</option>
                                                    <option value="UPI">UPI</option>
                                                    <option value="Cheque">Cheque</option>
                                                    <option value="RTGS/IMPS/NEFT">RTGS/IMPS/NEFT</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <input type="submit" value="Add New Member" class="btn btn-primary btn-block" name="add_member" id="add_member">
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