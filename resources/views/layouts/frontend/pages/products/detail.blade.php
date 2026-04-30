<x-frontend.layout>
    <x-slot:title>
        {{ $product->name }}
    </x-slot:title>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="max-w-6xl mx-auto p-6">
        {{-- 1. GRID CHI TIẾT SẢN PHẨM --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            {{-- IMAGE --}}
            <div class="overflow-hidden rounded-2xl shadow-sm border border-gray-100">
                <img 
                    src="{{ $product->image ? asset('storage/products/'.$product->image) : asset('images/no-image.png') }}"
                    class="w-full h-[450px] object-cover hover:scale-105 transition-transform duration-500">
            </div>

            {{-- INFO --}}
            <div class="flex flex-col">
                <h1 class="text-3xl font-extrabold text-gray-800 mb-4">{{ $product->name }}</h1>

                <div class="mb-6 py-4 border-y border-gray-50">
                    @if($product->has_sale)
                        <p class="text-gray-400 line-through text-lg">
                            {{ number_format($product->price_buy, 0, ',', '.') }}đ
                        </p>
                        <div class="flex items-center gap-3">
                            <p class="text-red-500 text-3xl font-bold">
                                {{ number_format($product->price_sale, 0, ',', '.') }}đ
                            </p>
                            <span class="bg-red-100 text-red-600 px-2 py-1 rounded-lg text-sm font-bold">-{{ $product->discount }}%</span>
                        </div>
                    @else
                        <p class="text-green-600 text-3xl font-bold">
                            {{ number_format($product->price_buy, 0, ',', '.') }}đ
                        </p>
                    @endif
                </div>

                <div class="mb-6">
                    <h2 class="text-sm uppercase tracking-widest font-bold text-gray-400 mb-2">Mô tả sản phẩm</h2>
                    <p class="text-gray-600 leading-relaxed italic">
                        "{{ $product->description ?? 'Sản phẩm tươi sạch mỗi ngày từ FreshFood...' }}"
                    </p>
                </div>

                <div class="flex items-center gap-2 mb-8">
                    <span class="text-gray-500 text-sm">Trạng thái:</span>
                    @if($product->qty > 0)
                        <span class="bg-blue-50 text-blue-600 text-xs font-bold px-3 py-1 rounded-full border border-blue-100">Còn hàng ({{ $product->qty }})</span>
                    @else
                        <span class="bg-red-50 text-red-600 text-xs font-bold px-3 py-1 rounded-full border border-red-100">Hết hàng</span>
                    @endif
                </div>

                <div class="mt-auto">
                    <a href="{{ route('site.cart.add', ['id' => $product->id]) }}" 
                       class="flex items-center justify-center gap-3 w-full bg-green-500 hover:bg-green-600 text-white py-4 rounded-2xl font-bold text-lg shadow-lg shadow-green-200 transition-all active:scale-95">
                        <i class="fa-solid fa-cart-plus"></i> THÊM VÀO GIỎ HÀNG
                    </a>
                </div>
            </div>
        </div>

        {{-- 2. PHẦN SẢN PHẨM LIÊN QUAN (NẰM NGOÀI GRID TRÊN) --}}
        <div class="mt-20">
            <div class="flex items-center justify-between mb-10">
                <div class="flex flex-col gap-1">
                    <h2 class="text-2xl font-black text-gray-800 uppercase tracking-tight">Có thể bạn sẽ thích</h2>
                    <div class="h-1.5 w-20 bg-green-500 rounded-full"></div>
                </div>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($related_products as $item)
                    <div class="group bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                        <a href="{{ route('site.product.detail', ['slug' => $item->slug]) }}" class="relative block overflow-hidden aspect-square">
                            @if($item->price_sale > 0)
                                <span class="absolute top-3 left-3 z-10 bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded shadow-sm">
                                    -{{ round((($item->price_buy - $item->price_sale) / $item->price_buy) * 100) }}%
                                </span>
                            @endif

                            <img 
                                src="{{ $item->image ? asset('storage/products/'.$item->image) : asset('images/no-image.png') }}" 
                                alt="{{ $item->name }}"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                            >
                        </a>

                        <div class="p-4 flex flex-col flex-1">
                            <a href="{{ route('site.product.detail', ['slug' => $item->slug]) }}">
                                <h3 class="text-sm font-bold text-gray-800 line-clamp-2 mb-3 group-hover:text-green-600 transition-colors">
                                    {{ $item->name }}
                                </h3>
                            </a>
                            
                            <div class="mt-auto mb-4">
                                @if($item->price_sale > 0)
                                    <span class="text-red-500 font-black text-lg">{{ number_format($item->price_sale, 0, ',', '.') }}đ</span>
                                    <span class="text-gray-400 line-through text-[10px] ml-2">{{ number_format($item->price_buy, 0, ',', '.') }}đ</span>
                                @else
                                    <p class="text-green-600 font-black text-lg">{{ number_format($item->price_buy, 0, ',', '.') }}đ</p>
                                @endif
                            </div>

                            <a href="{{ route('site.cart.add', ['id' => $item->id]) }}" 
                               class="flex items-center justify-center bg-gray-50 group-hover:bg-green-500 text-gray-500 group-hover:text-white py-2 rounded-xl text-xs font-bold transition-all border border-gray-100 group-hover:border-green-500">
                                CHỌN MUA
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($related_products->isEmpty())
                <div class="text-center py-10 bg-gray-50 rounded-3xl border border-dashed border-gray-200">
                    <p class="text-gray-400 italic">Hiện tại chưa có sản phẩm cùng loại nào khác.</p>
                </div>
            @endif
        </div>
    </div>
</x-frontend.layout>

{{-- JS SWEETALERT GIỮ NGUYÊN NHƯ CŨ --}}

@if(session('success'))
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })

        Toast.fire({
            icon: 'success',
            title: '{{ session('success') }}'
        })
    </script>
@endif

@if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Rất tiếc...',
            text: '{{ session('error') }}',
        })
    </script>
@endif