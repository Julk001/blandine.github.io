<?php
// login.php - Page de connexion admin
session_start();

// Rediriger si déjà connecté
if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin/dashboard.php');
    exit;
}

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Identifiants par défaut
    if($username === 'blandine' && $password === 'discover2026') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        header('Location: admin/dashboard.php');
        exit;
    } else {
        $error = 'Identifiants incorrects';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Connexion | Discover Congo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #050505, #121212);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: #1a1a1a;
            padding: 40px;
            border-radius: 30px;
            border: 1px solid #007FFF;
            width: 90%;
            max-width: 400px;
            text-align: center;
        }
        h1 {
            color: #F7D002;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #a0a0a0;
            margin-bottom: 30px;
            font-size: 0.9rem;
        }
        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            background: #2a2a2a;
            border: 1px solid #333;
            border-radius: 10px;
            color: white;
            font-size: 1rem;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #007FFF;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #F7D002;
            color: #050505;
        }
        .error {
            color: #ff4444;
            margin-bottom: 15px;
            padding: 10px;
            background: rgba(255,68,68,0.1);
            border-radius: 8px;
        }
        .back-link {
            display: block;
            margin-top: 20px;
            color: #007FFF;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .back-link:hover {
            color: #F7D002;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>🔐 Discover Congo</h1>
        <p class="subtitle">Espace d'administration</p>
        <?php if($error): ?>
        <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Nom d'utilisateur" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit">Se connecter</button>
        </form>
        <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Retour au site</a>
    </div>
</body>
</html>