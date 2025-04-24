@extends('layout', ['pageTitle' => 'Fiche Produit'])
@section('content')
    <div class="w-full  pt-0 pb-0">
        <div class="single-product-wrapper w-full ">
            <div class="product-view-main-wrapper bg-white pt-[30px] w-full">
                <div class="breadcrumb-wrapper w-full ">
                    <div class="container-x mx-auto">
                        <div class="breadcrumb-wrapper font-400 text-[13px] text-qblack mb-[23px]"><span><a
                                    href="index.html"><span class="mx-1 capitalize">home</span></a><span
                                    class="sperator">/</span></span><span><a href="single-product.html"><span
                                        class="mx-1 capitalize">single product</span></a><span
                                    class="sperator">/</span></span></div>
                    </div>
                </div>
                <div class="w-full bg-white pb-[60px]">
                    <div class="container-x mx-auto">
                        <div class="product-view w-full lg:flex justify-between ">
                            <div data-aos="fade-right" class="lg:w-1/2 xl:mr-[70px] lg:mr-[50px]">
                                <div class="w-full">
                                    <div
                                        class="w-full h-[600px] border border-qgray-border flex justify-center items-center overflow-hidden relative mb-3">
                                        <img src="{{ asset('storage/' . $product->image) }}" class="object-contain" />


                                        <div
                                            class="w-[80px] h-[80px] rounded-full bg-qyellow text-qblack flex justify-center items-center text-xl font-medium absolute left-[30px] top-[30px]">
                                            <span>@php
                                                $price = $product->price;
                                                $discount = $product->discount;
                                            @endphp

                                                @if ($discount && $price > 0)
                                                    @php
                                                        $percentage = round((($price - $discount) / $price) * 100);
                                                    @endphp
                                                    <p class="text-sm text-red-600 font-semibold">-{{ $percentage }}%</p>
                                                @else
                                                    <p class="text-sm text-gray-500">0%</p>
                                                @endif

                                            </span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="product-details w-full mt-10 lg:mt-0"><span data-aos="fade-up"
                                        class="text-qgray text-xs font-normal uppercase tracking-wider mb-2 inline-block">{{ $product->category->name }}
                                    </span>
                                    <p data-aos="fade-up" class="text-xl font-medium text-qblack mb-4">{{ $product->name }}
                                    </p>

                                    <div data-aos="fade-up" class="flex space-x-[10px] items-center mb-6">
                                        <div class="flex"><svg width="18" height="17" viewBox="0 0 18 17"
                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M9 0L11.0206 6.21885H17.5595L12.2694 10.0623L14.2901 16.2812L9 12.4377L3.70993 16.2812L5.73056 10.0623L0.440492 6.21885H6.97937L9 0Z"
                                                    fill="#FFA800"></path>
                                            </svg><svg width="18" height="17" viewBox="0 0 18 17" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M9 0L11.0206 6.21885H17.5595L12.2694 10.0623L14.2901 16.2812L9 12.4377L3.70993 16.2812L5.73056 10.0623L0.440492 6.21885H6.97937L9 0Z"
                                                    fill="#FFA800"></path>
                                            </svg><svg width="18" height="17" viewBox="0 0 18 17" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M9 0L11.0206 6.21885H17.5595L12.2694 10.0623L14.2901 16.2812L9 12.4377L3.70993 16.2812L5.73056 10.0623L0.440492 6.21885H6.97937L9 0Z"
                                                    fill="#FFA800"></path>
                                            </svg><svg width="18" height="17" viewBox="0 0 18 17" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M9 0L11.0206 6.21885H17.5595L12.2694 10.0623L14.2901 16.2812L9 12.4377L3.70993 16.2812L5.73056 10.0623L0.440492 6.21885H6.97937L9 0Z"
                                                    fill="#FFA800"></path>
                                            </svg><svg width="18" height="17" viewBox="0 0 18 17" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M9 0L11.0206 6.21885H17.5595L12.2694 10.0623L14.2901 16.2812L9 12.4377L3.70993 16.2812L5.73056 10.0623L0.440492 6.21885H6.97937L9 0Z"
                                                    fill="#FFA800"></path>
                                            </svg></div><span class="text-[13px] font-normal text-qblack">6
                                            Reviews</span>
                                    </div>
                                    <div data-aos="fade-up" class="flex space-x-2 items-center mb-7">
                                        {!! $product->final_price_html !!}

                                    </div>
                                    <p data-aos="fade-up" class="text-xl font-medium text-qblack mb-4">
                                        {{ $product->description }}
                                    </p>


                                    <div data-aos="fade-up"
                                        class="quantity-card-wrapper w-full flex items-center h-[50px] space-x-[10px] mb-[30px]">
                                        <div
                                            class="w-[120px] h-full px-[26px] flex items-center border border-qgray-border">
                                            <div class="flex justify-between items-center w-full">
                                                <button type="button" class="text-base text-qgray"
                                                    onclick="updateQuantity(-1)">-</button>
                                                <span class="text-qblack" id="quantity">1</span>
                                                <button type="button" class="text-base text-qgray"
                                                    onclick="updateQuantity(1)">+</button>
                                            </div>
                                        </div>
                                        <div
                                            class="w-[60px] h-full flex justify-center items-center border border-qgray-border">
                                            <button type="button" id="wishlistBtn">
                                                <span>
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M17 1C14.9 1 13.1 2.1 12 3.7C10.9 2.1 9.1 1 7 1C3.7 1 1 3.7 1 7C1 13 12 22 12 22C12 22 23 13 23 7C23 3.7 20.3 1 17 1Z"
                                                            stroke="#D5D5D5" stroke-width="2" stroke-miterlimit="10"
                                                            stroke-linecap="square"></path>
                                                    </svg>
                                                </span>
                                            </button>
                                        </div>
                                        <div class="flex-1 h-full">
                                            <button type="button" onclick="addToCart('{{ $product->id }}', quantity)"
                                                class="black-btn text-sm font-semibold w-full h-full">
                                                Add To Cart
                                            </button>
                                        </div>
                                    </div>

                                    <script>
                                        let quantity = 1;

                                        function updateQuantity(val) {
                                            quantity = Math.max(1, quantity + val);
                                            document.getElementById('quantity').textContent = quantity;
                                        }
                                    </script>
                                    <div data-aos="fade-up" class="mb-[20px]">
                                        <p class="text-[13px] text-qgray leading-7">
                                            <span class="text-qblack">Category :</span> {{ $product->category->name }}
                                        </p>

                                        <p class="text-[13px] text-qgray leading-7"><span class="text-qblack">SKU:</span>
                                            {{ $product->sku }}</p>
                                        <p class="text-[13px] text-qgray leading-7">
                                            <span class="text-qblack">Etat:</span>
                                            {{ $product->active ? 'Actif' : 'Désactivé' }}

                                        </p>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
@endsection
