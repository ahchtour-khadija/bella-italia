
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.closest('.input-group').querySelector('input');
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
    });

    // Toggle status label
    document.getElementById('is_active')?.addEventListener('change', function() {
        const label = document.getElementById('statusLabel');
        if (this.checked) {
            label.textContent = 'Active';
            label.style.color = 'var(--success)';
        } else {
            label.textContent = 'Inactive';
            label.style.color = 'var(--danger)';
        }
    });

    // Click on role card to toggle checkbox
    function toggleRole(element) {
        const checkbox = element.querySelector('input[type="checkbox"]');
        if (checkbox) {
            checkbox.checked = !checkbox.checked;
            checkbox.dispatchEvent(new Event('change'));
            updateRoleCard(element, checkbox.checked);
        }
    }

    function updateRoleCard(card, checked) {
        if (checked) {
            card.style.borderColor = 'var(--brand)';
            card.style.background = 'rgba(var(--brand-rgb, 155, 61, 47), 0.08)';
            card.style.boxShadow = '0 0 0 2px rgba(var(--brand-rgb, 155, 61, 47), 0.2)';
        } else {
            card.style.borderColor = 'var(--border)';
            card.style.background = 'var(--surface-2)';
            card.style.boxShadow = 'none';
        }
    }

    // Initialize role cards
    document.querySelectorAll('.role-card').forEach(card => {
        const checkbox = card.querySelector('input[type="checkbox"]');
        if (checkbox) {
            updateRoleCard(card, checkbox.checked);
            checkbox.addEventListener('change', function() {
                updateRoleCard(card, this.checked);
            });
        }
    });

    // Initialize status label
    document.addEventListener('DOMContentLoaded', function() {
        const statusCheckbox = document.getElementById('is_active');
        if (statusCheckbox) {
            statusCheckbox.dispatchEvent(new Event('change'));
        }
    });
