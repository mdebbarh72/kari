<?php 
require_once __DIR__ . '/../vendor/autoload.php';

use Ycode\Kari\Model\User;
use Ycode\Kari\Controllers\RentalController;

$sessionLifetime = 60 * 60 * 24;

ini_set('session.gc_maxlifetime', $sessionLifetime);
session_set_cookie_params([
    'lifetime' => $sessionLifetime,
    'path'     => '/',
    'domain'   => '',
    'secure'   => false,   
    'httponly' => true,
    'samesite' => 'Strict'
]);

session_start();


$successMessage = '';
$errorMessage = '';

if (isset($_GET['success'])) {
    $successMessages = [
        'rental_created' => 'Logement créé avec succès !',
        'rental_updated' => 'Logement mis à jour avec succès !',
        'rental_deleted' => 'Logement supprimé avec succès !',
        'rental_status_updated' => 'Statut du logement mis à jour !'
    ];
    
    if (isset($successMessages[$_GET['success']])) {
        $successMessage = $successMessages[$_GET['success']];
    }
}

if (isset($_GET['error'])) {
    $errorMessages = [
        'not_authenticated' => 'Vous devez être connecté pour gérer vos logements.',
        'missing_field' => 'Le champ ' . ($_GET['field'] ?? '') . ' est obligatoire.',
        'rental_failed' => 'Erreur lors de l\'opération sur le logement.',
        'server_error' => 'Une erreur serveur est survenue.',
        'not_host' => 'Vous devez être hôte pour créer des logements.',
        'invalid_data' => 'Données invalides fournies.',
        'delete_failed' => 'Erreur lors de la suppression du logement.'
    ];
    
    if (isset($errorMessages[$_GET['error']])) {
        $errorMessage = $errorMessages[$_GET['error']];
    } elseif (isset($_GET['message'])) {
        $errorMessage = urldecode($_GET['message']);
    }
}

if (!isset($_SESSION['user'])) {
    header('Location: /login.php');
    exit();
}

$user = unserialize($_SESSION['user']);

if ($user->getRole()!=='host') {
    $errorMessage = 'Seuls les hôtes peuvent gérer des logements.';
}

$rentals = [];
$rentalStats = [
    'total_rentals' => 0,
    'active_rentals' => 0,
    'avg_rating' => 0,
    'total_reviews' => 0,
    'total_revenue' => 0
];

if ($user->getRole()==='host') {
    try {
        $controller = new RentalController();
        $result = $controller->getHostRentals($user->getId());
        
        if ($result['success']) {
            $rentals = $result['rentals'];
        } else {
            $errorMessage = $result['message'] ?? 'Erreur lors du chargement des logements';
        }
    } catch (Exception $e) {
        $errorMessage = 'Erreur serveur : ' . $e->getMessage();
        error_log('Error loading rentals: ' . $e->getMessage());
    }
}


if (!empty($rentals)) {
    $rentalStats['total_rentals'] = count($rentals);
    $rentalStats['active_rentals'] = count(array_filter($rentals, fn($r) => $r->getIsActive()));
    $rentalStats['avg_rating'] = array_sum(array_map(fn($r) => $r->getAverageRating() ?? 0, $rentals)) / count($rentals);
    $rentalStats['total_reviews'] = array_sum(array_map(fn($r) => $r->getTotalReviews(), $rentals));
    
    
    $rentalStats['total_revenue'] = 0;
}

function displayRating(?float $rating): string {
    if ($rating === null) {
        return '<span class="text-gray-400">Pas encore noté</span>';
    }
    $stars = str_repeat('★', floor($rating)) . str_repeat('☆', 5 - floor($rating));
    return '<span class="text-yellow-500">' . $stars . '</span> <span class="font-semibold">' . number_format($rating, 1) . '</span>';
}


function getStatusBadge(bool $isActive): string {
    if ($isActive) {
        return '<span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Actif</span>';
    } else {
        return '<span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Inactif</span>';
    }
}

