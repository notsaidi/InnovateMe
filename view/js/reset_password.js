// Reset Password JavaScript
const resetPasswordForm = document.getElementById('resetPasswordForm');
const token = document.getElementById('reset-token')?.value;

if (!token) {
    showMessage('Invalid reset token', 5000);
}

// Display messages
function showMessage(msg, duration = 3000) {
    const messageDiv = document.getElementById('message');
    if (messageDiv) {
        messageDiv.innerText = msg;
        messageDiv.style.display = 'block';
        messageDiv.style.color = msg.includes('success') || msg.includes('Success') ? 'green' : 'red';
        setTimeout(() => messageDiv.style.display = 'none', duration);
    }
}

// Clear all form errors
function clearFormErrors() {
    const errorElements = document.querySelectorAll('.error-message');
    errorElements.forEach(error => error.remove());

    const inputElements = document.querySelectorAll('input');
    inputElements.forEach(input => input.classList.remove('error'));
}

// Show input error message
function showInputError(input, message) {
    const formGroup = input.closest('.form-group');
    const existingError = formGroup.querySelector('.error-message');

    if (existingError) {
        existingError.remove();
    }

    const errorElement = document.createElement('div');
    errorElement.className = 'error-message';
    errorElement.style.color = 'red';
    errorElement.style.fontSize = '12px';
    errorElement.style.marginTop = '5px';
    errorElement.textContent = message;

    formGroup.appendChild(errorElement);
    input.classList.add('error');
}

// Remove input error
function removeInputError(input) {
    const formGroup = input.closest('.form-group');
    const errorElement = formGroup.querySelector('.error-message');

    if (errorElement) {
        errorElement.remove();
    }

    input.classList.remove('error');
}

// Password strength validation
function checkPasswordStrength(password) {
    const requirements = {
        length: password.length >= 8,
        uppercase: /[A-Z]/.test(password),
        lowercase: /[a-z]/.test(password),
        number: /[0-9]/.test(password),
        special: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)
    };

    const strength = Object.values(requirements).filter(Boolean).length;
    return { requirements, strength };
}

// Real-time password strength indicator
function updatePasswordStrength(password) {
    const strengthIndicator = document.getElementById('password-strength');
    if (!strengthIndicator) return;

    const { requirements, strength } = checkPasswordStrength(password);

    let message = '';
    let color = 'red';

    if (password.length === 0) {
        message = '';
    } else if (strength <= 2) {
        message = 'Weak password';
        color = 'red';
    } else if (strength <= 4) {
        message = 'Medium password';
        color = 'orange';
    } else {
        message = 'Strong password';
        color = 'green';
    }

    strengthIndicator.textContent = message;
    strengthIndicator.style.color = color;
}

// Show password requirements
function showPasswordRequirements() {
    const requirementsDiv = document.getElementById('password-requirements');
    if (requirementsDiv) {
        requirementsDiv.style.display = 'block';
    }
}

// Hide password requirements
function hidePasswordRequirements() {
    const requirementsDiv = document.getElementById('password-requirements');
    if (requirementsDiv) {
        requirementsDiv.style.display = 'none';
    }
}

// Real-time input validation
if (resetPasswordForm) {
    const resetPassword = document.getElementById('reset-password');
    const confirmPassword = document.getElementById('confirm-reset-password');

    if (resetPassword) {
        resetPassword.addEventListener('input', (e) => {
            const password = e.target.value;
            updatePasswordStrength(password);

            if (password.length > 0 && password.length < 8) {
                showInputError(resetPassword, 'Password must be at least 8 characters');
            } else {
                removeInputError(resetPassword);
            }
        });

        resetPassword.addEventListener('focus', () => {
            showPasswordRequirements();
        });

        resetPassword.addEventListener('blur', () => {
            setTimeout(hidePasswordRequirements, 200);
        });
    }

    if (confirmPassword) {
        confirmPassword.addEventListener('input', (e) => {
            const resetPasswordValue = document.getElementById('reset-password').value;
            if (e.target.value !== resetPasswordValue) {
                showInputError(confirmPassword, 'Passwords do not match');
            } else {
                removeInputError(confirmPassword);
            }
        });
    }

    resetPasswordForm.addEventListener('submit', async e => {
        e.preventDefault();
        clearFormErrors();

        const newPassword = document.getElementById('reset-password').value;
        const confirmPasswordValue = document.getElementById('confirm-reset-password').value;

        // Validation
        if (!newPassword) {
            showInputError(document.getElementById('reset-password'), 'Password is required');
            return;
        }

        if (newPassword.length < 8) {
            showInputError(document.getElementById('reset-password'), 'Password must be at least 8 characters');
            return;
        }

        const { requirements } = checkPasswordStrength(newPassword);
        if (!requirements.uppercase || !requirements.lowercase || !requirements.number) {
            showInputError(document.getElementById('reset-password'), 'Password must include uppercase, lowercase, and numbers');
            return;
        }

        if (!confirmPasswordValue) {
            showInputError(document.getElementById('confirm-reset-password'), 'Please confirm your password');
            return;
        }

        if (newPassword !== confirmPasswordValue) {
            showInputError(document.getElementById('confirm-reset-password'), 'Passwords do not match');
            return;
        }

        // Show loading state
        const submitBtn = resetPasswordForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Resetting...';
        submitBtn.disabled = true;

        try {
            const res = await fetch('../controller/AuthController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'reset_password',
                    token: token,
                    new_password: newPassword
                })
            });

            const data = await res.json();
            showMessage(data.message, 5000);

            if (data.success) {
                // Redirect to login after 2 seconds
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 2000);
            }
        } catch (error) {
            console.error('Reset password error:', error);
            showMessage('Network error. Please try again.', 5000);
        } finally {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    });
}

