
    // Image preview
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('imagePreview');
        const img = document.getElementById('previewImg');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Remove image
    function removeImage() {
        const input = document.getElementById('image');
        const preview = document.getElementById('imagePreview');
        input.value = '';
        preview.style.display = 'none';
        document.getElementById('previewImg').src = '#';
    }

    // Toggle availability label
    document.getElementById('is_available')?.addEventListener('change', function() {
        const label = document.getElementById('availabilityLabel');
        if (this.checked) {
            label.textContent = 'Available';
            label.style.color = 'var(--success)';
        } else {
            label.textContent = 'Unavailable';
            label.style.color = 'var(--danger)';
        }
    });

    // Initialize availability label
    document.addEventListener('DOMContentLoaded', function() {
        const checkbox = document.getElementById('is_available');
        if (checkbox) {
            checkbox.dispatchEvent(new Event('change'));
        }
    });
