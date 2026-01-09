// Main JavaScript file
document.addEventListener('DOMContentLoaded', function() {
    // Auto set today's date for expense forms
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        if (!input.value) {
            const today = new Date().toISOString().split('T')[0];
            input.value = today;
        }
    });
    
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const amountInput = form.querySelector('input[name="amount"]');
            if (amountInput) {
                const amount = parseFloat(amountInput.value);
                if (isNaN(amount) || amount <= 0) {
                    e.preventDefault();
                    alert('Veuillez entrer un montant valide (supérieur à 0)');
                    amountInput.focus();
                    return false;
                }
            }
            
            const passwordInput = form.querySelector('input[name="password"]');
            const confirmInput = form.querySelector('input[name="confirm_password"]');
            if (passwordInput && confirmInput && passwordInput.value !== confirmInput.value) {
                e.preventDefault();
                alert('Les mots de passe ne correspondent pas');
                confirmInput.focus();
                return false;
            }
            
            return true;
        });
    });
    
    // Format currency inputs
    const currencyInputs = document.querySelectorAll('input[name="amount"]');
    currencyInputs.forEach(input => {
        input.addEventListener('blur', function() {
            let value = parseFloat(this.value);
            if (!isNaN(value)) {
                this.value = value.toFixed(2);
            }
        });
    });
    
    // Auto-format date display
    const dateCells = document.querySelectorAll('td:first-child');
    dateCells.forEach(cell => {
        const dateText = cell.textContent.trim();
        if (dateText.match(/^\d{4}-\d{2}-\d{2}$/)) {
            const date = new Date(dateText);
            cell.textContent = date.toLocaleDateString('fr-FR');
        }
    });
    
    // Category color picker for badges
    const categoryBadges = document.querySelectorAll('.category-badge');
    categoryBadges.forEach(badge => {
        const bgColor = badge.style.backgroundColor;
        if (bgColor) {
            // Calculate text color based on background brightness
            const rgb = bgColor.match(/\d+/g);
            if (rgb) {
                const brightness = (parseInt(rgb[0]) * 299 + parseInt(rgb[1]) * 587 + parseInt(rgb[2]) * 114) / 1000;
                badge.style.color = brightness > 125 ? '#333' : '#fff';
            }
        }
    });
    
    // Confirm before delete
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
                e.preventDefault();
                return false;
            }
        });
    });
    
    // Auto-focus first input in forms
    const firstInput = document.querySelector('form input[type="text"], form input[type="email"]');
    if (firstInput && !firstInput.value) {
        firstInput.focus();
    }
});