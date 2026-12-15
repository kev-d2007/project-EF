<?php
require_once 'db.php';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if (!isset($_SESSION['user_id'])) {
    header("Location: inloggen.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT id, email, voornaam, achternaam, status, klas
    FROM gebruikers
    WHERE id = ?
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    session_destroy();
    header("Location: inloggen.php?error=gebruiker_niet_gevonden");
    exit;
}

$user = $result->fetch_assoc();

$_SESSION['email'] = $user['email'];
$_SESSION['voornaam'] = $user['voornaam'];
$_SESSION['achternaam'] = $user['achternaam'];
$_SESSION['status'] = $user['status'];
$_SESSION['klas'] = $user['klas'];