<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kari | Inscription</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kari: { 50: '#f0fdfa', 100: '#ccfbf1', 500: '#14b8a6', 600: '#0d9488', 800: '#115e59', 900: '#134e4a' },
                        coral: { 400: '#fb7185', 500: '#f43f5e' },
                        sand: '#fffbf0'
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    boxShadow: { 'soft': '0 20px 40px -15px rgba(0, 0, 0, 0.05)' }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="font-sans bg-sand min-h-screen flex flex-col relative overflow-x-hidden">

    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 right-0 w-[700px] h-[700px] bg-gradient-to-b from-kari-100/40 to-transparent rounded-full blur-3xl"></div>
    </div>

    <nav class="w-full z-50 p-6 absolute top-0">
        <div class="container mx-auto flex justify-between items-center">
            <a href="../index.php" class="flex items-center gap-2 group">
                <div class="w-8 h-8 bg-kari-900 rounded-lg flex items-center justify-center text-white text-sm shadow-lg transition-transform group-hover:rotate-12">
                    <i class="fas fa-compass"></i>
                </div>
                <span class="text-xl font-bold tracking-tight text-gray-900">Kari.</span>
            </a>
            <a href="login.php" class="text-sm font-medium text-gray-600 hover:text-kari-900 transition-colors flex items-center gap-2">
                Connexion <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </nav>

    <main class="flex-1 flex items-center justify-center p-4 pt-24 pb-12 relative z-10">
        <div class="w-full max-w-2xl">
            
            <div class="glass-card p-8 md:p-10 rounded-3xl shadow-soft">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Créer un compte</h1>
                    <p class="text-gray-500">Rejoignez notre communauté de voyageurs.</p>
                </div>

                <form id="signup-form" class="space-y-6" action="signup-submit.php" method="POST">
    
    <!-- <div class="flex flex-col items-center mb-6">
        <div class="relative group cursor-pointer">
            <div class="w-24 h-24 rounded-full bg-gray-100 border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden transition-all hover:border-kari-500" id="photo-preview-container">
                <img id="photo-preview" src="https://api.dicebear.com/7.x/avataaars/svg?seed=Male&backgroundColor=b6e3f4" class="w-full h-full object-cover opacity-100 group-hover:opacity-90 transition-opacity" alt="Preview">
                <i class="fas fa-camera absolute text-gray-400 group-hover:text-kari-600"></i>
            </div>
            <input type="file" id="profile-photo" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
            <div class="absolute bottom-0 right-0 w-8 h-8 bg-white rounded-full shadow-md flex items-center justify-center text-kari-600">
                <i class="fas fa-plus text-xs"></i>
            </div>
        </div>
        <span class="text-xs text-gray-400 mt-2">Photo de profil (Optionnel)</span>
         -->
        <div class="flex gap-4 mt-4">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="radio" name="gender" value="male" checked class="text-kari-600 border-gray-300 focus:ring-kari-500">
                <span class="text-sm text-gray-700">Homme</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="radio" name="gender" value="female" class="text-kari-600 border-gray-300 focus:ring-kari-500">
                <span class="text-sm text-gray-700">Femme</span>
            </label>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        <div class="role-card selected relative border-2 border-kari-600 bg-kari-50/50 p-5 rounded-2xl cursor-pointer transition-all hover:shadow-md" data-role="traveler">
            <input type="radio" name="user-role" value="traveler" class="hidden" checked>
            <div class="absolute top-3 right-3 w-5 h-5 bg-kari-600 rounded-full flex items-center justify-center text-white text-[10px] check-icon">
                <i class="fas fa-check"></i>
            </div>
            <div class="w-10 h-10 bg-coral-100 rounded-xl flex items-center justify-center mb-3 text-coral-500">
                <i class="fas fa-suitcase-rolling text-lg"></i>
            </div>
            <h3 class="font-bold text-gray-900 text-sm mb-1">Voyageur</h3>
            <p class="text-[11px] text-gray-500 leading-tight">Je cherche des lieux uniques pour séjourner.</p>
        </div>

        <div class="role-card relative border-2 border-gray-100 bg-white/50 p-5 rounded-2xl cursor-pointer transition-all hover:border-gray-300 hover:shadow-md" data-role="host">
            <input type="radio" name="user-role" value="host" class="hidden">
            <div class="absolute top-3 right-3 w-5 h-5 bg-kari-600 rounded-full flex items-center justify-center text-white text-[10px] opacity-0 check-icon">
                <i class="fas fa-check"></i>
            </div>
            <div class="w-10 h-10 bg-kari-100 rounded-xl flex items-center justify-center mb-3 text-kari-800">
                <i class="fas fa-key text-lg"></i>
            </div>
            <h3 class="font-bold text-gray-900 text-sm mb-1">Hôte</h3>
            <p class="text-[11px] text-gray-500 leading-tight">Je veux louer mon logement ou mon expérience.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="space-y-1">
            <label class="text-xs font-bold text-gray-700 uppercase tracking-wide">Prénom</label>
            <input type="text" id="first-name" name="first-name" required class="w-full bg-gray-50/50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all">
        </div>
        <div class="space-y-1">
            <label class="text-xs font-bold text-gray-700 uppercase tracking-wide">Nom</label>
            <input type="text" id="last-name" name="last-name" required class="w-full bg-gray-50/50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all">
        </div>
    </div>

    <div class="space-y-1 relative">
        <label class="text-xs font-bold text-gray-700 uppercase tracking-wide">Email</label>
        <input type="email" id="signup-email" name="email" required class="w-full bg-gray-50/50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all">
        <p id="email-feedback" class="text-xs mt-1 hidden"></p>
    </div>

    <div class="space-y-4">
        <div class="space-y-1">
            <label class="text-xs font-bold text-gray-700 uppercase tracking-wide">Mot de passe</label>
            <div class="relative">
                <input type="password" id="signup-password" name="password" required class="w-full bg-gray-50/50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all pr-10">
                <button type="button" class="password-toggle absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i class="far fa-eye"></i>
                </button>
            </div>
            <div class="h-1 w-full bg-gray-200 rounded-full mt-2 overflow-hidden">
                <div id="strength-bar" class="h-full w-0 bg-red-500 transition-all duration-300"></div>
            </div>
            <div class="flex flex-wrap gap-3 mt-2">
                <span id="req-length" class="text-[10px] text-gray-400 flex items-center gap-1"><i class="fas fa-circle text-[6px]"></i> 8+ caractères</span>
                <span id="req-number" class="text-[10px] text-gray-400 flex items-center gap-1"><i class="fas fa-circle text-[6px]"></i> Chiffre</span>
                <span id="req-special" class="text-[10px] text-gray-400 flex items-center gap-1"><i class="fas fa-circle text-[6px]"></i> Symbole</span>
            </div>
        </div>

        <div class="space-y-1">
            <label class="text-xs font-bold text-gray-700 uppercase tracking-wide">Confirmer le mot de passe</label>
            <div class="relative">
                <input type="password" id="confirm-password" name="confirm_password" required class="w-full bg-gray-50/50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all pr-10">
                <div id="match-icon" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 opacity-0 transition-opacity">
                    <i class="fas fa-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="pt-2">
        <label class="flex items-start gap-3 cursor-pointer group">
            <input type="checkbox" id="terms-checkbox" required class="mt-1 w-4 h-4 text-kari-600 border-gray-300 rounded focus:ring-kari-500">
            <span class="text-xs text-gray-500 group-hover:text-gray-700 transition-colors">
                J'accepte les <button type="button" onclick="openModal('terms-modal')" class="text-kari-900 underline decoration-gray-300 hover:decoration-kari-900">Conditions générales</button> et la politique de confidentialité de Kari.
            </span>
        </label>
    </div>

    <button type="submit" class="w-full bg-kari-900 text-white py-4 rounded-xl font-bold shadow-lg shadow-kari-900/20 hover:bg-kari-800 hover:scale-[1.02] transition-all flex items-center justify-center gap-2">
        <span>Créer mon compte</span>
    </button>
</form>            </div>
        </div>
    </main>

    <div id="terms-modal" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity" onclick="closeModal('terms-modal')"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg bg-white rounded-3xl p-8 shadow-2xl transform transition-all scale-95 opacity-0 modal-content">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Conditions Générales</h2>
            <div class="h-64 overflow-y-auto text-sm text-gray-600 space-y-4 pr-2 mb-6 custom-scrollbar">
                <p>Bienvenue sur Kari. En utilisant notre plateforme, vous acceptez de respecter les règles suivantes...</p>
                <p>1. <strong>Respect de la communauté :</strong> Nous valorisons l'inclusion et le respect.</p>
                <p>2. <strong>Sécurité :</strong> Vos données sont protégées selon les normes RGPD.</p>
                <p>3. <strong>Annulations :</strong> Les politiques d'annulation dépendent de chaque hôte.</p>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            </div>
            <button onclick="closeModal('terms-modal')" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-900 font-bold py-3 rounded-xl transition-colors">
                J'ai compris
            </button>
        </div>
    </div>

    <div class="toast-container fixed bottom-6 right-6 z-[70] flex flex-col gap-3 pointer-events-none"></div>

    <script src="../js/auth.js"></script>
</body>
</html>