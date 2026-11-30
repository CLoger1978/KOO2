<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: KOO2.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Déposer des recettes - Koo2fourchette</title>
    <link rel="stylesheet" href="csskoo2fourchette.css">
</head>
<body>
    <div class="form-box" style="max-width: 650px;">
        <h2>Espace sécurisé</h2>
        <p>Bienvenue, <strong><?php echo htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8'); ?></strong> !</p>
        <p>Cette page est réservée aux utilisateurs connectés.</p>
        <hr style="margin: 1rem 0;">
        <a href="logout.php">Se déconnecter</a>
    </div>
</body>
</html>