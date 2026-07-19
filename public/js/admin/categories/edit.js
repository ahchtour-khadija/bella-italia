
    // Auto-generate slug from name
    document.getElementById('name')?.addEventListener('input', function() {
        const slugInput = document.getElementById('slug');
        if (slugInput && !slugInput.value) {
            slugInput.value = this.value
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        }
    });

    // Color picker sync
    const colorPicker = document.getElementById('color');
    const colorHex = document.getElementById('colorHex');
    const colorPreview = document.getElementById('colorPreview');

    if (colorPicker && colorHex && colorPreview) {
        // Set initial background from data attribute
        colorPreview.style.background = colorPreview.dataset.color || '#9b3d2f';
        
        colorPicker.addEventListener('input', function() {
            colorHex.value = this.value;
            colorPreview.style.background = this.value;
        });

        colorHex.addEventListener('input', function() {
            if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
                colorPicker.value = this.value;
                colorPreview.style.background = this.value;
            }
        });
    }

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

    // Initialize status label
    document.addEventListener('DOMContentLoaded', function() {
        const statusCheckbox = document.getElementById('is_active');
        if (statusCheckbox) {
            statusCheckbox.dispatchEvent(new Event('change'));
        }
    });
