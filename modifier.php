<?php

//pour proteger la page
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

include 'connexion.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM compte WHERE numero_compte=?");
$stmt->execute([$id]);
$compte = $stmt->fetch();

if(isset($_POST['submit'])) {

    // envoyer l'utilisateur connecté au trigger
    $pdo->exec("SET @utilisateur = '".$_SESSION['username']."'");

    $nom = $_POST['nom_client'];
    $solde = $_POST['solde'];

    $stmt = $pdo->prepare("UPDATE compte SET nom_client=?, solde=? WHERE numero_compte=?");
    $stmt->execute([$nom, $solde, $id]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier un compte</title>

<style>

body{
    font-family: Arial;
    background:#f4f6f9;
}

.container{
    width:400px;
    margin:100px auto;
    background:white;
    padding:30px;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}

h1{
    text-align:center;
    margin-bottom:25px;
}

label{
    font-weight:bold;
}

input{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
}

.button{
    padding:10px 15px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    text-decoration:none;
    color:white;
}

.submit{
    background:#007BFF;
    width:100%;
}

.submit:hover{
    background:#0056b3;
}

.retour{
    background:#6c757d;
    display:inline-block;
    margin-top:10px;
}

.retour:hover{
    background:#545b62;
}

</style>

</head>

<body>

<div class="container">

<h1>Modifier un compte</h1>

<form method="POST">

<label>Nom Client</label>
<input type="text" name="nom_client" value="<?= $compte['nom_client'] ?>" required>

<label>Solde</label>
<input type="number" step="0.01" name="solde" value="<?= $compte['solde'] ?>" required>

<input type="submit" name="submit" value="Modifier" class="button submit">

</form>

<a href="index.php" class="button retour">Retour</a>

</div>

</body>
</html>