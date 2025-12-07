<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Charger le fichier JSON
    $data = file_get_contents('reclamations.json');
    $reclamations = json_decode($data, true) ?? [];

    // Nouvelle réclamation
    $newReclamation = [
        "id" => count($reclamations) + 1,
        "nom" => htmlspecialchars($_POST['nom']),
        "prenom" => htmlspecialchars($_POST['prenom']),
        "wilaya" => htmlspecialchars($_POST['wilaya']),
        "station" => htmlspecialchars($_POST['station']),
        "type" => htmlspecialchars($_POST['type']),
        "gravite" => htmlspecialchars($_POST['gravite']),
        "description" => htmlspecialchars($_POST['description']),
        "history" => [
            [
                "date" => date("Y-m-d H:i"),
                "action" => "Réclamation ajoutée"
            ]
        ]
    ];

    // Ajouter au tableau et sauvegarder
    $reclamations[] = $newReclamation;
    file_put_contents('reclamations.json', json_encode($reclamations, JSON_PRETTY_PRINT));

    // Redirection
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Réclamation</title>

    <style>
        /* Réinitialisation */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    backdrop-filter: blur(5px);
    color: white;
    background-image: url('back.jpg'); /* Remplacez 'background.jpg' par le chemin de votre image */
}

.container {
    background: rgba(78, 75, 75, 0.85);
    padding: 30px;
    border-radius: 10px;
    width: 600px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    text-align: center;
}

h1 {
    font-size: 22px;
    margin-bottom: 20px;
    color: yellow;
}

form {
    display: flex;
    flex-direction: column;
}

label {
    text-align: left;
    font-weight: bold;
    margin-top: 10px;
}

input, select, textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: none;
    border-radius: 5px;
    background: #333;
    color: white;
}

button {
    margin-top: 20px;
    padding: 10px;
    background: yellow;
    color: black;
    font-size: 16px;
    font-weight: bold;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background 0.3s;
}

button:hover {
    background: orange;
}

    </style>
</head>
<body>
    <div class="container">
        <h1>Ajouter une Réclamation</h1>
        <form action="add.php" method="POST" id="reclamationForm">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required>
            
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" required>

            <label for="prenom">wilaya:</label>
            <input type="text" id="wilaya" name="wilaya" required>
            
            <label for="station">Station :</label>
            <input type="text" id="station" name="station" required>
            
            <label for="type">Type de Problème :</label>
            <select id="type" name="type" required>
                <option value="Panne">Panne</option>
                <option value="Retard">Retard</option>
                <option value="Autre">Autre</option>
            </select>

            <label for="gravite">Gravité :</label>
            <select id="gravite" name="gravite" required>
                <option value="Faible">Faible</option>
                <option value="Moyenne">Moyenne</option>
                <option value="Élevée">Élevée</option>
            </select>
            
            <label for="description">Description :</label>
            <textarea id="description" name="description" required></textarea>
            
            <button type="submit">Ajouter</button>
        </form>
    </div>
    <script src="scripts.js"></script>
</body>
</html>
