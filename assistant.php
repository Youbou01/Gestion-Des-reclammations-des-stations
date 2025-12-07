<?php
session_start();

// Constants
define('JSON_FILE', 'reclamations.json');
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 2 * 1024 * 1024); // 2MB

// Ensure upload directory exists
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}

// Load reclamations from JSON file
$reclamations = [];
if (file_exists(JSON_FILE)) {
    $data = file_get_contents(JSON_FILE);
    $reclamations = !empty($data) ? json_decode($data, true) : [];
}

// Handle assistant profile submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assistant_nom'])) {
    $_SESSION['assistant_nom'] = htmlspecialchars($_POST['assistant_nom']);
    $_SESSION['assistant_prenom'] = htmlspecialchars($_POST['assistant_prenom']);
    $_SESSION['assistant_wilaya'] = htmlspecialchars($_POST['assistant_wilaya']);

    // Handle profile picture upload
    if (isset($_FILES['profile-picture']) && $_FILES['profile-picture']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['profile-picture'];
        $fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        // Validate file type and size
        if (in_array($fileType, $allowedTypes) && $file['size'] <= MAX_FILE_SIZE) {
            $uploadFile = UPLOAD_DIR . uniqid('profile_') . '.' . $fileType;
            if (move_uploaded_file($file['tmp_name'], $uploadFile)) {
                $_SESSION['profile_picture'] = $uploadFile;
            }
        }
    }
}

// Handle reclamation update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    foreach ($reclamations as &$reclamation) {
        if ($reclamation['id'] == $_POST['id']) {
            $reclamation['details_assistant'] = htmlspecialchars($_POST['details']);
            $reclamation['status'] = htmlspecialchars($_POST['status']);
            $reclamation['history'][] = [
                "date" => date("Y-m-d H:i"),
                "action" => "Mise à jour par l'assistant : " . $_POST['status']
            ];
        }
    }

    // Save updated reclamations to JSON file
    file_put_contents(JSON_FILE, json_encode($reclamations, JSON_PRETTY_PRINT));

    // Redirect to prevent form resubmission
    header('Location: assistant.php');
    exit();
}

