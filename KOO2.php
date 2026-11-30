<?php
session_start();

$message_succes = "";
$message_erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['new_username'], $_POST['new_password'])) {
    $username_brut = trim($_POST['new_username']);
    $password_brut = $_POST['new_password'];

    if ($username_brut === "" || $password_brut === "") {
        $message_erreur = "Veuillez remplir tous les champs.";
    } else {
        // Sauvegarde temporaire en session (en attendant une base de données PDO)
        $_SESSION['comptes'][$username_brut] = password_hash($password_brut, PASSWORD_DEFAULT);

        $username = htmlspecialchars($username_brut, ENT_QUOTES, 'UTF-8');
        $message_succes = "<p><strong>Compte créé avec succès pour " . $username . " !</strong></p>"
                        . "<p><a href='KOO2.php'>Cliquez ici pour vous connecter</a></p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte - Koo2fourchette</title>
    <link rel="stylesheet" href="csskoo2fourchette.css">
</head>
<body>
    <div class="form-box">
        <h2>Inscription</h2>

        <?php if ($message_succes !== ""): ?>
            <div class="alert-success"><?php echo $message_succes; ?></div>
        <?php endif; ?>

        <?php if ($message_erreur !== ""): ?>
            <div class="alert-error"><?php echo htmlspecialchars($message_erreur, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form action="creation_compte.php" method="POST">
            <div class="form-group">
                <label for="new_username">Nom d'utilisateur :</label>
                <input type="text" name="new_username" id="new_username" required>
            </div>

            <div class="form-group">
                <label for="new_password">Mot de passe :</label>
                <input type="password" name="new_password" id="new_password" required>
            </div>

            <button type="submit">Créer mon compte</button>
        </form>

        <p style="margin-top: 1rem;">
            Déjà inscrit ? <a href="KOO2.php">Connectez-vous ici</a><br>
            <a href="index.html">Retour à l'accueil</a>
        </p>
    </div>
</body>
</html>