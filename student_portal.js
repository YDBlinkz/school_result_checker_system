/**
 * Country Model School Student Portal - JavaScript Application
 * Integrates with existing backend API system
 */

class StudentPortalApp {
    constructor() {
        this.form = null;
        this.submitButton = null;
        this.isSubmitting = false;
        this.apiBaseUrl = 'api';
        
        this.init();
    }

    init() {
        this.setupDOM();
        this.setupEventListeners();
        this.loadSessions();
        this.loadTerms();
        
        console.log('🎓 Country Model School Student Portal initialized');
    }

    setupDOM() {
        this.form = document.getElementById('resultForm');
        this.submitButton = this.form?.querySelector('button[type="submit"]');
        
        if (!this.form) {
            console.error('Form not found');
            return;
        }
    }

    setupEventListeners() {
        // Form submission
        this.form?.addEventListener('submit', (e) => this.handleSubmit(e));
        
        // Real-time validation
        const inputs = this.form?.querySelectorAll('input, select');
        inputs?.forEach(input => {
            input.addEventListener('blur', () => this.validateField(input));
            input.addEventListener('input', () => this.clearFieldError(input));
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', (e) => this.handleKeyboardShortcuts(e));
    }

    async loadSessions() {
        try {
            const response = await fetch(`${this.apiBaseUrl}/sessions.php`);
            const data = await response.json();
            
            if (data.success && data.data) {
                const sessionSelect = document.getElementById('session');
                sessionSelect.innerHTML = '<option value="">-- Select Session --</option>';
                
                data.data.forEach(session => {
                    const option = document.createElement('option');
                    option.value = session.session_name;
                    option.textContent = session.session_name;
                    if (session.is_active) {
                        option.selected = true;
                    }
                    sessionSelect.appendChild(option);
                });
            }
        } catch (error) {
            console.error('Error loading sessions:', error);
            this.showAlert('Failed to load sessions. Please refresh the page.', 'danger');
        }
    }

    async loadTerms() {
        try {
            const response = await fetch(`${this.apiBaseUrl}/terms.php`);
            const data = await response.json();
            
            if (data.success && data.data) {
                const termSelect = document.getElementById('term');
                termSelect.innerHTML = '<option value="">-- Select Term --</option>';
                
                data.data.forEach(term => {
                    const option = document.createElement('option');
                    option.value = term.term_name;
                    option.textContent = term.term_name;
                    if (term.is_active) {
                        option.selected = true;
                    }
                    termSelect.appendChild(option);
                });
            }
        } catch (error) {
            console.error('Error loading terms:', error);
            this.showAlert('Failed to load terms. Please refresh the page.', 'danger');
        }
    }

    validateField(field) {
        const value = field.value.trim();
        const fieldName = field.name;

        this.clearFieldError(field);

        if (!value && field.required) {
            this.showFieldError(field, 'This field is required');
            return false;
        }

        // Specific validation rules
        if (value) {
            switch (fieldName) {
                case 'full_name':
                    if (!/^[a-zA-Z\s\'-]{2,100}$/.test(value)) {
                        this.showFieldError(field, 'Name can only contain letters, spaces, hyphens, and apostrophes');
                        return false;
                    }
                    break;
                case 'admission_number':
                    if (!/^[A-Z0-9]{3,10}$/.test(value.toUpperCase())) {
                        this.showFieldError(field, 'Invalid admission number format');
                        return false;
                    }
                    break;
                case 'result_code':
                    if (value.length < 3) {
                        this.showFieldError(field, 'Result code must be at least 3 characters');
                        return false;
                    }
                    break;
            }
        }

        this.showFieldSuccess(field);
        return true;
    }

    showFieldError(field, message) {
        field.classList.remove('is-valid');
        field.classList.add('is-invalid');
        
        // Remove existing error message
        const existingError = field.parentElement.querySelector('.error-message-professional');
        if (existingError) {
            existingError.remove();
        }

        // Add new error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message-professional';
        errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
        field.parentElement.appendChild(errorDiv);
    }

    showFieldSuccess(field) {
        field.classList.remove('is-invalid');
        field.classList.add('is-valid');
        
        const existingError = field.parentElement.querySelector('.error-message-professional');
        if (existingError) {
            existingError.remove();
        }
    }

    clearFieldError(field) {
        field.classList.remove('is-invalid');
        const existingError = field.parentElement.querySelector('.error-message-professional');
        if (existingError) {
            existingError.remove();
        }
    }

    validateForm() {
        const inputs = this.form.querySelectorAll('input[required], select[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!this.validateField(input)) {
                isValid = false;
            }
        });

        return isValid;
    }

    async handleSubmit(e) {
        e.preventDefault();

        if (this.isSubmitting) {
            return;
        }

        // Validate form
        if (!this.validateForm()) {
            this.showAlert('Please correct the errors below', 'danger');
            return;
        }

        this.isSubmitting = true;
        this.setLoadingState(true);

        try {
            const formData = new FormData(this.form);
            
            const response = await fetch(`${this.apiBaseUrl}/student_results.php/check`, {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                this.showAlert('Result found! Redirecting to view your result...', 'success');
                
                // Store result data in sessionStorage for the result page
                sessionStorage.setItem('studentResultData', JSON.stringify(result.data));
                
                // Redirect to result display page
                setTimeout(() => {
                    window.location.href = 'student_result_display.php';
                }, 1500);
            } else {
                throw new Error(result.message || 'Verification failed');
            }

        } catch (error) {
            console.error('Form submission error:', error);
            this.showAlert(error.message || 'An error occurred. Please try again.', 'danger');
        } finally {
            this.isSubmitting = false;
            this.setLoadingState(false);
        }
    }

    setLoadingState(loading) {
        if (!this.submitButton) return;

        const buttonText = this.submitButton.querySelector('span') || this.submitButton.childNodes[2];
        const buttonIcon = this.submitButton.querySelector('i');

        if (loading) {
            this.submitButton.disabled = true;
            this.submitButton.classList.add('loading');
            if (buttonText && buttonText.textContent) {
                buttonText.textContent = ' Verifying...';
            }
            if (buttonIcon) {
                buttonIcon.className = 'fas fa-spinner fa-spin';
            }
        } else {
            this.submitButton.disabled = false;
            this.submitButton.classList.remove('loading');
            if (buttonText && buttonText.textContent) {
                buttonText.textContent = ' Verify & Check Result';
            }
            if (buttonIcon) {
                buttonIcon.className = 'fas fa-search';
            }
        }
    }

    showAlert(message, type = 'info') {
        const alertContainer = document.getElementById('alertContainer');
        
        // Remove existing alerts
        alertContainer.innerHTML = '';

        const alertDiv = document.createElement('div');
        alertDiv.className = `alert-professional alert-professional-${type}`;
        
        const icon = {
            success: 'fas fa-check-circle',
            danger: 'fas fa-exclamation-triangle',
            warning: 'fas fa-exclamation-triangle',
            info: 'fas fa-info-circle'
        }[type] || 'fas fa-info-circle';

        alertDiv.innerHTML = `
            <div class="d-flex align-items-start">
                <i class="${icon} me-3 mt-1"></i>
                <div>
                    <strong>${type === 'danger' ? 'Error' : type === 'success' ? 'Success' : 'Notice'}</strong><br>
                    <small>${message}</small>
                </div>
            </div>
        `;

        alertContainer.appendChild(alertDiv);

        // Auto remove success/info alerts after 5 seconds
        if (type === 'success' || type === 'info') {
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 5000);
        }

        // Scroll to alert
        alertDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    handleKeyboardShortcuts(e) {
        // Ctrl/Cmd + Enter to submit form
        if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
            e.preventDefault();
            this.form?.requestSubmit();
        }

        // Escape to clear form
        if (e.key === 'Escape') {
            const activeModal = document.querySelector('.modal.show');
            if (!activeModal) {
                this.clearForm();
            }
        }
    }

    clearForm() {
        if (!this.form) return;

        this.form.reset();
        const inputs = this.form.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.classList.remove('is-valid', 'is-invalid');
            const errorMsg = input.parentElement.querySelector('.error-message-professional');
            if (errorMsg) errorMsg.remove();
        });

        // Clear alerts
        document.getElementById('alertContainer').innerHTML = '';
        
        // Reload default selections
        this.loadSessions();
        this.loadTerms();

        this.showAlert('Form cleared successfully', 'info');
    }
}

// Initialize app when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.studentPortalApp = new StudentPortalApp();
});

// Global functions for backward compatibility
function clearForm() {
    window.studentPortalApp?.clearForm();
}