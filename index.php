<?php
// index.php
session_start();

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Constants

define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 2 * 1024 * 1024); // 2MB

// Ensure upload directory exists
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}
define('JSON_FILE', 'reclamations.json');
// Load reclamations from JSON file
$reclamations = [];
if (file_exists(filename: JSON_FILE)) {
    $data = file_get_contents(filename: JSON_FILE);
    $reclamations = !empty($data) ? json_decode($data, true) : [];
}

// Handle manager profile submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gerant_nom'])) {
    $_SESSION['gerant_nom'] = htmlspecialchars($_POST['gerant_nom']);
    $_SESSION['gerant_prenom'] = htmlspecialchars($_POST['gerant_prenom']);
    $_SESSION['gerant_wilaya'] = htmlspecialchars($_POST['gerant_wilaya']);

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
    if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'manager') {
        header('Location: login.php');
        exit();
    }
}

// Retrieve manager data from session
$gerant_nom = $_SESSION['gerant_nom'] ?? '';
$gerant_prenom = $_SESSION['gerant_prenom'] ?? '';
$gerant_wilaya = $_SESSION['gerant_wilaya'] ?? '';
$profile_picture = $_SESSION['profile_picture'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Réclamations - SNDP Agil</title>
    <link rel="stylesheet" href="index.css">
    <style>
        :root {
    --primary-color: #2d3436;       /* Dark Gray */
    --secondary-color: #636e72;     /* Medium Gray */
    --accent-color: #decf00;        /* Blue Accent */
    --background-color: #f5f6fa;    /* Light Gray */
    --text-color: #2d3436;
    --card-background: #ffffff;
}

body {
    font-family: 'Roboto', sans-serif;
    margin: 0;
    padding: 0;
    background-color: var(--background-color);
    color: var(--text-color);
    line-height: 1.6;
}

.company-header {
    background-color: var(--primary-color);
    padding: 1rem 2rem;
    display: flex;
    align-items: center;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
}

.company-header img {
    height: 80px;
    margin-right: 1.5rem;
   
}

.company-header h1 {
    color: #ffffff;
    margin: 0;
    font-size: 1.8rem;
    font-weight: 500;
    letter-spacing: 0.5px;
}
span{
    color: red;
}
.container {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 2rem;
    max-width: 1200px;
    margin: 2rem auto;
    padding: 0 2rem;
}

.section-card {
    background: var(--card-background);
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    padding: 2rem;
    margin-bottom: 2rem;
    transition: transform 0.3s ease;
}

.section-card:hover {
    transform: translateY(-2px);
}

.profile-card {
    background: var(--card-background);
    border: 1px solid #e0e0e0;
}

h1, h2 {
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    font-weight: 500;
    border-bottom: 2px solid var(--accent-color);
    padding-bottom: 0.5rem;
}

.form-group {
    margin-bottom: 1rem;
}

label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 100;
    color: var(--primary-color);
    font-size: 0.9rem;
}

