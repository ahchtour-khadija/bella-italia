
    document.addEventListener('DOMContentLoaded', function() {
        // Cache DOM elements
        const preview = document.getElementById('imagePreview');
        const currentImage = document.getElementById('currentImage');
        const input = document.getElementById('image');
        const previewImg = document.getElementById('previewImg');
        const availabilityCheckbox = document.getElementById('is_available');
        const availabilityLabel = document.getElementById('availabilityLabel');

        // Image preview function
        window.previewImage = function(event) {
            if (event.target.files && event.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                    if (currentImage) {
                        currentImage.style.display = 'none';
                    }
                }
                reader.readAsDataURL(event.target.files[0]);
            }
        }

        // Remove image function
        window.removeImage = function() {
            input.value = '';
            preview.style.display = 'none';
            if (currentImage) {
                currentImage.style.display = 'block';
            }
            previewImg.src = '#';
        }

        // Toggle availability label
        if (availabilityCheckbox) {
            availabilityCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    availabilityLabel.textContent = 'Available';
                    availabilityLabel.style.color = 'var(--success)';
                } else {
                    availabilityLabel.textContent = 'Unavailable';
                    availabilityLabel.style.color = 'var(--danger)';
                }
            });

            // Initialize availability label
            availabilityCheckbox.dispatchEvent(new Event('change'));
        }
    });