?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kari | Mes Logements</title>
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
                            900: '#134e4a',
                        },
                        coral: {
                            400: '#fb7185',
                            500: '#f43f5e',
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
    <link rel="stylesheet" href="../style.css">
    <style>
        .image-slider {
            position: relative;
            overflow: hidden;
        }
        
        .slider-container {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }
        
        .slider-image {
            flex: 0 0 100%;
            height: 250px;
            object-fit: cover;
        }
        
        .slider-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.9);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .slider-nav:hover {
            background: white;
            transform: translateY(-50%) scale(1.1);
        }
        
        .slider-prev {
            left: 15px;
        }
        
        .slider-next {
            right: 15px;
        }
        
        .slider-dots {
            position: absolute;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 8px;
        }
        
        .slider-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .slider-dot.active {
            background: white;
            transform: scale(1.2);
        }
        
        .amenity-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            background: rgba(20, 184, 166, 0.1);
            border-radius: 8px;
            font-size: 14px;
        }
        
        .amenity-item i {
            color: #0d9488;
        }
        
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 20px;
        }
        
        .modal-overlay.active {
            display: flex;
        }
        
        .modal-content {
            background: white;
            border-radius: 24px;
            max-width: 600px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            animation: modalFadeIn 0.3s ease-out;
        }
        
        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="font-sans bg-sand min-h-screen">

    <!-- Navigation -->
    <nav id="navbar" class="fixed w-full z-50 transition-all duration-300 bg-transparent py-4">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <a href="index.html" class="flex items-center gap-2 group">
                <div class="w-10 h-10 bg-kari-900 rounded-xl flex items-center justify-center text-white text-xl shadow-lg transition-transform group-hover:rotate-12">
                    <i class="fas fa-compass"></i>
                </div>
                <span class="text-2xl font-bold tracking-tight text-gray-900">Kari.</span>
            </a>

            <div class="hidden lg:flex items-center gap-8 bg-white/80 backdrop-blur-md px-8 py-3 rounded-full shadow-sm border border-white/50">
                <a href="index.html#destinations" class="text-sm font-medium text-gray-600 hover:text-kari-800 transition-colors">Explorer</a>
                <a href="index.html#experiences" class="text-sm font-medium text-gray-600 hover:text-kari-800 transition-colors">Expériences</a>
                <a href="index.html#host" class="text-sm font-medium text-gray-600 hover:text-kari-800 transition-colors">Hôtes</a>
                <a href="my_rentals.php" class="text-sm font-medium text-kari-900 hover:text-kari-800 transition-colors">Mes logements</a>
            </div>

            <div class="flex items-center gap-3">
                <div class="relative group" id="user-menu">
                    <button class="flex items-center gap-2 p-2 rounded-full hover:bg-white/50 transition-colors">
                        <div class="w-8 h-8 bg-gradient-to-r from-kari-600 to-coral-500 rounded-full flex items-center justify-center text-white font-bold">
                            <?php echo substr($user->getFName(), 0, 1) . substr($user->getLName(), 0, 1); ?>
                        </div>
                        <i class="fas fa-chevron-down text-gray-500 text-xs transition-transform group-hover:rotate-180"></i>
                    </button>
                    <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-soft border border-gray-100 py-2 z-10 backdrop-blur-lg">
                        <a href="profile.html" class="flex items-center px-4 py-3 hover:bg-gray-50/50 transition-colors rounded-lg mx-2">
                            <i class="fas fa-user text-gray-500 mr-3 w-5"></i>
                            <span class="text-sm text-gray-700">Mon profil</span>
                        </a>
                        <a href="bookings.html" class="flex items-center px-4 py-3 hover:bg-gray-50/50 transition-colors rounded-lg mx-2">
                            <i class="fas fa-calendar-alt text-gray-500 mr-3 w-5"></i>
                            <span class="text-sm text-gray-700">Mes réservations</span>
                        </a>
                        <a href="my_rentals.php" class="flex items-center px-4 py-3 hover:bg-gray-50/50 transition-colors rounded-lg mx-2 bg-kari-50/50">
                            <i class="fas fa-home text-kari-600 mr-3 w-5"></i>
                            <span class="text-sm font-medium text-kari-900">Mes logements</span>
                        </a>
                        <div class="border-t border-gray-100 mt-2 pt-2">
                            <a href="logout.php" class="flex items-center px-4 py-3 hover:bg-gray-50/50 transition-colors rounded-lg mx-2 text-coral-500">
                                <i class="fas fa-sign-out-alt mr-3 w-5"></i>
                                <span class="text-sm">Déconnexion</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Toast Container -->
    <div class="toast-container fixed bottom-6 right-6 z-[70] flex flex-col gap-3 pointer-events-none"></div>

    <?php if ($successMessage): ?>
    <div id="success-message" class="fixed top-24 right-6 z-50 animate-fade-in">
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-xl shadow-soft max-w-sm">
            <div class="flex items-center gap-3">
                <i class="fas fa-check-circle text-green-500"></i>
                <span class="font-medium"><?php echo htmlspecialchars($successMessage); ?></span>
                <button onclick="document.getElementById('success-message').remove()" class="ml-auto text-green-600 hover:text-green-800">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($errorMessage): ?>
    <div id="error-message" class="fixed top-24 right-6 z-50 animate-fade-in">
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-xl shadow-soft max-w-sm">
            <div class="flex items-center gap-3">
                <i class="fas fa-exclamation-circle text-red-500"></i>
                <span class="font-medium"><?php echo htmlspecialchars($errorMessage); ?></span>
                <button onclick="document.getElementById('error-message').remove()" class="ml-auto text-red-600 hover:text-red-800">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="pt-24 pb-16">
        <!-- Header -->
        <div class="container mx-auto px-6 mb-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-3">Mes logements</h1>
                    <p class="text-gray-500 text-lg">Gérez vos propriétés et vos réservations</p>
                </div>
                
                <?php if ($user->isHost()): ?>
                <button id="add-rental-btn" class="bg-kari-900 hover:bg-kari-800 text-white px-6 py-3.5 rounded-xl font-bold shadow-lg shadow-kari-900/20 hover:scale-[1.02] transition-all flex items-center gap-2">
                    <i class="fas fa-plus"></i>
                    <span>Ajouter un logement</span>
                </button>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($user->getRole()!=='host'): ?>
        <!-- Non-host message -->
        <div class="container mx-auto px-6 mb-10">
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded-xl">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-400 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-yellow-700">
                            <span class="font-bold">Attention :</span> Vous devez être hôte pour créer et gérer des logements.
                            <a href="become-host.php" class="font-semibold underline hover:text-yellow-800 transition-colors ml-2">
                                Devenir hôte
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($user->getRole()==='host'): ?>
        <!-- Stats Overview -->
        <div class="container mx-auto px-6 mb-10">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Aperçu des performances</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="glass-card p-6 rounded-2xl hover:shadow-soft transition-all">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total des logements</p>
                            <p class="text-2xl font-bold text-gray-900"><?php echo $rentalStats['total_rentals']; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-home text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="glass-card p-6 rounded-2xl hover:shadow-soft transition-all">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Logements actifs</p>
                            <p class="text-2xl font-bold text-gray-900"><?php echo $rentalStats['active_rentals']; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="glass-card p-6 rounded-2xl hover:shadow-soft transition-all">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Note moyenne</p>
                            <div class="flex items-center gap-1">
                                <p class="text-2xl font-bold text-gray-900"><?php echo number_format($rentalStats['avg_rating'], 1); ?></p>
                                <i class="fas fa-star text-yellow-500"></i>
                            </div>
                        </div>
                        <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-star text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="glass-card p-6 rounded-2xl hover:shadow-soft transition-all">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total des avis</p>
                            <p class="text-2xl font-bold text-gray-900"><?php echo $rentalStats['total_reviews']; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-comment-alt text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Rentals Section -->
        <div class="container mx-auto px-6">
            <div class="bg-white rounded-3xl shadow-soft p-8 mb-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                    <h2 class="text-2xl font-bold text-gray-900">Mes logements (<?php echo count($rentals); ?>)</h2>
                    
                    <div class="flex items-center gap-3">
                        <span class="text-gray-600 text-sm">Statut :</span>
                        <select id="status-filter" class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all">
                            <option value="all">Tous</option>
                            <option value="active">Actif</option>
                            <option value="inactive">Inactif</option>
                        </select>
                    </div>
                </div>
                
                <!-- Rentals Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8" id="rentals-container">
                    <?php if (empty($rentals)): ?>
                        <!-- Empty State -->
                        <div id="empty-rentals" class="col-span-full text-center py-16">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-home text-gray-400 text-3xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Aucun logement publié</h3>
                            <p class="text-gray-600 mb-8 max-w-md mx-auto">
                                Commencez par ajouter votre premier logement pour le proposer à la location
                            </p>
                            <button id="add-first-rental-btn" class="bg-kari-900 hover:bg-kari-800 text-white px-8 py-3.5 rounded-xl font-bold shadow-lg shadow-kari-900/20 hover:scale-[1.02] transition-all flex items-center gap-2 mx-auto">
                                <i class="fas fa-plus"></i>
                                Ajouter mon premier logement
                            </button>
                        </div>
                    <?php else: ?>
                        <?php foreach ($rentals as $rental): ?>
                        <div class="rental-card border border-gray-100 rounded-2xl overflow-hidden hover:shadow-soft transition-all" data-status="<?php echo $rental->getIsActive() ? 'active' : 'inactive'; ?>">
                            <!-- Image Placeholder -->
                                <div class="h-64 bg-gray-200 relative overflow-hidden group image-slider">
    
                                    <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-lg text-sm font-bold text-gray-900 shadow-sm z-20">
                                        <?php echo $rental->getIsActive() ? 'Actif' : 'Inactif'; ?>
                                    </div>

                                    <?php 
    
                                $images = $rental->getImages();
                                if (empty($images)) {
                                    
                                ?>
                                    <div class="flex items-center justify-center h-full w-full">
                                        <i class="fas fa-home text-gray-400 text-4xl"></i>
                                    </div>
                                <?php 
                                } else {
                                    
                                    $rentalId = $rental->getId();
                                    $count = count($images);
                                ?>
                                    <div class="slider-container h-full w-full flex transition-transform duration-500 ease-in-out" id="slider-<?php echo $rentalId; ?>">
                                        <?php foreach ($images as $img): ?>
                                            <img src="../<?php echo htmlspecialchars($img); ?>" 
                                                class="slider-image w-full h-full object-cover flex-shrink-0 block" 
                                                alt="Photo de <?php echo htmlspecialchars($rental->getTitle()); ?>">
                                        <?php endforeach; ?>
                                    </div>

                                    <?php if ($count > 1): ?>
                                        <button onclick="event.preventDefault(); prevSlide(<?php echo $rentalId; ?>, <?php echo $count; ?>)" 
                                                class="slider-nav slider-prev opacity-0 group-hover:opacity-100 z-10 bg-white/90 hover:bg-white text-gray-800 shadow-md">
                                            <i class="fas fa-chevron-left"></i>
                                        </button>

                                        <button onclick="event.preventDefault(); nextSlide(<?php echo $rentalId; ?>, <?php echo $count; ?>)" 
                                                class="slider-nav slider-next opacity-0 group-hover:opacity-100 z-10 bg-white/90 hover:bg-white text-gray-800 shadow-md">
                                            <i class="fas fa-chevron-right"></i>
                                        </button>

                                        <div class="slider-dots z-10" id="dots-<?php echo $rentalId; ?>">
                                            <?php for ($i = 0; $i < $count; $i++): ?>
                                                <div class="slider-dot <?php echo $i === 0 ? 'active' : ''; ?>" 
                                                    onclick="event.preventDefault(); goToSlide(<?php echo $rentalId; ?>, <?php echo $i; ?>, <?php echo $count; ?>)">
                                                </div>
                                            <?php endfor; ?>
                                        </div>
                                    <?php endif; ?>
                                <?php } ?>
                            </div>
                            
                            <!-- Rental Details -->
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <h3 class="font-bold text-gray-900 text-lg mb-1"><?php echo htmlspecialchars($rental->getTitle()); ?></h3>
                                        <p class="text-gray-500 text-sm mb-2"><?php echo htmlspecialchars($rental->getCity()); ?> • <?php echo $rental->getMaxGuests(); ?> voyageurs max</p>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <?php if ($rental->getAverageRating() !== null): ?>
                                        <i class="fas fa-star text-yellow-500 text-sm"></i>
                                        <span class="font-bold text-gray-900"><?php echo number_format($rental->getAverageRating(), 1); ?></span>
                                        <span class="text-gray-500">(<?php echo $rental->getTotalReviews(); ?>)</span>
                                        <?php else: ?>
                                        <span class="text-gray-400 text-sm">Pas encore noté</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Address -->
                                <?php if ($rental->getAddress()): ?>
                                <div class="flex items-center gap-2 mb-4 p-3 bg-gray-50 rounded-xl">
                                    <i class="fas fa-map-marker-alt text-gray-400"></i>
                                    <p class="text-sm text-gray-600 truncate"><?php echo htmlspecialchars($rental->getAddress()); ?></p>
                                </div>
                                <?php endif; ?>
                                
                                <!-- Description -->
                                <?php if ($rental->getDescription()): ?>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2"><?php echo htmlspecialchars($rental->getDescription()); ?></p>
                                <?php endif; ?>
                                
                                <!-- Price -->
                                <div class="mb-6">
                                    <p class="text-lg font-bold text-kari-900"><?php echo number_format($rental->getPricePerNight(), 2); ?>€ <span class="text-gray-500 text-sm font-normal">/ nuit</span></p>
                                </div>
                                
                                <!-- Actions -->
                                <div class="flex gap-2">
                                    
                                    <button class="flex-1 bg-kari-100 hover:bg-kari-200 text-kari-700 py-2.5 rounded-xl text-sm font-medium transition-colors flex items-center justify-center gap-2 edit-rental-btn" data-id="<?php echo $rental->getId(); ?>">
                                        <i class="fas fa-edit"></i>
                                        Modifier
                                    </button>
                                    <button class="flex-1 bg-red-100 hover:bg-red-200 text-red-700 py-2.5 rounded-xl text-sm font-medium transition-colors flex items-center justify-center gap-2 delete-rental-btn" data-id="<?php echo $rental->getId(); ?>">
                                        <i class="fas fa-trash"></i>
                                        Supprimer
                                    </button>
                                </div>
                                <form action="update-rental-status.php" method="POST" class="mt-2">
                                    <input type="hidden" name="rental_id" value="<?php echo $rental->getId(); ?>">
                                    <input type="hidden" name="new_status" value="<?php echo $rental->getIsActive() ? '0' : '1'; ?>">
                                    <button type="submit" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 py-2.5 rounded-xl text-sm font-medium transition-colors flex items-center justify-center gap-2">
                                        <i class="fas fa-power-off"></i>
                                        <?php echo $rental->getIsActive() ? 'Désactiver' : 'Activer'; ?>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </main>

    <!-- Add Rental Modal -->
    <div id="add-rental-modal" class="modal-overlay">
        <div class="modal-content">
            <div class="p-8">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-2xl font-bold text-gray-900">Ajouter un logement</h3>
                    <button class="text-gray-400 hover:text-gray-600 text-xl" onclick="closeModal('add-rental-modal')">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form id="add-rental-form" class="space-y-6" action="rental-submit.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="host_id" value="<?php echo $user->getId(); ?>">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Titre *</label>
                            <input type="text" name="title" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all" placeholder="Ex: Belle maison avec jardin">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Prix par nuit (€) *</label>
                            <input type="number" name="price" required min="10" step="0.01" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all" placeholder="Ex: 89.50">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Ville *</label>
                            <input type="text" name="city" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all" placeholder="Ex: Paris">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nombre maximum de voyageurs *</label>
                            <input type="number" name="max_guests" required min="1" max="50" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all" placeholder="Ex: 4">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Adresse complète</label>
                        <input type="text" name="address" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all" placeholder="Ex: 123 Rue de la Paix">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="4" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all" placeholder="Décrivez votre logement..."></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Équipements</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-3">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="amenities[]" value="wifi" class="w-4 h-4 text-kari-600 border-gray-300 rounded focus:ring-kari-500">
                                <span class="text-sm text-gray-700">Wi-Fi</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="amenities[]" value="kitchen" class="w-4 h-4 text-kari-600 border-gray-300 rounded focus:ring-kari-500">
                                <span class="text-sm text-gray-700">Cuisine</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="amenities[]" value="parking" class="w-4 h-4 text-kari-600 border-gray-300 rounded focus:ring-kari-500">
                                <span class="text-sm text-gray-700">Parking</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="amenities[]" value="tv" class="w-4 h-4 text-kari-600 border-gray-300 rounded focus:ring-kari-500">
                                <span class="text-sm text-gray-700">Télévision</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="amenities[]" value="ac" class="w-4 h-4 text-kari-600 border-gray-300 rounded focus:ring-kari-500">
                                <span class="text-sm text-gray-700">Climatisation</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="amenities[]" value="washer" class="w-4 h-4 text-kari-600 border-gray-300 rounded focus:ring-kari-500">
                                <span class="text-sm text-gray-700">Lave-linge</span>
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Images</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center">
                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-4"></i>
                            <p class="text-gray-600 mb-2">Glissez-déposez vos photos ici</p>
                            <p class="text-sm text-gray-500 mb-4">ou</p>
                            <button type="button" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl font-medium transition-colors" onclick="document.getElementById('image-upload').click()">
                                <i class="fas fa-upload mr-2"></i>Parcourir les fichiers
                            </button>
                            <input type="file" id="image-upload" name="images[]" multiple accept="image/*" class="hidden">
                            <p class="text-xs text-gray-500 mt-4">PNG, JPG jusqu'à 10MB</p>
                        </div>
                        <div id="image-preview" class="grid grid-cols-3 gap-3 mt-4"></div>
                    </div>
                    
                    <div class="flex gap-4 pt-4">
                        <button type="button" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-3.5 rounded-xl font-medium transition-colors" onclick="closeModal('add-rental-modal')">
                            Annuler
                        </button>
                        <button type="submit" class="flex-1 bg-kari-900 hover:bg-kari-800 text-white py-3.5 rounded-xl font-medium shadow-lg shadow-kari-900/20 transition-all">
                            Ajouter le logement
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="delete-modal" class="modal-overlay">
        <div class="modal-content max-w-md">
            <div class="p-8 text-center">
                <form id="delete-form" action="delete-rental.php" method="POST">
                    <input type="hidden" name="rental_id" id="delete-rental-id">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-exclamation-triangle text-red-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Confirmer la suppression</h3>
                    <p class="text-gray-600 mb-8">Êtes-vous sûr de vouloir supprimer ce logement ? Cette action est irréversible.</p>
                    <div class="flex gap-4">
                        <button type="button" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-3.5 rounded-xl font-medium transition-colors" onclick="closeModal('delete-modal')">
                            Annuler
                        </button>
                        <button type="submit" class="flex-1 bg-red-500 hover:bg-red-600 text-white py-3.5 rounded-xl font-medium transition-colors">
                            Supprimer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Rental Modal -->
