<?php
session_start();


if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Privé</title>
</head>
<body>
    <h1>Bienvenue dans votre espace sécurisé, <?php echo htmlspecialchars($_SESSION['user']); ?> !</h1>
    
    <p>Cette phrase n'est visible que par les personnes connectées.</p>

    <hr>
    <a href="logout.php">Se déconnecter</a>
</body>
</html>