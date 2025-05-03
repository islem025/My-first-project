<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Mon Profil</title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        .sidebar {
            height: 100vh;
            background-color: #343a40;
            padding-top: 20px;
        }

        .sidebar a {
            color: white;
            padding: 16px;
            text-decoration: none;
            display: block;
        }

        .sidebar a:hover {
            background-color: #495057;
        }

        .status-completed {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-cancelled {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 h-screen bg-gray-800 fixed">
            <a href="{{ route('welcome') }}">
                <h3 class="text-white text-center py-4 text-xl">
                    <img src="{{ asset('assets/logo.JPG') }}" alt="Logo">
                </h3>
            </a>
            <nav class="mt-4">
                <a href="#dashboard" class="block px-6 py-3 text-white hover:bg-gray-700 transition-colors">
                    <i class="fas fa-home mr-2"></i> Dashboard
                </a>
                <a href="#orders" class="block px-6 py-3 text-white hover:bg-gray-700 transition-colors">
                    <i class="fas fa-shopping-cart mr-2"></i> Mes Commandes
                </a>
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="block px-6 py-3 text-white hover:bg-gray-700 transition-colors">
                    <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="ml-64 flex-1 p-8">
            <!-- Dashboard Section -->
            <div id="dashboard" class="block">
                <h2 class="text-2xl font-bold mb-6">Dashboard</h2>
                <div class="bg-white shadow-md rounded-lg p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label class="text-gray-600 font-medium">Nom</label>
                                <p class="text-gray-800">{{ Auth::user()->name }}</p>
                            </div>
                            <div>
                                <label class="text-gray-600 font-medium">Genre</label>
                                <p class="text-gray-800">{{ Auth::user()->sexe }}</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="text-gray-600 font-medium">Email</label>
                                <p class="text-gray-800">{{ Auth::user()->email }}</p>
                            </div>
                            <div>
                                <label class="text-gray-600 font-medium">Date d'inscription</label>
                                <p class="text-gray-800">{{ Auth::user()->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <button
                            id="editBtn"
                            type="button"
                            class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors"
                        >
                            <i class="fas fa-edit mr-2"></i>Modifier mon compte
                        </button>
                    </div>
                </div>
                
                <!-- Formulaire de modification, caché par défaut -->
                <div id="editForm" class="bg-white shadow-md rounded-lg p-6 mt-8 hidden">
                    <h2 class="text-xl font-semibold mb-4">Modifier mes informations</h2>

                    <!-- Affichage des erreurs de validation -->
                    @if($errors->any())
                        <div class="bg-red-500 text-white p-4 mb-4 rounded">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profileUpdate') }}">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700">Nom</label>
                                <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                                       class="form-input w-full border-gray-300 rounded mt-1 @error('name') border-red-500 @enderror">
                            </div>
                            <div>
                                <label class="block text-gray-700">Email</label>
                                <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                                       class="form-input w-full border-gray-300 rounded mt-1 @error('email') border-red-500 @enderror">
                            </div>
                            <div class="flex items-center mt-4">
                                <label class="block text-gray-700 mr-4">Genre</label>
                                <label class="mr-4">
                                    <input type="radio" name="sexe" value="Homme"
                                           {{ Auth::user()->sexe == 'Homme' ? 'checked' : '' }}>
                                    Homme
                                </label>
                                <label>
                                    <input type="radio" name="sexe" value="Femme"
                                           {{ Auth::user()->sexe == 'Femme' ? 'checked' : '' }}>
                                    Femme
                                </label>
                            </div>
                            <div>
                                <label class="block text-gray-700">Mot de passe actuel</label>
                                <input type="password" name="current_password"
                                       class="form-input w-full border-gray-300 rounded mt-1 @error('current_password') border-red-500 @enderror">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-gray-700">Nouveau mot de passe</label>
                                <input type="password" name="password" class="form-input w-full border-gray-300 rounded mt-1"
                                       placeholder="Laissez vide si inchangé">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-gray-700">Confirmer le mot de passe</label>
                                <input type="password" name="password_confirmation" class="form-input w-full border-gray-300 rounded mt-1">
                            </div>
                        </div>
                        <div class="flex justify-end mt-6">
                            <button type="button" id="cancelBtn" class="px-4 py-2 bg-gray-200 rounded mr-2">Annuler</button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Enregistrer les modifications</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Orders Section -->
            <div id="orders" class="hidden">
                <h2 class="text-2xl font-bold mb-6">Mes Commandes</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">N° Commande</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @if($orders->isEmpty())
                                <tr>
                                    <td class="px-6 py-4 text-center text-gray-500" colspan="5">Aucune commande trouvée</td>
                                </tr>
                            @else
                                @foreach($orders as $order)
                                    <tr>
                                        <td class="px-6 py-4 text-gray-500">{{ $order->id }}</td>
                                        <td class="px-6 py-4 text-gray-500">{{ $order->created_at->format('d/m/Y') }}</td>
                                        <td class="px-6 py-4 text-gray-500">{{ number_format($order->total_amount, 2) }} DT</td>
                                        <td class="px-6 py-4 text-gray-500">
                                            <span class="px-2 py-1 text-xs rounded-full status-{{ $order->status }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-gray-500">
                                            <a href="{{ route('orders.show', $order->id) }}" 
                                               class="text-blue-600 hover:text-blue-800 hover:underline"
                                               title="Voir les détails">
                                                <i class="fas fa-eye mr-1"></i> Détails
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                    
                </div>
            </div>
        </div>
    </div>

    <script>
    // Gestion des onglets
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href'); // Récupère l'ID de la section à afficher

            // Masquer toutes les sections sauf le formulaire de modification si il est ouvert
            document.querySelectorAll('[id]').forEach(tab => {
                // On ne cache ni le formulaire de modification ni le bouton
                if (tab.id !== 'editForm' && tab.id !== 'editBtn') {
                    tab.classList.add('hidden');
                }
            });

            // Afficher la section cible (par exemple, la liste des commandes, dashboard, etc.)
            document.querySelector(targetId).classList.remove('hidden');
        });
    });

    // Gestion du formulaire de modification
    document.getElementById('editBtn').onclick = function() {
        // Afficher le formulaire de modification
        document.getElementById('editForm').classList.remove('hidden');
        // Faire défiler la page vers le formulaire
        window.scrollTo(0, document.getElementById('editForm').offsetTop - 40);
    };

    // Gestion du bouton Annuler
    document.getElementById('cancelBtn').onclick = function() {
        // Cacher le formulaire de modification
        document.getElementById('editForm').classList.add('hidden');
    };
</script>

</body>
</html>

