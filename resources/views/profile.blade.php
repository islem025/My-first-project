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
            <a href="{{route('welcome')}}"><h3 class="text-white text-center py-4 text-xl"><img src="{{asset('assets/logo.JPG')}}" alt="Logo"></h3></a>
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
                                        <td class="px-6 py-4 text-gray-500">{{ number_format($order->total_amount, 2) }} DT</td>
                                        <td class="px-6 py-4 text-gray-500">
                                            <span class="px-2 py-1 text-xs rounded-full 
                                                @if($order->status === 'completed') bg-green-100 text-green-800
                                                @elseif($order->status === 'pending') bg-yellow-100 text-yellow-800
                                                @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                                @else bg-gray-100 text-gray-800 @endif">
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

    <!-- Modal pour les détails de commande -->
    <div id="orderDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-2/3 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Détails de la commande #<span id="modalOrderId"></span></h3>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="modalOrderContent" class="py-4">
                <!-- Contenu chargé dynamiquement -->
            </div>
            <div class="mt-4 flex justify-end">
                <button onclick="closeModal()" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                    Fermer
                </button>
            </div>
        </div>
    </div>

    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script>
        // Gestion des onglets
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelectorAll('[id]').forEach(tab => {
                    tab.classList.add('hidden');
                });
                document.querySelector(this.getAttribute('href')).classList.remove('hidden');
            });
        });

        // Fonction pour afficher les détails de la commande
        function showOrderDetails(orderId) {
            fetch(`/orders/${orderId}`)
                .then(response => {
                    if (!response.ok) throw new Error('Erreur réseau');
                    return response.json();
                })
                .then(data => {
                    document.getElementById('modalOrderId').textContent = orderId;
                    document.getElementById('modalOrderContent').innerHTML = `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <h4 class="font-semibold">Informations</h4>
                                <p>Date: ${new Date(data.created_at).toLocaleDateString()}</p>
                                <p>Statut: <span class="${getStatusClass(data.status)}">${data.status}</span></p>
                                <p>Total: ${data.total_amount.toFixed(2)} €</p>
                            </div>
                            <div>
                                <h4 class="font-semibold">Articles</h4>
                                <ul class="list-disc pl-5">
                                    ${data.items.map(item => `
                                        <li>${item.name} (x${item.quantity}) - ${item.price.toFixed(2)} €</li>
                                    `).join('')}
                                </ul>
                            </div>
                        </div>
                    `;
                    document.getElementById('orderDetailsModal').classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Impossible de charger les détails de la commande');
                });
        }

        function closeModal() {
            document.getElementById('orderDetailsModal').classList.add('hidden');
        }

        function getStatusClass(status) {
            switch(status) {
                case 'completed': return 'text-green-800 bg-green-100 px-2 py-1 rounded';
                case 'pending': return 'text-yellow-800 bg-yellow-100 px-2 py-1 rounded';
                case 'cancelled': return 'text-red-800 bg-red-100 px-2 py-1 rounded';
                default: return 'text-gray-800 bg-gray-100 px-2 py-1 rounded';
            }
        }

        // Fermer la modal si on clique en dehors
        window.onclick = function(event) {
            const modal = document.getElementById('orderDetailsModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>