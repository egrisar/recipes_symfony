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
