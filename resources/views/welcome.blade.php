@extends('layout',['pageTitle' => 'Home page'])
@section('content')
    <div class="w-full  pt-0">
    

      @include('welcome_lastproducts')
        
        <div class="w-full products-ads-section mb-[60px]">
            <div class="container-x mx-auto">
                <div class="undefined  items-center w-full  overflow-hidden">
                    <div data-aos="fade-right" class="h-full sm:mb-0 mb-5 w-full  "><a href="single-product.html"><img
                                src="assets/images/bannera-3.png" alt=""
                                class="w-full sm:h-full h-auto" /></a></div>
                </div>
            </div>
        </div>

      
        @include('welcome_bestsellers')

    

        @include('brands')

    </div>
@endsection
