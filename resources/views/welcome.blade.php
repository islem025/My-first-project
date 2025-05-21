@extends('layout',['pageTitle' => 'Home page'])
@section('content')
    <div class="w-full  pt-0">
    

      @include('welcome_lastproducts')
        
        <div class="w-full products-ads-section mb-[60px]">
            <div class="container-x mx-auto">
                <div class="undefined  items-center w-full  overflow-hidden">
                  
            </div>
        </div>

      
        @include('welcome_bestsellers')

    

        @include('brands')

    </div>
@endsection
