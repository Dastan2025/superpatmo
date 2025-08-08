/**
 * PatmoGPS Tanzania - Main JavaScript
 * Professional GPS Tracking Solutions
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 * Modern WordPress-like Interactions and Animations
 */

class PatmoGPSApp {
    constructor() {
        this.init();
        this.bindEvents();
        this.setupAnimations();
        this.createParticles();
    }

    init() {
        // Initialize components
        this.navbar = document.querySelector('.navbar');
        this.hero = document.querySelector('.hero');
        this.cards = document.querySelectorAll('.card');
        this.buttons = document.querySelectorAll('.btn');
        
        // Animation observer
        this.setupIntersectionObserver();
        
        // Loading screen
        this.hideLoadingScreen();
        
        console.log('PatmoGPS Tanzania App initialized by erickwilfreddaniel@gmail.com');
    }

    bindEvents() {
        // Scroll events
        window.addEventListener('scroll', this.handleScroll.bind(this));
        
        // Resize events
        window.addEventListener('resize', this.handleResize.bind(this));
        
        // Navigation events
        this.setupNavigation();
        
        // Form events
        this.setupForms();
        
        // Button effects
        this.setupButtonEffects();
        
        // Mobile menu
        this.setupMobileMenu();
    }

    handleScroll() {
        const scrollY = window.scrollY;
        
        // Navbar scroll effect
        if (this.navbar) {
            if (scrollY > 50) {
                this.navbar.classList.add('scrolled');
            } else {
                this.navbar.classList.remove('scrolled');
            }
        }
        
        // Parallax effects
        this.handleParallax(scrollY);
        
        // Progress bar (if exists)
        this.updateScrollProgress(scrollY);
    }

    handleResize() {
        // Recreate particles on resize
        this.createParticles();
        
        // Adjust layouts
        this.adjustLayouts();
    }

    setupNavigation() {
        const navLinks = document.querySelectorAll('.nav-link');
        const currentPage = window.location.pathname.split('/').pop().replace('.php', '') || 'index';
        
        navLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href) {
                const pageName = href.split('/').pop().replace('.php', '') || 'index';
                if (pageName === currentPage) {
                    link.classList.add('active');
                }
            }
            
