// PujaSetu Main JavaScript Functions

document.addEventListener('DOMContentLoaded', function() {
    // Mobile Navigation Toggle
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }
    
    // Language Toggle
    const languageToggle = document.querySelector('.language-toggle');
    if (languageToggle) {
        languageToggle.addEventListener('click', function() {
            const currentLang = this.textContent;
            if (currentLang === 'EN') {
                this.textContent = 'NP';
                // In a full implementation, this would load Nepali translations
                console.log('Switching to Nepali language');
            } else {
                this.textContent = 'EN';
                // In a full implementation, this would load English translations
                console.log('Switching to English language');
            }
        });
    }
    
    // Smooth Scrolling for Anchor Links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Search Functionality on Services Page
    const searchInput = document.getElementById('service-search');
    const serviceCards = document.querySelectorAll('.service-card');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            serviceCards.forEach(card => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                const excerpt = card.querySelector('.service-excerpt').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || excerpt.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
    
    // Lazy Loading for Images
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });
    
    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
    
    // Form Validation
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
});

// Form Validation Function
function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        const fieldName = field.name;
        const fieldValue = field.value.trim();
        const errorElement = document.getElementById(fieldName + '-error');
        
        // Reset error state
        if (errorElement) {
            errorElement.style.display = 'none';
        }
        
        // Check if field is empty
        if (fieldValue === '') {
            if (errorElement) {
                errorElement.textContent = 'This field is required';
                errorElement.style.display = 'block';
            }
            isValid = false;
            field.classList.add('error');
        } else {
            field.classList.remove('error');
        }
        
        // Special validation for phone field (Nepal format)
        if (fieldName === 'phone') {
            // Nepal phone number format: 98XXXXXXXX or 97XXXXXXXX or 96XXXXXXXX
            const nepalPhoneRegex = /^(98|97|96)\d{8}$/;
            if (!nepalPhoneRegex.test(fieldValue)) {
                if (errorElement) {
                    errorElement.textContent = 'Please enter a valid Nepal phone number (e.g., 98XXXXXXXX)';
                    errorElement.style.display = 'block';
                }
                isValid = false;
                field.classList.add('error');
            }
        }
        
        // Special validation for email field
        if (fieldName === 'email') {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (fieldValue && !emailRegex.test(fieldValue)) {
                if (errorElement) {
                    errorElement.textContent = 'Please enter a valid email address';
                    errorElement.style.display = 'block';
                }
                isValid = false;
                field.classList.add('error');
            }
        }
    });
    
    return isValid;
}

// Booking Form Stepper
function initBookingStepper() {
    const steps = document.querySelectorAll('.step');
    const formSteps = document.querySelectorAll('.form-step');
    let currentStep = 0;
    
    // Show first step
    if (formSteps.length > 0) {
        formSteps[0].classList.add('active');
        updateStepIndicator(0);
    }
    
    // Next button
    const nextButtons = document.querySelectorAll('.btn-next');
    nextButtons.forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('form');
            if (validateForm(form)) {
                if (currentStep < formSteps.length - 1) {
                    formSteps[currentStep].classList.remove('active');
                    currentStep++;
                    formSteps[currentStep].classList.add('active');
                    updateStepIndicator(currentStep);
                }
            }
        });
    });
    
    // Previous button
    const prevButtons = document.querySelectorAll('.btn-prev');
    prevButtons.forEach(button => {
        button.addEventListener('click', function() {
            if (currentStep > 0) {
                formSteps[currentStep].classList.remove('active');
                currentStep--;
                formSteps[currentStep].classList.add('active');
                updateStepIndicator(currentStep);
            }
        });
    });
    
    function updateStepIndicator(step) {
        steps.forEach((stepElement, index) => {
            stepElement.classList.remove('active', 'completed');
            if (index < step) {
                stepElement.classList.add('completed');
            } else if (index === step) {
                stepElement.classList.add('active');
            }
        });
    }
}

// Initialize booking stepper when on booking page
if (document.querySelector('.booking-form')) {
    initBookingStepper();
}

// Helper function to show/hide elements
function toggleElement(elementId, show) {
    const element = document.getElementById(elementId);
    if (element) {
        element.style.display = show ? 'block' : 'none';
    }
}

// Helper function to set form values
function setFormValue(fieldName, value) {
    const field = document.querySelector(`[name="${fieldName}"]`);
    if (field) {
        field.value = value;
    }
}