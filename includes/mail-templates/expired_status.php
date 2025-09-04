<?php
    //Import PHPMailer classes into the global namespace
    //These must be at the top of your script, not inside a function
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    //Load Composer's autoloader
    require '../../php-mailer/Exception.php';
    require '../../php-mailer/PHPMailer.php';
    require '../../php-mailer/SMTP.php';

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
        $mail->addAddress($guardian_email);     //Add a recipient

        //Content
        $mail->isHTML(true);                              //Set email format to HTML
        $mail->Subject = 'We Miss You Already! Renew Your FitLads Membership';
        $mail->Body    = "
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <style>
                    /* General Reset */
                    body, h1, h2, p {
                        margin: 0;
                        padding: 0;
                        font-family: Arial, sans-serif;
                    }

                    /* Light and Dark Mode */
                    body {
                        background-color: #ffffff;
                        color: #000000;
                    }
                    @media (prefers-color-scheme: dark) {
                        body {
                            background-color: #1a1a1a;
                            color: #e6e6e6;
                        }
                    }

                    /* Container */
                    .container {
                        width: 100%;
                        max-width: 600px;
                        margin: 0 auto;
                        padding: 20px;
                        background-color: inherit;
                        border-radius: 8px;
                        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                    }

                    /* Header */
                    .header {
                        text-align: center;
                        padding: 20px 0;
                    }
                    .header h1 {
                        font-size: 26px;
                        color: #007bff;
                    }
                    @media (prefers-color-scheme: dark) {
                        .header h1 {
                            color: #66b3ff;
                        }
                    }

                    /* Content */
                    .content {
                        padding: 20px;
                        line-height: 1.6;
                    }
                    .content h2 {
                        font-size: 18px;
                        color: #333333;
                    }
                    @media (prefers-color-scheme: dark) {
                        .content h2 {
                            color: #cccccc;
                        }
                    }
                    .content p {
                        font-size: 16px;
                    }

                    /* Payment Details */
                    .payment-details {
                        margin: 20px 0;
                        padding: 15px;
                        background-color: #f2f2f2;
                        border-radius: 4px;
                    }
                    @media (prefers-color-scheme: dark) {
                        .payment-details {
                            background-color: #2b2b2b;
                        }
                    }

                    /* Footer */
                    .footer {
                        text-align: center;
                        padding: 20px;
                        font-size: 14px;
                        color: #666666;
                    }
                    @media (prefers-color-scheme: dark) {
                        .footer {
                            color: #999999;
                        }
                    }

                    a {
                        color: #007bff;
                        text-decoration: none;
                    }
                    @media (prefers-color-scheme: dark) {
                        a {
                            color: #66b3ff;
                        }
                    }
                </style>
            </head>
            <body>
                <div class='container'>
                    <!-- Header Section -->
                    <div class='header'>
                    <h1>Membership Expired</h1>
                    </div>

                    <!-- Content Section -->
                    <div class='content'>
                        <h2>Dear $member_fullname,</h2>
                        <p>
                            We hope you've enjoyed your time with FitLads Youth! Unfortunately, your membership has now expired as of <strong>$last_date</strong>.
                        </p>
                        <br>
                        <p>
                             But it's not too late! You can easily renew your membership by contacting your nearest FitLads Center. Continue to help your child develop strong, healthy habits through our fun, expert-led programs.
                        </p>
                        <br>
                        <p>
                            For any questions or assistance, please feel free to reach out to us at info.fitlads.in.
                        </p>
                    </div>

                    <!-- Footer Section -->
                    <div class='footer'>
                        <p>We hope to see you back at FitLads Youth soon!</p>
                        <p>&copy; $year FitLads Youth. All rights reserved.</p>
                    </div>
                </div>
            </body>
            </html>
        ";
        $mail->send();
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
?>