<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $to = "dawidszymczak92@gmail.com"; // ← TU WPISZ SWÓJ EMAIL
    $subject = "Nowa wiadomość ze strony Warta kajaki";

    $body = "Imię: $name\n";
    $body .= "Email: $email\n\n";
    $body .= "Wiadomość:\n$message";

    $headers = "From: $email";

    if (mail($to, $subject, $body, $headers)) {
        echo "<h2>Wiadomość wysłana ✅</h2>";
    } else {
        echo "<h2>Błąd wysyłki ❌</h2>";
    }
}
?>