<?php

session_start();

require_once "db.php";
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($conn->connect_error) {
        die($conn->connect_error);
    }

    $email = $_POST["email"];
    $wachtwoord = $_POST["wachtwoord"];

    $stmt = $conn->prepare("
        SELECT id, email, voornaam, achternaam, wachtwoord, status, klas
        FROM gebruikers
        WHERE email = ?
    ");

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {

        if (password_verify($wachtwoord, $user["wachtwoord"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["voornaam"] = $user["voornaam"];
            $_SESSION["achternaam"] = $user["achternaam"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["status"] = $user["status"];
            $_SESSION["klas"] = $user["klas"];

            header("Location: index.php");
            exit;
        }
    }

    echo "Verkeerde gebruikersnaam of wachtwoord.";
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Inloggen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-card">

    <h1>Inloggen</h1>

    <p>Log in om verder te gaan</p>
    <p>Inloggen en registreren is mogelijk</p>

    <form method="post">

        <input
            type="email"
            name="email"
            placeholder="E-mailadres"
            required>

        <input
            type="password"
            name="wachtwoord"
            placeholder="Wachtwoord"
            required>

        <button class="login-btn" type="submit">
            Inloggen
        </button>

        <button
            class="secondary-btn"
            type="button"
            onclick="window.location.href='registreren.php'">
            Account aanmaken
        </button>

    </form>

</div>

</body>
</html>