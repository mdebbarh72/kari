document.addEventListener('DOMContentLoaded', function() {
    initSignupLogic();
    initModals();
});

function initSignupLogic() {
    const photoInput = document.getElementById('profile-photo');
    const photoPreview = document.getElementById('photo-preview');
    const genderRadios = document.querySelectorAll('input[name="gender"]');
    
    // Profile Photo Upload Logic
    if (photoInput) {
        photoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    photoPreview.src = e.target.result;
                    photoPreview.classList.remove('opacity-50');
                    photoPreview.classList.add('opacity-100');
                    showToast('Photo ajoutée avec succès', 'success');
                }
                reader.readAsDataURL(file);
            }
        });
    }

    // 2. Password Strength & Regex (UI feedback only)
    const passwordInput = document.getElementById('signup-password');
    const strengthBar = document.getElementById('strength-bar');
    const reqLength = document.getElementById('req-length');
    const reqNumber = document.getElementById('req-number');
    const reqSpecial = document.getElementById('req-special');

    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const val = this.value;
            let strength = 0;

            // UI feedback only - real validation should be in backend
            if (val.length >= 8) {
                strength++;
                updateRequirement(reqLength, true);
            } else {
                updateRequirement(reqLength, false);
            }

            if (/[0-9]/.test(val)) {
                strength++;
                updateRequirement(reqNumber, true);
            } else {
                updateRequirement(reqNumber, false);
            }

            if (/[^A-Za-z0-9]/.test(val)) {
                strength++;
                updateRequirement(reqSpecial, true);
            } else {
                updateRequirement(reqSpecial, false);
            }

            // Visual Bar Update
            updateStrengthBar(strengthBar, strength);
            
            // Check Match immediately if confirmation has value
            checkMatch();
        });
    }

    // 3. Password Confirmation Match (UI feedback only)
    const confirmInput = document.getElementById('confirm-password');
    if (confirmInput) {
        confirmInput.addEventListener('input', checkMatch);
    }

    function checkMatch() {
        if (!passwordInput || !confirmInput) return;
        
        const p1 = passwordInput.value;
        const p2 = confirmInput.value;
        const icon = document.getElementById('match-icon');

        if (!icon) return;

        if (p2.length === 0) {
            icon.style.opacity = '0';
            return;
        }

        icon.style.opacity = '1';
        if (p1 === p2 && p1.length > 0) {
            icon.innerHTML = '<i class="fas fa-check-circle"></i>';
            icon.className = 'absolute right-3 top-1/2 -translate-y-1/2 text-kari-600 transition-opacity';
        } else {
            icon.innerHTML = '<i class="fas fa-times-circle"></i>';
            icon.className = 'absolute right-3 top-1/2 -translate-y-1/2 text-coral-500 transition-opacity';
        }
    }

    // 4. Email validation (frontend format check only)
    const emailInput = document.getElementById('signup-email');
    const emailFeedback = document.getElementById('email-feedback');

    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const email = this.value;
            
            // Only check basic format - backend should check uniqueness
            if (email.length > 0) {
                const isValidFormat = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
                
                if (!isValidFormat) {
                    this.classList.add('border-coral-500', 'focus:border-coral-500', 'focus:ring-coral-500');
                    this.classList.remove('border-gray-200', 'focus:border-kari-500');
                    emailFeedback.textContent = "Format d'email invalide.";
                    emailFeedback.className = "text-xs mt-1 text-coral-500 block";
                } else {
                    this.classList.remove('border-coral-500', 'focus:border-coral-500', 'focus:ring-coral-500');
                    this.classList.add('border-gray-200', 'focus:border-kari-500');
                    emailFeedback.className = "hidden";
                }
            }
        });
    }

    // 5. Toggle Password Visibility
    document.querySelectorAll('.password-toggle').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const icon = this.querySelector('i');
            if (!input || !icon) return;
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'far fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'far fa-eye';
            }
        });
    });

    // 6. Form Submission (only UI feedback, no backend simulation)
    const form = document.getElementById('signup-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            // Don't prevent default - let form submit normally
            // Backend will handle validation and response
            
            // Just show loading state
            const btn = this.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Création...';
            }
        });
    }

    // Role selection UI
    const roleCards = document.querySelectorAll('.role-card');
    roleCards.forEach(card => {
        card.addEventListener('click', function() {
            // Reset all cards
            roleCards.forEach(c => {
                c.classList.remove('selected', 'border-kari-600', 'bg-kari-50/50');
                c.classList.add('border-gray-100', 'bg-white/50');
                c.querySelector('.check-icon')?.classList.add('opacity-0');
                c.querySelector('input').checked = false;
            });

            // Select clicked card
            this.classList.add('selected', 'border-kari-600', 'bg-kari-50/50');
            this.classList.remove('border-gray-100', 'bg-white/50');
            this.querySelector('.check-icon')?.classList.remove('opacity-0');
            this.querySelector('input').checked = true;
            
            const role = this.dataset.role;
            showToast(`Mode ${role === 'host' ? 'Hôte' : 'Voyageur'} sélectionné`, 'info');
        });
    });
}

