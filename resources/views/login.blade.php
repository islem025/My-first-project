@extends('layout', ['pageTitle' => 'Inscription'])

@section('content')
    <div class="w-full pt-0 pb-0">
        <div class="registration-page-wrapper w-full py-10">
            <div class="container-x mx-auto">
                <div class="lg:flex items-center justify-center">
                    <!-- Formulaire d'inscription simplifié -->
                    <div class="lg:w-[500px] w-full bg-white flex flex-col justify-center sm:p-10 p-5 border border-[#E0E0E0] rounded-lg shadow-sm">
                        <div class="w-full">
                            <div class="title-area flex flex-col justify-center items-center relative text-center mb-7">
                                <h1 class="text-[34px] font-bold leading-[74px] text-qblack">Login</h1>
                                <div class="shape -mt-6">
                                    <svg width="354" height="30" viewBox="0 0 354 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 28.8027C17.6508 20.3626 63.9476 8.17089 113.509 17.8802C166.729 28.3062 341.329 42.704 353 1" 
                                              stroke="#FFBB38" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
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
                                                   type="email" id="email" name="email" required />
                                        </div>
                                    </div>
                                </div>
                                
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
                                    </div>
                                </div>
                                
                                <!-- Confirmation mot de passe -->
                                <div class="mb-5">
                                    <div class="input-com w-full h-full">
                                        <label class="input-label block mb-2 text-qgray text-[13px] font-normal" for="password_confirmation">
                                            Confirmer le mot de passe*
                                        </label>
                                        <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative rounded">
                                            <input placeholder="••••••••"
                                                   class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]"
                                                   type="password" id="password_confirmation" name="password_confirmation" required />
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Conditions générales -->
                                <div class="forgot-password-area mb-7">
                                    <div class="remember-checkbox flex items-center space-x-2.5">
                                        <input type="checkbox" id="terms" name="terms" class="w-5 h-5 text-qblack" required />
                                        <label for="terms" class="text-base text-black">
                                            J'accepte les <a href="#" class="text-qblack underline">conditions générales</a>
                                        </label>
                                    </div>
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
                                        Vous n'avez pas un compte? <a href="{{ route('login') }}" class="ml-2 text-qblack font-medium">inscription</a>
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