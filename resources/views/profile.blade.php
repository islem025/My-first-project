<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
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
        <div id="dashboard" class="block">
            <h2 class="text-2xl font-bold mb-6">Dashboard</h2>
            <!-- Zone blanche du profil -->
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
        <!-- ... (autres sections comme Mes Commandes) ... -->
    </div>
</div>

<script>
    document.getElementById('editBtn').onclick = function() {
        document.getElementById('editForm').classList.remove('hidden');
        window.scrollTo(0, document.getElementById('editForm').offsetTop - 40);
    };
    document.getElementById('cancelBtn').onclick = function() {
        document.getElementById('editForm').classList.add('hidden');
    };
</script>
</body>
</html>