<div id="edit-rental-modal" class="modal-overlay">
    <div class="modal-content">
        <div class="p-8">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-2xl font-bold text-gray-900">Modifier le logement</h3>
                <button class="text-gray-400 hover:text-gray-600 text-xl" onclick="closeModal('edit-rental-modal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="edit-rental-form" class="space-y-6" action="update-rental.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="rental_id" id="edit-rental-id">
                <input type="hidden" name="host_id" value="<?php echo $user->getId(); ?>">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Titre *</label>
                        <input type="text" name="title" id="edit-title" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all" placeholder="Ex: Belle maison avec jardin">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prix par nuit (€) *</label>
                        <input type="number" name="price" id="edit-price" required min="10" step="0.01" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all" placeholder="Ex: 89.50">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ville *</label>
                        <input type="text" name="city" id="edit-city" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all" placeholder="Ex: Paris">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nombre maximum de voyageurs *</label>
                        <input type="number" name="max_guests" id="edit-max-guests" required min="1" max="50" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all" placeholder="Ex: 4">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Adresse complète</label>
                    <input type="text" name="address" id="edit-address" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all" placeholder="Ex: 123 Rue de la Paix">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" id="edit-description" rows="4" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-kari-500 focus:ring-1 focus:ring-kari-500 transition-all" placeholder="Décrivez votre logement..."></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Équipements</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-3" id="edit-amenities-container">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="amenities[]" value="wifi" class="edit-amenity w-4 h-4 text-kari-600 border-gray-300 rounded focus:ring-kari-500">
                            <span class="text-sm text-gray-700">Wi-Fi</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="amenities[]" value="kitchen" class="edit-amenity w-4 h-4 text-kari-600 border-gray-300 rounded focus:ring-kari-500">
                            <span class="text-sm text-gray-700">Cuisine</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="amenities[]" value="parking" class="edit-amenity w-4 h-4 text-kari-600 border-gray-300 rounded focus:ring-kari-500">
                            <span class="text-sm text-gray-700">Parking</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="amenities[]" value="tv" class="edit-amenity w-4 h-4 text-kari-600 border-gray-300 rounded focus:ring-kari-500">
                            <span class="text-sm text-gray-700">Télévision</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="amenities[]" value="ac" class="edit-amenity w-4 h-4 text-kari-600 border-gray-300 rounded focus:ring-kari-500">
                            <span class="text-sm text-gray-700">Climatisation</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="amenities[]" value="washer" class="edit-amenity w-4 h-4 text-kari-600 border-gray-300 rounded focus:ring-kari-500">
                            <span class="text-sm text-gray-700">Lave-linge</span>
                        </label>
                    </div>
                </div>
                
                <!-- Existing Images Section -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Images existantes</label>
                    <div id="existing-images-container" class="grid grid-cols-3 gap-3 mb-4">
                        
                    </div>
                </div>
                
                <!-- New Images Section -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ajouter de nouvelles images</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-4"></i>
                        <p class="text-gray-600 mb-2">Glissez-déposez vos photos ici</p>
                        <p class="text-sm text-gray-500 mb-4">ou</p>
                        <button type="button" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl font-medium transition-colors" onclick="document.getElementById('edit-image-upload').click()">
                            <i class="fas fa-upload mr-2"></i>Parcourir les fichiers
                        </button>
                        <input type="file" id="edit-image-upload" name="new_images[]" multiple accept="image/*" class="hidden">
                        <p class="text-xs text-gray-500 mt-4">PNG, JPG jusqu'à 10MB</p>
                    </div>
                    <div id="edit-image-preview" class="grid grid-cols-3 gap-3 mt-4"></div>
                </div>
                
                <div class="flex gap-4 pt-4">
                    <button type="button" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-3.5 rounded-xl font-medium transition-colors" onclick="closeModal('edit-rental-modal')">
                        Annuler
                    </button>
                    <button type="submit" class="flex-1 bg-kari-900 hover:bg-kari-800 text-white py-3.5 rounded-xl font-medium shadow-lg shadow-kari-900/20 transition-all">
                        Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

    <script>
        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            initNavbar();
            initEventListeners();
            initModals();
            
            // Auto-hide messages after 5 seconds
            setTimeout(() => {
                const successMsg = document.getElementById('success-message');
                const errorMsg = document.getElementById('error-message');
                if (successMsg) successMsg.remove();
                if (errorMsg) errorMsg.remove();
            }, 5000);
        });

        // Initialize navbar scroll effect
        function initNavbar() {
            const navbar = document.getElementById('navbar');
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    navbar.classList.add('bg-white', 'shadow-sm', 'py-2');
                    navbar.classList.remove('bg-transparent', 'py-4');
                } else {
                    navbar.classList.add('bg-transparent', 'py-4');
                    navbar.classList.remove('bg-white', 'shadow-sm', 'py-2');
                }
            });

            // User dropdown
            const userMenu = document.getElementById('user-menu');
            const dropdown = document.getElementById('user-dropdown');
            
            userMenu.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', function() {
                dropdown.classList.add('hidden');
            });
        }

        // Initialize event listeners
        function initEventListeners() {
            // Add rental button
            const addRentalBtn = document.getElementById('add-rental-btn');
            const addFirstRentalBtn = document.getElementById('add-first-rental-btn');
            
            if (addRentalBtn) {
                addRentalBtn.addEventListener('click', () => openModal('add-rental-modal'));
            }
            
            if (addFirstRentalBtn) {
                addFirstRentalBtn.addEventListener('click', () => openModal('add-rental-modal'));
            }
            
            // Status filter
            const statusFilter = document.getElementById('status-filter');
            if (statusFilter) {
                statusFilter.addEventListener('change', filterRentals);
            }
            
            // Delete rental buttons
            document.addEventListener('click', function(e) {
                if (e.target.closest('.delete-rental-btn')) {
                    const rentalId = e.target.closest('.delete-rental-btn').dataset.id;
                    document.getElementById('delete-rental-id').value = rentalId;
                    openModal('delete-modal');
                }
            });
            
            // Image upload preview
            const imageUpload = document.getElementById('image-upload');
            if (imageUpload) {
                imageUpload.addEventListener('change', handleImageUpload);
            }

            document.addEventListener('click', function(e) {
        if (e.target.closest('.edit-rental-btn')) {
            const rentalId = e.target.closest('.edit-rental-btn').dataset.id;
            loadRentalData(rentalId);
        }
    });
    
    // Edit image upload preview
    const editImageUpload = document.getElementById('edit-image-upload');
    if (editImageUpload) {
        editImageUpload.addEventListener('change', handleEditImageUpload);
    }
        }

        // Initialize modals
        function initModals() {
            // Close modals when clicking outside
            document.querySelectorAll('.modal-overlay').forEach(modal => {
                modal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        this.classList.remove('active');
                    }
                });
            });
            
            // Close modals with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    document.querySelectorAll('.modal-overlay.active').forEach(modal => {
                        modal.classList.remove('active');
                    });
                }
            });
        }

        // Open modal
        function openModal(modalId) {
            document.getElementById(modalId).classList.add('active');
        }

        // Close modal
        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        // Filter rentals by status
        function filterRentals() {
            const status = document.getElementById('status-filter').value;
            const rentalCards = document.querySelectorAll('.rental-card');
            
            rentalCards.forEach(card => {
                if (status === 'all' || card.dataset.status === status) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Image slider functions
        const sliders = {};

        function initSlider(rentalId, totalSlides) {
            sliders[rentalId] = {
                currentSlide: 0,
                totalSlides: totalSlides
            };
        }

        function prevSlide(rentalId, totalSlides) {
            if (!sliders[rentalId]) {
                initSlider(rentalId, totalSlides);
            }
            
            const slider = sliders[rentalId];
            slider.currentSlide = (slider.currentSlide - 1 + slider.totalSlides) % slider.totalSlides;
            updateSlider(rentalId);
        }

        function nextSlide(rentalId, totalSlides) {
            if (!sliders[rentalId]) {
                initSlider(rentalId, totalSlides);
            }
            
            const slider = sliders[rentalId];
            slider.currentSlide = (slider.currentSlide + 1) % slider.totalSlides;
            updateSlider(rentalId);
        }

        function goToSlide(rentalId, slideIndex, totalSlides) {
            if (!sliders[rentalId]) {
                initSlider(rentalId, totalSlides);
            }
            
            const slider = sliders[rentalId];
            slider.currentSlide = slideIndex;
            updateSlider(rentalId);
        }

        function updateSlider(rentalId) {
            const slider = sliders[rentalId];
            if (!slider) return;
            
            const sliderContainer = document.getElementById(`slider-${rentalId}`);
            const dotsContainer = document.getElementById(`dots-${rentalId}`);
            
            if (sliderContainer) {
                sliderContainer.style.transform = `translateX(-${slider.currentSlide * 100}%)`;
            }
            
            if (dotsContainer) {
                const dots = dotsContainer.querySelectorAll('.slider-dot');
                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === slider.currentSlide);
                });
            }
        }

        // Handle image upload preview
        function handleImageUpload(e) {
            const preview = document.getElementById('image-preview');
            if (!preview) return;
            
            preview.innerHTML = '';
            
            Array.from(e.target.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const imgDiv = document.createElement('div');
                    imgDiv.className = 'relative';
                    imgDiv.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-32 object-cover rounded-xl">
                        <button type="button" class="absolute top-1 right-1 w-6 h-6 bg-white rounded-full flex items-center justify-center shadow-sm hover:shadow-md transition-shadow" onclick="removeImage(${index})">
                            <i class="fas fa-times text-xs text-gray-600"></i>
                        </button>
                    `;
                    preview.appendChild(imgDiv);
                };
                reader.readAsDataURL(file);
            });
        }

        function removeImage(index) {
            const input = document.getElementById('image-upload');
            if (!input) return;
            
            const dt = new DataTransfer();
            const files = Array.from(input.files);
            
            files.forEach((file, i) => {
                if (i !== index) {
                    dt.items.add(file);
                }
            });
            
            input.files = dt.files;
            handleImageUpload({ target: input });
        }

        // Show toast notification
        function showToast(message, type = 'info') {
            const container = document.querySelector('.toast-container');
            if (!container) return;
            
            const toast = document.createElement('div');
            
            const colors = type === 'success' ? 'border-l-4 border-green-500' : 
                          type === 'error' ? 'border-l-4 border-red-500' : 'border-l-4 border-blue-500';
            
            const icon = type === 'success' ? '<i class="fas fa-check-circle text-green-500"></i>' :
                        type === 'error' ? '<i class="fas fa-exclamation-circle text-red-500"></i>' : 
                        '<i class="fas fa-info-circle text-blue-500"></i>';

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

            // Remove after 4 seconds
            setTimeout(() => {
                toast.classList.add('translate-x-full', 'opacity-0');
                setTimeout(() => toast.remove(), 500);
            }, 4000);
        }

        async function loadRentalData(rentalId) {
    try {
        showToast('Chargement des données...', 'info');
        
        // Fetch rental data
        const response = await fetch(`get-rental-data.php?id=${rentalId}`);
        const data = await response.json();
        
        if (data.success) {
            const rental = data.rental;
            
            // Populate form fields
            document.getElementById('edit-rental-id').value = rentalId;
            document.getElementById('edit-title').value = rental.title;
            document.getElementById('edit-price').value = rental.price_per_night;
            document.getElementById('edit-city').value = rental.city;
            document.getElementById('edit-max-guests').value = rental.max_guests;
            document.getElementById('edit-address').value = rental.address || '';
            document.getElementById('edit-description').value = rental.description || '';
            
            // Set amenities checkboxes
            const amenities = rental.amenities || [];
            const checkboxes = document.querySelectorAll('.edit-amenity');
            checkboxes.forEach(checkbox => {
                checkbox.checked = amenities.includes(checkbox.value);
            });
            
            // Load existing images
            loadExistingImages(rentalId);
            
            // Open modal
            openModal('edit-rental-modal');
            showToast('Données chargées avec succès', 'success');
        } else {
            showToast('Erreur: ' + data.message, 'error');
        }
    } catch (error) {
        console.error('Error loading rental data:', error);
        showToast('Erreur de chargement', 'error');
    }
}

// Load existing images
async function loadExistingImages(rentalId) {
    try {
        const container = document.getElementById('existing-images-container');
        container.innerHTML = '<p class="text-gray-500 text-sm col-span-full text-center">Chargement des images...</p>';
        
        // Get images from the rental object if available
        const rentalResponse = await fetch(`get-rental-data.php?id=${rentalId}`);
        const rentalData = await rentalResponse.json();
        
        if (rentalData.success && rentalData.rental.images && rentalData.rental.images.length > 0) {
            container.innerHTML = '';
            rentalData.rental.images.forEach((image, index) => {
                const imageDiv = document.createElement('div');
                imageDiv.className = 'relative';
                imageDiv.innerHTML = `
                    <img src="../${image}" class="w-full h-32 object-cover rounded-xl">
                    <div class="absolute top-1 right-1">
                        <button type="button" class="w-6 h-6 bg-white rounded-full flex items-center justify-center shadow-sm hover:shadow-md transition-shadow" onclick="deleteExistingImage(${rentalId}, '${image}', ${index})" title="Supprimer l'image">
                            <i class="fas fa-times text-xs text-gray-600"></i>
                        </button>
                    </div>
                    ${index === 0 ? '<div class="absolute top-1 left-1 bg-yellow-500 text-white text-xs px-2 py-1 rounded">Principale</div>' : ''}
                `;
                container.appendChild(imageDiv);
            });
        } else {
            container.innerHTML = '<p class="text-gray-500 text-sm col-span-full text-center">Aucune image</p>';
        }
    } catch (error) {
        console.error('Error loading images:', error);
        document.getElementById('existing-images-container').innerHTML = '<p class="text-gray-500 text-sm col-span-full text-center">Erreur de chargement</p>';
    }
}

// Handle edit image upload preview
function handleEditImageUpload(e) {
    const preview = document.getElementById('edit-image-preview');
    if (!preview) return;
    
    preview.innerHTML = '';
    
    Array.from(e.target.files).forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const imgDiv = document.createElement('div');
            imgDiv.className = 'relative';
            imgDiv.innerHTML = `
                <img src="${e.target.result}" class="w-full h-32 object-cover rounded-xl">
                <button type="button" class="absolute top-1 right-1 w-6 h-6 bg-white rounded-full flex items-center justify-center shadow-sm hover:shadow-md transition-shadow" onclick="removeEditImage(${index})">
                    <i class="fas fa-times text-xs text-gray-600"></i>
                </button>
            `;
            preview.appendChild(imgDiv);
        };
        reader.readAsDataURL(file);
    });
}

function removeEditImage(index) {
    const input = document.getElementById('edit-image-upload');
    if (!input) return;
    
    const dt = new DataTransfer();
    const files = Array.from(input.files);
    
    files.forEach((file, i) => {
        if (i !== index) {
            dt.items.add(file);
        }
    });
    
    input.files = dt.files;
    handleEditImageUpload({ target: input });
}

// Delete existing image
async function deleteExistingImage(rentalId, imagePath, imageIndex) {
    if (!confirm('Supprimer cette image ?')) return;
    
    try {
        const response = await fetch('delete-rental-image.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `rental_id=${rentalId}&image_path=${encodeURIComponent(imagePath)}&image_index=${imageIndex}`
        });
        
        const data = await response.json();
        if (data.success) {
            showToast('Image supprimée', 'success');
            loadExistingImages(rentalId);
        } else {
            showToast('Erreur: ' + data.message, 'error');
        }
    } catch (error) {
        console.error('Error deleting image:', error);
        showToast('Erreur de suppression', 'error');
    }
}
    </script>
</body>
</html>