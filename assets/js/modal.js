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


export function showToast(message){
    const toastEl = document.getElementById('toastMessage');
    const toast = new bootstrap.Toast(toastEl);
    const toastBody = toastEl.querySelector('.toast-body');
    toastBody.textContent = message;


    toast.show();
}