            // Smooth scroll for anchor links
            if (href && href.startsWith('#')) {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            }
        });
    }

    setupForms() {
        const forms = document.querySelectorAll('form');
        
        forms.forEach(form => {
            form.addEventListener('submit', this.handleFormSubmit.bind(this));
            
            // Real-time validation
            const inputs = form.querySelectorAll('input, textarea, select');
            inputs.forEach(input => {
                input.addEventListener('blur', this.validateField.bind(this));
                input.addEventListener('input', this.clearFieldError.bind(this));
            });
        });
    }

    handleFormSubmit(e) {
        const form = e.target;
        const submitBtn = form.querySelector('button[type=\"submit\"]');
        
        // Show loading state
        if (submitBtn) {
            submitBtn.innerHTML = '<i class=\"fas fa-spinner fa-spin\"></i> Sending...';
            submitBtn.disabled = true;
        }
        
        // Validate form
        if (!this.validateForm(form)) {
            e.preventDefault();
            if (submitBtn) {
                submitBtn.innerHTML = submitBtn.getAttribute('data-original-text') || 'Submit';
                submitBtn.disabled = false;
            }
            return;
        }
        
        // Store original button text
        if (submitBtn && !submitBtn.hasAttribute('data-original-text')) {
            submitBtn.setAttribute('data-original-text', submitBtn.textContent.trim());
        }
    }

    validateForm(form) {
        let isValid = true;
        const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
        
        inputs.forEach(input => {
            if (!this.validateField({ target: input })) {
                isValid = false;
            }
        });
        
        return isValid;
    }

    validateField(e) {
        const field = e.target;
        const value = field.value.trim();
        const type = field.type;
        let isValid = true;
        let errorMessage = '';
        
        // Clear previous errors
        this.clearFieldError({ target: field });
        
        // Required validation
        if (field.hasAttribute('required') && !value) {
            isValid = false;
            errorMessage = 'This field is required';
        }
        
        // Email validation
        if (type === 'email' && value && !this.isValidEmail(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid email address';
        }
        
        // Phone validation
        if (type === 'tel' && value && !this.isValidPhone(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid phone number';
        }
        
        // Show error if invalid
        if (!isValid) {
            this.showFieldError(field, errorMessage);
        }
        
        return isValid;
    }

    showFieldError(field, message) {
        field.classList.add('is-invalid');
        
        // Remove existing error
        const existingError = field.parentNode.querySelector('.field-error');
        if (existingError) {
            existingError.remove();
        }
        
        // Add error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error text-danger mt-1';
        errorDiv.textContent = message;
        field.parentNode.appendChild(errorDiv);
    }

    clearFieldError(e) {
        const field = e.target;
        field.classList.remove('is-invalid');
        
        const errorDiv = field.parentNode.querySelector('.field-error');
        if (errorDiv) {
            errorDiv.remove();
        }
    }

    isValidEmail(email) {
        const emailRegex = /^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/;
        return emailRegex.test(email);
    }

    isValidPhone(phone) {
        const phoneRegex = /^[\\+]?[(]?[\\d\\s\\-\\(\\)]{10,}$/;
        return phoneRegex.test(phone);
    }

    setupButtonEffects() {
        this.buttons.forEach(btn => {
            // Ripple effect
            btn.addEventListener('click', this.createRippleEffect.bind(this));
            
            // Hover effects
            btn.addEventListener('mouseenter', this.buttonHoverIn.bind(this));
            btn.addEventListener('mouseleave', this.buttonHoverOut.bind(this));
        });
    }

    createRippleEffect(e) {
        const button = e.currentTarget;
        const ripple = document.createElement('span');
        const rect = button.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.cssText = `
            position: absolute;
            border-radius: 50%;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            background: rgba(255, 255, 255, 0.3);
            transform: scale(0);
            animation: ripple 0.6s ease-out;
            pointer-events: none;
        `;
        
        button.style.position = 'relative';
        button.style.overflow = 'hidden';
        button.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    }

    buttonHoverIn(e) {
        const btn = e.currentTarget;
        btn.style.transform = 'translateY(-2px)';
    }

    buttonHoverOut(e) {
        const btn = e.currentTarget;
        btn.style.transform = 'translateY(0)';
    }

    setupMobileMenu() {
        const mobileToggle = document.querySelector('.mobile-menu-toggle');
        const mobileMenu = document.querySelector('.mobile-menu');
        
        if (mobileToggle && mobileMenu) {
            mobileToggle.addEventListener('click', () => {
                mobileMenu.classList.toggle('active');
                mobileToggle.classList.toggle('active');
                document.body.classList.toggle('menu-open');
            });
            
            // Close menu when clicking outside
            document.addEventListener('click', (e) => {
                if (!mobileMenu.contains(e.target) && !mobileToggle.contains(e.target)) {
                    mobileMenu.classList.remove('active');
                    mobileToggle.classList.remove('active');
                    document.body.classList.remove('menu-open');
                }
            });
        }
    }

    setupIntersectionObserver() {
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };
        
        this.observer = new IntersectionObserver(this.handleIntersection.bind(this), observerOptions);
        
        // Observe elements for animation
        const animatedElements = document.querySelectorAll('.card, .hero-content, .section');
        animatedElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            this.observer.observe(el);
        });
    }

    handleIntersection(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                entry.target.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
                
                // Add specific animations based on element
                if (entry.target.classList.contains('card')) {
                    entry.target.style.animationDelay = Math.random() * 0.3 + 's';
                    entry.target.classList.add('animate-fade-in-up');
                }
                
                this.observer.unobserve(entry.target);
            }
        });
    }

    handleParallax(scrollY) {
        const parallaxElements = document.querySelectorAll('.parallax');
        
        parallaxElements.forEach(element => {
            const speed = element.dataset.speed || 0.5;
            const yPos = -(scrollY * speed);
            element.style.transform = `translateY(${yPos}px)`;
        });
    }

    updateScrollProgress(scrollY) {
        const progressBar = document.querySelector('.scroll-progress');
        if (!progressBar) return;
        
        const documentHeight = document.documentElement.scrollHeight - window.innerHeight;
        const scrollPercentage = (scrollY / documentHeight) * 100;
        
        progressBar.style.width = `${Math.min(scrollPercentage, 100)}%`;
    }

    createParticles() {
        const particlesContainer = document.querySelector('.floating-shapes');
        if (!particlesContainer) return;
        
        // Clear existing particles
        particlesContainer.innerHTML = '';
        
        const particleCount = window.innerWidth < 768 ? 3 : 6;
        
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.className = 'floating-shape';
            
            // Random properties
            const size = Math.random() * 100 + 50;
            const left = Math.random() * 100;
            const top = Math.random() * 100;
            const animationDuration = Math.random() * 10 + 8;
            const animationDelay = Math.random() * 5;
            
            particle.style.cssText = `
                width: ${size}px;
                height: ${size}px;
                left: ${left}%;
                top: ${top}%;
                animation-duration: ${animationDuration}s;
                animation-delay: ${animationDelay}s;
            `;
            
            particlesContainer.appendChild(particle);
        }
    }

    setupAnimations() {
        // Add CSS for ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(2);
                    opacity: 0;
                }
            }
            
            .field-error {
                font-size: 0.875rem;
                animation: fadeInUp 0.3s ease;
            }
            
            .is-invalid {
                border-color: #dc3545 !important;
                box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
            }
            
            .menu-open {
                overflow: hidden;
            }
        `;
        document.head.appendChild(style);
    }

    adjustLayouts() {
        // Adjust grid layouts for mobile
        const gridContainers = document.querySelectorAll('.row');
        
        gridContainers.forEach(container => {
            const columns = container.querySelectorAll('.col, [class*=\"col-\"]');
            
            if (window.innerWidth < 768) {
                columns.forEach(col => {
                    col.style.marginBottom = '2rem';
                });
            } else {
                columns.forEach(col => {
                    col.style.marginBottom = '0';
                });
            }
        });
    }

    hideLoadingScreen() {
        const loadingScreen = document.querySelector('.loading-screen');
        if (loadingScreen) {
            setTimeout(() => {
                loadingScreen.style.opacity = '0';
                setTimeout(() => {
                    loadingScreen.style.display = 'none';
                }, 300);
            }, 1000);
        }
    }

    // Public methods for external use
    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas fa-${this.getNotificationIcon(type)}"></i>
                <span>${message}</span>
                <button class="notification-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            notification.remove();
        }, 5000);
        
        // Manual close
        notification.querySelector('.notification-close').addEventListener('click', () => {
            notification.remove();
        });
    }

    getNotificationIcon(type) {
        const icons = {
            'success': 'check-circle',
            'error': 'exclamation-circle',
            'warning': 'exclamation-triangle',
            'info': 'info-circle'
        };
        return icons[type] || icons.info;
    }
}

// Initialize app when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.PatmoGPS = new PatmoGPSApp();
});

// Utility functions
window.PatmoUtils = {
    formatPhone: (phone) => {
        return phone.replace(/[^\\d]/g, '');
    },
    
    formatCurrency: (amount, currency = 'TZS') => {
        return new Intl.NumberFormat('sw-TZ', {
            style: 'currency',
            currency: currency
        }).format(amount);
    },
    
    debounce: (func, wait) => {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },
    
    throttle: (func, limit) => {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }
};

// WhatsApp integration
window.sendWhatsAppMessage = (phone, message = '') => {
    const cleanPhone = phone.replace(/[^\\d]/g, '');
    const encodedMessage = encodeURIComponent(message);
    const url = `https://wa.me/${cleanPhone}${message ? `?text=${encodedMessage}` : ''}`;
    window.open(url, '_blank');
};
