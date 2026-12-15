<?php

session_start();

require_once "db.php";
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
$color = "#d7220e";
$class = "info";
$melding = "";

if (isset($_GET['error'])) {
    if ($_GET['error'] === 'gebruiker_niet_gevonden') {
        $melding = "Gebruiker bestaat niet meer.";
    }
    elseif ($_GET['error'] === 'gebruiker_aangemaakt') {
        $color = "#0e9d22";
        $melding = "Gebruiker succesvol aangemaakt. Log in met je nieuwe account.";
    }
    elseif ($_GET['error'] === 'onjuiste_inloggegevens') {
        $melding = "Onjuiste inloggegevens. Probeer het opnieuw.";
    }
    elseif ($_GET['error'] === 'onjuiste_inloggegevens_2') {
        $melding = "Onjuiste inloggegevens. Probeer het opnieuw.";
    }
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

    if (str_contains($_SERVER['REQUEST_URI'], 'error=onjuiste_inloggegevens')) {
        $_SESSION["email"] = $email;
        header("Location: inloggen.php?error=onjuiste_inloggegevens_2");
    }
    else {
        $_SESSION["email"] = $email;
        header("Location: inloggen.php?error=onjuiste_inloggegevens");
    }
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
    <?php
        if (isset($_GET['error'])) {
            if ($_GET['error'] === 'onjuiste_inloggegevens_2') {
                $class .= "herhaal";
            }
        }
    ?>
    <p class="<?php echo $class; ?>" style="color: <?php echo $color; ?>">
        <?php echo $melding; ?>
    </p>

    <form method="post">

        <input
            type="email"
            name="email"
            placeholder="E-mailadres"
            value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>"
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