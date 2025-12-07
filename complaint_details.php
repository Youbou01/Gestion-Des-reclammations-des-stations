<?php
// Vérifier si un ID est passé dans l'URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Lire le fichier JSON
    $json_file = 'reclamations.json';
    $selected_reclamation = null;

    if (file_exists($json_file)) {
        $json_data = file_get_contents($json_file);
        $reclamations = json_decode($json_data, true);

        // Trouver la réclamation correspondante
        foreach ($reclamations as $reclamation) {
            if ($reclamation['id'] == $id) {
                $selected_reclamation = $reclamation;
                break;
            }
        }
    }
}

// Si la réclamation n'est pas trouvée, afficher un message d'erreur et arrêter l'exécution
if (!$selected_reclamation) {
    echo "Réclamation non trouvée.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la Réclamation</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Détails de la Réclamation</h1>
        <a href="admin.php">Retour</a>
    </header>

    <section class="reclamation-details">
        <h2>Réclamation ID: <?php echo htmlspecialchars($selected_reclamation['id']); ?></h2>
        <p><strong>Nom du Gérant:</strong> <?php echo htmlspecialchars($selected_reclamation['nom'] ?? 'Non renseigné'); ?></p>
        <p><strong>Station:</strong> <?php echo htmlspecialchars($selected_reclamation['station'] ?? 'Non renseigné'); ?></p>
        <p><strong>Description:</strong> <?php echo htmlspecialchars($selected_reclamation['description'] ?? 'Non renseignée'); ?></p>
        <p><strong>Statut:</strong> <?php echo htmlspecialchars($selected_reclamation['status'] ?? 'En attente'); ?></p>

        <!-- Ajout de la réponse de l'assistant -->
        <?php if (!empty($selected_reclamation['details_assistant'])): ?>
            <h2>Réponse de l'Assistant</h2>
            <p><?php echo nl2br(htmlspecialchars($selected_reclamation['details_assistant'])); ?></p>
        <?php else: ?>
            <p><strong>Aucune réponse de l'assistant pour le moment.</strong></p>
        <?php endif; ?>
    </section>
</body>
</html>
