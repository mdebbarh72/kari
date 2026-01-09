document.addEventListener('DOMContentLoaded', function() {
    initScrollEffects();
    initRevealAnimations();
    initToasts();
    // Re-initialize other specific functionalities as needed
});

// Scroll Effects for Navbar
function initScrollEffects() {
    const navbar = document.getElementById('navbar');
    const navLogoText = document.getElementById('nav-logo-text');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('bg-white', 'shadow-sm', 'py-2');
            navbar.classList.remove('bg-transparent', 'py-4');
        } else {
            navbar.classList.add('bg-transparent', 'py-4');
            navbar.classList.remove('bg-white', 'shadow-sm', 'py-2');
        }
    });
}

// Reveal Animations on Scroll using Intersection Observer
function initRevealAnimations() {
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                observer.unobserve(entry.target); // Only animate once
            }
        });
    }, observerOptions);

    const revealElements = document.querySelectorAll('.reveal');
    revealElements.forEach(el => observer.observe(el));
}

// Favorite Toggle Logic
window.toggleFavorite = function(id) {
    const btn = event.currentTarget;
    const icon = btn.querySelector('i');
    
    // Toggle Animation class
    btn.classList.add('scale-75');
    setTimeout(() => btn.classList.remove('scale-75'), 200);

    if (icon.classList.contains('far')) {
        // Switch to filled heart
        icon.classList.remove('far');
        icon.classList.add('fas', 'text-red-500');
        showToast('Ajouté aux favoris', 'success');
    } else {
        // Switch back to outline
        icon.classList.remove('fas', 'text-red-500');
        icon.classList.add('far');
    }
};

// Toast Notification System
function initToasts() {
    const container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);

    window.showToast = function(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        // Icon selection based on type
        let iconClass = 'fa-info-circle';
        if(type === 'success') iconClass = 'fa-check-circle text-green-500';
        if(type === 'error') iconClass = 'fa-exclamation-circle text-red-500';

        toast.innerHTML = `
            <div class="flex items-center gap-3">
                <i class="fas ${iconClass} text-lg"></i>
                <span class="font-medium text-gray-800">${message}</span>
            </div>
        `;

        container.appendChild(toast);

        // Animate in
        requestAnimationFrame(() => {
            toast.classList.add('show');
        });

        // Remove after 3 seconds
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }, 3000);
    };
}