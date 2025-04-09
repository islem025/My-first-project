<div class="sidebar-widget bg-white p-6 rounded-lg shadow-sm border border-[#E0E0E0] mb-5">
    <!-- Information utilisateur -->
    <div class="flex flex-col items-center justify-center mb-6">
        <div class="w-[80px] h-[80px] rounded-full overflow-hidden mb-3">
            <img src="{{ asset('images/avatar-placeholder.jpg') }}" alt="Avatar" class="w-full h-full object-cover">
        </div>
        <h2 class="text-lg font-medium text-qblack">{{ auth()->user()->name }}</h2>
        <p class="text-sm text-qgray">{{ auth()->user()->email }}</p>
    </div>
    
    <!-- Menu de navigation -->
    <div class="menu-items">
        <ul>
            <li class="border-b border-[#E0E0E0] last:border-none">
                <a href="{{ route('profile') }}" class="block py-3 flex items-center gap-3 text-qblack hover:text-purple transition {{ request()->routeIs('profile') ? 'text-purple font-medium' : '' }}">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="9"></rect>
                            <rect x="14" y="3" width="7" height="5"></rect>
                            <rect x="14" y="12" width="7" height="9"></rect>
                            <rect x="3" y="16" width="7" height="5"></rect>
                        </svg>
                    </span>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="border-b border-[#E0E0E0] last:border-none">
                <a href="{{ route('profile.edit') }}" class="block py-3 flex items-center gap-3 text-qblack hover:text-purple transition {{ request()->routeIs('profile.edit') ? 'text-purple font-medium' : '' }}">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </span>
                    <span>Informations personnelles</span>
                </a>
            </li>
            <li class="border-b border-[#E0E0E0] last:border-none">
                <a href="{{ route('orders.index') }}" class="block py-3 flex items-center gap-3 text-qblack hover:text-purple transition {{ request()->routeIs('orders.index') ? 'text-purple font-medium' : '' }}">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                    </span>
                    <span>Mes commandes</span>
                </a>
            </li>
         
       
       
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left block py-3 flex items-center gap-3 text-qblack hover:text-red-500 transition">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                        </span>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>