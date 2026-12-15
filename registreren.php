<?php

session_start();
require_once "db.php";
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
$class = "info";
$melding = "";

if (isset($_GET['error'])) {
    if ($_GET['error'] === 'gebruiker_bestaat_al') {
        echo "Gebruiker bestaat al. Probeer een andere mailadres te gebruiken.";
    }
    elseif ($_GET['error'] === 'fout_opgetreden') {
        echo "Er is iets misgegaan tijdens het aanmaken van je account. Probeer het later opnieuw.";
    }
    else {
        echo "Er is een fout opgetreden. Probeer het later nog een keer.";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($conn->connect_error) {
        die($conn->connect_error);
    }

    $email = $_POST["email"];
    $voornaam = trim($_POST["voornaam"]);
    $achternaam = $_POST["achternaam"];
    $wachtwoord = $_POST["wachtwoord"];
    $klas = $_POST["klas"] ?? "";

    $hashedPassword = password_hash($wachtwoord, PASSWORD_DEFAULT);
    $check = $conn->prepare("
        SELECT id
        FROM gebruikers
        WHERE email = ?
    ");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $_SESSION["email"] = $email;
        $_SESSION["voornaam"] = $voornaam;
        $_SESSION["achternaam"] = $achternaam;
        header("Location: registreren.php?error=gebruiker_bestaat_al");
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO gebruikers (email, voornaam, achternaam, wachtwoord, status)
        VALUES (?, ?, ?, ?, 'leerling')
    ");

    $stmt->bind_param("ssss", $email, $voornaam, $achternaam, $hashedPassword);

    if ($stmt->execute()) {
        $_SESSION["email"] = $email;
        header("Location: inloggen.php?error=gebruiker_aangemaakt");
        unset($_SESSION["voornaam"]);
        unset($_SESSION["achternaam"]);
        exit;
    }
    else {
        $_SESSION["email"] = $email;
        $_SESSION["voornaam"] = $voornaam;
        $_SESSION["achternaam"] = $achternaam;
        header("Location: registreren.php?error=fout_opgetreden");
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

    <p>Gebruik je schoolmailadres</p>
    <p class="<?php echo $class; ?>" style="color: red;">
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
            type="text"
            name="voornaam"
            placeholder="Voornaam"
            value="<?php echo htmlspecialchars($_SESSION['voornaam'] ?? ''); ?>"
            required>

        <input
            type="text"
            name="achternaam"
            placeholder="Achternaam"
            value="<?php echo htmlspecialchars($_SESSION['achternaam'] ?? ''); ?>"
            required>

        <input
            type="password"
            name="wachtwoord"
            placeholder="Wachtwoord"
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