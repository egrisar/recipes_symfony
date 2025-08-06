import $ from 'jquery';


$(document).ready(function () {
    $(document).on('click', '.toggle-password', function () {
        const targetId = $(this).data('target');
        const $input = $('#register_' + targetId);

        if ($input.attr('type') === 'password') {
            $input.attr('type', 'text');
            $(this).removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            $input.attr('type', 'password');
            $(this).removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    function validationPassword(){
        const passwordInput = document.getElementById('register_password_first');
        const errorDiv = document.getElementById('password_error');

        if (passwordInput) {
            passwordInput.addEventListener('input', function () {
                const password = this.value;

                const hasMinLength = password.length >= 12;
                const hasDigit = /[0-9]/.test(password);
                const hasSpecialChar = /[\W_]/.test(password);

                if (password === '') {
                    errorDiv.classList.add('d-none');
                    errorDiv.innerText = '';
                } else if (!hasMinLength || !hasDigit || !hasSpecialChar) {
                    errorDiv.classList.remove('d-none');
                    errorDiv.innerText = "Le mot de passe doit contenir au moins 12 caractères, un chiffre et un caractère spécial.";
                } else {
                    errorDiv.classList.add('d-none');
                    errorDiv.innerText = '';
                }
            });
        }
    }

    validationPassword();
});