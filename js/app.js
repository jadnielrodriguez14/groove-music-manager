document.addEventListener('DOMContentLoaded', () => {

    // --- Cambiar contraseña (settings.php) ---
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const cancelBtn = document.getElementById('cancelPasswordBtn');
    const passwordForm = document.getElementById('passwordForm');

    if (toggleBtn && passwordForm) {
        toggleBtn.addEventListener('click', () => {
            passwordForm.style.display = 'flex';
            toggleBtn.style.display = 'none';
        });

        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => {
                passwordForm.reset();
                passwordForm.style.display = 'none';
                toggleBtn.style.display = 'inline-flex';
            });
        }
    }

    // --- Buscador del inventario (guitars.php) ---
    const searchInput = document.getElementById('searchInput');

    if (searchInput) {
        const rows = document.querySelectorAll('tbody tr');

        searchInput.addEventListener('input', () => {
            const term = searchInput.value.trim().toLowerCase();

            rows.forEach(row => {
                const matches = row.textContent.toLowerCase().includes(term);
                row.style.display = matches ? '' : 'none';
            });
        });
    }

});