// Helper: Update Requirement List Visuals
function updateRequirement(element, isValid) {
    if (!element) return;
    
    if (isValid) {
        element.classList.remove('text-gray-400');
        element.classList.add('text-kari-600', 'font-medium');
        element.querySelector('i').classList.remove('fa-circle');
        element.querySelector('i').classList.add('fa-check');
    } else {
        element.classList.add('text-gray-400');
        element.classList.remove('text-kari-600', 'font-medium');
        element.querySelector('i').classList.add('fa-circle');
        element.querySelector('i').classList.remove('fa-check');
    }
}

// Helper: Update Strength Bar Visuals
function updateStrengthBar(bar, strength) {
    if (!bar) return;
    
    let width = '0%';
    let color = 'bg-gray-200';

    if (strength === 1) { width = '33%'; color = 'bg-coral-500'; }
    else if (strength === 2) { width = '66%'; color = 'bg-yellow-400'; }
    else if (strength === 3) { width = '100%'; color = 'bg-kari-500'; }

    bar.style.width = width;
    bar.className = `h-full transition-all duration-300 ${color}`;
}

/* --- Modal Logic --- */
window.openModal = function(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    
    const content = modal.querySelector('.modal-content');
    
    modal.classList.remove('hidden');
    // Small delay for animation
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
    document.body.style.overflow = 'hidden';
}

window.closeModal = function(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    
    const content = modal.querySelector('.modal-content');
    
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }, 300);
}

function initModals() {
    // Close on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('[id$="-modal"]:not(.hidden)').forEach(modal => {
                closeModal(modal.id);
            });
        }
    });
}

/* --- Toast Logic (Independent Implementation) --- */
window.showToast = function(message, type = 'info') {
    const container = document.querySelector('.toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    
    // Design based on type
    const colors = type === 'success' ? 'border-l-4 border-green-500' : 
                   type === 'error' ? 'border-l-4 border-coral-500' : 'border-l-4 border-blue-500';
    
    const icon = type === 'success' ? '<i class="fas fa-check-circle text-green-500"></i>' :
                 type === 'error' ? '<i class="fas fa-exclamation-circle text-coral-500"></i>' : '<i class="fas fa-info-circle text-blue-500"></i>';

    toast.className = `bg-white p-4 rounded-xl shadow-2xl flex items-center gap-3 transform translate-x-full transition-all duration-500 pointer-events-auto min-w-[300px] ${colors}`;
    
    toast.innerHTML = `
        <div class="text-xl">${icon}</div>
        <div class="font-medium text-gray-800 text-sm">${message}</div>
    `;

    container.appendChild(toast);

    // Animate In
    requestAnimationFrame(() => {
        toast.classList.remove('translate-x-full');
    });

    // Remove
    setTimeout(() => {
        toast.classList.add('translate-x-full', 'opacity-0');
        setTimeout(() => toast.remove(), 500);
    }, 4000);
}