<?php
$ville = isset($_GET["ville"]) ? htmlspecialchars($_GET["ville"], ENT_QUOTES, 'UTF-8') : "Non renseignée";
$prenom = isset($_GET["prenom"]) ? htmlspecialchars($_GET["prenom"], ENT_QUOTES, 'UTF-8') : "Non renseigné";

echo "Ville : " . $ville . "<br>";
echo "Prénom : " . $prenom;
?>