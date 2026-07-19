
    // Toggle permission card selection
    function togglePermission(element) {
        const checkbox = element.querySelector('input[type="checkbox"]');
        if (checkbox) {
            checkbox.checked = !checkbox.checked;
            checkbox.dispatchEvent(new Event('change'));
            updatePermissionCard(element, checkbox.checked);
            updateSelectedCount();
        }
    }

    function updatePermissionCard(card, checked) {
        if (checked) {
            card.style.borderColor = 'var(--brand)';
            card.style.background = 'rgba(var(--brand-rgb, 155, 61, 47), 0.08)';
            card.style.boxShadow = '0 0 0 2px rgba(var(--brand-rgb, 155, 61, 47), 0.15)';
        } else {
            card.style.borderColor = 'var(--border)';
            card.style.background = 'var(--surface-2)';
            card.style.boxShadow = 'none';
        }
    }

    // Initialize permission cards
    document.querySelectorAll('.permission-card').forEach(card => {
        const checkbox = card.querySelector('input[type="checkbox"]');
        if (checkbox) {
            updatePermissionCard(card, checkbox.checked);
            checkbox.addEventListener('change', function() {
                updatePermissionCard(card, this.checked);
                updateSelectedCount();
            });
        }
    });

    // Update selected count
    function updateSelectedCount() {
        const selected = document.querySelectorAll('input[name="permissions[]"]:checked').length;
        const total = document.querySelectorAll('input[name="permissions[]"]').length;
        const countDisplay = document.getElementById('permissionCount');
        if (countDisplay) {
            countDisplay.textContent = selected + ' of ' + total + ' permissions selected';
        }
    }

    // Select all permissions
    function selectAllPermissions() {
        document.querySelectorAll('input[name="permissions[]"]').forEach(checkbox => {
            checkbox.checked = true;
            const card = checkbox.closest('.permission-card');
            if (card) {
                updatePermissionCard(card, true);
            }
        });
        updateSelectedCount();
    }

    // Deselect all permissions
    function deselectAllPermissions() {
        document.querySelectorAll('input[name="permissions[]"]').forEach(checkbox => {
            checkbox.checked = false;
            const card = checkbox.closest('.permission-card');
            if (card) {
                updatePermissionCard(card, false);
            }
        });
        updateSelectedCount();
    }

    // Initialize count
    document.addEventListener('DOMContentLoaded', function() {
        updateSelectedCount();
    });
