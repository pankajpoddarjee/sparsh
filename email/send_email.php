<?php  
require 'vendor/autoload.php';
include 'templates.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $position = $_POST['position'];
    $status = $_POST['status'];

    // choose template
    $template = ($status == "Selected") ? $selectionTemplate : $rejectionTemplate;

    // replace placeholders
    $message = str_replace(
        ["[CandidateName]", "[Position]"],
        [$name, $position],
        $template
    );

    $mail = new PHPMailer(true);

    try {

        // SMTP SETTINGS
        $mail->isSMTP();
        $mail->Host       = "smtp.gmail.com";
        $mail->SMTPAuth   = true;
        $mail->Username   = "your_email@gmail.com";
        $mail->Password   = "your_app_password";
        $mail->SMTPSecure = "tls";
        $mail->Port       = 587;

        // EMAIL SETTINGS
        $mail->setFrom("hr@gmail.com", "HR Team");
        $mail->addAddress($email);
        $mail->Subject = "Update Regarding Your Application";
        $mail->Body    = $message;

        $mail->send();

        echo "<h2>Email Sent Successfully!</h2>";

    } catch (Exception $e) {
        echo "Failed to send email. Error: {$mail->ErrorInfo}";
    }
}
?>
