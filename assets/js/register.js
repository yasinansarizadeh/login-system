document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registerForm');

    form.addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;

        if (password.length < 6) {
            e.preventDefault();
            showAlert('رمز عبور باید حداقل ۶ کاراکتر باشد', 'danger');
            return;
        }

        if (password !== confirmPassword) {
            e.preventDefault();
            showAlert('رمز عبور و تأیید آن مطابقت ندارند', 'danger');
            return;
        }
    });

    function showAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show animate__animated animate__shakeX`;
        alertDiv.role = 'alert';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        const form = document.querySelector('form');
        form.parentNode.insertBefore(alertDiv, form);

        setTimeout(() => {
            alertDiv.classList.remove('show');
        }, 5000);
    }

    const inputs = document.querySelectorAll('.input-glow');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.style.transform = 'scale(1.02)';
            this.style.transition = 'transform 0.3s ease';
        });

        input.addEventListener('blur', function() {
            this.style.transform = 'scale(1)';
        });
    });
});