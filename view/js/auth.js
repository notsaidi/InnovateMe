// Toggle login/signup forms
document.getElementById('show-signup')?.addEventListener('click', e => {
    e.preventDefault();
    document.getElementById('login-form').classList.remove('active');
    document.getElementById('signup-form').classList.remove('active');
    document.getElementById('forgot-password-form').classList.remove('active');
    document.getElementById('signup-form').classList.add('active');
    clearFormErrors();
});

document.getElementById('show-login')?.addEventListener('click', e => {
    e.preventDefault();
    document.getElementById('signup-form').classList.remove('active');
    document.getElementById('forgot-password-form').classList.remove('active');
    document.getElementById('login-form').classList.add('active');
    clearFormErrors();
});

// Toggle forgot password form
document.getElementById('show-forgot-password')?.addEventListener('click', e => {
    e.preventDefault();
    document.getElementById('login-form').classList.remove('active');
    document.getElementById('signup-form').classList.remove('active');
    document.getElementById('forgot-password-form').classList.add('active');
    clearFormErrors();
});

document.getElementById('back-to-login')?.addEventListener('click', e => {
    e.preventDefault();
    document.getElementById('forgot-password-form').classList.remove('active');
    document.getElementById('signup-form').classList.remove('active');
    document.getElementById('login-form').classList.add('active');
    clearFormErrors();
});

