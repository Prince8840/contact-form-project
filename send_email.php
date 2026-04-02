<?php

require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

// IMPORTANT: Fully-qualified class name
$mail = new \PHPMailer\PHPMailer\PHPMailer(true);

try {

    /* ========= BREVO SMTP ========= */
    $mail->isSMTP();
    $mail->Host       = 'smtp-relay.brevo.com';
    $mail->SMTPAuth   = true;
    $mail->Username = 'a14774001@smtp-brevo.com';
    $mail->Password = '18NLkZcQHOUFKngM';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    /* ========= SENDER (Brevo VERIFIED email) ========= */
    $mail->setFrom('sittu7745kumar@gmail.com', 'Website Contact');

    /* ========= RECEIVER (ADMIN – FIXED) ========= */
    $mail->addAddress('sittu7745kumar@gmail.com');

    /* ========= FORM DATA ========= */
    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $mobile  = $_POST['mobile'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $company = $_POST['company'] ?? '';
    $message = $_POST['message'] ?? '';

    if (!empty($email)) {
        $mail->addReplyTo($email, $name);
    }

    /* ========= EMAIL CONTENT ========= */
    $mail->isHTML(true);
    $mail->Subject = 'New Contact Form Submission';

    $mail->Body = "
        <h2>New Contact Message</h2>
        <p><b>Name:</b> $name</p>
        <p><b>Email:</b> $email</p>
        <p><b>Mobile:</b> $mobile</p>
        <p><b>Subject:</b> $subject</p>
        <p><b>Company:</b> $company</p>
        <p><b>Message:</b><br>$message</p>
    ";

    $mail->send();
    echo '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Response Submitted</title>
        <style>
            body{
                margin:0;
                padding:0;
                height:100vh;
                display:flex;
                justify-content:center;
                align-items:center;
                background:#f3f2f1;
                font-family:Segoe UI, Arial, sans-serif;
            }
            .success-card{
                background:#ffffff;
                width:420px;
                padding:40px 30px;
                border-radius:8px;
                box-shadow:0 4px 12px rgba(0,0,0,0.15);
                text-align:center;
            }
            .check{
                font-size:48px;
                color:#107c10;
                margin-bottom:15px;
            }
            h2{
                margin:0;
                font-size:22px;
                color:#323130;
            }
            p{
                margin:12px 0 25px;
                color:#605e5c;
                font-size:14px;
            }
            a{
                display:inline-block;
                padding:10px 24px;
                background:#106ebe;
                color:#fff;
                text-decoration:none;
                border-radius:4px;
                font-size:14px;
                font-weight:500;
            }
            a:hover{
                background:#005a9e;
            }
        </style>
    </head>
    <body>

        <div class="success-card">
            <div class="check">✔</div>
            <h2>Message sent successfully</h2>
            <p>Your response has been recorded.</p>

            <!-- Next Submission -->
            <a href="index.html">Submit another response</a>
        </div>

    </body>
    </html>
    ';


} catch (\PHPMailer\PHPMailer\Exception $e) {
    echo 'Mail Error: ' . $mail->ErrorInfo;
}
