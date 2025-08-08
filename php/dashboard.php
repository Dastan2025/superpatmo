<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PatmoGPS</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="../index.html">Home</a>
        <a href="../about.html">About Us</a>
        <a href="../features.html">Key Features</a>
        <a href="../why.html">Why Choose Us</a>
        <a href="../solutions.html">Solutions</a>
        <a href="../contact.html">Contact</a>
        <a href="../faq.html">FAQ</a>
        <a href="logout.php">Logout</a>
    </nav>
    <section id="dashboard">
        <h1>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h1>
        <p>Your fleet management dashboard is under construction.</p>
    </section>
    <footer>
        <p>PATMO Tanzania Limited, Victoria Area, Off Bagamoyo Road Street, P.O. Box 3565, Dar es Salaam, Tanzania</p>
    </footer>
    <script src="../js/main.js"></script>
</body>
</html>