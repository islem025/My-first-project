<div class="section-style-one best-sellers mb-[60px]">
    <div class="section-wrapper w-full">
        <div class="container-x mx-auto">
            <div class="section-title flex justify-between items-center mb-5">
                <div>
                    <h1 class="sm:text-3xl text-xl font-600 text-qblacktext leading-none">Meilleures Ventes</h1>
                </div>
                <div>
                    <a href="{{ route('searchProduct') }}">
                        <div class="flex space-x-2 items-center">
                            <p class="text-base font-600 text-qblack">Voir plus</p>
                            <span class="animate-right-dir">
                                <!-- SVG flèche ici si besoin -->
                            </span>
                        </div>
                    </a>
                </div>
            </div>
            <div class="section-content">
                <div class="products-section w-full">
                    <div class="grid xl:grid-cols-4 lg:grid-cols-3 sm:grid-cols-2 grid-cols-1 xl:gap-[30px] gap-5">
                        @foreach ($TopSellingProducts as $product)
                            <div data-aos="fade-up" class="item">
                                <div class="product-card-one w-full h-full bg-white relative group overflow-hidden"
                                    style="box-shadow:0px 15px 64px 0px rgba(0, 0, 0, 0.05)">
                                    <div class="product-card-img w-[400px] h-[300px]"
                                        style="background:url('{{ $product->image_url }}') no-repeat center / contain">
                                    </div>
                                    <div class="product-card-details px-[30px] pb-[30px] relative">
                                        <div class="absolute w-full h-10 px-[30px] left-0 top-40 group-hover:top-[85px] transition-all duration-300 ease-in-out">
                                            <a href="javascript:addToCart('{{ $product->id }}', 1)">
                                                <button type="button" class="blue-btn">
                                                    <div class="flex items-center space-x-3">
                                                        <!-- SVG panier ici -->
                                                        <span>Add To Cart</span>
                                                    </div>
                                                </button>
                                            </a>
                                        </div>
                                        <div class="reviews flex space-x-[1px] mb-3">
                                            <!-- SVG étoiles ici -->
                                        </div>
                                        <a href="{{ route('products.show', $product->id) }}">
                                            <p class="title mb-2 text-[15px] font-600 text-qblack leading-[24px] line-clamp-2 hover:text-blue-600">
                                                {{ $product->name }}
                                            </p>
                                        </a>
                                        <p class="price">
                                            @if($product->discount > 0)
                                                <span class="text-gray-400 line-through mr-2">{{ number_format($product->price, 2) }} DT</span>
                                                <span class="text-red-600 font-bold">
                                                    {{ number_format($product->price - $product->discount, 2) }} DT
                                                </span>
                                            @else
                                                <span class="text-qblacktext font-bold">{{ number_format($product->price, 2) }} DT</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="quick-access-btns flex flex-col space-y-2 absolute group-hover:right-4 -right-10 top-20  transition-all duration-300 ease-in-out">
                                        <!-- Boutons rapides ici -->
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        @if($TopSellingProducts->isEmpty())
                            <div class="col-span-4 text-center text-gray-500">
                                Aucun produit vendu pour le moment.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
