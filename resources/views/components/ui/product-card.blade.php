@props(['product'])

@php
    // 1. Kiểm tra giá sale (tránh hiển thị sai nếu price_sale bằng 0 hoặc lớn hơn giá gốc)
    $hasSale = $product->price_sale 
               && $product->price_sale > 0 
               && $product->price_sale < $product->price_buy;

    // 2. Cập nhật cách gọi route bạn muốn: site.product.detail
    // Thêm kiểm tra slug để tránh lỗi sập trang nếu database thiếu dữ liệu
    $url = ($product->slug) 
           ? route('site.product.detail', ['slug' => $product->slug]) 
           : '#';
@endphp

<div class="flex flex-col shadow rounded-[5px] p-4 text-lg bg-white hover:shadow-xl transition duration-300 h-full group border border-gray-100">
    
    {{-- Hình ảnh sản phẩm - Bọc trong thẻ <a> để click vào ảnh là sang trang chi tiết --}}
    <a href="{{ $url }}" class="relative block overflow-hidden rounded-lg">
        <img src="{{ $product->image ? asset('storage/products/' . $product->image) : asset('images/no-image.png') }}" 
             alt="{{ $product->name }}" 
             class="w-full h-48 object-cover transform group-hover:scale-110 transition duration-500">
        
        @if($hasSale)
            <div class="absolute top-2 left-2 bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded shadow-md z-10">
                -{{ round((($product->price_buy - $product->price_sale) / $product->price_buy) * 100) }}%
            </div>
        @endif
    </a>

    {{-- Thông tin sản phẩm --}}
    <div class="mt-4 mb-4 text-center flex-grow">
        {{-- Tên sản phẩm - Clickable --}}
        <a href="{{ $url }}" class="block font-semibold text-lg line-clamp-2 h-14 hover:text-green-600 transition duration-200">
            {{ $product->name }}
        </a>
        
        {{-- Danh mục --}}
        <p class="text-gray-400 text-xs mb-3 uppercase tracking-wider">
            {{ $product->category->name ?? 'Thực phẩm sạch' }}
        </p>
    
        {{-- Giá tiền --}}
        <div class="flex flex-col items-center justify-center">
            @if($hasSale)
                <p class="text-gray-400 line-through text-xs mb-1">
                    {{ number_format($product->price_buy, 0, ',', '.') }} VNĐ
                </p>
                <p class="text-red-500 font-bold text-xl">
                    {{ number_format($product->price_sale, 0, ',', '.') }} VNĐ
                </p>
            @else
                <p class="text-green-600 font-bold text-xl">
                    {{ number_format($product->price_buy, 0, ',', '.') }} VNĐ
                </p>
            @endif
        </div>
    </div>

    {{-- Rating & Bán chạy --}}
    <div class="flex m-2 gap-1 items-center justify-center border-t pt-3 border-gray-100">
        {{-- Rating sao --}}
        <div class="flex whitespace-nowrap pr-3 text-[10px] text-amber-400 border-r border-gray-200">
            @php $rating = $product->rating ?? 5; @endphp
            @for($i=1; $i<=5; $i++)
                <i class="{{ $i <= $rating ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
            @endfor
        </div>
        
        {{-- Đã bán --}}
        <div class="whitespace-nowrap pl-2">
            <p class="text-gray-500 text-[11px]">Đã bán {{ $product->sold ?? 0 }}</p>
        </div>
    </div>

    {{-- Nút chi tiết --}}
    <div class="mt-2">
        <x-ui.btn 
            content="Chi tiết sản phẩm" 
            class="w-full text-sm py-2.5 font-medium transition-colors"
            :href="$url"
        />
    </div>
</div>