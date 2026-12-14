<?php

require_once "db.php";
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($conn->connect_error) {
        die($conn->connect_error);
    }

    $email = $_POST["email"];
    $voornaam = trim($_POST["voornaam"]);
    $achternaam = $_POST["achternaam"];
    $wachtwoord = $_POST["wachtwoord"];
    $klas = $_POST["klas"];

    $hashedPassword = password_hash($wachtwoord, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO gebruikers (email, voornaam, achternaam, wachtwoord, status, klas)
        VALUES (?, ?, ?, ?, 'leerling', ?)
    ");

    $stmt->bind_param("sssss", $email, $voornaam, $achternaam, $hashedPassword, $klas);

    if ($stmt->execute()) {
        echo "Account aangemaakt.";
        echo "Log in met je nieuwe account.";
        sleep(3);
        header("Location: inloggen.php");
    } else {
        echo "Gebruiker bestaat al.";
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Registreren</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-card">

    <h1>Account aanmaken</h1>

    <p>Gebruik bij voorkeur je schoolmailadres</p>

    <form method="post">

        <input
            type="email"
            name="email"
            placeholder="E-mailadres"
            required>

        <input
            type="text"
            name="voornaam"
            placeholder="Voornaam"
            required>

        <input
            type="text"
            name="achternaam"
            placeholder="Achternaam"
            required>

        <input
            type="password"
            name="wachtwoord"
            placeholder="Wachtwoord"
            required>
        
        <input
            type="text"
            name="klas"
            placeholder="Klas"
            required>

        <button class="login-btn" type="submit">
            Account aanmaken
        </button>

        <button
            class="secondary-btn"
            type="button"
            onclick="window.location.href='inloggen.php'">
            Terug naar inloggen
        </button>

    </form>

</div>

</body>
</html>