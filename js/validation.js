// Form Validation Script for Student Management System

// Validate Name - Only letters and spaces allowed
function validateName(name) {
    const namePattern = /^[A-Za-z\s]+$/;
    return namePattern.test(name);
}

// Validate Phone - Only digits allowed
function validatePhone(phone) {
    const phonePattern = /^[0-9]+$/;
    return phonePattern.test(phone);
}

// Validate NIC
function validateNIC(nic) {
    return nic.trim().length > 0;
}

// Show error message
function showError(input, message) {
    const formGroup = input.parentElement;
    
    // Remove existing error message if any
    const existingError = formGroup.querySelector('.error-message');
    if (existingError) {
        existingError.remove();
    }
    
    // Add error styling
    input.style.borderColor = '#e74c3c';
    
    // Create and show error message
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.textContent = message;
    errorDiv.style.color = '#e74c3c';
    errorDiv.style.fontSize = '0.875rem';
    errorDiv.style.marginTop = '5px';
    formGroup.appendChild(errorDiv);
}

// Clear error message
function clearError(input) {
    const formGroup = input.parentElement;
    const existingError = formGroup.querySelector('.error-message');
    
    if (existingError) {
        existingError.remove();
    }
    
    // Reset border color
    input.style.borderColor = '#ddd';
}

// Real-time validation for name field
function setupNameValidation() {
    const nameInput = document.getElementById('name');
    
    if (nameInput) {
        nameInput.addEventListener('input', function() {
            const value = this.value;
            
            if (value.trim() === '') {
                clearError(this);
                return;
            }
            
            if (!validateName(value)) {
                showError(this, '❌ Name must contain only letters and spaces (no numbers or special characters)');
            } else {
                clearError(this);
            }
        });
        
        nameInput.addEventListener('blur', function() {
            if (this.value.trim() !== '' && !validateName(this.value)) {
                showError(this, '❌ Name must contain only letters and spaces');
            }
        });
    }
}

// Real-time validation for phone field
function setupPhoneValidation() {
    const phoneInput = document.getElementById('phone');
    
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            const value = this.value;
            
            if (value.trim() === '') {
                clearError(this);
                return;
            }
            
            if (!validatePhone(value)) {
                showError(this, '❌ Phone number must contain only digits (0-9)');
            } else {
                clearError(this);
            }
        });
        
        phoneInput.addEventListener('blur', function() {
            if (this.value.trim() !== '' && !validatePhone(this.value)) {
                showError(this, '❌ Phone number must contain only digits');
            }
        });
        
        // Prevent non-numeric input
        phoneInput.addEventListener('keypress', function(e) {
            const char = String.fromCharCode(e.which);
            if (!/[0-9]/.test(char)) {
                e.preventDefault();
            }
        });
    }
}

// Form submission validation
function validateForm(event) {
    let isValid = true;
    
    // Get form inputs
    const nicInput = document.getElementById('nic');
    const nameInput = document.getElementById('name');
    const addressInput = document.getElementById('address');
    const phoneInput = document.getElementById('phone');
    const courseInput = document.getElementById('course');
    
    // Validate NIC
    if (nicInput && nicInput.value.trim() === '') {
        showError(nicInput, '❌ NIC is required');
        isValid = false;
    } else if (nicInput) {
        clearError(nicInput);
    }
    
    // Validate Name
    if (nameInput && nameInput.value.trim() === '') {
        showError(nameInput, '❌ Name is required');
        isValid = false;
    } else if (nameInput && !validateName(nameInput.value)) {
        showError(nameInput, '❌ Name must contain only letters and spaces (no numbers)');
        isValid = false;
    } else if (nameInput) {
        clearError(nameInput);
    }
    
    // Validate Address
    if (addressInput && addressInput.value.trim() === '') {
        showError(addressInput, '❌ Address is required');
        isValid = false;
    } else if (addressInput) {
        clearError(addressInput);
    }
    
    // Validate Phone
    if (phoneInput && phoneInput.value.trim() === '') {
        showError(phoneInput, '❌ Phone number is required');
        isValid = false;
    } else if (phoneInput && !validatePhone(phoneInput.value)) {
        showError(phoneInput, '❌ Phone number must contain only digits');
        isValid = false;
    } else if (phoneInput && phoneInput.value.length < 10) {
        showError(phoneInput, '❌ Phone number must be at least 10 digits');
        isValid = false;
    } else if (phoneInput) {
        clearError(phoneInput);
    }
    
    // Validate Course
    if (courseInput && courseInput.value.trim() === '') {
        showError(courseInput, '❌ Course is required');
        isValid = false;
    } else if (courseInput) {
        clearError(courseInput);
    }
    
    // Prevent form submission if validation fails
    if (!isValid) {
        event.preventDefault();
        
        // Show alert
        alert('⚠️ Please fix all errors before submitting the form.');
        
        // Scroll to first error
        const firstError = document.querySelector('.error-message');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
    
    return isValid;
}

// Initialize validation when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Setup real-time validation
    setupNameValidation();
    setupPhoneValidation();
    
    // Setup form submission validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        // Only validate forms that have student input fields
        if (form.querySelector('#name') || form.querySelector('#phone')) {
            form.addEventListener('submit', validateForm);
        }
    });
});


