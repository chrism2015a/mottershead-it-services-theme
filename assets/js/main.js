/**
 * Main JavaScript for Mottershead IT Services Theme
 *
 * @package Mottershead_IT_Services
 */

(function() {
    'use strict';

    /**
     * DOM Content Loaded
     */
    document.addEventListener('DOMContentLoaded', function() {
        
        // Initialize all modules
        initScrollEffects();
        initMobileMenu();
        initSmoothScroll();
        initAnimations();
        initContactForm();
        
    });

    /**
     * Scroll Effects
     * Add classes to header on scroll
     */
    function initScrollEffects() {
        const header = document.querySelector('.site-header');
        
        if (!header) return;
        
        let lastScroll = 0;
        
        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;
            
            // Add scrolled class
            if (currentScroll > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
            
            lastScroll = currentScroll;
        });
    }

    /**
     * Mobile Menu Toggle
     */
    function initMobileMenu() {
        const toggle = document.getElementById('mobile-menu-toggle');
        const navigation = document.querySelector('.main-navigation');
        
        if (!toggle || !navigation) return;
        
        toggle.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
            navigation.classList.toggle('active');
            
            // Animate hamburger
            const spans = this.querySelectorAll('span');
            if (navigation.classList.contains('active')) {
                spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                spans[1].style.opacity = '0';
                spans[2].style.transform = 'rotate(-45deg) translate(7px, -6px)';
            } else {
                spans[0].style.transform = 'none';
                spans[1].style.opacity = '1';
                spans[2].style.transform = 'none';
            }
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!navigation.contains(e.target) && !toggle.contains(e.target)) {
                navigation.classList.remove('active');
                toggle.setAttribute('aria-expanded', 'false');
                
                const spans = toggle.querySelectorAll('span');
                spans[0].style.transform = 'none';
                spans[1].style.opacity = '1';
                spans[2].style.transform = 'none';
            }
        });
        
        // Close menu on window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                navigation.classList.remove('active');
                toggle.setAttribute('aria-expanded', 'false');
                
                const spans = toggle.querySelectorAll('span');
                spans[0].style.transform = 'none';
                spans[1].style.opacity = '1';
                spans[2].style.transform = 'none';
            }
        });
    }

    /**
     * Smooth Scroll for Anchor Links
     */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                
                if (targetId === '#') return;
                
                const target = document.querySelector(targetId);
                
                if (target) {
                    e.preventDefault();
                    
                    const headerHeight = document.querySelector('.site-header')?.offsetHeight || 0;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
    }

    /**
     * Scroll Animations
     * Animate elements when they come into viewport
     */
    function initAnimations() {
        const animatedElements = document.querySelectorAll('.animate-fade-in-up, .animate-fade-in, .animate-slide-in-left, .animate-slide-in-right');
        
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translate(0, 0)';
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });
            
            animatedElements.forEach(function(el) {
                el.style.opacity = '0';
                observer.observe(el);
            });
        } else {
            // Fallback for browsers that don't support IntersectionObserver
            animatedElements.forEach(function(el) {
                el.style.opacity = '1';
                el.style.transform = 'translate(0, 0)';
            });
        }
    }

    /**
     * Contact Form Handling
     */
    function initContactForm() {
        const contactForm = document.querySelector('.contact-form');
        
        if (!contactForm) return;
        
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('.btn[type="submit"]');
            const originalText = submitBtn.textContent;
            
            // Validate form
            if (!validateForm(this)) {
                return;
            }
            
            // Show loading state
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
            
            // Collect form data
            const formData = new FormData(this);
            
            // Send AJAX request
            fetch(mottersheadAjax.ajaxurl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                if (data.success) {
                    showSuccess(contactForm, data.message);
                    contactForm.reset();
                } else {
                    showError(contactForm, data.message || 'Something went wrong. Please try again.');
                }
            })
            .catch(function(error) {
                showError(contactForm, 'An error occurred. Please try again later.');
                console.error('Form error:', error);
            })
            .finally(function() {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        });
    }

    /**
     * Validate Form
     */
    function validateForm(form) {
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(function(field) {
            if (!field.value.trim()) {
                isValid = false;
                field.style.borderColor = 'var(--color-error)';
                
                field.addEventListener('input', function() {
                    this.style.borderColor = '';
                }, { once: true });
            }
        });
        
        return isValid;
    }

    /**
     * Show Success Message
     */
    function showSuccess(form, message) {
        const successDiv = document.createElement('div');
        successDiv.className = 'form-message success';
        successDiv.textContent = message;
        successDiv.style.cssText = 'padding: 1rem; background-color: var(--color-success); color: white; border-radius: var(--radius-md); margin-bottom: 1rem;';
        
        form.insertBefore(successDiv, form.firstChild);
        
        setTimeout(function() {
            successDiv.remove();
        }, 5000);
    }

    /**
     * Show Error Message
     */
    function showError(form, message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'form-message error';
        errorDiv.textContent = message;
        errorDiv.style.cssText = 'padding: 1rem; background-color: var(--color-error); color: white; border-radius: var(--radius-md); margin-bottom: 1rem;';
        
        form.insertBefore(errorDiv, form.firstChild);
        
        setTimeout(function() {
            errorDiv.remove();
        }, 5000);
    }

    /**
     * Counter Animation
     * Animate numbers when they come into view
     */
    function initCounters() {
        const counters = document.querySelectorAll('.stat-number');
        
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            counters.forEach(function(counter) {
                observer.observe(counter);
            });
        }
    }

    /**
     * Animate Counter
     */
    function animateCounter(element) {
        const text = element.textContent;
        const match = text.match(/(\d+)/);
        
        if (!match) return;
        
        const target = parseInt(match[1]);
        const suffix = text.replace(match[1], '');
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        function update() {
            current += step;
            if (current >= target) {
                element.textContent = text;
                return;
            }
            
            element.textContent = Math.floor(current) + suffix;
            requestAnimationFrame(update);
        }
        
        update();
    }

    // Initialize counters if elements exist
    if (document.querySelector('.stat-number')) {
        initCounters();
    }

})();
