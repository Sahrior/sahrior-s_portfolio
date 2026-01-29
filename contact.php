<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name    = htmlspecialchars($_POST["name"]);
    $email   = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

    $to = "sahriorshovon@gmail.com";
    $subject = "New Contact Message from Portfolio";
    
    $body = "
    Name: $name\n
    Email: $email\n\n
    Message:\n$message
    ";

    $headers = "From: $email";

    if (mail($to, $subject, $body, $headers)) {
        header("Location: thankyou.html");
    } else {
        echo "Failed to send message. Please try again later.";
    }
}
?>
