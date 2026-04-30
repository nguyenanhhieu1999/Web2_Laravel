<div class="text-center mb-10">
    <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
        🔥 Sản Phẩm Khuyến Mãi
    </h2>
    <p class="text-gray-500 mt-2">
        Ưu đãi hấp dẫn - Mua ngay kẻo lỡ!
    </p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 px-4 md:px-10">
    @foreach ($products as $product)
        {{-- Gọi component duy nhất đã đồng bộ --}}
        <x-ui.product-card :product="$product" />
    @endforeach
</div>
<div class="my-16">

    <!-- Tiêu đề -->
    <div class="text-center mb-10">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
            
        </h2>
        <p class="text-gray-500 mt-2">
            
        </p>
    </div>

    

</div>