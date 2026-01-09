<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kari | Connexion</title>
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
<body class="font-sans bg-sand min-h-screen flex flex-col relative overflow-hidden">

    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-20 -right-20 w-[600px] h-[600px] bg-gradient-to-bl from-kari-100/60 to-transparent rounded-full blur-3xl animate-float"></div>
        <div class="absolute -bottom-40 -left-20 w-[500px] h-[500px] bg-gradient-to-tr from-coral-400/10 to-transparent rounded-full blur-3xl"></div>
    </div>

    <nav class="w-full z-50 p-6 absolute top-0">
        <div class="container mx-auto flex justify-between items-center">
            <a href="../index.php" class="flex items-center gap-2 group">
                <div class="w-8 h-8 bg-kari-900 rounded-lg flex items-center justify-center text-white text-sm shadow-lg transition-transform group-hover:rotate-12">
                    <i class="fas fa-compass"></i>
                </div>
                <span class="text-xl font-bold tracking-tight text-gray-900">Kari.</span>
            </a>
            <a href="../index.php" class="text-sm font-medium text-gray-600 hover:text-kari-900 transition-colors flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </nav>

    <main class="flex-1 flex items-center justify-center p-4 relative z-10">
        <div class="w-full max-w-md">
            
            <div class="glass-card p-8 rounded-3xl shadow-soft">
                <div class="text-center mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">Bon retour parmi nous</h1>
                    <p class="text-gray-500 text-sm">Entrez vos identifiants pour accéder à votre espace Kari.</p>
                </div>

                <form id="login-form" class="space-y-5" action="login-submit.php" method="POST" >
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-gray-700 uppercase tracking-wide">Email</label>
                        <div class="relative group">
                            <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-kari-600 transition-colors"></i>
                            <input type="email" id="email" name="email" required 
                                   class="w-full bg-gray-50/50 border border-gray-200 rounded-xl px-11 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all placeholder-gray-400"
                                   placeholder="exemple@email.com">
                        </div>
                    </div>

                    <div class="space-y-1">
                        <div class="flex justify-between items-center">
                            <label class="text-xs font-bold text-gray-700 uppercase tracking-wide">Mot de passe</label>
                            <a href="#" class="text-xs text-kari-600 hover:text-kari-800 font-medium">Oublié ?</a>
                        </div>
                        <div class="relative group">
                            <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-kari-600 transition-colors"></i>
                            <input type="password" id="password" name="password" required 
                                   class="w-full bg-gray-50/50 border border-gray-200 rounded-xl px-11 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all placeholder-gray-400"
                                   placeholder="••••••••">
                            <button type="button" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="remember-me" class="w-4 h-4 text-kari-600 border-gray-300 rounded focus:ring-kari-500">
                        <label for="remember-me" class="ml-2 text-sm text-gray-600">Se souvenir de moi</label>
                    </div>

                    <button type="submit" class="w-full bg-kari-900 text-white py-3.5 rounded-xl font-bold shadow-lg shadow-kari-900/20 hover:bg-kari-800 hover:scale-[1.02] transition-all">
                        Se connecter
                    </button>
                </form>

                <div class="relative my-8">
                    <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
                    <div class="relative flex justify-center text-xs uppercase"><span class="bg-white/80 px-2 text-gray-500">Ou continuer avec</span></div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <button class="flex items-center justify-center gap-2 py-2.5 border border-gray-200 rounded-xl hover:bg-white hover:border-gray-300 transition-all bg-white/50 text-sm font-medium text-gray-700">
                        <img src="https://www.google.com/favicon.ico" alt="Google" class="w-4 h-4 opacity-70"> Google
                    </button>
                    <button class="flex items-center justify-center gap-2 py-2.5 border border-gray-200 rounded-xl hover:bg-white hover:border-gray-300 transition-all bg-white/50 text-sm font-medium text-gray-700">
                        <i class="fab fa-apple text-lg"></i> Apple
                    </button>
                </div>

                <div class="mt-8 text-center text-sm text-gray-500">
                    Pas encore de compte ? 
                    <a href="signup.html" class="font-bold text-kari-900 hover:underline">Créer un compte</a>
                </div>
            </div>
        </div>
    </main>

    <script src="../js/main.js"></script>
    <script src="../js/auth.js"></script>
</body>
</html>