import 'cropperjs/dist/cropper.css';
import Cropper from 'cropperjs';

document.addEventListener('DOMContentLoaded', () => {

    let cropper;
    let currentImageUrl = null;

    const input = document.getElementById('recipe_image');
    const cropBtn = document.getElementById('cropBtn');
    const croppedPreview = document.getElementById('croppedPreview');

    input.addEventListener('change', e => {
        const file = e.target.files[0];
        if (!file) return;

        currentImageUrl = URL.createObjectURL(file);
        cropBtn.style.display = 'inline-block';
    });

    cropBtn.addEventListener('click', () => {
        if (!currentImageUrl) return;

        const img = document.createElement('img');
        img.src = currentImageUrl;
        img.style.display = "block";


        openConfirmModal("Recadrer l'image :", () => {
            if (!cropper) return;

            const canvas = cropper.getCroppedCanvas({
                width: 385,
                height: 251
            });

            croppedPreview.src = canvas.toDataURL("image/png");
            croppedPreview.style.display = 'block';

            canvas.toBlob(blob => {
                const dataTransfer = new DataTransfer();
                const file = new File([blob], "image.png", {type: "image/png"});
                dataTransfer.items.add(file);
                input.files = dataTransfer.files;
            });
        }, 'Recadrer l\'image', img, 'xl');

        const modalBody = document.querySelector('.modal-body');

        const waitForVisible = setInterval(() => {
            const modalWidth = modalBody.clientWidth;
            if (modalWidth > 0){
                clearInterval(waitForVisible);

                if (!modalBody.contains(img)){
                    modalBody.appendChild(img);
                }

                cropper = new Cropper(img, {
                    aspectRatio: 385 / 251,
                    viewMode: 1,
                    autoCropArea: 1,
                    movable: false,
                    zoomable: true,
                    rotatable: false,
                    scalable: false,
                    ready() {
                        const imageData = cropper.getImageData();
                        cropper.setCropBoxData({
                            width: 385,
                            height: 251,
                            left: (imageData.width - 385) / 2,
                            top: (imageData.height - 251) / 2
                        });
                    }
                });
            }
        }, 50)
    })
});