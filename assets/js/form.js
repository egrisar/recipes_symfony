// import Cropper from 'cropperjs';
//
// document.addEventListener('DOMContentLoaded', () => {
//     const imageInput = document.getElementById('recipe_image');
//     const previewImage = document.getElementById('previewImage');
//     const croppedImageDataInput = document.getElementById('croppedImageData');
//
//     if (!imageInput || !previewImage || !croppedImageDataInput) return;
//
//     let cropper;
//
//     imageInput.addEventListener('change', (e) => {
//         const file = e.target.files[0];
//         if (!file) return;
//
//         const reader = new FileReader();
//         reader.onload = (event) => {
//             previewImage.src = event.target.result;
//
//             if (cropper) {
//                 cropper.destroy();
//             }
//
//             cropper = new Cropper(previewImage, {
//                 aspectRatio: 385 / 251,      // ratio fixe cadre
//                 viewMode: 2,                 // limite le déplacement de l'image pour ne pas dépasser le cadre
//                 dragMode: 'move',            // on déplace l'image (pas le cadre)
//                 scalable: false,
//                 zoomable: true,
//                 movable: true,
//                 cropBoxResizable: false,     // le cadre ne peut pas être redimensionné
//                 cropBoxMovable: false,       // le cadre ne peut pas être déplacé
//                 autoCropArea: 1,             // le crop box remplit tout le cadre
//             });
//
//         };
//
//         reader.readAsDataURL(file);
//     });
//
//     function updateCroppedImage() {
//         if (!cropper) return;
//
//         const canvas = cropper.getCroppedCanvas({
//             width: 385,
//             height: 251,
//         });
//
//         croppedImageDataInput.value = canvas.toDataURL('image/jpeg');
//
//         // Optionnel : afficher dans un canvas
//         const croppedCanvas = document.getElementById('croppedCanvas');
//         if (croppedCanvas) {
//             croppedCanvas.style.display = 'block';
//             const ctx = croppedCanvas.getContext('2d');
//             ctx.clearRect(0, 0, croppedCanvas.width, croppedCanvas.height);
//             ctx.drawImage(canvas, 0, 0);
//         }
//     }
// });
