<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $initial = $_POST['initial'] ?? '';
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['mail'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';


    $to = "";
    $subject = "New Enquiry from Website Form";

    $message = "
    Name: $name $initial\n
    Phone: $phone\n
    Email: $mail\n
    Mobile: $phone\n
    Subject: $subject\n
    Message: $message
    ";

    // BigRock-safe headers
    $headers  = "From: \r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    if (mail($to, $subject, $message, $headers)) {
        echo "<script>window.location.href='./index.html';</script>";
    } else {
        echo "<script>alert('Mail sending failed');window.location.href='./index.html';</script>";
    }
}
?>