input, select {
    width: 80%;
    padding: 0.8rem 1rem;
    border: 1px solid #e0e0e0;
    border-radius: 6px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

input:focus, select:focus {
    outline: none;
    border-color: var(--accent-color);
    box-shadow: 0 0 0 3px rgba(9, 132, 227, 0.1);
}

.file-upload {
    position: relative;
    margin: 1.5rem 0;
}

.file-upload input[type="file"] {
    display: none;
}

.file-upload-label {
    display: block;
    padding: 0.8rem 1rem;
    background-color: var(--accent-color);
    color: white;
    text-align: center;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.file-upload-label:hover {
    background-color: #000000;
}

#previewImg {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: 3px solid var(--accent-color);
    margin: 1rem auto;
    display: block;
    object-fit: cover;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
}

.button {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem 2rem;
    background-color: var(--accent-color);
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
    font-weight: 500;
}

.button:hover {
    background-color: #000000;
    transform: translateY(-1px);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1.5rem;
    background: var(--card-background);
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 1px 15px rgba(0, 0, 0, 0.05);
}

th, td {
    padding: 1rem;
    text-align: left;
    border-bottom: 1px solid #f0f0f0;
}

th {
    background-color: var(--primary-color);
    color: white;
    font-weight: 500;
}

tr:nth-child(even) {
    background-color: #f8f9fa;
}

tr:hover {
    background-color: #f1f2f6;
}

.history-entry {
    font-size: 0.85rem;
    color: #636e72;
    margin: 0.5rem 0;
    padding: 0.5rem;
    background: #f8f9fa;
    border-radius: 4px;
}

@media (max-width: 768px) {
    .container {
        grid-template-columns: 1fr;
        padding: 0 1rem;
    }
    
    .profile-card {
        position: static;
    }
}
.history-actions {
    display: flex;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.delete-btn {
    background-color: #e74c3c;
    color: white;
    border: none;
    padding: 0.3rem 0.6rem;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.8rem;
    transition: background-color 0.3s ease;
}

.delete-btn:hover {
    background-color: #c0392b;
}

.delete-btn {
    background-color: #e74c3c !important;
    border: 1px solid #c0392b !important;
}

.delete-btn:hover {
    background-color: #c0392b !important;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1.5rem;
    background: var(--card-background);
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 1px 15px rgba(0, 0, 0, 0.05);
}

th, td {
    padding: 1rem;
    text-align: left;
    border-bottom: 1px solid #f0f0f0;
}

th {
    background-color: var(--primary-color);
    color: white;
    font-weight: 500;
}

.history-actions {
    display: flex;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.history-entry {
    font-size: 0.85rem;
    color: #636e72;
    margin: 0.5rem 0;
    padding: 0.5rem;
    background: #f8f9fa;
    border-radius: 4px;
}
.logout-button {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 15px;
    background-color: #dc3545;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 14px;
    font-weight: 500;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.logout-button:hover {
    background-color: #bb2d3b;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px rgba(0,0,0,0.15);
}

.logout-button:active {
    transform: translateY(0);
    box-shadow: 0 2px 3px rgba(0,0,0,0.1);
}
.logout-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1000;
}
.site-footer {
    background-color: var(--primary-color);
    color: #ffffff;
    padding: 2rem 0;
    margin-top: auto;
}

.footer-content {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
    padding: 0 2rem;
}

.footer-section h4 {
    color: var(--accent-color);
    margin-bottom: 1rem;
    font-size: 1.1rem;
}

.contact-info li,
.footer-section p {
    margin: 0.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.8rem;
    font-size: 0.9rem;
}

.social-links {
    display: flex;
    gap: 1.5rem;
    margin-top: 1rem;
}

.social-links a {
    color: #ffffff;
    font-size: 1.5rem;
    transition: color 0.3s ease;
}

.social-links a:hover {
    color: var(--accent-color);
}

.footer-bottom {
    text-align: center;
    padding-top: 2rem;
    margin-top: 2rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

@media (max-width: 768px) {
    .footer-content {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .contact-info li,
    .footer-section p {
        justify-content: center;
    }
    
    .social-links {
        justify-content: center;
    }
}
    </style>
</head>
<body>
    <header class="company-header">
        <img src="logo.jpg" alt="SNDP Agil Logo">
        <h1>SNDP<span>AGIL</span></h1>
    </header>
    <div class="container">
        <div class="section-card profile-card">
            <h2>Profil de Gérant</h2>
            <div id="imagePreview">
                <?php if ($profile_picture): ?>
                    <img id="previewImg" src="<?= $profile_picture ?>" alt="Photo de Profil">
                <?php else: ?>
                    <img id="previewImg" src="placeholder.jpg" alt="Photo de Profil" style="display: none;">
                <?php endif; ?>
            </div>
            
            <form action="index.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" name="gerant_nom" value="<?= $gerant_nom ?>" required>
                </div>

                <div class="form-group">
                    <label>Prénom</label>
                    <input type="text" name="gerant_prenom" value="<?= $gerant_prenom ?>" required>
                </div>

                <div class="form-group">
                    <label>Wilaya</label>
                    <select name="gerant_wilaya" required>
                        <option value="" disabled>Choisir une wilaya</option>
                        <option value="Tunis" <?= $gerant_wilaya === 'Tunis' ? 'selected' : '' ?>>Tunis</option>
                        <option value="Ariana" <?= ($gerant_wilaya === 'Ariana') ? 'selected' : '' ?>>Ariana</option>
                        <option value="Beja" <?= ($gerant_wilaya === 'Beja') ? 'selected' : '' ?>>Beja</option>
                        <option value="Ben Arous" <?= ($gerant_wilaya === 'Ben Arous') ? 'selected' : '' ?>>Ben Arous</option>
                        <option value="Bizerte" <?= ($gerant_wilaya === 'Bizerte') ? 'selected' : '' ?>>Bizerte</option>
                        <option value="Tataouine" <?= ($gerant_wilaya === 'Tataouine') ? 'selected' : '' ?>>Tataouine</option>
                        <option value="Tozeur" <?= ($gerant_wilaya === 'Tozeur') ? 'selected' : '' ?>>Tozeur</option>
                        <option value="Zaghouan" <?= ($gerant_wilaya === 'Zagouan') ? 'selected' : '' ?>>Zagouan</option>
                        <option value="Seliana" <?= ($gerant_wilaya === 'Seliana') ? 'selected' : '' ?>>Seliana</option>
                        <option value="Sousse" <?= ($gerant_wilaya === 'Sousse') ? 'selected' : '' ?>>Sousse</option>
                        <option value="Sidi Bouzid" <?= ($gerant_wilaya === 'Sidi Bouzid') ? 'selected' : '' ?>>Sidi Bouzid</option>
                        <option value="Sfax" <?= ($gerant_wilaya === 'Sfax') ? 'selected' : '' ?>>Sfax</option>
                        <option value="Gabes" <?= ($gerant_wilaya === 'Gabes') ? 'selected' : '' ?>>Gabes</option>
                        <option value="Gbeli" <?= ($gerant_wilaya === 'Gbeli') ? 'selected' : '' ?>>Gbeli</option>
                        <option value="Kasserin" <?= ($gerant_wilaya === 'kasserin') ? 'selected' : '' ?>>Kasserin</option>
              <option value="Gafsa" <?= ($gerant_wilaya === 'Gafsa') ? 'selected' : '' ?>>Gafsa</option>
              <option value="Kairaouane" <?= ($gerant_wilaya === 'Kairaouane') ? 'selected' : '' ?>>Kairaouane</option>
              <option value="Kef" <?= ($gerant_wilaya === 'Kef') ? 'selected' : '' ?>>Kef</option>
              <option value="Mednin" <?= ($gerant_wilaya === 'Mednin') ? 'selected' : '' ?>>Mednin</option>
              <option value="Mounastir" <?= ($gerant_wilaya === 'Mounastir') ? 'selected' : '' ?>>Mounastir</option>
              <option value="Manouba" <?= ($gerant_wilaya === 'Manouba') ? 'selected' : '' ?>>Manouba</option>
              <option value="Mahdia" <?= ($gerant_wilaya === 'Mahdia') ? 'selected' : '' ?>>Mahdia</option>
              <option value="Nabeul" <?= ($gerant_wilaya === 'Nabeul') ? 'selected' : '' ?>>Nabeul</option>
              <option value="Jandouba" <?= ($gerant_wilaya === 'Jandouba') ? 'selected' : '' ?>>Jandouba</option>
                        <!-- Add other wilaya options -->
                    </select>
                </div>

                <div class="file-upload">
                    <input type="file" id="profile-picture" name="profile-picture" accept="image/*" onchange="previewImage(event)">
                    <label for="profile-picture" class="file-upload-label">Choisir une photo</label>
                </div>

                <button type="submit" class="button">Enregistrer le profil</button>
            </form>
        </div>

        <div class="main-content">
            <div class="section-card">
                <div class="header-actions">
                    <h1>Gestion des Réclamations</h1>
                    <div class="button-group">
                        <a href="add.php" class="button">+ Nouvelle Réclamation</a>
                        <form action="delete_history.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                            <button type="submit" class="button delete-btn">Supprimer tout l'historique</button>
                        </form>
                    </div>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Station</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Historique</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reclamations as $reclamation): ?>
                            <tr>
                                <td><?= htmlspecialchars($reclamation['id']) ?></td>
                                <td><?= htmlspecialchars($reclamation['nom']) ?></td>
                                <td><?= htmlspecialchars($reclamation['prenom']) ?></td>
                                <td><?= htmlspecialchars($reclamation['station']) ?></td>
                                <td><?= htmlspecialchars($reclamation['type']) ?></td>
                                <td><?= htmlspecialchars($reclamation['description']) ?></td>
                                <td>
                                    <?php foreach ($reclamation['history'] as $entry): ?>
                                        <div class="history-entry">
                                            <strong><?= htmlspecialchars($entry['date']) ?></strong><br>
                                            <?= htmlspecialchars($entry['action']) ?>
                                        </div>
                                    <?php endforeach; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
            </div>
            <div class="logout-container">
    <form action="logout.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <button type="submit" class="logout-button">
            <svg class="logout-icon" viewBox="0 0 24 24" width="18" height="18">
                <path fill="currentColor" d="M16 17v-3H9v-4h7V7l5 5-5 5M14 2a2 2 0 0 1 2 2v2h-2V4H5v16h9v-2h2v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9z"/>
            </svg>
            Déconnexion
        </button>
    </form>
</div>
        </div>
        
    </div>
    <footer class="site-footer">
    <div class="footer-content">
        <div class="footer-section">
            <h4>Contact</h4>
            <ul class="contact-info">
                <li><i class="fas fa-phone"></i> +216 71 234 567</li>
                <li><i class="fas fa-envelope"></i> contact@sndpagil.tn</li>
                <li><i class="fab fa-whatsapp"></i> +216 98 765 432</li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h4>Localisation</h4>
            <p><i class="fas fa-map-marker-alt"></i> Siège Social<br>
            Rue de la République,<br>
            1001 Tunis, Tunisie</p>
        </div>

        <div class="footer-section">
            <h4>Suivez-nous</h4>
            <div class="social-links">
                <a href="#" target="_blank"><i class="fab fa-facebook"></i></a>
                <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                <a href="#" target="_blank"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>&copy; 2023 SNDP AGIL. Tous droits réservés.</p>
    </div>
</footer>
    <script>
        function previewImage(event) {
            const reader = new FileReader();
            const preview = document.getElementById('previewImg');
            
            reader.onload = function() {
                preview.src = reader.result;
                preview.style.display = 'block';
            };
            
            if (event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
</body>
</html>