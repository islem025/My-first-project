<!DOCTYPE html>
<html>

<head>
    <title>Mon Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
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

        .content {
            padding: 20px;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 h-screen bg-gray-800 fixed">
            <a href="{{route('welcome')}}"><h3 class="text-white text-center py-4 text-xl"><img src="{{asset('assets/logo.JPG')}}"></h3></a>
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
                <!-- Dashboard content -->
                <div class="bg-white shadow-md rounded-lg p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label class="text-gray-600 font-medium">Nom</label>
                                <p class="text-gray-800">{{ Auth::user()?->name }}</p>
                            </div>
                            <div>
                                <label class="text-gray-600 font-medium">Email</label>
                                <p class="text-gray-800">{{ Auth::user()?->email }}</p>
                            </div>

                            <div>
                                <label class="text-gray-600 font-medium">Genre</label>
                                <p class="text-gray-800">{{ Auth::user()?->sexe }}</p>
                            </div>
                            <div>
                                <label class="text-gray-600 font-medium">Date d'inscription</label>
                                <p class="text-gray-800">{{ Auth::user()?->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            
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
                                        <td class="px-6 py-4 text-gray-500">{{ number_format($order->total_amount, 2) }} €</td>
                                        <td class="px-6 py-4 text-gray-500">{{ $order->status }}</td>
                                        <td class="px-6 py-4 text-gray-500">
                                            <!-- Ajoute des actions ici si nécessaire -->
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

    <script src="https://kit.fontawesome.com/your-code.js"></script>
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelectorAll('[id]').forEach(tab => {
                    tab.classList.add('hidden');
                });
                document.querySelector(this.getAttribute('href')).classList.remove('hidden');
            });
        });
    </script>
</body>

</html>
