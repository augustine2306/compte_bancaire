<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

if($_SESSION['role'] != 'admin'){
    echo "Accès refusé. Seul l'admin peut supprimer.";
    exit();
}

include 'connexion.php';

$id = $_GET['id'];

// envoyer l'utilisateur connecté au trigger
$pdo->exec("SET @utilisateur = '".$_SESSION['username']."'");

// suppression du compte
$stmt = $pdo->prepare("DELETE FROM compte WHERE numero_compte=?");
$stmt->execute([$id]);

header("Location: index.php");
exit();
?>