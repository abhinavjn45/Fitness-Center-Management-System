<?php
    require_once '../../includes/config.php';
    require_once '../../includes/fpdf/fpdf.php';

    session_start();

    if (isset($_SESSION['admin_unique_id'])) {
        header('Location: http://localhost/fitlads/');
        exit;
    } else {
        $err_msg = "";
        if (isset($_POST['send_link'])) {
            $reset_email = $_POST['reset_email'];

            $auth_reset = "SELECT * FROM admins WHERE admin_email = '$reset_email' AND admin_status = '1'";
            $run_auth_reset = mysqli_query($con, $auth_reset);
            $count_auth_reset = mysqli_num_rows($run_auth_reset);
                if ($count_auth_reset <= 0) {
                    $err_msg = "
                        <div class='alert alert-warning alert-dismissible fade show'>
                            <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                <span aria-hidden='true'>×</span>
                            </button>
                            <strong>Opps!</strong> User with this Email is not Found!.
                        </div>
                    ";
                } else {
                    $row_auth_reset = mysqli_fetch_array($run_auth_reset);
                        $admin_fullname = $row_auth_reset['admin_fullname'];
                        $auth_token = bin2hex(random_bytes(64));

                        $update_auth_token = "UPDATE admins SET admin_auth_token = '$auth_token', auth_token_generated_on = NOW() WHERE admin_email = '$reset_email'";
                        if ($run_update_auth_token = mysqli_query($con, $update_auth_token)) {
                            // To Send Password Reset Email
                            require_once '../../includes/mail-templates/reset_password.php';

                            if ($mail->send()) {
                                $err_msg = "
                                    <div class='alert alert-success alert-dismissible fade show'>
                                        <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                            <span aria-hidden='true'>×</span>
                                        </button>
                                        <strong>Email Sent!</strong> A link to reset your password is sent to <strong>$reset_email</strong>.
                                    </div>
                                ";
                            } else {
                                $err_msg = "
                                    <div class='alert alert-warning alert-dismissible fade show'>
                                        <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                            <span aria-hidden='true'>×</span>
                                        </button>
                                        <strong>Oops!</strong> Could Not Send Reset Password Email!
                                    </div>
                                ";
                            }
                        } else {
                            $err_msg = "
                                <div class='alert alert-warning alert-dismissible fade show'>
                                    <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                        <span aria-hidden='true'>×</span>
                                    </button>
                                    <strong>Oops!</strong> Something Went Wrong, Please Try Again!
                                </div>
                            ";
                        }
                }
        }
?>
<!DOCTYPE html>
<html class="h-100" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Forgot Password | Center Management System | FitLads Youth Fitness Club</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="../../assets/images/favicon.png">
    <!-- <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous"> -->
    <link href="../../css/style.css" rel="stylesheet">
    
</head>

<body class="h-100">
    
    <!-- Preloader Starts Here -->
        <?php 
            require_once '../../includes/elements/preloader.php';
        ?>
    <!-- Preloader Ends Here -->

    <div class="login-form-bg h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100">
                <div class="col-xl-6">
                    <div class="form-input-content">
                        <div class="card login-form mb-0">
                            <div class="card-body pt-5">
                                <?php echo $err_msg; ?>
                                <a class="text-center" href="http://localhost/fitlads"> <h4 class="text-primary" style="font-size: 32px;">FITLADS</h4></a>
        
                                <form class="mt-5 mb-5 login-input" method="post">
                                    <div class="form-group">
                                        <input type="email" class="form-control" placeholder="Enter Your Registered Email" name="reset_email" id="reset_email" required>
                                    </div>
                                    <input type="submit" value="Send Password Reset Link" class="btn login-form__btn submit w-100" name="send_link" id="send_link">
                                </form>
                                <p class="mt-5 login-form__footer">Want to <a href="../login/" class="text-primary">Sign In?</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

    

    <!--**********************************
        Scripts
    ***********************************-->
    <script src="../../plugins/common/common.min.js"></script>
    <script src="../../js/custom.min.js"></script>
    <script src="../../js/settings.js"></script>
    <script src="../../js/gleek.js"></script>
    <script src="../../js/styleSwitcher.js"></script>
</body>
</html>
<?php } ?>