
@extends('layout', ['pageTitle' => 'Inscription'])

@section('content')
    <div class="w-full pt-0 pb-0">
        <div class="registration-page-wrapper w-full py-10">
            <div class="container-x mx-auto">
                <div class="lg:flex items-center justify-center">
                    <!-- Formulaire d'inscription -->
                    <div class="lg:w-[600px] w-full bg-white flex flex-col justify-center sm:p-10 p-5 border border-[#E0E0E0] rounded-lg shadow-sm">
                        <div class="w-full">
                            <div class="title-area flex flex-col justify-center items-center relative text-center mb-7">
                                <h1 class="text-[34px] font-bold leading-[74px] text-qblack">Inscription</h1>
                                <div class="shape -mt-6">
                                    <svg width="354" height="30" viewBox="0 0 354 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 28.8027C17.6508 20.3626 63.9476 8.17089 113.509 17.8802C166.729 28.3062 341.329 42.704 353 1" 
                                              stroke="#FFBB38" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </div>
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
                            
                            <form action="{{ route('register') }}" method="POST">
                                @csrf
                                
                                <!-- Nom -->
                                <div class="mb-5">
                                    <div class="input-com w-full h-full">
                                        <label class="input-label block mb-2 text-qgray text-[13px] font-normal" for="name">
                                            Nom complet*
                                        </label>
                                        <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative rounded">
                                            <input placeholder="Votre nom"
                                                   class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]"
                                                   type="text" id="name" name="name" value="{{ old('name') }}" required />
                                        </div>
                                        @error('name')
                                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                
                                <!-- Email -->
                                <div class="mb-5">
                                    <div class="input-com w-full h-full">
                                        <label class="input-label block mb-2 text-qgray text-[13px] font-normal" for="email">
                                            Adresse email*
                                        </label>
                                        <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative rounded">
                                            <input placeholder="exemple@gmail.com"
                                                   class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]"
                                                   type="email" id="email" name="email" value="{{ old('email') }}" required />
                                        </div>
                                        @error('email')
                                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                
                                <!-- Sexe -->
                                <div class="mb-5">
                                    <div class="input-com w-full h-full">
                                        <label class="input-label block mb-2 text-qgray text-[13px] font-normal" for="sexe">
                                            Sexe*
                                        </label>
                                        <div class="flex space-x-4">
                                            <div class="flex items-center">
                                                <input type="radio" id="sexe-homme" name="sexe" value="homme" 
                                                       class="mr-2 h-4 w-4 text-purple focus:ring-purple" 
                                                       {{ old('sexe') == 'homme' ? 'checked' : '' }} required>
                                                <label for="sexe-homme" class="text-sm text-qgray">Homme</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input type="radio" id="sexe-femme" name="sexe" value="femme" 
                                                       class="mr-2 h-4 w-4 text-purple focus:ring-purple"
                                                       {{ old('sexe') == 'femme' ? 'checked' : '' }}>
                                                <label for="sexe-femme" class="text-sm text-qgray">Femme</label>
                                            </div>
                                        </div>
                                        @error('sexe')
                                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                
                                <!-- Rôle visible seulement si administrateur -->
                                @if(auth()->check() && auth()->user()->role == 'admin')
                                <div class="mb-5">
                                    <div class="input-com w-full h-full">
                                        <label class="input-label block mb-2 text-qgray text-[13px] font-normal" for="role">
                                            Rôle
                                        </label>
                                        <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative rounded">
                                            <select name="role" id="role" 
                                                    class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]">
                                                <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Utilisateur</option>
                                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
                                            </select>
                                        </div>
                                        @error('role')
                                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                @else
                                    <input type="hidden" name="role" value="user">
                                @endif
                                
                                <!-- Mot de passe -->
                                <div class="mb-5">
                                    <div class="input-com w-full h-full">
                                        <label class="input-label block mb-2 text-qgray text-[13px] font-normal" for="password">
                                            Mot de passe*
                                        </label>
                                        <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative rounded">
                                            <input placeholder="••••••••"
                                                   class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]"
                                                   type="password" id="password" name="password" required />
                                        </div>
                                        @error('password')
                                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                
                                <!-- Confirmation de mot de passe -->
                                <div class="mb-5">
                                    <div class="input-com w-full h-full">
                                        <label class="input-label block mb-2 text-qgray text-[13px] font-normal" for="password_confirmation">
                                            Confirmation du mot de passe*
                                        </label>
                                        <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative rounded">
                                            <input placeholder="••••••••"
                                                   class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]"
                                                   type="password" id="password_confirmation" name="password_confirmation" required />
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Conditions d'utilisation -->
                                <div class="mb-5">
                                    <div class="remember-checkbox flex items-center space-x-2">
                                        <input type="checkbox" name="terms" id="terms" 
                                               class="w-4 h-4 text-purple focus:ring-purple border-gray-300 rounded" required />
                                        <label for="terms" class="text-qgray text-[13px]">
                                            J'accepte les <a href="#" class="text-purple hover:underline">conditions d'utilisation</a> et la 
                                            <a href="#" class="text-purple hover:underline">politique de confidentialité</a>
                                        </label>
                                    </div>
                                    @error('terms')
                                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <!-- Bouton d'inscription -->
                                <div class="signin-area mb-3">
                                    <div class="flex justify-center">
                                        <button type="submit" 
                                                class="black-btn text-sm text-white w-full h-[50px] font-semibold flex justify-center bg-purple items-center rounded hover:bg-purple-dark transition">
                                            <span>S'inscrire</span>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Lien vers la connexion -->
                                <div class="signup-area flex justify-center">
                                    <p class="text-base text-qgraytwo font-normal">
                                        Vous avez déjà un compte? <a href="{{ route('login') }}" class="ml-2 text-qblack font-medium">Connexion</a>
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
 