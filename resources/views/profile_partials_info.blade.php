<div class="bg-white p-6 rounded-lg shadow-sm border border-[#E0E0E0]">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-qblack">Mon profil</h1>
        <p class="text-sm text-qgray mt-2">Gérez vos informations personnelles et vos préférences</p>
    </div>

    <!-- Messages d'erreur -->
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <!-- Message de succès -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="profile-info">
        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid sm:grid-cols-2 gap-5">
                <!-- Nom -->
                <div class="mb-5">
                    <label class="block mb-2 text-qgray text-[13px] font-normal" for="name">
                        Nom complet
                    </label>
                    <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative rounded">
                        <input value="{{ auth()->user()->name }}" 
                            class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]"
                            type="text" id="name" name="name" required />
                    </div>
                </div>
                
                <!-- Email -->
                <div class="mb-5">
                    <label class="block mb-2 text-qgray text-[13px] font-normal" for="email">
                        Adresse email
                    </label>
                    <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative rounded">
                        <input value="{{ auth()->user()->email }}"
                            class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]"
                            type="email" id="email" name="email" required />
                    </div>
                </div>
                
                <!-- Sexe -->
                <div class="mb-5">
                    <label class="block mb-2 text-qgray text-[13px] font-normal">
                        Sexe
                    </label>
                    <div class="flex space-x-4 items-center h-[50px] px-2">
                        <div class="flex items-center">
                            <input type="radio" id="sexe-homme" name="sexe" value="homme" 
                                   class="mr-2 h-4 w-4 text-purple focus:ring-purple" 
                                   {{ auth()->user()->sexe == 'homme' ? 'checked' : '' }}>
                            <label for="sexe-homme" class="text-sm text-qgray">Homme</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" id="sexe-femme" name="sexe" value="femme" 
                                   class="mr-2 h-4 w-4 text-purple focus:ring-purple"
                                   {{ auth()->user()->sexe == 'femme' ? 'checked' : '' }}>
                            <label for="sexe-femme" class="text-sm text-qgray">Femme</label>
                        </div>
                    </div>
                </div>
                
                <!-- Placeholder ou champ supplémentaire si nécessaire -->
                <div class="mb-5">
                    <!-- Espace réservé pour maintenir l'alignement de la grille -->
                </div>
            </div>
            
            <div class="flex justify-end mt-5">
                <button type="submit" 
                        class="black-btn text-sm text-white px-8 h-[50px] font-semibold flex justify-center bg-purple items-center rounded hover:bg-purple-dark transition">
                    <span>Enregistrer les modifications</span>
                </button>
            </div>
        </form>
    </div>
</div>