// Retrieve assistant data from session
$assistant_nom = $_SESSION['assistant_nom'] ?? '';
$assistant_prenom = $_SESSION['assistant_prenom'] ?? '';
$assistant_wilaya = $_SESSION['assistant_wilaya'] ?? '';
$profile_picture = $_SESSION['profile_picture'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assistant - Gestion des Réclamations</title>
    <link rel="stylesheet" href="assistant.css">
<style>
  

</style>

</head>
<body>
    <!-- Bouton de déconnexion -->
<div class="logout-container">
    <form action="logout.php" method="POST">
        <button type="submit" class="logout-button">Se Déconnecter</button>
    </form>
</div>

    <!-- Header with Logo -->
    <div class="header">
        <img src="logo.jpg" alt="Agil Logo">
        <h1>Gestion des Réclamations</h1>
    </div>

    <!-- Profile Section -->
    <div class="profile-section">
        <h2>Profil de l'Assistant</h2>
        <div id="imagePreview">
            <?php if ($profile_picture): ?>
                <img id="previewImg" src="<?= $profile_picture ?>" alt="Photo de profil">
            <?php else: ?>
                <img id="previewImg" src="#" alt="Photo de profil" style="display: none;">
            <?php endif; ?>
        </div>
        <form action="assistant.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="assistant_nom" placeholder="Nom" value="<?= $assistant_nom ?>" required>
            <input type="text" name="assistant_prenom" placeholder="Prénom" value="<?= $assistant_prenom ?>" required>
            <select name="assistant_wilaya" required>
              <option value="Tunis" <?= ($assistant_wilaya === 'Tunis') ? 'selected' : '' ?>>Tunis</option>
              <option value="Ariana" <?= ($assistant_wilaya === 'Ariana') ? 'selected' : '' ?>>Ariana</option>
              <option value="Beja" <?= ($assistant_wilaya === 'Beja') ? 'selected' : '' ?>>Beja</option>
              <option value="Ben Arous" <?= ($assistant_wilaya === 'Ben Arous') ? 'selected' : '' ?>>Ben Arous</option>
              <option value="Bizerte" <?= ($assistant_wilaya === 'Bizerte') ? 'selected' : '' ?>>Bizerte</option>
              <option value="Tataouine" <?= ($assistant_wilaya === 'Tataouine') ? 'selected' : '' ?>>Tataouine</option>
              <option value="Tozeur" <?= ($assistant_wilaya === 'Tozeur') ? 'selected' : '' ?>>Tozeur</option>
              <option value="Zaghouan" <?= ($assistant_wilaya === 'Zagouan') ? 'selected' : '' ?>>Zagouan</option>
              <option value="Seliana" <?= ($assistant_wilaya === 'Seliana') ? 'selected' : '' ?>>Seliana</option>
              <option value="Sousse" <?= ($assistant_wilaya === 'Sousse') ? 'selected' : '' ?>>Sousse</option>
              <option value="Sidi Bouzid" <?= ($assistant_wilaya === 'Sidi Bouzid') ? 'selected' : '' ?>>Sidi Bouzid</option>
              <option value="Sfax" <?= ($assistant_wilaya === 'Sfax') ? 'selected' : '' ?>>Sfax</option>
              <option value="Gabes" <?= ($assistant_wilaya === 'Gabes') ? 'selected' : '' ?>>Gabes</option>
              <option value="Gbeli" <?= ($assistant_wilaya === 'Gbeli') ? 'selected' : '' ?>>Gbeli</option>
              <option value="Kasserin" <?= ($assistant_wilaya === 'kasserin') ? 'selected' : '' ?>>Kasserin</option>
              <option value="Gafsa" <?= ($assistant_wilaya === 'Gafsa') ? 'selected' : '' ?>>Gafsa</option>
              <option value="Kairaouane" <?= ($assistant_wilaya === 'Kairaouane') ? 'selected' : '' ?>>Kairaouane</option>
              <option value="Kef" <?= ($assistant_wilaya === 'Kef') ? 'selected' : '' ?>>Kef</option>
              <option value="Mednin" <?= ($assistant_wilaya === 'Mednin') ? 'selected' : '' ?>>Mednin</option>
              <option value="Mounastir" <?= ($assistant_wilaya === 'Mounastir') ? 'selected' : '' ?>>Mounastir</option>
              <option value="Manouba" <?= ($assistant_wilaya === 'Manouba') ? 'selected' : '' ?>>Manouba</option>
              <option value="Mahdia" <?= ($assistant_wilaya === 'Mahdia') ? 'selected' : '' ?>>Mahdia</option>
              <option value="Nabeul" <?= ($assistant_wilaya === 'Nabeul') ? 'selected' : '' ?>>Nabeul</option>
              <option value="Jandouba" <?= ($assistant_wilaya === 'Jandouba') ? 'selected' : '' ?>>Jandouba</option>
                <!-- Add other wilayas here -->
            </select>
            <div class="file-upload">
                <input type="file" id="profile-picture" name="profile-picture" accept="image/*" onchange="previewImage(event)">
                <label for="profile-picture" class="file-upload-label">Choisir un fichier</label>
                <span id="file-name">Aucun fichier choisi</span>
            </div>
            <button type="submit" class="save-button">Enregistrer</button>
        </form>
    </div>

    <!-- Main Content: Reclamations Table -->
    <div class="content">
        <h1>Page Assistant - Gestion des Réclamations</h1>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Station</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($reclamations)): ?>
                    <?php foreach ($reclamations as $reclamation): ?>
                        <tr>
                            <td><?= htmlspecialchars($reclamation['id']) ?></td>
                            <td><?= htmlspecialchars($reclamation['nom']) ?></td>
                            <td><?= htmlspecialchars($reclamation['prenom']) ?></td>
                            <td><?= htmlspecialchars($reclamation['station']) ?></td>
                            <td><?= htmlspecialchars($reclamation['type']) ?></td>
                            <td><?= htmlspecialchars($reclamation['description']) ?></td>
                            <td><?= htmlspecialchars($reclamation['status'] ?? 'En attente') ?></td>
                            <td>
                                <form action="assistant.php" method="POST">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($reclamation['id']) ?>">
                                    <textarea name="details" placeholder="Ajouter des détails" required><?= htmlspecialchars($reclamation['details_assistant'] ?? '') ?></textarea>
                                    <select name="status" required>
                                        <option value="En attente" <?= ($reclamation['status'] ?? '') === 'En attente' ? 'selected' : '' ?>>En attente</option>
                                        <option value="En cours" <?= ($reclamation['status'] ?? '') === 'En cours' ? 'selected' : '' ?>>En cours</option>
                                        <option value="Vérifié" <?= ($reclamation['status'] ?? '') === 'Vérifié' ? 'selected' : '' ?>>Vérifié</option>

                                        <option value="Transmis à l'administrateur" <?= ($reclamation['status'] ?? '') === 'Transmis à ladministrateur' ? 'selected' : '' ?>>Transmis à l'administrateur</option>
                                        
                                    </select>
                                    <button type="submit">Mettre à jour</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8">Aucune réclamation trouvée.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            const fileInput = event.target;
            const fileNameDisplay = document.getElementById('file-name');
            const preview = document.getElementById('previewImg');

            // Display file name
            fileNameDisplay.textContent = fileInput.files[0].name;

            // Preview image
            reader.onload = function () {
                preview.src = reader.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(fileInput.files[0]);
        }
    </script>
</body>
</html>