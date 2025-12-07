<?php
session_start();

// Check if already logged in
if(isset($_SESSION['role']) && $_SESSION['role'] === 'manager') {
    header('Location: index.php');
    exit();
}

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entered_id = trim($_POST['user_id']);
    
    // Check if ID starts with 00G
    if(substr($entered_id, 0, 3) === '00G') {
        $_SESSION['role'] = 'manager';
        $_SESSION['user_id'] = $entered_id;
        header('Location: index.php');
        exit();
    } else {
        $error = "Invalid Manager ID!";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - AGIL</title>
    <style>
        /* Mise en page générale */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: url('images.jpg'); /* Remplacez 'background.jpg' par le chemin de votre image */
            background-size: cover;
            background-position: center;
        }

        .container {
            width: 80%;
            max-width: 600px;
            background-color: rgba(0, 0, 0, 0.7); /* Fond sombre semi-transparent pour contraster avec l'image */
            border-radius: 10px;
            padding: 20px;
            text-align: center;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
        }

        .logo img {
            width: 80px;
            height: 80px;
            animation: logo-animation 2s infinite; /* Animation de rotation initiale */
            transition: transform 0.3s ease, width 0.3s ease, height 0.3s ease; /* Transition pour agrandir l'image */
        }

        .company-name h1 {
            color: yellow;
            margin-left: 10px;
        }

        

        /* Effet lorsque le curseur est sur le logo */
        .logo img:hover {
            transform: scale(1.5); /* Agrandir l'image à 1.5x sa taille */
            animation: none; /* Arrêter l'animation de rotation */
        }

        /* Formulaire */
        .login-form, .signup-form {
            background-color: #222;
            padding: 20px;
            border-radius: 10px;
        }

        h2 {
            margin-bottom: 20px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: none;
            border-radius: 5px;
            background-color: #444;
            color: white;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: yellow;
            border: none;
            border-radius: 5px;
            color: black;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #f4d03f;
        }

        a {
            color: yellow;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header avec logo et nom de la société -->
        <header>
            <div class="logo">
                <img src="logo.jpg" alt="Logo AGIL">
            </div>
            <div class="company-name">
                <h1>Société Nationale de Distribution de Pétrole</h1>
            </div>
        </header>
        <?php if(isset($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <!-- Formulaire de connexion -->
        <div class="login-form">
            <h2>Connexion</h2>
            <form action="/submit_login" method="POST">
                <div class="input-group">
                    <label for="email">Adresse Email</label>
                    <input type="email" id="email" name="email" required placeholder="Entrez votre email">
                </div>
                <div class="input-group">
                    <label for="text">ID</label>
                    <input type="text" id="password" name="password" required placeholder="Entrez votre ID">
                </div>
                <button type="submit">Se connecter</button>
            </form>
            <p>Pas encore inscrit ? <a href="SIGN IN.HTML" target="_blank">Créer un compte</a></p>
        </div>
    </div>

    <script src="scripts.js"></script>
</body>
</html>
