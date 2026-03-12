<?php
session_start();
include 'connexion.php';

if(isset($_POST['submit'])) {

    $nom = $_POST['nom_client'];
    $solde = $_POST['solde'];

    // envoyer l'utilisateur connecté au trigger
    $pdo->exec("SET @utilisateur = '".$_SESSION['username']."'");

    // insertion du compte
    $stmt = $pdo->prepare("INSERT INTO compte (nom_client, solde) VALUES (?, ?)");
    $stmt->execute([$nom, $solde]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un compte</title>
    <link rel="stylesheet" href="style.php">
</head>
<body>
<div class="container">
    <h1>Ajouter un Compte Bancaire</h1>
    <form method="POST">
        <div class="form-group">
            <label>Nom du client :</label>
            <input type="text" name="nom_client" placeholder="Ex: Jean" required>
        </div>
        <div class="form-group">
            <label>Solde initial :</label>
            <input type="number" step="0.01" name="solde" placeholder="Ex: 5000.00" required>
        </div>
        <button type="submit" name="submit" class="button" href="index.php">Ajouter</button>
        <a href="index.php" class="button" style="background-color:#6c757d;">Retour</a>
    </form>
</div>
</body>
</html>