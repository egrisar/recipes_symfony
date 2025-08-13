
let confirmModalCallback = null;

function openConfirmModal(message, onConfirm){
    const modalEl = document.getElementById('genericConfirmModal');
    const modalBody = modalEl.querySelector('#genericConfirmModalMessage');
    modalBody.textContent = message;

    confirmModalCallback = onConfirm;

    const bootstrapModal = new bootstrap.Modal(modalEl);
    bootstrapModal.show();

    document.getElementById('genericConfirmModalValidate').onclick = () => {
        if (typeof confirmModalCallback === 'function') {
            confirmModalCallback();
        }
        bootstrapModal.hide();
    };
}

window.openConfirmModal = openConfirmModal;

export function showToast(message, bgColor = 'bg-primary') {
    const container = document.querySelector('.toast-container');
    const template = document.getElementById('js-toast-template');

    if (!container || !template) return;

    const toastClone = template.cloneNode(true);
    toastClone.classList.remove('d-none');
    toastClone.classList.add('show', bgColor);
    toastClone.querySelector('.toast-body').textContent = message;

    container.appendChild(toastClone);

    const toast = new bootstrap.Toast(toastClone);
    toast.show();

    setTimeout(() => {
        toastClone.remove();
    }, 5000);
}

document.addEventListener('DOMContentLoaded', function () {
    const toastElList = [].slice.call(document.querySelectorAll('.toast'));
    toastElList.forEach(function (toastEl) {
        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    });
});
