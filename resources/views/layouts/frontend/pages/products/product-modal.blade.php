<div>
    <h2 class="text-xl font-bold">{{ $product->name }}</h2>
    <img src="{{ $product->image }}" class="w-full">

    <p class="text-red-500 font-bold">
        {{ number_format($product->price) }} VNĐ
    </p>
</div>