// Display messages
function showMessage(msg, duration = 3000) {
    const messageDiv = document.getElementById('message');
    if (messageDiv) {
        messageDiv.innerText = msg;
        messageDiv.style.display = 'block';
        messageDiv.style.color = msg.includes('success') ? 'green' : 'red';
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

// Email validation
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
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
function initializeRealTimeValidation() {
    // Email validation for both forms
    const emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(input => {
        input.addEventListener('blur', () => {
            if (input.value && !isValidEmail(input.value)) {
                showInputError(input, 'Please enter a valid email address');
            } else {
                removeInputError(input);
            }
        });
    });

    // Password validation for signup form
    const signupPassword = document.getElementById('signup-password');
    if (signupPassword) {
        signupPassword.addEventListener('input', (e) => {
            const password = e.target.value;
            updatePasswordStrength(password);

            if (password.length > 0 && password.length < 8) {
                showInputError(signupPassword, 'Password must be at least 8 characters');
            } else {
                removeInputError(signupPassword);
            }
        });

        signupPassword.addEventListener('focus', () => {
            showPasswordRequirements();
        });

        signupPassword.addEventListener('blur', () => {
            setTimeout(hidePasswordRequirements, 200);
        });
    }

    // Confirm password validation
    const confirmPassword = document.getElementById('confirm-password');
    if (confirmPassword) {
        confirmPassword.addEventListener('input', (e) => {
            const signupPassword = document.getElementById('signup-password');
            if (signupPassword && e.target.value !== signupPassword.value) {
                showInputError(confirmPassword, 'Passwords do not match');
            } else {
                removeInputError(confirmPassword);
            }
        });
    }
}

// Form validation before submission
function validateLoginForm(email, password) {
    let isValid = true;

    if (!email) {
        showInputError(document.getElementById('login-email'), 'Email is required');
        isValid = false;
    } else if (!isValidEmail(email)) {
        showInputError(document.getElementById('login-email'), 'Please enter a valid email');
        isValid = false;
    }

    if (!password) {
        showInputError(document.getElementById('login-password'), 'Password is required');
        isValid = false;
    }

    return isValid;
}

function validateSignupForm(name, email, password, confirmPassword) {
    let isValid = true;

    if (!name) {
        showInputError(document.getElementById('signup-name'), 'Name is required');
        isValid = false;
    }

    if (!email) {
        showInputError(document.getElementById('signup-email'), 'Email is required');
        isValid = false;
    } else if (!isValidEmail(email)) {
        showInputError(document.getElementById('signup-email'), 'Please enter a valid email');
        isValid = false;
    }

    if (!password) {
        showInputError(document.getElementById('signup-password'), 'Password is required');
        isValid = false;
    } else if (password.length < 8) {
        showInputError(document.getElementById('signup-password'), 'Password must be at least 8 characters');
        isValid = false;
    } else {
        const { requirements } = checkPasswordStrength(password);
        if (!requirements.uppercase || !requirements.lowercase || !requirements.number) {
            showInputError(document.getElementById('signup-password'), 'Password must include uppercase, lowercase, and numbers');
            isValid = false;
        }
    }

    if (!confirmPassword) {
        showInputError(document.getElementById('confirm-password'), 'Please confirm your password');
        isValid = false;
    } else if (password !== confirmPassword) {
        showInputError(document.getElementById('confirm-password'), 'Passwords do not match');
        isValid = false;
    }

    return isValid;
}

// ------------------- LOGIN -------------------
const loginForm = document.getElementById('loginForm');
if (loginForm) {
    loginForm.addEventListener('submit', async e => {
        e.preventDefault();
        clearFormErrors();

        const email = document.getElementById('login-email').value.trim();
        const password = document.getElementById('login-password').value;

        // Manual validation since input="text"
        if (!email) {
            showInputError(document.getElementById('login-email'), 'Email is required');
            return;
        }
        if (!isValidEmail(email)) {
            showInputError(document.getElementById('login-email'), 'Please enter a valid email');
            return;
        }
        if (!password) {
            showInputError(document.getElementById('login-password'), 'Password is required');
            return;
        }

        // Show loading state
        const submitBtn = loginForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Signing in...';
        submitBtn.disabled = true;

        try {
            const res = await fetch('../controller/AuthController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'login', email, password })
            });

            const data = await res.json();
            showMessage(data.message);

            if (data.success) {
                if (data.user && data.user.role === 'admin') {
                    setTimeout(() => window.location.href = 'admin_dashboard.php', 800);
                }
                else if (data.user && data.user.role === 'entreprise') {
                    setTimeout(() => window.location.href = 'entreprise_dashboard.php', 800);
                }
                else {
                    setTimeout(() => window.location.href = 'ideas_feed.php', 800);
                }
            }

        } catch (error) {
            console.error('Login error:', error);
            showMessage('Network error. Please try again.');
        } finally {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    });
}


// ------------------- SIGNUP -------------------
const signupForm = document.getElementById('signupForm');
if (signupForm) {
    signupForm.addEventListener('submit', async e => {
        e.preventDefault();
        clearFormErrors();

        const name = document.getElementById('signup-name').value;
        const email = document.getElementById('signup-email').value;
        const password = document.getElementById('signup-password').value;
        const confirmPassword = document.getElementById('confirm-password').value;
        const role = document.getElementById('signup-role').value;

        if (!validateSignupForm(name, email, password, confirmPassword)) {
            return;
        }

        // Show loading state
        const submitBtn = signupForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Creating Account...';
        submitBtn.disabled = true;

        try {
            const res = await fetch('../controller/AuthController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'register', name, email, password, role })
            });

            const text = await res.text(); // Get raw text first
            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                console.error('JSON Parse Error:', text);
                showMessage('Server Error: ' + text.substring(0, 50) + '...', 5000); // Show start of error
                return;
            }

            showMessage(data.message);

            if (data.success) {
                // Auto-switch to login form after delay
                setTimeout(() => {
                    document.getElementById('signup-form').classList.remove('active');
                    document.getElementById('login-form').classList.add('active');
                    signupForm.reset();
                    hidePasswordRequirements();
                    const strengthIndicator = document.getElementById('password-strength');
                    if (strengthIndicator) strengthIndicator.textContent = '';
                }, 2000);
            }
        } catch (error) {
            console.error('Signup error:', error);
            showMessage('Network error: ' + error.message);
        } finally {
            // Restore button state
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    });
}

// ------------------- FORGOT PASSWORD -------------------
const forgotPasswordForm = document.getElementById('forgotPasswordForm');
if (forgotPasswordForm) {
    forgotPasswordForm.addEventListener('submit', async e => {
        e.preventDefault();
        clearFormErrors();

        const email = document.getElementById('forgot-email').value.trim();

        if (!email) {
            showInputError(document.getElementById('forgot-email'), 'Email is required');
            return;
        }
        if (!isValidEmail(email)) {
            showInputError(document.getElementById('forgot-email'), 'Please enter a valid email');
            return;
        }

        // Show loading state
        const submitBtn = forgotPasswordForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Sending...';
        submitBtn.disabled = true;

        try {
            const res = await fetch('../controller/AuthController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'forgot_password', email })
            });

            const data = await res.json();
            showMessage(data.message);

            if (data.success) {
                // Clear form and show success message
                forgotPasswordForm.reset();
                setTimeout(() => {
                    document.getElementById('forgot-password-form').classList.remove('active');
                    document.getElementById('login-form').classList.add('active');
                }, 2000);
            }
        } catch (error) {
            console.error('Forgot password error:', error);
            showMessage('Network error. Please try again.');
        } finally {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    });
}

// Initialize real-time validation when DOM is loaded
document.addEventListener('DOMContentLoaded', function () {
    initializeRealTimeValidation();
});