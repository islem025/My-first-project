 <div class="lg:w-[270px]">
                            <div
                                class="filter-widget w-full fixed lg:relative left-0 top-0 h-screen z-10 lg:h-auto overflow-y-scroll lg:overflow-y-auto bg-white px-[30px] pt-[40px] mb-[30px]  hidden lg:block">
                                <div class="filter-subject-item pb-10 border-b border-qgray-border">
                                    <div class="subject-title mb-[30px]">
                                        <h1 class="text-black text-base font-500">Product categories</h1>
                                    </div>
                                    <div class="filter-items">
                                        <ul>
                                            @foreach ($categories as $category)
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div>
                                                            <input id="category_{{ $category->id }}" type="checkbox" name="categories[]" value="{{ $category->id }}" />
                                                        </div>
                                                    </div>
                                                    <div><label for="category_{{ $category->id }}" class="text-xs font-black font-400 capitalize">
                                                    {{ $category->name }} <!-- Affichage du nom de la catégorie --></label></div>
                                                </div>
                                                <div><span class="cursor-pointer"><svg width="10" height="10"
                                                            viewBox="0 0 10 10" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <rect y="4" width="10" height="2" fill="#C4C4C4"></rect>
                                                            <rect x="6" width="10" height="2" transform="rotate(90 6 0)"
                                                                fill="#C4C4C4"></rect>
                                                        </svg></span></div>
                                            </li>
                                            @endforeach($categories as $category)
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="gaming" type="checkbox" name="gaming" /></div>
                                                    </div>
                                                    <div><label for="gaming"
                                                            class="text-xs font-black font-400 capitalize">Gaming
                                                            Entertainment</label></div>
                                                </div>
                                                <div><span class="cursor-pointer"><svg width="10" height="10"
                                                            viewBox="0 0 10 10" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <rect y="4" width="10" height="2" fill="#C4C4C4"></rect>
                                                            <rect x="6" width="10" height="2" transform="rotate(90 6 0)"
                                                                fill="#C4C4C4"></rect>
                                                        </svg></span></div>
                                            </li>
                                            
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="imageVideo" type="checkbox" name="imageVideo" />
                                                        </div>
                                                    </div>
                                                    <div><label for="imageVideo"
                                                            class="text-xs font-black font-400 capitalize">Image &amp;
                                                            Video</label></div>
                                                </div>
                                                <div><span class="cursor-pointer"><svg width="10" height="10"
                                                            viewBox="0 0 10 10" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <rect y="4" width="10" height="2" fill="#C4C4C4"></rect>
                                                            <rect x="6" width="10" height="2" transform="rotate(90 6 0)"
                                                                fill="#C4C4C4"></rect>
                                                        </svg></span></div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="vehicles" type="checkbox" name="vehicles" />
                                                        </div>
                                                    </div>
                                                    <div><label for="vehicles"
                                                            class="text-xs font-black font-400 capitalize">Vehicles</label>
                                                    </div>
                                                </div>
                                                <div><span class="cursor-pointer"><svg width="10" height="10"
                                                            viewBox="0 0 10 10" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <rect y="4" width="10" height="2" fill="#C4C4C4"></rect>
                                                            <rect x="6" width="10" height="2" transform="rotate(90 6 0)"
                                                                fill="#C4C4C4"></rect>
                                                        </svg></span></div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="furnitures" type="checkbox" name="furnitures" />
                                                        </div>
                                                    </div>
                                                    <div><label for="furnitures"
                                                            class="text-xs font-black font-400 capitalize">Furnitures</label>
                                                    </div>
                                                </div>
                                                <div><span class="cursor-pointer"><svg width="10" height="10"
                                                            viewBox="0 0 10 10" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <rect y="4" width="10" height="2" fill="#C4C4C4"></rect>
                                                            <rect x="6" width="10" height="2" transform="rotate(90 6 0)"
                                                                fill="#C4C4C4"></rect>
                                                        </svg></span></div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="sport" type="checkbox" name="sport" /></div>
                                                    </div>
                                                    <div><label for="sport"
                                                            class="text-xs font-black font-400 capitalize">Sport</label>
                                                    </div>
                                                </div>
                                                <div><span class="cursor-pointer"><svg width="10" height="10"
                                                            viewBox="0 0 10 10" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <rect y="4" width="10" height="2" fill="#C4C4C4"></rect>
                                                            <rect x="6" width="10" height="2" transform="rotate(90 6 0)"
                                                                fill="#C4C4C4"></rect>
                                                        </svg></span></div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="foodDrinks" type="checkbox" name="foodDrinks" />
                                                        </div>
                                                    </div>
                                                    <div><label for="foodDrinks"
                                                            class="text-xs font-black font-400 capitalize">Food &amp;
                                                            Drinks</label></div>
                                                </div>
                                                <div><span class="cursor-pointer"><svg width="10" height="10"
                                                            viewBox="0 0 10 10" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <rect y="4" width="10" height="2" fill="#C4C4C4"></rect>
                                                            <rect x="6" width="10" height="2" transform="rotate(90 6 0)"
                                                                fill="#C4C4C4"></rect>
                                                        </svg></span></div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="fashion" type="checkbox" name="fashion" /></div>
                                                    </div>
                                                    <div><label for="fashion"
                                                            class="text-xs font-black font-400 capitalize">Fashion
                                                            Accessories</label></div>
                                                </div>
                                                <div><span class="cursor-pointer"><svg width="10" height="10"
                                                            viewBox="0 0 10 10" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <rect y="4" width="10" height="2" fill="#C4C4C4"></rect>
                                                            <rect x="6" width="10" height="2" transform="rotate(90 6 0)"
                                                                fill="#C4C4C4"></rect>
                                                        </svg></span></div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="toilet" type="checkbox" name="toilet" /></div>
                                                    </div>
                                                    <div><label for="toilet"
                                                            class="text-xs font-black font-400 capitalize">Toilet &amp;
                                                            Sanitation</label></div>
                                                </div>
                                                <div><span class="cursor-pointer"><svg width="10" height="10"
                                                            viewBox="0 0 10 10" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <rect y="4" width="10" height="2" fill="#C4C4C4"></rect>
                                                            <rect x="6" width="10" height="2" transform="rotate(90 6 0)"
                                                                fill="#C4C4C4"></rect>
                                                        </svg></span></div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="makeupCorner" type="checkbox"
                                                                name="makeupCorner" /></div>
                                                    </div>
                                                    <div><label for="makeupCorner"
                                                            class="text-xs font-black font-400 capitalize">Makeup
                                                            Corner</label></div>
                                                </div>
                                                <div><span class="cursor-pointer"><svg width="10" height="10"
                                                            viewBox="0 0 10 10" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <rect y="4" width="10" height="2" fill="#C4C4C4"></rect>
                                                            <rect x="6" width="10" height="2" transform="rotate(90 6 0)"
                                                                fill="#C4C4C4"></rect>
                                                        </svg></span></div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="babyItem" type="checkbox" name="babyItem" />
                                                        </div>
                                                    </div>
                                                    <div><label for="babyItem"
                                                            class="text-xs font-black font-400 capitalize">Baby
                                                            Items</label></div>
                                                </div>
                                                <div><span class="cursor-pointer"><svg width="10" height="10"
                                                            viewBox="0 0 10 10" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <rect y="4" width="10" height="2" fill="#C4C4C4"></rect>
                                                            <rect x="6" width="10" height="2" transform="rotate(90 6 0)"
                                                                fill="#C4C4C4"></rect>
                                                        </svg></span></div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="filter-subject-item pb-10 border-b border-qgray-border mt-10">
                                    <div class="subject-title mb-[30px]">
                                        <h1 class="text-black text-base font-500">Price Range</h1>
                                    </div>
                                    <div class="price-range mb-5">
                                        <div data-testid="element" class="range-slider"><input type="range" min="10"
                                                max="1000" step="1" disabled="" /><input type="range" min="10"
                                                max="1000" step="1" disabled="" />
                                            <div role="slider" class="range-slider__thumb" data-lower="true"></div>
                                            <div role="slider" class="range-slider__thumb" data-upper="true"></div>
                                            <div class="range-slider__range"></div>
                                        </div>
                                    </div>
                                    <p class="text-xs text-qblack font-400">Price: $<!-- -->200<!-- --> - $<!-- -->500
                                    </p>
                                </div>
                                <div class="filter-subject-item pb-10 border-b border-qgray-border mt-10">
                                    <div class="subject-title mb-[30px]">
                                        <h1 class="text-black text-base font-500">Brands</h1>
                                    </div>
                                    <div class="filter-items">
                                        <ul>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="apple" type="checkbox" name="apple" /></div>
                                                    </div>
                                                    <div><label for="apple"
                                                            class="text-xs font-black font-400 capitalize">apple</label>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="samsung" type="checkbox" name="samsung" /></div>
                                                    </div>
                                                    <div><label for="samsung"
                                                            class="text-xs font-black font-400 capitalize">Samsung</label>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="walton" type="checkbox" name="walton" /></div>
                                                    </div>
                                                    <div><label for="walton"
                                                            class="text-xs font-black font-400 capitalize">walton</label>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="oneplus" type="checkbox" name="oneplus" /></div>
                                                    </div>
                                                    <div><label for="oneplus"
                                                            class="text-xs font-black font-400 capitalize">oneplus</label>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="vivo" type="checkbox" name="vivo" /></div>
                                                    </div>
                                                    <div><label for="vivo"
                                                            class="text-xs font-black font-400 capitalize">vivo</label>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="oppo" type="checkbox" name="oppo" /></div>
                                                    </div>
                                                    <div><label for="oppo"
                                                            class="text-xs font-black font-400 capitalize">oppo</label>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="xiomi" type="checkbox" name="xiomi" /></div>
                                                    </div>
                                                    <div><label for="xiomi"
                                                            class="text-xs font-black font-400 capitalize">xiomi</label>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="others" type="checkbox" name="others" /></div>
                                                    </div>
                                                    <div><label for="others"
                                                            class="text-xs font-black font-400 capitalize">others</label>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="filter-subject-item pb-10 border-b border-qgray-border mt-10">
                                    <div class="subject-title mb-[30px]">
                                        <h1 class="text-black text-base font-500">Storage</h1>
                                    </div>
                                    <div class="filter-items">
                                        <div class="flex space-x-[5px] flex-wrap"><span
                                                class=" font-400 border border-qgray-border text-xs px-[14px] py-[6px] cursor-pointer mb-[5px]  text-qgray ">64GB</span><span
                                                class=" font-400 border border-qgray-border text-xs px-[14px] py-[6px] cursor-pointer mb-[5px]  text-qgray ">128GB</span><span
                                                class=" font-400 border border-qgray-border text-xs px-[14px] py-[6px] cursor-pointer mb-[5px]  text-qgray ">256GB</span><span
                                                class=" font-400 border border-qgray-border text-xs px-[14px] py-[6px] cursor-pointer mb-[5px]  text-qgray ">512GB</span><span
                                                class=" font-400 border border-qgray-border text-xs px-[14px] py-[6px] cursor-pointer mb-[5px]  text-qgray ">1024GB</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="filter-subject-item pb-10 mt-10">
                                    <div class="subject-title mb-[30px]">
                                        <h1 class="text-black text-base font-500">Sizes</h1>
                                    </div>
                                    <div class="filter-items">
                                        <ul>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="sizeS" type="checkbox" name="sizeS" /></div>
                                                    </div>
                                                    <div><label for="sizeS"
                                                            class="text-xs font-black font-400 capitalize">s</label>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="sizeM" type="checkbox" name="sizeM" /></div>
                                                    </div>
                                                    <div><label for="sizeM"
                                                            class="text-xs font-black font-400 capitalize">M</label>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="sizeXL" type="checkbox" name="sizeXL" /></div>
                                                    </div>
                                                    <div><label for="sizeXL"
                                                            class="text-xs font-black font-400 capitalize">XL</label>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="sizeXXL" type="checkbox" name="sizeXXL" /></div>
                                                    </div>
                                                    <div><label for="sizeXXL"
                                                            class="text-xs font-black font-400 capitalize">XXL</label>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="item flex justify-between items-center mb-5">
                                                <div class="flex space-x-[14px] items-center">
                                                    <div>
                                                        <div><input id="sizeFit" type="checkbox" name="sizeFit" /></div>
                                                    </div>
                                                    <div><label for="sizeFit"
                                                            class="text-xs font-black font-400 capitalize">Sliem
                                                            Fit</label></div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div><button type="button"
                                    class="w-10 h-10 fixed top-5 right-5 z-50 rounded  lg:hidden flex justify-center items-center border border-qred text-qred"><svg
                                        xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg></button>
                            </div>
                            <div class="w-full hidden lg:block h-[295px]"><img src="assets/images/bannera-5.png" alt=""
                                    class="w-full h-full object-contain" /></div>
                        </div>