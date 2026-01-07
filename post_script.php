<?php
try {
    $bdd = new PDO('mysql:host=localhost;dbname=test;charset=utf8', 'root', '');
} catch(Exception $e) {
    die('Erreur : '.$e->getMessage());
}

$nom = $_POST['nom'];
$chambre = $_POST['chambre'];
$categorie = $_POST['categorie'];

// Vérifier si le client existe déjà
$verif = $bdd->prepare("SELECT * FROM client WHERE chambre = ?");
$verif->execute([$chambre]);

if ($verif->rowCount() > 0) {
    // 🔁 Modifier
    $update = $bdd->prepare("UPDATE client SET nom=?, categorie=? WHERE chambre=?");
    $update->execute([$nom, $categorie, $chambre]);
} else {
    // ➕ Ajouter
    $insert = $bdd->prepare("INSERT INTO client (nom, chambre, categorie) VALUES (?, ?, ?)");
    $insert->execute([$nom, $chambre, $categorie]);
}

header("Location: formulaire.html");
exit;
?>
