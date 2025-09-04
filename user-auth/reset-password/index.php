<?php
    require_once '../../includes/config.php';
    require_once '../../includes/fpdf/fpdf.php';

    session_start();

    if (isset($_SESSION['admin_unique_id'])) {
        header('Location: http://localhost/fitlads/');
        exit;
    } else {
        $err_msg = "";
        if (!isset($_GET['auth_token'])) {
            header('Location: http://localhost/fitlads/');
            exit;
        } else {
            $auth_token = $_GET['auth_token'];

            $get_admin_by_token = "SELECT * FROM admins WHERE admin_auth_token = '$auth_token' AND admin_status = '1'";
            $run_admin_by_token = mysqli_query($con, $get_admin_by_token);
            $count_admin_by_token = mysqli_num_rows($run_admin_by_token);
                if ($count_admin_by_token <= 0) {
                    header('Location: http://localhost/fitlads/');
                    exit;
                } else {
                    $row_admin_by_token = mysqli_fetch_array($run_admin_by_token);
                        $auth_token_generated_on = $row_admin_by_token['auth_token_generated_on'];

                        $token_time = strtotime($auth_token_generated_on);
                        $current_time = time();

                        if ($current_time > $token_time + (10 * 60)) {
                            header('Location: http://localhost/fitlads/error-pages/timeout/');
                            exit;
                        } else {
                            if (isset($_POST['set_new_password'])) {
                                $new_password = $_POST['new_password'];
                                $confirm_new_password = $_POST['confirm_new_password'];

                                if ($new_password == $confirm_new_password) {
                                    $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);

                                    $update_password = "UPDATE admins SET admin_password = '$new_password_hash', admin_updated_on = NOW() WHERE admin_auth_token = '$auth_token'";
                                    if ($run_update_password = mysqli_query($con, $update_password)) {
                                        echo "
                                            <script>
                                                // JavaScript to handle the countdown
                                                document.addEventListener('DOMContentLoaded', function() {
                                                    let countdown = 5; // Countdown starts at 5 seconds
                                                    const secondsElement = document.getElementById('seconds');
                                                    secondsElement.textContent = countdown;

                                                    const timer = setInterval(function() {
                                                        countdown--; // Decrement the countdown
                                                        secondsElement.textContent = countdown;

                                                        if (countdown <= 0) {
                                                            clearInterval(timer); 
                                                            // Redirect to the Sign In page
                                                            window.location.href = '../login/'; 
                                                        }
                                                    }, 1000); // Update every second
                                                });
                                            </script>
                                        ";
                                        $err_msg = "
                                            <div class='alert alert-success alert-dismissible fade show'>
                                                <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                                    <span aria-hidden='true'>×</span>
                                                </button>
                                                <strong>Done!</strong> Password Updated Successfully! Redirecting you to Sign In page in <span id='seconds'></span> seconds!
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
    <title>Set New Password | Center Management System | FitLads Youth Fitness Club</title>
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
                                        <input type="password" class="form-control" placeholder="Enter New Password" name="new_password" id="new_password" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="password" class="form-control" placeholder="Confirm New Password" name="confirm_new_password" id="confirm_new_password" required>
                                    </div>
                                    <input type="submit" value="Set New Password" class="btn login-form__btn submit w-100" name="set_new_password" id="set_new_password">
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
<?php } } } } ?>