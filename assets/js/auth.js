// Authentication functionality

document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const loginMessage = document.getElementById('loginMessage');

    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();

            // Validate form
            if (!validateForm(loginForm)) {
                return;
            }

            const submitButton = loginForm.querySelector('button[type="submit"]');
            setButtonLoading(submitButton, true);

            // Prepare form data
            const formData = new FormData(loginForm);

            // Send login request
            fetch('php/login.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                setButtonLoading(submitButton, false);
                
                if (data.success) {
                    showFormMessage(loginMessage, 'Login successful! Redirecting...', 'success');
                    setTimeout(() => {
                        window.location.href = data.redirect || 'dashboard.php';
                    }, 1500);
                } else {
                    showFormMessage(loginMessage, data.message || 'Invalid credentials. Please try again.', 'error');
                }
            })
            .catch(error => {
                setButtonLoading(submitButton, false);
                console.error('Error:', error);
                showFormMessage(loginMessage, 'An error occurred. Please try again.', 'error');
            });
        });

        // Real-time validation
        const inputs = loginForm.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                // Remove error styling on input
                this.classList.remove('error');
                const errorElement = this.parentNode.querySelector('.error-message');
                if (errorElement) {
                    errorElement.remove();
                }
            });
        });
    }

    // Show/hide password functionality
    const passwordToggles = document.querySelectorAll('.password-toggle');
    passwordToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            const input = this.parentNode.querySelector('input');
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });

    // Remember me functionality
    const rememberCheckbox = document.querySelector('input[name="remember"]');
    const emailInput = document.querySelector('input[name="email"]');
    
    if (rememberCheckbox && emailInput) {
        // Load saved email if available
        const savedEmail = localStorage.getItem('rememberedEmail');
        if (savedEmail) {
            emailInput.value = savedEmail;
            rememberCheckbox.checked = true;
        }

        // Save/remove email based on checkbox
        loginForm?.addEventListener('submit', function() {
            if (rememberCheckbox.checked) {
                localStorage.setItem('rememberedEmail', emailInput.value);
            } else {
                localStorage.removeItem('rememberedEmail');
            }
        });
    }

    // Auto-focus first input
    const firstInput = document.querySelector('.auth-form input:first-of-type');
    if (firstInput) {
        firstInput.focus();
    }

    // Handle Enter key navigation
    const formInputs = document.querySelectorAll('.auth-form input, .auth-form select');
    formInputs.forEach((input, index) => {
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const nextInput = formInputs[index + 1];
                if (nextInput) {
                    nextInput.focus();
                } else {
                    // Submit form if it's the last input
                    const submitButton = this.form.querySelector('button[type="submit"]');
                    if (submitButton) {
                        submitButton.click();
                    }
                }
            }
        });
    });
<<<<<<< HEAD
});

// ---- Shared helpers (used by login.js and register.js) ----
window.showFormMessage = function(messageElement, message, type = 'info') {
    if (!messageElement) return;
    messageElement.style.display = 'block';
    messageElement.textContent = message;

    // basic styling hooks (CSS can target .form-message.success/.error)
    messageElement.classList.remove('success', 'error', 'info');
    messageElement.classList.add(type === 'success' ? 'success' : (type === 'error' ? 'error' : 'info'));
};

window.setButtonLoading = function(button, isLoading) {
    if (!button) return;
    if (isLoading) {
        button.disabled = true;
        button.dataset.originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Please wait...';
    } else {
        button.disabled = false;
        if (button.dataset.originalText) {
            button.innerHTML = button.dataset.originalText;
            delete button.dataset.originalText;
        }
    }
};

window.validateForm = function(form) {
    if (!form) return false;
    // Use built-in HTML5 validation first
    if (form.checkValidity()) return true;

    // Trigger native UI + add simple error markers
    const fields = form.querySelectorAll('input, select, textarea');
    fields.forEach(f => {
        if (!f.checkValidity()) {
            f.classList.add('error');
        }
    });
    // Let browser show validation tooltips
    form.reportValidity();
    return false;
};
=======
});
>>>>>>> 5d9bad6a39989c042e1fae4cd274158f508e9672
