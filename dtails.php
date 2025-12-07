<?php
// Assuming you have logic to retrieve the specific complaint from reclamations.json
// and show the details based on the ID passed in the URL (details.php?id=1).
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $data = file_get_contents('reclamations.json');
    $reclamations = json_decode($data, true);
    
    $reclamation = null;
    foreach ($reclamations as $r) {
        if ($r['id'] == $id) {
            $reclamation = $r;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la Réclamation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 60%;
            max-width: 900px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
        }

        .details {
            margin-top: 20px;
        }

        .details h3 {
            color: #2980b9;
        }

        .details p {
            font-size: 16px;
            line-height: 1.6;
        }

        .details .label {
            font-weight: bold;
            margin-top: 10px;
        }

        .history ul {
            list-style-type: none;
            padding: 0;
        }

        .history li {
            background-color: #f9f9f9;
            margin: 5px 0;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .history .history-item {
            margin: 5px 0;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px;
            background-color: #2980b9;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .back-link:hover {
            background-color: #3498db;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Détails de la Réclamation</h1>

        <?php if ($reclamation): ?>
            <div class="details">
                <h3>Réclamation ID: <?= htmlspecialchars($reclamation['id']) ?></h3>
                <p><span class="label">Nom:</span> <?= htmlspecialchars($reclamation['nom']) ?> <?= htmlspecialchars($reclamation['prenom']) ?></p>
                <p><span class="label">Station:</span> <?= htmlspecialchars($reclamation['station']) ?></p>
                <p><span class="label">Wilaya:</span> <?= htmlspecialchars($reclamation['wilaya']) ?></p> <!-- Added Wilaya -->
                <p><span class="label">Type de problème:</span> <?= htmlspecialchars($reclamation['type']) ?></p>
                <p><span class="label">Gravité:</span> <?= htmlspecialchars($reclamation['gravite']) ?></p>
                <p><span class="label">Description:</span> <?= htmlspecialchars($reclamation['description']) ?></p>
                <p><span class="label">Status:</span> <?= htmlspecialchars($reclamation['status']) ?></p>
                <p><span class="label">Nom de l'Assistant:</span> <?= htmlspecialchars($reclamation['details_assistant']) ?></p>
                
                <h3>Historique:</h3>
                <div class="history">
                    <ul>
                        <?php foreach ($reclamation['history'] as $event): ?>
                            <li class="history-item">
                                <?= htmlspecialchars($event['date']) ?> - <?= htmlspecialchars($event['action']) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <a href="admin.php" class="back-link">Retour à la liste des réclamations</a>
        <?php else: ?>
            <p>Réclamation introuvable.</p>
        <?php endif; ?>
    </div>
</body>
</html>
