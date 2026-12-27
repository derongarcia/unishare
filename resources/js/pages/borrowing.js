document.addEventListener('DOMContentLoaded', function () {

    const photoInput = document.getElementById('itemPhoto');
    const photoPreview = document.getElementById('photoPreview');
    const photoPlaceholder = document.getElementById('photoPlaceholder');

    if (!photoInput) return;

    photoInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('Please select an image file.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            photoPreview.src = event.target.result;
            photoPreview.style.display = 'block';
            photoPlaceholder.style.display = 'none';
        };

        reader.readAsDataURL(file);

    });

});