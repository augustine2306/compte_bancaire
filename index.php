<?php

//pour proteger la page
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
    }


include 'connexion.php';

// Ajouter un compte si le formulaire est soumis
if(isset($_POST['submit'])) {
    $nom = $_POST['nom_client'];
    $solde = $_POST['solde'];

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
    <title>Liste des Comptes</title>
    <link rel="stylesheet" href="style.php">
    <style>
        /* Tableau avec en-tête gris */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ccc;
        }

        th {
            background-color: #808080; /* gris */
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        /* Boutons */
        .button {
            display: inline-block;
            padding: 8px 15px;
            margin: 5px 2px;
            background-color: #007BFF; /* bleu */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .button:hover {
            opacity: 0.9;
        }

        .button.audit {
            float: right; /* mettre à droite */
            background-color: #28a745; /* vert pour audit */
        }

        /* Formulaire ajout */
        .form-group {
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        /* Container */
        .container {
            width: 900px;
            margin: 50px auto;
        }

        h1 {
            text-align: center;
        }

    </style>
</head>
<body>
<div class="container">
    <h1>Liste des Comptes</h1>

    <!-- Bouton Voir Audit à droite -->

    <a class="button" href="ajout.php">Ajouter un compte</a>
    <a href="audit.php" class="button audit">Voir Audit</a>

    

    <!-- Tableau des comptes -->
    <table>
        <tr>
            <th>Numéro Compte</th>
            <th>Nom Client</th>
            <th>Solde</th>
            <th>Actions</th>
        </tr>
     <?php
$stmt = $pdo->query("SELECT * FROM compte ORDER BY numero_compte ASC");

while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

echo "<tr>";
echo "<td>".$row['numero_compte']."</td>";
echo "<td>".$row['nom_client']."</td>";
echo "<td>".$row['solde']."</td>";

echo "<td>";

echo "<a href='modifier.php?id=".$row['numero_compte']."' class='button'>Modifier</a>";

if($_SESSION['role']=='admin'){
echo "<a href='supprimer.php?id=".$row['numero_compte']."' 
class='button' 
style='background:red'
onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer ce compte ?');\">
Supprimer
</a>";
}

echo "</td>";
echo "</tr>";

}
?>

</td>
    </table>

    <div style="text-align:right">

Utilisateur : <b><?= $_SESSION['username'] ?>

<a href="logout.php" class="button" style="background:blue">Deconnecter</a>

</div>
</div>
</body>
</html>