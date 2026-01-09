<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Wallet</title>
    <link rel="stylesheet" href="/public/assets/css/style.css">
</head>
<body>
    <nav>
        <div class="container">
            <div class="nav-brand">
                <a href="/dashboard">💰 My Wallet</a>
            </div>
            <div class="nav-links">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <span class="user-greeting">Bonjour, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Utilisateur') ?></span>
                    <a href="/dashboard">Tableau de bord</a>
                    <a href="/expenses">Dépenses</a>
                    <a href="/logout">Déconnexion</a>
                <?php else: ?>
                    <a href="/login">Connexion</a>
                    <a href="/register">Inscription</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <div class="container main-content">