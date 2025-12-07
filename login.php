<?php
session_start();



// Handle form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('Invalid CSRF token');
    }

    $entered_id = trim($_POST['text']); // Using text field for ID

    // Check if ID starts with 00G (Manager), 0AS (Assistant), or 00A (Administrator)
    if (strpos($entered_id, '00G') === 0) {
        $_SESSION['role'] = 'manager';
        $_SESSION['user_id'] = $entered_id;
        header('Location: index.php');
        exit();
    } elseif (strpos($entered_id, '0AS') === 0) {
        $_SESSION['role'] = 'assistant';
        $_SESSION['user_id'] = $entered_id;
        header('Location: assistant.php');
        exit();
    } elseif (strpos($entered_id, '00A') === 0) {
        $_SESSION['role'] = 'administrator';
        $_SESSION['user_id'] = $entered_id;
        header('Location: admin.php'); // Redirect to admin page
        exit();
    } else {
        $error = "ID invalide! L'ID doit commencer par 00G (Manager), 0AS (Assistant), ou 00A (Administrator)";
    }
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - AGIL</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Your existing styles */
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
           
            background-size: cover;
            background-position: center;
        }
        body::before {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('bbb.png') center/cover no-repeat;
    filter: blur(5px); /* Ajustez le flou selon votre préférence */
    z-index: -1;
}
        .container {
            width: 80%;
            max-width: 600px;
            background-color: rgba(0, 0, 0, 0.7); /* Semi-transparent background */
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
            animation: logo-animation 2s infinite;
            transition: transform 0.3s ease, width 0.3s ease, height 0.3s ease;
        }

        .company-name h1 {
            color: yellow;
            margin-left: 10px;
        }

        .logo img:hover {
            transform: scale(1.5);
            animation: none;
        }

        .login-form {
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

        .error {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <img src="logo.jpg" alt="Logo AGIL">
            </div>
            <div class="company-name">
                <h1>Société Nationale de Distribution de Pétrole</h1>
            </div>
        </header>
        
        <div class="login-form">
            <h2>Connexion</h2>
            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars(string: $error) ?></p>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <div class="input-group">
                    <label for="email">Adresse Email</label>
                    <input type="email" id="email" name="email" required placeholder="Entrez votre email">
                </div>
                <div class="input-group">
                    <label for="text">ID</label>
                    <input type="text" id="text" name="text" required placeholder="Entrez votre ID">
                </div>
                <button type="submit">Se connecter</button>
            </form>
            <p>Pas encore inscrit ? <a href="signup.html">Créer un compte</a></p>
        </div>
    </div>
</body>
</html>
