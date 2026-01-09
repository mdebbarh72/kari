<?php

require __DIR__ . '/vendor/autoload.php';

?>


<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kari | Évadez-vous simplement</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kari: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            500: '#14b8a6',
                            600: '#0d9488',
                            800: '#115e59',
                            900: '#134e4a', // Deep Teal
                        },
                        coral: {
                            400: '#fb7185',
                            500: '#f43f5e', // Vibrant Coral
                        },
                        sand: '#fffbf0'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'soft': '0 20px 40px -15px rgba(0, 0, 0, 0.05)',
                        'glow': '0 0 20px rgba(20, 184, 166, 0.3)',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-slate-50 text-gray-900">

    <nav id="navbar" class="fixed w-full z-50 transition-all duration-300 bg-transparent py-4">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <a href="#" class="flex items-center gap-2 group">
                <div class="w-10 h-10 bg-kari-900 rounded-xl flex items-center justify-center text-white text-xl shadow-lg transition-transform group-hover:rotate-12">
                    <i class="fas fa-compass"></i>
                </div>
                <span class="text-2xl font-bold tracking-tight text-gray-900" id="nav-logo-text">Kari.</span>
            </a>

            <div class="hidden lg:flex items-center gap-8 bg-white/80 backdrop-blur-md px-8 py-3 rounded-full shadow-sm border border-white/50">
                <a href="#destinations" class="text-sm font-medium text-gray-600 hover:text-kari-800 transition-colors">Explorer</a>
                <a href="#experiences" class="text-sm font-medium text-gray-600 hover:text-kari-800 transition-colors">Expériences</a>
                <a href="#host" class="text-sm font-medium text-gray-600 hover:text-kari-800 transition-colors">Hôtes</a>
            </div>

            <div class="flex items-center gap-3">
                <button class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center hover:bg-gray-50 transition-colors">
                    <i class="fas fa-globe text-gray-600"></i>
                </button>
                <a href="views/login.php" class="hidden md:block px-5 py-2.5 rounded-full text-sm font-medium text-gray-700 hover:bg-gray-100 transition-colors">
                    Connexion
                </a>
                <a href="views/signup.php" class="px-5 py-2.5 rounded-full text-sm font-medium bg-kari-900 text-white shadow-lg shadow-kari-900/20 hover:bg-kari-800 hover:shadow-xl transition-all">
                    S'inscrire
                </a>
            </div>
        </div>
    </nav>

    <section class="relative min-h-[90vh] flex items-center justify-center overflow-hidden bg-sand pt-20">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-gradient-to-bl from-kari-100/50 to-transparent rounded-full blur-3xl -translate-y-1/2 translate-x-1/4"></div>
            <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-gradient-to-tr from-coral-400/10 to-transparent rounded-full blur-3xl translate-y-1/3 -translate-x-1/4"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10 text-center">
            <span class="inline-block py-1 px-3 rounded-full bg-kari-100 text-kari-800 text-xs font-bold tracking-wide mb-6 animate-float">
                NOUVEAU: EXPLOREZ LA CORSE
            </span>
            
            <h1 class="text-5xl md:text-7xl font-extrabold text-gray-900 mb-6 leading-tight tracking-tight">
                Trouvez votre place <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-kari-800 via-kari-600 to-coral-500">
                    dans le monde
                </span>
            </h1>
            
            <p class="text-lg md:text-xl text-gray-500 mb-12 max-w-2xl mx-auto leading-relaxed">
                Kari sélectionne les logements les plus inspirants pour des séjours qui ne ressemblent qu'à vous.
            </p>

            <div class="bg-white p-2 rounded-3xl shadow-soft max-w-4xl mx-auto border border-gray-100 relative transform transition-transform hover:scale-[1.01]">
                <form id="search-form" class="flex flex-col md:flex-row gap-2">
                    <div class="flex-1 relative group px-4 py-3 hover:bg-gray-50 rounded-2xl transition-colors cursor-pointer">
                        <label class="block text-xs font-bold text-gray-800 uppercase tracking-wide">Destination</label>
                        <input type="text" placeholder="Où allez-vous ?" class="w-full bg-transparent border-none p-0 text-gray-600 placeholder-gray-400 text-sm focus:ring-0">
                    </div>
                    
                    <div class="w-px bg-gray-200 my-2 hidden md:block"></div>
                    
                    <div class="flex-1 relative group px-4 py-3 hover:bg-gray-50 rounded-2xl transition-colors cursor-pointer">
                        <label class="block text-xs font-bold text-gray-800 uppercase tracking-wide">Arrivée</label>
                        <input type="text" placeholder="Ajouter une date" class="w-full bg-transparent border-none p-0 text-gray-600 placeholder-gray-400 text-sm focus:ring-0">
                    </div>

                    <div class="w-px bg-gray-200 my-2 hidden md:block"></div>
                    
                    <div class="flex-1 relative group px-4 py-3 hover:bg-gray-50 rounded-2xl transition-colors cursor-pointer">
                        <label class="block text-xs font-bold text-gray-800 uppercase tracking-wide">Voyageurs</label>
                        <select class="w-full bg-transparent border-none p-0 text-gray-600 text-sm focus:ring-0 appearance-none">
                            <option>Ajouter des voyageurs</option>
                            <option>2 voyageurs</option>
                            <option>4 voyageurs</option>
                        </select>
                    </div>

                    <button type="submit" class="bg-kari-900 hover:bg-kari-800 text-white w-14 h-14 rounded-2xl flex items-center justify-center shadow-lg shadow-kari-900/20 transition-all hover:scale-105">
                        <i class="fas fa-search text-lg"></i>
                    </button>
                </form>
            </div>

            <div class="mt-16 flex justify-center gap-8 md:gap-16 opacity-70">
                <div class="text-center">
                    <div class="font-bold text-2xl text-gray-900">12k+</div>
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Logements</div>
                </div>
                <div class="text-center">
                    <div class="font-bold text-2xl text-gray-900">4.9</div>
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Note Moyenne</div>
                </div>
                <div class="text-center">
                    <div class="font-bold text-2xl text-gray-900">24/7</div>
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Support</div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-10 border-b border-gray-100 sticky top-[80px] bg-white/95 backdrop-blur z-40">
        <div class="container mx-auto px-6 overflow-x-auto no-scrollbar">
            <div class="flex space-x-8 min-w-max px-2">
                <button class="flex flex-col items-center gap-2 group text-gray-500 hover:text-gray-900 transition-colors border-b-2 border-transparent hover:border-gray-900 pb-2">
                    <i class="fas fa-umbrella-beach text-2xl group-hover:scale-110 transition-transform"></i>
                    <span class="text-xs font-medium">Plage</span>
                </button>
                <button class="flex flex-col items-center gap-2 group text-gray-900 border-b-2 border-gray-900 pb-2">
                    <i class="fas fa-layer-group text-2xl"></i>
                    <span class="text-xs font-medium">Design</span>
                </button>
                <button class="flex flex-col items-center gap-2 group text-gray-500 hover:text-gray-900 transition-colors border-b-2 border-transparent hover:border-gray-900 pb-2">
                    <i class="fas fa-tree text-2xl group-hover:scale-110 transition-transform"></i>
                    <span class="text-xs font-medium">Nature</span>
                </button>
                <button class="flex flex-col items-center gap-2 group text-gray-500 hover:text-gray-900 transition-colors border-b-2 border-transparent hover:border-gray-900 pb-2">
                    <i class="fas fa-water text-2xl group-hover:scale-110 transition-transform"></i>
                    <span class="text-xs font-medium">Bord de lac</span>
                </button>
                <button class="flex flex-col items-center gap-2 group text-gray-500 hover:text-gray-900 transition-colors border-b-2 border-transparent hover:border-gray-900 pb-2">
                    <i class="fas fa-snowflake text-2xl group-hover:scale-110 transition-transform"></i>
                    <span class="text-xs font-medium">Ski</span>
                </button>
            </div>
        </div>
    </section>

    <section id="destinations" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-end mb-10">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Coups de cœur</h2>
                    <p class="text-gray-500 mt-2">Les logements les plus plebiscités cette semaine</p>
                </div>
                <a href="#" class="text-kari-900 font-medium hover:underline">Tout voir</a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="property-card group cursor-pointer reveal">
                    <div class="relative overflow-hidden rounded-2xl aspect-[4/3] mb-4">
                        <img src="https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             alt="Villa" 
                             class="property-card-img w-full h-full object-cover">
                        <button class="absolute top-3 right-3 w-8 h-8 bg-white/50 backdrop-blur-md rounded-full flex items-center justify-center hover:bg-white transition-colors text-gray-800" onclick="toggleFavorite(1)">
                            <i class="far fa-heart"></i>
                        </button>
                        <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-xs font-bold text-gray-900 shadow-sm">
                            Superhôte
                        </div>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-gray-900">Villa Azure</h3>
                            <p class="text-gray-500 text-sm">Nice, France</p>
                        </div>
                        <div class="flex items-center gap-1 text-sm">
                            <i class="fas fa-star text-gray-900 text-xs"></i>
                            <span>4.96</span>
                        </div>
                    </div>
                    <div class="mt-2">
                        <span class="font-bold text-gray-900">189€</span> <span class="text-gray-500"> par nuit</span>
                    </div>
                </div>

                <div class="property-card group cursor-pointer reveal">
                    <div class="relative overflow-hidden rounded-2xl aspect-[4/3] mb-4">
                        <img src="https://images.unsplash.com/photo-1600596542815-2495db98dada?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             alt="Modern House" 
                             class="property-card-img w-full h-full object-cover">
                        <button class="absolute top-3 right-3 w-8 h-8 bg-white/50 backdrop-blur-md rounded-full flex items-center justify-center hover:bg-white transition-colors text-gray-800" onclick="toggleFavorite(2)">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-gray-900">Le Loft Végétal</h3>
                            <p class="text-gray-500 text-sm">Bordeaux, France</p>
                        </div>
                        <div class="flex items-center gap-1 text-sm">
                            <i class="fas fa-star text-gray-900 text-xs"></i>
                            <span>4.85</span>
                        </div>
                    </div>
                    <div class="mt-2">
                        <span class="font-bold text-gray-900">145€</span> <span class="text-gray-500"> par nuit</span>
                    </div>
                </div>

                <div class="property-card group cursor-pointer reveal">
                    <div class="relative overflow-hidden rounded-2xl aspect-[4/3] mb-4">
                        <img src="https://images.unsplash.com/photo-1583608205776-bfd35f0d9f83?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             alt="Cabin" 
                             class="property-card-img w-full h-full object-cover">
                        <button class="absolute top-3 right-3 w-8 h-8 bg-white/50 backdrop-blur-md rounded-full flex items-center justify-center hover:bg-white transition-colors text-gray-800" onclick="toggleFavorite(3)">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-gray-900">Cabane des Cimes</h3>
                            <p class="text-gray-500 text-sm">Annecy, France</p>
                        </div>
                        <div class="flex items-center gap-1 text-sm">
                            <i class="fas fa-star text-gray-900 text-xs"></i>
                            <span>5.0</span>
                        </div>
                    </div>
                    <div class="mt-2">
                        <span class="font-bold text-gray-900">220€</span> <span class="text-gray-500"> par nuit</span>
                    </div>
                </div>

                <div class="property-card group cursor-pointer reveal">
                    <div class="relative overflow-hidden rounded-2xl aspect-[4/3] mb-4">
                        <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             alt="Apartment" 
                             class="property-card-img w-full h-full object-cover">
                        <button class="absolute top-3 right-3 w-8 h-8 bg-white/50 backdrop-blur-md rounded-full flex items-center justify-center hover:bg-white transition-colors text-gray-800" onclick="toggleFavorite(4)">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-gray-900">Studio Marais</h3>
                            <p class="text-gray-500 text-sm">Paris, France</p>
                        </div>
                        <div class="flex items-center gap-1 text-sm">
                            <i class="fas fa-star text-gray-900 text-xs"></i>
                            <span>4.92</span>
                        </div>
                    </div>
                    <div class="mt-2">
                        <span class="font-bold text-gray-900">165€</span> <span class="text-gray-500"> par nuit</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="host" class="py-24 bg-gray-900 text-white overflow-hidden relative">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center opacity-20"></div>
        <div class="container mx-auto px-6 relative z-10 flex flex-col md:flex-row items-center justify-between gap-12">
            <div class="md:w-1/2">
                <h2 class="text-4xl md:text-5xl font-bold mb-6">Devenez hôte Kari</h2>
                <p class="text-gray-300 text-lg mb-8 max-w-lg">
                    Rejoignez une communauté passionnée. Gagnez des revenus en partageant votre espace et créez des souvenirs inoubliables pour les voyageurs.
                </p>
                <button class="bg-white text-gray-900 hover:bg-gray-100 px-8 py-4 rounded-xl font-bold transition-all hover:scale-105">
                    Commencer l'aventure
                </button>
            </div>
            <div class="md:w-1/2 relative">
                <div class="glass-card p-6 rounded-2xl max-w-sm ml-auto transform rotate-3 hover:rotate-0 transition-transform duration-500">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 bg-coral-500 rounded-full flex items-center justify-center text-white text-xl font-bold">€</div>
                        <div>
                            <p class="text-gray-900 font-bold">Revenus estimés</p>
                            <p class="text-gray-600 text-sm">Basé sur votre location</p>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-kari-900">1 450€ <span class="text-sm text-gray-500 font-normal">/mois</span></div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-gray-50 pt-20 pb-10 border-t border-gray-200">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-8 h-8 bg-kari-900 rounded-lg flex items-center justify-center text-white text-sm">
                            <i class="fas fa-compass"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-900">Kari.</span>
                    </div>
                    <p class="text-gray-500 text-sm mb-6">
                        Réinventer la façon dont vous voyagez, un séjour à la fois.
                    </p>
                </div>
                
                <div>
                    <h4 class="font-bold text-gray-900 mb-4">À propos</h4>
                    <ul class="space-y-3 text-sm text-gray-600">
                        <li><a href="#" class="hover:text-kari-900">Fonctionnement</a></li>
                        <li><a href="#" class="hover:text-kari-900">Carrières</a></li>
                        <li><a href="#" class="hover:text-kari-900">Investisseurs</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold text-gray-900 mb-4">Communauté</h4>
                    <ul class="space-y-3 text-sm text-gray-600">
                        <li><a href="#" class="hover:text-kari-900">Diversité</a></li>
                        <li><a href="#" class="hover:text-kari-900">Accessibilité</a></li>
                        <li><a href="#" class="hover:text-kari-900">Inviter des amis</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-gray-900 mb-4">Assistance</h4>
                    <ul class="space-y-3 text-sm text-gray-600">
                        <li><a href="#" class="hover:text-kari-900">Centre d'aide</a></li>
                        <li><a href="#" class="hover:text-kari-900">Options d'annulation</a></li>
                        <li><a href="#" class="hover:text-kari-900">Sécurité</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="flex flex-col md:flex-row justify-between items-center pt-8 border-t border-gray-200">
                <div class="text-sm text-gray-500">© 2024 Kari Inc.</div>
                <div class="flex gap-6 mt-4 md:mt-0">
                    <a href="#" class="text-gray-400 hover:text-gray-900"><i class="fab fa-instagram text-xl"></i></a>
                    <a href="#" class="text-gray-400 hover:text-gray-900"><i class="fab fa-twitter text-xl"></i></a>
                    <a href="#" class="text-gray-400 hover:text-gray-900"><i class="fab fa-linkedin text-xl"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>