<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: KOO2.php");
    exit();
}

$message_succes = "";
$message_erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = trim($_POST['titre'] ?? '');
    $categorie = trim($_POST['categorie'] ?? '');
    $temps = trim($_POST['temps'] ?? '');
    $ingredients = trim($_POST['ingredients'] ?? '');
    $etapes = trim($_POST['etapes'] ?? '');

    if ($titre === "" || $ingredients === "" || $etapes === "") {
        $message_erreur = "Veuillez remplir le titre, les ingrédients et les étapes.";
    } else {
        $_SESSION['recettes'][] = [
            'titre' => $titre,
            'categorie' => $categorie,
            'temps' => $temps,
            'ingredients' => $ingredients,
            'etapes' => $etapes,
            'auteur' => $_SESSION['user']
        ];
        $message_succes = "Votre recette « " . htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') . " » a bien été publiée !";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Déposer une recette - Koo2fourchette</title>
    <link rel="stylesheet" href="csskoo2fourchette.css">
</head>
<body>
    <div class="top-bar">
        <div>Connecté en tant que <strong><?php echo htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
        <div class="auth-actions">
            <a class="btn-auth block1" href="index.html">Accueil</a>
            <a class="btn-auth block2" href="profil.php?prenom=<?php echo urlencode($_SESSION['user']); ?>">Mon profil</a>
            <a class="btn-auth block2" href="logout.php">Se déconnecter</a>
        </div>
    </div>

    <div class="form-box" style="max-width: 650px;">
        <h2>Déposer une nouvelle recette</h2>

        <?php if ($message_succes !== ""): ?>
            <div class="alert-success"><?php echo $message_succes; ?></div>
        <?php endif; ?>

        <?php if ($message_erreur !== ""): ?>
            <div class="alert-error"><?php echo htmlspecialchars($message_erreur, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form action="deposer_recette.php" method="POST">
            <div class="form-group">
                <label for="titre">Titre de la recette :</label>
                <input type="text" name="titre" id="titre" placeholder="Ex : Tarte aux pommes rustique" required>
            </div>

            <div class="form-group">
                <label for="categorie">Catégorie :</label>
                <select name="categorie" id="categorie" style="width: 100%; padding: 0.6rem; border: 1px solid #cbd5e1; border-radius: 5px;">
                    <option value="Entrée">Entrée</option>
                    <option value="Plat" selected>Plat</option>
                    <option value="Dessert">Dessert</option>
                    <option value="Minceur">Minceur</option>
                </select>
            </div>

            <div class="form-group">
                <label for="temps">Temps de préparation :</label>
                <input type="text" name="temps" id="temps" placeholder="Ex : 25 min">
            </div>

            <div class="form-group">
                <label for="ingredients">Ingrédients :</label>
                <textarea name="ingredients" id="ingredients" rows="4" style="width: 100%; padding: 0.6rem; border: 1px solid #cbd5e1; border-radius: 5px;" required></textarea>
            </div>

            <div class="form-group">
                <label for="etapes">Étapes de préparation :</label>
                <textarea name="etapes" id="etapes" rows="5" style="width: 100%; padding: 0.6rem; border: 1px solid #cbd5e1; border-radius: 5px;" required></textarea>
            </div>

            <button type="submit">Publier la recette</button>
        </form>

        <?php if (!empty($_SESSION['recettes'])): ?>
            <h3 style="margin-top: 2rem; color: var(--primary);">Vos recettes déposées</h3>
            <?php foreach (array_reverse($_SESSION['recettes']) as $recette): ?>
                <div style="border: 1px solid var(--border); border-radius: 6px; padding: 1rem; margin-top: 0.75rem; background: var(--bg);">
                    <strong><?php echo htmlspecialchars($recette['titre'], ENT_QUOTES, 'UTF-8'); ?></strong>
                    <span style="color: var(--muted); font-size: 0.9rem;">
                        (<?php echo htmlspecialchars($recette['categorie'], ENT_QUOTES, 'UTF-8'); ?>
                        <?php if ($recette['temps'] !== "") echo " - " . htmlspecialchars($recette['temps'], ENT_QUOTES, 'UTF-8'); ?>)
                    </span>
                    <p style="margin-top: 0.5rem; white-space: pre-line;"><?php echo htmlspecialchars($recette['etapes'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>