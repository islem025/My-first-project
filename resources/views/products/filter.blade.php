<div class="lg:w-[270px]">
    <div class="filter-widget w-full fixed lg:relative left-0 top-0 h-screen z-10 lg:h-auto overflow-y-scroll lg:overflow-y-auto bg-white shadow-md px-[30px] pt-[40px] mb-[30px] hidden lg:block">

        <!-- Début du formulaire -->
        <form method="GET" action="{{ route('searchProduct') }}">

            <!-- Catégories -->
            <div class="filter-subject-item pb-10 border-b border-qgray-border">
                <div class="subject-title mb-[30px]">
                    <h1 class="text-black text-base font-500">Product categories</h1>
                </div>
                <div class="filter-items">
                    <ul>
                        @foreach ($categories as $category)
                        <li class="item flex justify-between items-center mb-5">
                            <div class="flex space-x-[14px] items-center">
                                <input id="category_{{ $category->id }}" type="checkbox" name="categories[]" value="{{ $category->id }}">
                                <label for="category_{{ $category->id }}" class="text-xs font-black font-400 capitalize">
                                    {{ $category->name }}
                                </label>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Prix -->
            <div class="filter-subject-item pb-10 border-b border-qgray-border mt-10">
                <div class="subject-title mb-[30px]">
                    <h1 class="text-black text-base font-500">Price Range</h1>
                </div>
                <div class="price-range mb-5">
                    <input type="range" name="min_price" min="10" max="1000" step="1" value="200">
                    <input type="range" name="max_price" min="10" max="1000" step="1" value="500">
                    <p class="text-xs text-qblack font-400">Price: $<span id="price-min">200</span> - $<span id="price-max">500</span></p>
                </div>
            </div>

            <!-- Marques -->
            <div class="filter-subject-item pb-10 border-b border-qgray-border mt-10">
                <div class="subject-title mb-[30px]">
                    <h1 class="text-black text-base font-500">Brands</h1>
                </div>
                <div class="filter-items">
                    <ul>
                        @foreach ($marques as $marque)
                        <li class="item flex justify-between items-center mb-5">
                            <div class="flex space-x-[14px] items-center">
                                <input type="checkbox" id="marque_{{ $marque->id }}" name="marques[]" value="{{ $marque->id }}">
                                <label for="marque_{{ $marque->id }}">{{ $marque->name }}</label>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

      {{--       <!-- Statuses -->
            <div class="filter-subject-item pb-10 border-b border-qgray-border mt-10">
                <div class="subject-title mb-[30px]">
                    <h1 class="text-black text-base font-500">Status</h1>
                </div>
                <div class="filter-items">
                    <ul>
                        @foreach ($statuses as $status)
                        <li class="item flex justify-between items-center mb-5">
                            <div class="flex space-x-[14px] items-center">
                                <input id="status_{{ $status->id }}" type="checkbox" name="statuses[]" value="{{ $status->id }}">
                                <label for="status_{{ $status->id }}" class="text-xs font-black font-400 capitalize">
                                    {{ $status->name }}
                                </label>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div> --}}

            <!-- Bouton de recherche -->
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded w-full mt-5" style="background-color:blue; ">Search</button>

        </form>
        <!-- Fin du formulaire -->

    </div>
</div>
