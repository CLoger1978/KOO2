<?php
session_start();

$prenom = $_GET["prenom"] ?? ($_SESSION["user"] ?? "Non renseigné");
$ville = $_GET["ville"] ?? "Non renseignée";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Koo2fourchette</title>
    <link rel="stylesheet" href="csskoo2fourchette.css">
</head>
<body>
    <div class="form-box">
        <h2>Profil membre</h2>

        <p style="margin-bottom: 0.5rem;">
            <strong>Prénom / Pseudo :</strong> <?php echo htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8'); ?>
        </p>
        <p style="margin-bottom: 1.5rem;">
            <strong>Ville :</strong> <?php echo htmlspecialchars($ville, ENT_QUOTES, 'UTF-8'); ?>
        </p>

        <div class="auth-actions">
            <a class="btn-auth block1" href="deposer_recette.php">Déposer une recette</a>
            <a class="btn-auth block2" href="index.html">Retour à l'accueil</a>
        </div>
    </div>
</body>
</html>