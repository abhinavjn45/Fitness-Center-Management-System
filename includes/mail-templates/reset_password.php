<?php
    //Import PHPMailer classes into the global namespace
    //These must be at the top of your script, not inside a function
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    //Load Composer's autoloader
    require '../../includes/php-mailer/Exception.php';
    require '../../includes/php-mailer/PHPMailer.php';
    require '../../includes/php-mailer/SMTP.php';

    //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);

    $year = date('Y');

    try {
        //Server settings
        $mail->SMTPDebug = 0;                      //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'smtp.hostinger.com';                     //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = 'info@fitlads.in';                     //SMTP username
        $mail->Password   = 'Arpit@Fitlads2024';                               //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom('info@fitlads.in', 'FitLads Youth Fitness Club');
        $mail->addAddress($reset_email);     //Add a recipient

        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = 'FitLads Admin Password Reset Link';
        $mail->Body    = "
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <meta name='color-scheme' content='light dark'>
                <title>Welcome Email</title>
                <style>
                    /* Base Styles */
                    body {
                        margin: 0;
                        padding: 0;
                        font-family: Arial, sans-serif;
                        background-color: #ffffff;
                        color: #333333;
                    }

                    /* Dark Mode Compatibility */
                    @media (prefers-color-scheme: dark) {
                        body {
                            background-color: #1a1a1a;
                            color: #dddddd;
                        }
                        .email-container {
                            background-color: #2a2a2a;
                            color: #eeeeee;
                        }
                        .email-header {
                            background-color: #333333;
                            color: #ffffff;
                        }
                        .button {
                            background-color: #444444;
                            color: #ffffff;
                        }
                    }

                    /* Layout */
                    .email-container {
                        width: 100%;
                        max-width: 600px;
                        margin: 0 auto;
                        border: 1px solid #dddddd;
                        border-radius: 8px;
                        background-color: #ffffff;
                        overflow: hidden;
                    }

                    .email-header {
                        text-align: center;
                        padding: 20px;
                        background-color: #4CAF50;
                        color: #ffffff;
                    }

                    .email-content {
                        padding: 20px;
                    }

                    .email-footer {
                        text-align: center;
                        padding: 10px;
                        background-color: #f4f4f4;
                        font-size: 12px;
                        color: #666666;
                    }

                    .button {
                        display: inline-block;
                        padding: 10px 20px;
                        margin: 20px 0;
                        background-color: #4CAF50;
                        color: #ffffff;
                        text-decoration: none;
                        border-radius: 5px;
                    }

                    .button:hover {
                        background-color: #45a049;
                    }

                    .details {
                        background-color: #f9f9f9;
                        border: 1px solid #eeeeee;
                        padding: 10px;
                        border-radius: 5px;
                        margin-top: 10px;
                    }

                    .note {
                        font-size: 14px;
                        color: #555555;
                        margin-top: 20px;
                    }
                </style>
            </head>
            <body>
                <div class='email-container'>
                    <!-- Header -->
                    <div class='email-header'>
                        <h1>Password Reset Request!</h1>
                    </div>

                    <!-- Content -->
                    <div class='email-content'>
                        <p>Dear $admin_fullname,</p>
                        <p>We received a request to reset your password. If you made this request, please click the button below to reset your password:</p>
                        
                        <a href='https://admin.fitlads.in/user-auth/reset-password/?auth_token=$auth_token' class='button'>Reset Your Password</a>

                        <p>If you didn't request a password reset, you can safely ignore this email. Your password will remain unchanged.</p>
                        <p class='note'>This password reset link will expire in 10 minutes for your security.</p>

                        <p>Best regards,</p>
                        <p>The FitLads Team</p>
                    </div>

                    <!-- Footer -->
                    <div class='email-footer'>
                        <p>&copy; $year FitLads. All rights reserved.</p>
                    </div>
                </div>
            </body>
            </html>
        ";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
?>