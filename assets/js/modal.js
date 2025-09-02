
let confirmModalCallback = null;

function openConfirmModal(message, onConfirm, title = "Confirmation", customContent = null, size = null){
    const modalEl = document.getElementById('genericConfirmModal');
    const modal = new bootstrap.Modal(modalEl);

    //TITRE
    document.getElementById('genericConfirmModalLabel').textContent = title;

    //MESSAGE OU CONTENU CUSTOM
    const modalBody = modalEl.querySelector('#genericConfirmModalMessage');
    if (customContent){
        modalBody.innerHTML = "";
        modalBody.appendChild(customContent);
    } else {
        modalBody.textContent = message;
    }

    //TAILLE CUSTOM
    const modalDialog = modalEl.querySelector('.modal-dialog');
    modalDialog.classList.remove('modal-sm', 'modal-lg', 'modal-xl');
    if (size) {
        modalDialog.classList.add(`modal-${size}`);
    }


    confirmModalCallback = onConfirm;


    document.getElementById('genericConfirmModalValidate').onclick = () => {
        if (typeof confirmModalCallback === 'function') {
            confirmModalCallback();
        }
        modal.hide();
    };

    modal.show();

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
