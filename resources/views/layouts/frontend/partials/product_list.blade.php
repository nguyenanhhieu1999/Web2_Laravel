

<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse($products as $product)
        <x-ui.product-card :product="$product" />
    @empty
        <div class="col-span-full text-center py-12">
            <p class="text-gray-500 italic">Không tìm thấy sản phẩm nào phù hợp.</p>
        </div>
    @endforelse
</div>

<div class="mt-8 flex justify-center">
    {{ $products->links() }}
</div>