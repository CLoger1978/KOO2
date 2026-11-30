<?php
session_start();

$user_valide = "admin";
$pass_valide = "12345";
$message = "";
$est_erreur = false;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['username'], $_POST['password'])) {
    if ($_POST['username'] === $user_valide && $_POST['password'] === $pass_valide) {
        $_SESSION['user'] = $_POST['username'];
        header("Location: deposer_recette.php");
        exit();
    } else {
        $message = "Identifiants incorrects.";
        $est_erreur = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Koo2fourchette</title>
    <link rel="stylesheet" href="csskoo2fourchette.css">
</head>
<body>
    <div class="form-box">
        <h2>Se connecter</h2>

        <?php if ($message !== ""): ?>
            <div class="<?php echo $est_erreur ? 'alert-error' : 'alert-success'; ?>">
                <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form action="KOO2.php" method="POST">
            <div class="form-group">
                <label for="username">Nom d'utilisateur :</label>
                <input type="text" name="username" id="username" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe :</label>
                <input type="password" name="password" id="password" required>
            </div>

            <button type="submit">Se connecter</button>
        </form>

        <p style="margin-top: 1rem;">
            <a href="KOO2fourchette_maquette.html">Retour à l'accueil</a>
        </p>
    </div>
</body>
</html>