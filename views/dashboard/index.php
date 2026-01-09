<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h1>Tableau de bord</h1>

<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <h3>Solde total</h3>
        <p class="stat-amount positive"><?= $wallet->getFormattedBalance() ?></p>
        <small>Mois: <?= $stats['month'] ?></small>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">📊</div>
        <h3>Total dépenses</h3>
        <p class="stat-amount negative"><?= number_format($stats['total_expenses'], 2, ',', ' ') ?> MAD</p>
        <small>Ce mois-ci</small>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">⚖️</div>
        <h3>Solde restant</h3>
        <p class="stat-amount <?= $stats['remaining'] >= 0 ? 'positive' : 'negative' ?>">
            <?= number_format($stats['remaining'], 2, ',', ' ') ?> MAD
        </p>
        <small>Disponible</small>
    </div>
</div>

<div class="dashboard-sections">
    <div class="section">
        <h2>Dépenses par catégorie</h2>
        <?php if(empty($categories)): ?>
            <p class="no-data">Aucune dépense enregistrée ce mois-ci.</p>
        <?php else: ?>
            <ul class="category-list">
                <?php foreach($categories as $cat): ?>
                    <li class="category-item">
                        <span class="category-color" style="background-color: <?= $cat['color'] ?>"></span>
                        <span class="category-name"><?= htmlspecialchars($cat['name']) ?></span>
                        <span class="category-amount"><?= number_format($cat['total'], 2, ',', ' ') ?> MAD</span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    
    <div class="section">
        <h2>Actions rapides</h2>
        <div class="quick-actions">
            <a href="/expenses" class="btn btn-primary">
                <span>➕</span> Ajouter une dépense
            </a>
            <a href="/expenses" class="btn btn-secondary">
                <span>📋</span> Voir toutes les dépenses
            </a>
            <a href="#" class="btn btn-outline" onclick="alert('Fonctionnalité à venir')">
                <span>📈</span> Statistiques détaillées
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>