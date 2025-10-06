<?php
// ✅ Include PHPMailer classes (manual way, since you downloaded PHPMailer-master)
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include "db.php"; // ✅ your DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $message = $_POST['message'];

    // ✅ Insert into database
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, contact, address, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $contact, $address, $message);
    $stmt->execute();
    $stmt->close();

    // ✅ Send email using PHPMailer (Admin Notification)
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';   // Gmail SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'samruddhidhamale3@gmail.com'; // Your Gmail
        $mail->Password   = 'uqrf ihqt ucnc kodk';   // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients (Admin gets notification)
        $mail->setFrom('samruddhidhamale3@gmail.com', 'Pramanik Sonar Website');
        $mail->addAddress('samruddhidhamale3@gmail.com'); // Admin email
        $mail->addReplyTo($email, $name); // ✅ So you can reply directly to user

        // Content for Admin
        $mail->isHTML(true);
        $mail->Subject = "New Contact Form Message from $name";
        $mail->Body    = "
            <h3>New Contact Submission</h3>
            <p><b>Name:</b> $name</p>
            <p><b>Email:</b> $email</p>
            <p><b>Contact:</b> $contact</p>
            <p><b>Address:</b> $address</p>
            <p><b>Message:</b> $message</p>
        ";

        $mail->send();

        // ✅ Send Thank You Email to User
        $thankYou = new PHPMailer(true);
        $thankYou->isSMTP();
        $thankYou->Host       = 'smtp.gmail.com';
        $thankYou->SMTPAuth   = true;
        $thankYou->Username   = 'samruddhidhamale3@gmail.com'; 
        $thankYou->Password   = 'uqrf ihqt ucnc kodk';
        $thankYou->SMTPSecure = 'tls';
        $thankYou->Port       = 587;

        $thankYou->setFrom('samruddhidhamale3@gmail.com', 'Pramanik Sonar Website');
        $thankYou->addAddress($email, $name); // ✅ Send to user

        $thankYou->isHTML(true);
        $thankYou->Subject = "Thank you for contacting us!";
        $thankYou->Body    = "
            <h3>Hello $name,</h3>
            <p>Thank you for reaching out to us. We have received your message and our team will get back to you soon.</p>
            <br>
            <p style='color:gray;font-size:14px;'>Regards,<br>Pramanik Sonar Website</p>
        ";

        $thankYou->send();

        echo "<script>alert('Thank you! Your message has been sent.'); window.location.href='contact.html';</script>";

    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>


