<?php

function sendMail($to, $subject, $body) {

    $from = "yourgmail@gmail.com";        // 👈 your gmail
    $password = "APP_PASSWORD_HERE";      // 👈 app password

    $headers = "From: JEEVCHI <$from>\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    ini_set("SMTP", "smtp.gmail.com");
    ini_set("smtp_port", "587");
    ini_set("sendmail_from", $from);

    return mail($to, $subject, $body, $headers);
}
