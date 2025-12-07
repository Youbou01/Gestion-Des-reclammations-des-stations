<?php
session_start();

// Vérification du rôle
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
    header('Location: login.php');
    exit();
}

// Charger les réclamations
$data = file_get_contents('reclamations.json');
$reclamations = json_decode($data, true);

// Mise à jour de la priorité
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['priority'])) {
    foreach ($reclamations as &$reclamation) {
        if ($reclamation['id'] == $_POST['id']) {
            $reclamation['priorite'] = $_POST['priority'];
            $reclamation['history'][] = [
                "date" => date("Y-m-d H:i"),
                "action" => "Priorité mise à jour: " . $_POST['priority']
            ];
            file_put_contents('reclamations.json', json_encode($reclamations, JSON_PRETTY_PRINT));
            break;
        }
    }
    header('Location: admin.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion des Réclamations</title>
   <style>
    /* style.css */
body {
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding: 20px;
    background-color: #f5f6fa;
}

h1 {
    color: #2c3e50;
    text-align: center;
    margin-bottom: 30px;
    font-size: 2.2em;
    text-transform: uppercase;
    letter-spacing: 2px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin: 25px 0;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    background-color: white;
    border-radius: 8px;
    overflow: hidden;
}

th, td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #3498db;
    color: white;
    font-weight: bold;
    text-transform: uppercase;
    font-size: 0.9em;
}

tr:hover {
    background-color: #f5f5f5;
}

tr:nth-child(even) {
    background-color: #f8f9fa;
}

/* Status styling */
td[data-status="Résolu"] {
    color: #27ae60;
    font-weight: bold;
}

td[data-status="En cours"] {
    color: #f1c40f;
    font-weight: bold;
}

td[data-status="Non traité"] {
    color: #e74c3c;
    font-weight: bold;
}

/* Priority styling */
td[data-priority="Haute"] {
    color: #e74c3c;
    font-weight: bold;
}

td[data-priority="Moyenne"] {
    color: #f39c12;
    font-weight: bold;
}

td[data-priority="Basse"] {
    color: #2ecc71;
    font-weight: bold;
}

/* Details link styling */
a {
    color: #3498db;
    text-decoration: none;
    padding: 5px 10px;
    border-radius: 4px;
    transition: all 0.3s ease;
}

a:hover {
    background-color: #3498db;
    color: white;
}

/* Responsive design */
@media screen and (max-width: 768px) {
    table {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    }
    
    th, td {
        padding: 10px;
    }
}
   </style>
</head>
<body>
    <h1>Gestion des Réclamations</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Station</th>
            <th>Type</th>
            <th>Gravité</th> <!-- Only keeping Gravité -->
            <th>Description</th>
            <th>Status</th> <!-- Displaying Status -->
            <th>Nom de l'Assistant</th> <!-- Displaying Assistant's Name -->
            <th>Détails</th> <!-- Link to details page -->
        </tr>
        <?php foreach ($reclamations as $reclamation): ?>
            <tr>
                <td><?= htmlspecialchars($reclamation['id']) ?></td>
                <td><?= htmlspecialchars($reclamation['nom']) ?> <?= htmlspecialchars($reclamation['prenom']) ?></td>
                <td><?= htmlspecialchars($reclamation['station']) ?></td>
                <td><?= htmlspecialchars($reclamation['type']) ?></td>
                <td><?= htmlspecialchars($reclamation['gravite']) ?></td> <!-- Displaying Gravité -->
                <td><?= htmlspecialchars($reclamation['description']) ?></td>
                <td><?= htmlspecialchars($reclamation['status']) ?></td> <!-- Displaying Status -->
                <td><?= htmlspecialchars($reclamation['details_assistant']) ?></td> <!-- Displaying Assistant's Name -->
                <td>
                    <a href="dtails.php?id=<?= $reclamation['id'] ?>">Voir Détails</a> <!-- Détails link -->
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
