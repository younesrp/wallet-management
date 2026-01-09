<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h1>Gestion des dépenses</h1>

<div class="expenses-container">
    <div class="add-expense-form">
        <h2>Ajouter une dépense</h2>
        
        <?php if(isset($error)): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label for="title">Titre:</label>
                    <input type="text" id="title" name="title" required placeholder="Ex: Supermarché, Restaurant...">
                </div>
                
                <div class="form-group">
                    <label for="amount">Montant (MAD):</label>
                    <input type="number" id="amount" name="amount" step="0.01" min="0.01" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="date">Date:</label>
                    <input type="date" id="date" name="date" value="<?= date('Y-m-d') ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="category_id">Catégorie:</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">-- Sélectionner une catégorie --</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Enregistrer la dépense</button>
        </form>
    </div>
    
    <div class="expenses-list">
        <h2>Historique des dépenses</h2>
        
        <?php if(empty($expenses)): ?>
            <p class="no-data">Aucune dépense enregistrée.</p>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Titre</th>
                            <th>Catégorie</th>
                            <th>Montant</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($expenses as $exp): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($exp['date'])) ?></td>
                                <td><?= htmlspecialchars($exp['title']) ?></td>
                                <td>
                                    <span class="category-badge" style="background-color: <?= $exp['color'] ?>">
                                        <?= htmlspecialchars($exp['category_name']) ?>
                                    </span>
                                </td>
                                <td class="amount-cell"><?= number_format($exp['amount'], 2, ',', ' ') ?> MAD</td>
                                <td>
                                    <a href="/expenses/delete/<?= $exp['id'] ?>" 
                                       class="btn-delete" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette dépense ?')">
                                        Supprimer
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-right"><strong>Total:</strong></td>
                            <td class="total-amount">
                                <?php 
                                    $total = array_sum(array_column($expenses, 'amount'));
                                    echo number_format($total, 2, ',', ' ') . ' MAD';
                                ?>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>