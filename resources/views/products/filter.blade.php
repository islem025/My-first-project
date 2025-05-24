
<div class="lg:w-[270px]">
    <div class="filter-widget w-full fixed lg:relative left-0 top-0 h-screen z-10 lg:h-auto overflow-y-scroll lg:overflow-y-auto bg-white shadow-md px-[30px] pt-[40px] mb-[30px] hidden lg:block">

        <!-- Début du formulaire -->
        <form method="GET" action="{{ route('searchProduct') }}">
            <!-- Mots clés -->
            <div class="filter-subject-item pb-10 border-b border-qgray-border">
                <div class="subject-title mb-[30px]">
                    <h1 class="text-black text-base font-500">Keywords</h1>
                </div>
                <div class="filter-items">
                    <input type="text" 
                           name="keywords" 
                           value="{{ request('keywords') }}"
                           class="w-full p-2 border rounded" 
                           placeholder="Search by keywords">
                </div>
            </div>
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
                                <input id="category_{{ $category->id }}" type="checkbox" name="categories[]" value="{{ $category->id }}"
                                    {{ in_array($category->id, request('categories', [])) ? 'checked' : '' }}>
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
    <div class="flex gap-4 items-center">
        <div class="flex flex-col">
            <label for="min_price" class="text-sm mb-1">Min</label>
            <input type="number" id="min_price" name="min_price"
                min="0" max="10000"
                value="{{ request('min_price') }}"
                class="w-24 p-2 border rounded"
                placeholder="Min">
        </div>
        <div class="flex flex-col">
            <label for="max_price" class="text-sm mb-1">Max</label>
            <input type="number" id="max_price" name="max_price"
                min="0" max="10000"
                value="{{ request('max_price') }}"
                class="w-24 p-2 border rounded"
                placeholder="Max">
        </div>
    </div>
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
                                <input type="checkbox" id="marque_{{ $marque->id }}" name="marques[]" value="{{ $marque->id }}"
                                    {{ in_array($marque->id, request('marques', [])) ? 'checked' : '' }}>
                                <label for="marque_{{ $marque->id }}">{{ $marque->name }}</label>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Statuses -->
            <div class="filter-subject-item pb-10 border-b border-qgray-border mt-10">
                <div class="subject-title mb-[30px]">
                    <h1 class="text-black text-base font-500">Status</h1>
                </div>
                <div class="filter-items">
                    <ul>
                        @foreach ($statuses as $status)
                        <li class="item flex justify-between items-center mb-5">
                            <div class="flex space-x-[14px] items-center">
                                <input id="status_{{ $status->id }}" type="checkbox" name="statuses[]" value="{{ $status->id }}"
                                    {{ in_array($status->id, request('statuses', [])) ? 'checked' : '' }}>
                                <label for="status_{{ $status->id }}" class="text-xs font-black font-400 capitalize">
                                    {{ $status->name }}
                                </label>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Bouton de réinitialisation -->
            <a href="{{ route('searchProduct') }}" class="block text-center bg-gray-200 text-black px-4 py-2 rounded w-full mb-2">Reset filters</a>
            <!-- Bouton de recherche -->
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded w-full mt-2" style="background-color:blue;">Search</button>

        </form>
        <!-- Fin du formulaire -->

    </div>
</div>