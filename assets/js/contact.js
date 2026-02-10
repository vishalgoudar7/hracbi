// Contact form functionality

document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    const formMessage = document.getElementById('formMessage');

    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();

            // Validate form
            if (!validateForm(contactForm)) {
                return;
            }

            const submitButton = contactForm.querySelector('button[type="submit"]');
            setButtonLoading(submitButton, true);

            // Prepare form data
            const formData = new FormData(contactForm);

            // Send form data
            fetch('php/contact.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                setButtonLoading(submitButton, false);
                
                if (data.success) {
                    showFormMessage(formMessage, data.message, 'success');
                    contactForm.reset();
                } else {
                    showFormMessage(formMessage, data.message || 'An error occurred. Please try again.', 'error');
                }
            })
            .catch(error => {
                setButtonLoading(submitButton, false);
                console.error('Error:', error);
                showFormMessage(formMessage, 'An error occurred. Please try again.', 'error');
            });
        });

        // Real-time validation
        const inputs = contactForm.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });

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

    function validateField(field) {
        const value = field.value.trim();
        const errorElement = field.parentNode.querySelector('.error-message');

        // Remove existing error
        if (errorElement) {
            errorElement.remove();
        }
        field.classList.remove('error');

        // Check if field is required and empty
        if (field.hasAttribute('required') && !value) {
            showFieldError(field, 'This field is required');
            return false;
        }

        // Validate email
        if (field.type === 'email' && value && !isValidEmail(value)) {
            showFieldError(field, 'Please enter a valid email address');
            return false;
        }

        // Validate phone
        if (field.type === 'tel' && value && !isValidPhone(value)) {
            showFieldError(field, 'Please enter a valid phone number');
            return false;
        }

        // Validate message length
        if (field.name === 'message' && value && value.length < 10) {
            showFieldError(field, 'Message must be at least 10 characters long');
            return false;
        }

        return true;
    }

    function showFieldError(field, message) {
        field.classList.add('error');
        const errorElement = document.createElement('div');
        errorElement.className = 'error-message';
        errorElement.textContent = message;
        errorElement.style.cssText = `
            color: var(--error-color);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        `;
        field.parentNode.appendChild(errorElement);
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function isValidPhone(phone) {
        const phoneRegex = /^[+]?[\d\s\-\(\)]{10,}$/;
        return phoneRegex.test(phone);
    }
});