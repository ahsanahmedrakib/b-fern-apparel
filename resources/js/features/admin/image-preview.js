export function initImagePreviews() {
    const inputs = Array.from(document.querySelectorAll('input[type="file"][data-image-preview]'));

    if (!inputs.length) {
        return;
    }

    inputs.forEach((input) => {
        const target = document.getElementById(input.dataset.imagePreview);

        if (!target) {
            return;
        }

        const previewClass =
            input.dataset.previewClass || 'h-24 w-36 rounded-xl border border-paper-200 object-cover';

        input.addEventListener('change', () => {
            const files = Array.from(input.files || []);

            if (!files.length) {
                return;
            }

            const previews = files.map((file) => {
                const image = document.createElement('img');
                image.src = URL.createObjectURL(file);
                image.alt = '';
                image.className = previewClass;
                image.addEventListener('load', () => URL.revokeObjectURL(image.src), { once: true });

                return image;
            });

            target.replaceChildren(...previews);
            target.classList.remove('hidden');
        });
    });
}
