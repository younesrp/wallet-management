<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="auth-page">
    <div class="auth-form">
        <h2>Inscription</h2>
        
        <?php if(isset($error)): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST" class="auth-form-content">
            <div class="form-group">
                <label for="full_name">Nom complet:</label>
                <input type="text" id="full_name" name="full_name" value="<?= $_POST['full_name'] ?? '' ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= $_POST['email'] ?? '' ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe:</label>
                <input type="password" id="password" name="password" required minlength="6">
                <small>Au moins 6 caractères</small>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirmer le mot de passe:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            
            <button type="submit" class="btn btn-primary">S'inscrire</button>
            
            <div class="auth-links">
                <p>Déjà un compte ? <a href="/login">Se connecter</a></p>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>