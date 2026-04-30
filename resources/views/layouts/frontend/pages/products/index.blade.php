<x-frontend.layout>
    <x-slot:title>
        Sản Phẩm
    </x-slot:title>
    <x-slot:header>
        <script src="{{ asset('js/jquery-4.0.0.min.js') }}"></script>
    </x-slot:header>

    @if(isset($key) && $key != "")
        <div class="mb-6">
            <h2 class="text-xl">Kết quả tìm kiếm cho: <strong>"{{ $key }}"</strong></h2>
            <a href="{{ route('site.product.index') }}" class="text-blue-500 text-sm underline">Xóa tìm kiếm</a>
        </div>
    @endif

    <div class="grid grid-cols-4 gap-4">
        @foreach($products as $item)
            @endforeach
    </div>

    <div class="flex flex-col lg:flex-row gap-6">

        <!-- Danh sách sản phẩm -->
        <div class="flex-[4]">
            <p class="capitalize text-3xl font-bold m-6">Tất cả sản phẩm</p>
        
            <div class="text-[#0f1111] mt-6 w-[95%] mx-auto" id="product-body">
                
                @include('layouts.frontend.partials.product_list', ['products' => $products])
        
            </div>
        </div>

        <!-- Sidebar filter -->
        <aside class="flex-1 border-l border-black p-3">
            <p class="m-6 capitalize text-lg font-semibold">Sắp xếp <i class="fa-solid fa-filter"></i></p>
        
            <form action="{{ route('site.product.index') }}" method="GET" id="filterForm">
                {{-- Danh mục --}}
                <p class="text-lg font-semibold mb-2">Danh mục</p>
                <ul class="mb-4">
                    @foreach($categories as $category)
                        <li>
                            <input type="radio" name="category_id" value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'checked' : '' }}>
                            {{ $category->name }}
                        </li>
                    @endforeach
                </ul>
        
                {{-- Thương hiệu --}}
                <p class="text-lg font-semibold mb-2">Thương hiệu</p>
                <ul class="mb-4">
                    @foreach($brands as $brand)
                        <li>
                            <input type="checkbox" name="brand_id[]" value="{{ $brand->id }}"
                                {{ is_array(request('brand_id')) && in_array($brand->id, request('brand_id')) ? 'checked' : '' }}>
                            {{ $brand->name }}
                        </li>
                    @endforeach
                </ul>
        
                {{-- Giá tiền --}}
                <p class="text-lg font-semibold mb-2">Khoảng giá</p>
                <input type="range" id="priceRange" name="price_max" min="0" max="2000000" step="10000"
                       value="{{ request('price_max',2000000) }}">
                <span id="priceValue" class="ml-2 font-semibold">{{ number_format(request('price_max',2000000)) }} vnđ</span>
            </form>

            <button type="button" id="resetFilter"
                class="bg-gray-400 text-white px-4 py-2 rounded">
                Bỏ lọc
            </button>
        </aside>

        
        
        <script>
            const filterForm = document.getElementById('filterForm');
            const priceRange = document.getElementById('priceRange');
            const priceValue = document.getElementById('priceValue');
        
            // Cập nhật giá hiển thị
            priceRange.addEventListener('input', function() {
                priceValue.textContent = Number(this.value).toLocaleString() + ' vnđ';
            });
        
            // Tự động submit khi chọn danh mục hoặc thương hiệu
            const inputs = filterForm.querySelectorAll('input[type="radio"], input[type="checkbox"], input[type="range"]');
            inputs.forEach(input => {
                input.addEventListener('change', () => {
                    filterForm.submit();
                });
            });

            document.getElementById('resetFilter').addEventListener('click', function () {
            window.location.href = "{{ route('site.product.index') }}";
});
        </script>

    </div>

    <x-slot:footer>
        <script>
            // Placeholder cho filter JS, AJAX có thể thêm sau này
            $(document).ready(function(){
                $('input[name="category_id"], input[name="price_range"], input[name="brand_id[]"]').change(function(){
                    // Lọc sản phẩm theo AJAX hoặc submit form
                    console.log('Filter changed');
                });
            });
        </script>
    </x-slot:footer>

</x-frontend.layout>