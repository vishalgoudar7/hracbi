// Registration form functionality

document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('registerForm');
    const registerMessage = document.getElementById('registerMessage');
    let currentStep = 1;
    const totalSteps = 3;

    // Step navigation
    window.nextStep = function() {
        const currentStepElement = document.getElementById(`step${currentStep}`);
        
        // Validate current step
        if (!validateCurrentStep()) {
            return;
        }

        if (currentStep < totalSteps) {
            currentStepElement.classList.remove('active');
            currentStep++;
            document.getElementById(`step${currentStep}`).classList.add('active');
            updateProgressBar();
        }
    };

    window.prevStep = function() {
        if (currentStep > 1) {
            document.getElementById(`step${currentStep}`).classList.remove('active');
            currentStep--;
            document.getElementById(`step${currentStep}`).classList.add('active');
            updateProgressBar();
        }
    };

    function validateCurrentStep() {
        const currentStepElement = document.getElementById(`step${currentStep}`);
        const inputs = currentStepElement.querySelectorAll('input[required], select[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });

        // Additional validation for step 3
        if (currentStep === 3) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (password !== confirmPassword) {
                showFieldError(document.getElementById('confirmPassword'), 'Passwords do not match');
                isValid = false;
            }
        }

        return isValid;
    }

    function updateProgressBar() {
        const progress = (currentStep / totalSteps) * 100;
        // You can add a progress bar here if needed
    }

    // Membership fee update
    window.updateMembershipFee = function() {
        const membershipType = document.getElementById('membershipType').value;
        const feeElement = document.getElementById('membershipFee');
        const feeAmount = document.getElementById('feeAmount');
        
        const fees = {
            'individual': '₹500',
            'student': '₹250',
            'senior': '₹300',
            'organization': '₹2000'
        };

        if (membershipType && fees[membershipType]) {
            feeAmount.textContent = fees[membershipType];
            feeElement.style.display = 'block';
        } else {
            feeElement.style.display = 'none';
        }
    };

    // Form submission
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();

            // Validate all steps
            let allValid = true;
            for (let step = 1; step <= totalSteps; step++) {
                const stepElement = document.getElementById(`step${step}`);
                const inputs = stepElement.querySelectorAll('input[required], select[required]');
                
                inputs.forEach(input => {
                    if (!validateField(input)) {
                        allValid = false;
                    }
                });
            }

            // Check password match
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (password !== confirmPassword) {
                showFieldError(document.getElementById('confirmPassword'), 'Passwords do not match');
                allValid = false;
            }

            if (!allValid) {
                showFormMessage(registerMessage, 'Please correct the errors and try again.', 'error');
                return;
            }

            const submitButton = registerForm.querySelector('button[type="submit"]');
            setButtonLoading(submitButton, true);

            // Prepare form data
            const formData = new FormData(registerForm);

            // Send registration request
            fetch('php/register.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                setButtonLoading(submitButton, false);
                
                if (data.success) {
                    showFormMessage(registerMessage, 'Registration successful! Redirecting to login page...', 'success');
                    console.log('Redirecting to login page...');
                    // Redirect to login page after 2 seconds
                    setTimeout(function() {
                        console.log('Performing redirect to login.html');
                        window.location.href = 'login.html';
                    }, 2000);
                } else {
                    showFormMessage(registerMessage, data.message || 'Registration failed. Please try again.', 'error');
                }
            })
            .catch(error => {
                setButtonLoading(submitButton, false);
                console.error('Error:', error);
                showFormMessage(registerMessage, 'An error occurred. Please try again.', 'error');
            });
        });

        // Real-time validation
        const inputs = registerForm.querySelectorAll('input, select');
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

                // Real-time password match validation
                if (this.name === 'confirmPassword' || this.name === 'password') {
                    const password = document.getElementById('password').value;
                    const confirmPassword = document.getElementById('confirmPassword').value;
                    const confirmField = document.getElementById('confirmPassword');
                    
                    if (confirmPassword && password !== confirmPassword) {
                        showFieldError(confirmField, 'Passwords do not match');
                    } else if (confirmPassword && password === confirmPassword) {
                        confirmField.classList.remove('error');
                        const errorElement = confirmField.parentNode.querySelector('.error-message');
                        if (errorElement) {
                            errorElement.remove();
                        }
                    }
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
        if (field.type === 'file') {
            // File validation (Aadhaar/PAN): max 2MB, allow JPG/PNG/PDF
            const file = field.files && field.files[0] ? field.files[0] : null;
            if (field.hasAttribute('required') && !file) {
                showFieldError(field, 'Please choose a file');
                return false;
            }

            if (file) {
                const maxBytes = 2 * 1024 * 1024;
                const allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];

                if (file.size > maxBytes) {
                    showFieldError(field, 'File size must be 2MB or less');
                    return false;
                }

                if (!allowedTypes.includes(file.type)) {
                    showFieldError(field, 'Only JPG, PNG or PDF files are allowed');
                    return false;
                }
            }
        }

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

        // Validate PIN code
        if (field.name === 'pincode' && value && !isValidPincode(value)) {
            showFieldError(field, 'Please enter a valid 6-digit PIN code');
            return false;
        }

        // Validate password strength
        if (field.name === 'password' && value && value.length < 8) {
            showFieldError(field, 'Password must be at least 8 characters long');
            return false;
        }

        // Validate date of birth (must be at least 18 years old)
        if (field.name === 'dateOfBirth' && value) {
            const birthDate = new Date(value);
            const today = new Date();
            const age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            
            if (age < 18) {
                showFieldError(field, 'You must be at least 18 years old to register');
                return false;
            }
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

    function isValidPincode(pincode) {
        const pincodeRegex = /^\d{6}$/;
        return pincodeRegex.test(pincode);
    }

    // Initialize membership fee display
    updateMembershipFee();
<<<<<<< HEAD
});
=======
});
>>>>>>> 5d9bad6a39989c042e1fae4cd274158f508e9672
