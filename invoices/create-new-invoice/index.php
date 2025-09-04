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
                            if (isset($_POST['create_invoice'])) {
                                $new_member_unique_id = $_POST['member_unique_id'];
                                    $get_member_details = "SELECT * FROM members WHERE member_unique_id = '$new_member_unique_id'";
                                    $run_member_details = mysqli_query($con, $get_member_details);
                                    $row_member_details = mysqli_fetch_array($run_member_details);
                                        $member_fullname = $row_member_details['member_fullname'];
                                        $guardian_fullname = $row_member_details['guardian_fullname'];
                                        $guardian_email = $row_member_details['guardian_email'];
                                        $guardian_permanent_address = $row_member_details['guardian_permanent_address'];
                                        $membership_start_date = $row_member_details['membership_end_date'];
                                $payment_membership_program = $_POST['payment_membership_program'];
                                    $payment_program_details = "SELECT * FROM programs WHERE program_id = '$payment_membership_program'";
                                    $run_payment_program_details = mysqli_query($con, $payment_program_details);
                                    $row_payment_program_details = mysqli_fetch_array($run_payment_program_details);
                                        $selected_program_name = $row_payment_program_details['program_name'];

                                $selected_program_fees = $_POST['per_month'];
                                $membership_duration = $_POST['membership_duration'];
                                    $membership_end_date = date('Y-m-d', strtotime($membership_start_date . ' +' . $membership_duration . ' months'));
                                $total = $_POST['total_payable'];
                                $discount = $_POST['discount_amount'];
                                $grand_total = $total - $discount;
                                $net_payable = $_POST['net_payable'];
                                $payment_date = $_POST['payment_date'];
                                    $invoice_date = date('d M, Y', strtotime($payment_date));
                                $payment_mode = $_POST['payment_mode'];

                                // To generate Invoice
                                require_once '../../includes/pdf-generator/invoice.php';

                                if (file_exists('../../images/invoices/' . $invoice_name)) {
                                    $now = date('Y-m-d H:i:s');

                                    // To Send Email
                                    require_once '../../includes/mail-templates/update_membership.php';

                                    if ($mail->send()) {
                                        $insert_invoice = "INSERT INTO `invoices`(`invoice_id`, `invoice_number`, `invoice_for_member`, `invoice_date`, `invoice_file`, `invoice_status`, `invoice_created_by`, `invoice_created_on`, `invoice_updated_on`) VALUES (NULL,'$new_invoice_number','$new_member_unique_id','$payment_date','$invoice_name','1','$logged_admin_unique_id','$now',NULL)";
                                        if ($run_insert_invoice = mysqli_query($con, $insert_invoice)) {
                                            $update_membership = "UPDATE members SET member_program = '$payment_membership_program', membership_duration = '$membership_duration', membership_start_date = '$membership_start_date', membership_end_date = '$membership_end_date', membership_status = '1', member_updated_on = '$now'";
                                            if ($run_update_membership = mysqli_query($con, $update_membership)) {
                                                echo "
                                                    <script>
                                                        alert('Membership Renewed Successfully!');
                                                        window.open('./', '_self');
                                                    </script>
                                                ";
                                            } else {
                                                $err_msg = "
                                                    <div class='alert alert-warning alert-dismissible fade show'>
                                                        <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                            <span aria-hidden='true'>×</span>
                                                        </button>
                                                        <strong>Done!</strong> Error Occurred While Updating Database!.
                                                    </div>
                                                ";
                                            }
                                        } else {
                                            $err_msg = "
                                                <div class='alert alert-warning alert-dismissible fade show'>
                                                    <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                        <span aria-hidden='true'>×</span>
                                                    </button>
                                                    <strong>Done!</strong> Error Occurred While Inserting Invoice!.
                                                </div>
                                            ";
                                        }
                                    } else {
                                        $err_msg = "
                                            <div class='alert alert-warning alert-dismissible fade show'>
                                                <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                    <span aria-hidden='true'>×</span>
                                                </button>
                                                <strong>Done!</strong> Error in Sending Email!.
                                            </div>
                                        ";
                                    }
                                } else {
                                    $err_msg = "
                                        <div class='alert alert-warning alert-dismissible fade show'>
                                            <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                <span aria-hidden='true'>×</span>
                                            </button>
                                            <strong>Done!</strong> Error in Generating Invoice!.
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
    <title>Create New Invoice | FitLads Youth Fitness Club</title>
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
                        <li class="breadcrumb-item"><a href="http://localhost/fitlads/invoices/all-invoices/">Invoices</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Create New Invoices</a></li>
                    </ol>
                </div>
            </div>

            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Create New Invoice</h4>
                                <p class="text-muted m-b-15 f-s-12">Fields with <span class="text-danger">*</span> are required.</p>
                                <div class="basic-form">
                                    <?php echo $err_msg; ?>
                                    <form method="post" enctype="multipart/form-data">
                                        <h5>Member Details</h5>
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label for="member_unique_id">Member: <span class="text-danger">*</span></label>
                                                <select name="member_unique_id" id="member_unique_id" class="form-control" required>
                                                    <?php
                                                        $get_all_members = "SELECT * FROM members WHERE member_is_deleted = '0' ORDER BY member_fullname, member_unique_id ASC";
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
                                                <label for="payment_membership_program">Membership Program: <span class="text-danger">*</span></label>
                                                <select name="payment_membership_program" id="payment_membership_program" class="form-control" required>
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
                                            <div class="form-group col-md-3">
                                                <label for="per_month">Fees Per Month (in &#8377;): <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="per_month" id="per_month" required readonly>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="membership_duration">Duration (in Months): <span class="text-danger">*</span></label>
                                                <input type="number" min="1" step="1" class="form-control" placeholder="Enter Membership Duration (in Months)" name="membership_duration" id="membership_duration" required>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="total_payable">Total Payable Amount (in &#8377;): <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="total_payable" id="total_payable" required readonly>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="discount_amount">Discount Amount (in &#8377;): <span class="text-danger">*</span></label>
                                                <input type="number" min="0" step="0.01" class="form-control" placeholder="Enter Discount Amount (in &#8377;)" name="discount_amount" id="discount_amount" required>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="net_payable">Net Payable Amount (in &#8377;) Rounded Off: <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="net_payable" id="net_payable" required readonly>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="payment_date">Payment Date: <span class="text-danger">*</span></label>
                                                <input type="date" name="payment_date" id="payment_date" class="form-control" required>
                                            </div>
                                            <div class="form-group col-md-3">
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
                                        
                                        <input type="submit" value="Create Invoice" class="btn btn-primary btn-block" name="create_invoice" id="create_invoice">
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

    <script>
        $(document).ready(function () {
            $('#member_unique_id').on('change', function () {
                let memberId = $(this).val(); // Get the selected member ID

                if (memberId) {
                    $.ajax({
                        type: 'POST',
                        url: '../../includes/onchange/ajax/fetch_member_program.php', // PHP file to fetch the member's program
                        data: { member_unique_id: memberId },
                        dataType: 'json',
                        success: function (response) {
                            let programId = response.program_id; // Get the program ID from the response
                            let programFees = response.program_fees; // Get the program fees from the response

                            let programDropdown = $('#payment_membership_program');
                            let perMonthField = $('#per_month');

                            if (programId) {
                                programDropdown.val(programId); // Set the selected program
                            } else {
                                alert('No program is associated with this member.');
                                programDropdown.val(''); // Reset the dropdown
                            }

                            if (programFees) {
                                perMonthField.val(programFees); // Set the fees per month
                            } else {
                                perMonthField.val(''); // Clear the fees field if no fees are available
                            }
                        },
                        error: function () {
                            alert('Error fetching program data. Please try again.');
                        }
                    });
                } else {
                    $('#payment_membership_program').val(''); // Reset the dropdown if no member is selected
                    $('#per_month').val(''); // Reset the fees field
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const programSelect = document.getElementById("payment_membership_program");
            const perMonthField = document.getElementById("per_month");
            const durationField = document.getElementById("membership_duration");
            const totalPayableField = document.getElementById("total_payable");
            const discountField = document.getElementById("discount_amount");
            const netPayableField = document.getElementById("net_payable");

            // Function to fetch and update program details
            function updateProgramDetails(programId) {
                fetch("../../includes/onchange/ajax/fetch_member_program.php'", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ program_id: programId }),
                })
                    .then((response) => response.json())
                    .then((data) => {
                        perMonthField.value = data.program_fees || 0; // Update per_month field
                        updateTotalPayable(); // Recalculate total
                    })
                    .catch((error) => console.error("Error fetching program details:", error));
            }

            // Function to update total payable
            function updateTotalPayable() {
                const perMonth = parseFloat(perMonthField.value) || 0;
                const duration = parseFloat(durationField.value) || 0;
                const totalPayable = perMonth * duration;
                totalPayableField.value = Math.round(totalPayable); // Update total payable
                updateNetPayable(); // Update net payable
            }

            // Function to update net payable
            function updateNetPayable() {
                const totalPayable = parseFloat(totalPayableField.value) || 0;
                const discount = parseFloat(discountField.value) || 0;
                const netPayable = totalPayable - discount;
                netPayableField.value = Math.round(netPayable); // Update net payable
            }

            // Event: Program selection change
            programSelect.addEventListener("change", (e) => {
                const programId = e.target.value;
                if (programId) {
                    updateProgramDetails(programId); // Fetch and update program details
                }
            });

            // Event: Duration input
            durationField.addEventListener("input", updateTotalPayable);

            // Event: Discount input
            discountField.addEventListener("input", updateNetPayable);
        });
    </script>

    <script>
        $(document).ready(function () {
            // Trigger when the duration field changes
            $('#membership_duration').on('input', function () {
                let duration = $(this).val(); // Get the duration entered
                let perMonth = $('#per_month').val(); // Get the per month fees

                // Ensure the fields have valid values
                if (duration && perMonth) {
                    let totalPayable = parseFloat(duration) * parseFloat(perMonth);
                    $('#total_payable').val(totalPayable.toFixed(2)); // Set the total payable amount
                    let discount = $('#discount_amount').val('0');
                    let netPayable = $('#net_payable').val(Math.round(totalPayable.toFixed(2)));
                } else {
                    $('#total_payable').val(''); // Clear the field if inputs are invalid
                }
            });
        });
    </script>

    <script>
        $(document).ready(function () {
            // Update Net Payable Amount when discount changes
            $('#discount_amount').on('input', function () {
                let totalPayable = parseFloat($('#total_payable').val()); // Get Total Payable value
                let discount = parseFloat($(this).val()); // Get Discount value

                if (!isNaN(totalPayable)) {
                    let netPayable = totalPayable; // Initialize netPayable with totalPayable value

                    // If discount is valid, subtract it
                    if (!isNaN(discount)) {
                        netPayable = totalPayable - discount;
                    }

                    // Ensure the value is rounded off
                    $('#net_payable').val(Math.round(netPayable));
                } else {
                    $('#net_payable').val(''); // Clear if inputs are invalid
                }
            });

            // Trigger Net Payable update if Total Payable changes (e.g., reloaded form)
            $('#total_payable').on('input', function () {
                $('#discount_amount').trigger('input'); // Recalculate Net Payable based on discount
            });
        });
    </script>
</body>

</html>
<?php } } } ?>