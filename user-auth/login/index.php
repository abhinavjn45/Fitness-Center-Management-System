<?php
    require_once '../../includes/config.php';
    session_start();

    if (isset($_SESSION['admin_unique_id'])) {
        header('Location: http://localhost/fitlads/');
        exit;
    } else {
        $err_msg = "";
        // echo password_hash("123456", PASSWORD_DEFAULT);
        // echo bin2hex(random_bytes(16));
        if (isset($_POST['login'])) {
            $login_email = $_POST['login_email'];
            $login_password = $_POST['login_password'];

            $auth_login = "SELECT * FROM admins WHERE admin_email = '$login_email' AND admin_status = '1'";
            $run_auth_login = mysqli_query($con, $auth_login);
            $count_auth_login = mysqli_num_rows($run_auth_login);
                if ($count_auth_login <= 0) {
                    $err_msg = "
                        <div class='alert alert-warning alert-dismissible fade show'>
                            <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                <span aria-hidden='true'>×</span>
                            </button>
                            <strong>Opps!</strong> The Email or Password you entered are incorrect!.
                        </div>
                    ";
                } else {
                    $row_auth_login = mysqli_fetch_array($run_auth_login);
                        $admin_unique_id = $row_auth_login['admin_unique_id'];
                        $stored_password = $row_auth_login['admin_password'];

                        if (password_verify($login_password, $stored_password)) {
                            $_SESSION['admin_unique_id'] = $admin_unique_id;
                            header('Location: ../../');
                            exit();
                        } else {
                            $err_msg = "
                                <div class='alert alert-warning alert-dismissible fade show'>
                                    <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                        <span aria-hidden='true'>×</span>
                                    </button>
                                    <strong>Opps!</strong> The Email or Password you entered are incorrect!.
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
    <title>Login | Center Management System | FitLads Youth Fitness Club</title>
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
                                <a class="text-center" href="http://localhost/fitlads/"> <h4 class="text-primary" style="font-size: 32px;">FITLADS</h4></a>
        
                                <form class="mt-5 mb-5 login-input" method="post">
                                    <div class="form-group">
                                        <input type="email" class="form-control" placeholder="Email" name="login_email" id="login_email" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="password" class="form-control" placeholder="Password" name="login_password" id="login_password" required>
                                    </div>
                                    <input type="submit" value="Log In" class="btn login-form__btn submit w-100" name="login" id="login">
                                </form>
                                <p class="mt-5 login-form__footer"><a href="../forgot-password/" class="text-primary">Forgot Password?</a></p>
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