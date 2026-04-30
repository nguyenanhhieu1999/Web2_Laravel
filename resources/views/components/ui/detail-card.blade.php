@props(['product'])

@php
    $hasSale = $product->price_sale 
        && $product->price_sale > 0 
        && $product->price_sale < $product->price_buy;

    $discount = $hasSale 
        ? round(100 - ($product->price_sale / $product->price_buy * 100))
        : 0;
@endphp

<a href="{{ route('site.product.detail', $product->slug) }}">
    <div class="border rounded-xl shadow-sm p-4 flex flex-col items-center 
                hover:shadow-xl transition duration-300 relative bg-white">

        {{-- BADGE --}}
        @if($hasSale)
            <span class="absolute top-2 left-2 bg-red-500 text-white text-xs px-2 py-1 rounded">
                -{{ $discount }}%
            </span>
        @endif

        {{-- IMAGE --}}
        <img 
            src="{{ $product->image 
                ? asset('storage/products/'.$product->image) 
                : asset('images/no-image.png') }}"
            class="w-full h-40 object-cover rounded mb-3"
        >

        {{-- NAME --}}
        <p class="text-sm font-semibold text-center mb-2 hover:text-red-500">
            {{ $product->name }}
        </p>

        {{-- PRICE --}}
        @if($hasSale)

            <p class="text-gray-400 line-through text-xs">
                {{ number_format($product->price_buy,0,',','.') }} đ
            </p>

            <p class="text-red-500 font-bold">
                {{ number_format($product->price_sale,0,',','.') }} đ
            </p>

        @else

            <p class="text-green-600 font-bold">
                {{ number_format($product->price_buy,0,',','.') }} đ
            </p>

        @endif

    </div>
</a>