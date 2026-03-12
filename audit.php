<?php
//pour proteger la page
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
    }

include 'connexion.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Audit Comptes</title>
    <link rel="stylesheet" href="style.php">
    <style>
        /* Tableau sans fond noir, texte standard */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            color: #000;  /* texte noir */
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ccc; /* bordure gris clair */
        }

        /* En-tête gris */
        th {
            background-color: #808080;
            color: #fff;
        }

        /* Lignes paires légèrement gris clair */
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        /* Couleurs des actions dans le tableau */
        .ajout { color: #28a745; font-weight: bold; }       /* vert */
        .modifier { color: #007BFF; font-weight: bold; }   /* bleu */
        .supprimer { color: #dc3545; font-weight: bold; }  /* rouge */

        /* Ligne résumé en bas */
        .resume {
            background-color: #e0e0e0;  /* gris clair */
            font-weight: bold;
            text-align: left;
        }
        .resume .ajout { color: #28a745; }
        .resume .modifier { color: #007BFF; }
        .resume .supprimer { color: #dc3545; }
    </style>
</head>
<body>
<div class="container">
    <h1>Audit des Comptes</h1>
    <a class="button" href="index.php">Retour aux Comptes</a>

    <table>
        <tr>
            <th>ID Audit</th>
            <th>Type Action</th>
            <th>Date</th>
            <th>Numéro Compte</th>
            <th>Nom Client</th>
            <th>Solde Ancien</th>
            <th>Solde Nouveau</th>
            <th>Utilisateur</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT * FROM audit_compte ORDER BY date_mise_a_jour DESC");
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $class = $row['type_action'];
            echo "<tr>";
            echo "<td>".$row['id_audit']."</td>";
            echo "<td class='{$class}'>".$row['type_action']."</td>";
            echo "<td>".$row['date_mise_a_jour']."</td>";
            echo "<td>".$row['numero_compte']."</td>";
            echo "<td>".$row['nom_client']."</td>";
            echo "<td>".$row['solde_ancien']."</td>";
            echo "<td>".$row['solde_nouveau']."</td>";
            echo "<td>".$row['utilisateur']."</td>";
            echo "</tr>";
        }

        $stmtCount = $pdo->query("
            SELECT 
                SUM(type_action='ajout') AS total_ajout,
                SUM(type_action='modifier') AS total_modif,
                SUM(type_action='supprimer') AS total_suppr
            FROM audit_compte
        ");
        $count = $stmtCount->fetch(PDO::FETCH_ASSOC);
        ?>
        <!-- Ligne résumé colorée -->
        <tr class="resume">
            <td colspan="2">Total</td>
            <td colspan="6">
                <span class="ajout">Ajouts : <?= $count['total_ajout'] ?></span> |
                <span class="modifier">Modifications : <?= $count['total_modif'] ?></span> |
                <span class="supprimer">Suppressions : <?= $count['total_suppr'] ?></span>
            </td>
        </tr>
    </table>
</div>
</body>
</html>