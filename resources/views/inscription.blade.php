@extends('layout', ['pageTitle' => 'Login'])
@section('content')
    <div class="w-full  pt-0 pb-0">
        <div class="login-page-wrapper w-full py-10">
            <div class="container-x mx-auto">
            <div class="lg:w-[572px] w-full lg:h-[783px] bg-white flex flex-col justify-center sm:p-10 p-5 border border-[#E0E0E0]">
  <div class="w-full">
    <div class="title-area flex flex-col justify-center items-center relative text-center mb-7">
      <h1 class="text-[34px] font-bold leading-[74px] text-qblack">Register</h1>
      <div class="shape -mt-6">
        <svg width="354" height="30" viewBox="0 0 354 30" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M1 28.8027C17.6508 20.3626 63.9476 8.17089 113.509 17.8802C166.729 28.3062 341.329 42.704 353 1" 
                stroke="#FFBB38" stroke-width="2" stroke-linecap="round"></path>
        </svg>
      </div>
    </div>
     
    <form  action="/register/traitement" method="POST">
     @csrf
    
      <!-- Name Fields -->
      <div class="flex sm:flex-row flex-col space-y-5 sm:space-y-0 sm:space-x-5 mb-5">
        <div class="input-com w-full h-full">
          <label class="input-label capitalize block mb-2 text-qgray text-[13px] font-normal" for="fname">
            First Name*
          </label>
          <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative">
            <input placeholder="John" 
                   class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]" 
                   type="text" id="fname" required />
          </div>
        </div>
        <div class="input-com w-full h-full">
          <label class="input-label capitalize block mb-2 text-qgray text-[13px] font-normal" for="lname">
            Last Name*
          </label>
          <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative">
            <input placeholder="Doe" 
                   class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]" 
                   type="text" id="lname" required />
          </div>
        </div>
      </div>
      
      <!-- Contact Fields -->
      <div class="flex sm:flex-row flex-col space-y-5 sm:space-y-0 sm:space-x-5 mb-5">
        <div class="input-com w-full h-full">
          <label class="input-label capitalize block mb-2 text-qgray text-[13px] font-normal" for="email">
            Email Address*
          </label>
          <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative">
            <input placeholder="john.doe@example.com" 
                   class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]" 
                   type="email" id="email" required />
          </div>
        </div>
        <div class="input-com w-full h-full">
          <label class="input-label capitalize block mb-2 text-qgray text-[13px] font-normal" for="phone">
            Phone*
          </label>
          <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative">
            <input placeholder="+1 234 567 8900" 
                   class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]" 
                   type="tel" id="phone" required />
          </div>
        </div>
      </div>
      
      <!-- Password Fields (Added) -->
      <div class="flex sm:flex-row flex-col space-y-5 sm:space-y-0 sm:space-x-5 mb-5">
        <div class="input-com w-full h-full">
          <label class="input-label capitalize block mb-2 text-qgray text-[13px] font-normal" for="password">
            Password*
          </label>
          <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative">
            <input placeholder="••••••••" 
                   class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]" 
                   type="password" id="password" required />
          </div>
        </div>
        <div class="input-com w-full h-full">
          <label class="input-label capitalize block mb-2 text-qgray text-[13px] font-normal" for="confirm_password">
            Confirm Password*
          </label>
          <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative">
            <input placeholder="••••••••" 
                   class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]" 
                   type="password" id="confirm_password" required />
          </div>
        </div>
      </div>
      
      <!-- Address Fields -->
      <div class="input-item mb-5">
        <label class="input-label text-qgray capitalize text-[13px] font-normal block mb-2" for="country">
          Country*
        </label>
        <select id="country" class="w-full h-[50px] border border-[#EDEDED] px-5 text-[13px] text-qgraytwo bg-white focus:outline-none">
          <option value="">Select Country</option>
          <option value="US">United States</option>
          <option value="UK">United Kingdom</option>
          <!-- More options -->
        </select>
      </div>
      
      <div class="input-item mb-5">
        <div class="input-com w-full h-full">
          <label class="input-label capitalize block mb-2 text-qgray text-[13px] font-normal" for="address">
            Address*
          </label>
          <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative">
            <input placeholder="123 Main St" 
                   class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]" 
                   type="text" id="address" required />
          </div>
        </div>
      </div>
      
      <div class="flex sm:flex-row flex-col space-y-5 sm:space-y-0 sm:space-x-5 mb-5">
        <div class="w-1/2">
          <label class="input-label text-qgray capitalize text-[13px] font-normal block mb-2" for="city">
            Town / City*
          </label>
          <input id="city" placeholder="New York" 
                 class="w-full h-[50px] border border-[#EDEDED] px-5 text-[13px] text-qgraytwo bg-white focus:outline-none" />
        </div>
        <div class="flex-1">
          <div class="input-com w-full h-full">
            <label class="input-label capitalize block mb-2 text-qgray text-[13px] font-normal" for="zip">
              Postcode / ZIP*
            </label>
            <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative">
              <input placeholder="10001" 
                     class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none h-[50px]" 
                     type="text" id="zip" required />
            </div>
          </div>
        </div>
      </div>
      
      <!-- Submit Button -->
      <button type="submit" 
              class="w-full h-[50px] bg-qyellow text-qblack font-bold text-sm hover:bg-yellow-500 transition duration-300">
        Register
      </button>
      
      <!-- Login Link -->
      <div class="text-center mt-5 text-sm">
        Already have an account? 
        <a href="#" class="text-qyellow hover:underline">Login here</a>
      </div>
    </form>
   
  </div>
</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="discount-banner w-full h-[307px] bg-cover flex justify-center items-center "
        style="background:url(assets/images/discount-banner-1.jpg) no-repeat;background-size:cover">
        <div>
            <div data-aos="fade-up">
                <h1 class="sm:text-3xl text-xl font-700 text-qblack mb-2 text-center">Get <span
                        class="mx-1 text-qyellow">20%</span> Off Discount Coupon</h1>
                <p class="text-center sm:text-[18px] text-sm font-400">by Subscribe our Newsletter</p>
            </div>
            <div data-aos="fade-right" class="sm:w-[543px] w-[300px] h-[54px] flex mt-8">
                <div class="flex-1 bg-white pl-4 flex space-x-2 items-center h-full focus-within:text-qyellow text-qblack">
                    <span><svg width="17" height="15" viewBox="0 0 17 15" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M15 14H2C1.4 14 1 13.6 1 13V2C1 1.4 1.4 1 2 1H15C15.6 1 16 1.4 16 2V13C16 13.6 15.6 14 15 14Z"
                                stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path d="M3 4L8.5 8.5L14 4" stroke="currentColor" stroke-miterlimit="10"
                                stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg></span><input type="email"
                        class="w-full h-full focus:outline-none text-sm placeholder:text-xs placeholder:text-qblack text-qblack font-400 tracking-wider"
                        placeholder="EMAIL ADDRESS" name="email" />
                </div><button type="button" class="sm:w-[158px] w-[80px]  h-full bg-qyellow text-sm font-600">Get the
                    Coupon</button>
            </div>
        </div>
    </div>
@endsection

