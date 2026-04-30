<x-backend.layout>
    <x-slot:title>Sản phẩm</x-slot:title>

    <div class="p-6">
        <div class="grid grid-cols-12 gap-6">

            <!-- LEFT (FORM CREATE) -->
            <div class="col-span-4">
                @include('layouts.backend.pages.products.create')
            </div>

            <!-- RIGHT -->
            <div class="col-span-8 bg-white p-5 rounded-lg shadow">

                {{-- FILTER --}}
                @include('layouts.backend.pages.products.filter')

                {{-- TABLE --}}
                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-200 rounded-lg overflow-hidden">

                        {{-- HEAD --}}
                        <thead class="bg-gray-100 text-gray-700 text-sm">
                            <tr>
                                <th class="p-3 text-center">#</th>
                                <th class="p-3 text-center">Hình</th>
                                <th class="p-3 text-left">Tên</th>
                                <th class="p-3 text-center">Giá</th>
                                <th class="p-3 text-center">Giá KM</th>
                                <th class="p-3 text-center">SL</th>
                                <th class="p-3 text-center">Trạng thái</th>
                                <th class="p-3 text-center">Chức năng</th>
                            </tr>
                        </thead>

                        {{-- BODY --}}
                        <tbody>
                        @foreach($products as $item)

                            @php
                                $hasSale = !is_null($item->price_sale)
                                    && $item->price_sale > 0
                                    && $item->price_sale < $item->price_buy;
                            @endphp

                            <tr class="border-t hover:bg-gray-50 transition">

                                {{-- ID --}}
                                <td class="p-3 text-center">
                                    {{ $item->id }}
                                </td>

                                {{-- IMAGE --}}
                                <td class="p-3 text-center">
                                    <img
                                        src="{{ $item->image ? asset('storage/products/'.$item->image) : asset('images/no-image.png') }}"
                                        class="w-12 h-12 object-cover rounded mx-auto">
                                </td>

                                {{-- NAME --}}
                                <td class="p-3 font-medium">
                                    {{ $item->name }}
                                </td>

                                {{-- PRICE --}}
                                <td class="p-3 text-center">

                                    @if($hasSale)
                                        <div class="text-red-600 font-bold">
                                            {{ number_format($item->price_sale, 0, ',', '.') }} đ
                                        </div>

                                        <div class="text-gray-400 line-through text-sm">
                                            {{ number_format($item->price_buy, 0, ',', '.') }} đ
                                        </div>
                                    @else
                                        <div class="text-green-600 font-bold">
                                            {{ number_format($item->price_buy, 0, ',', '.') }} đ
                                        </div>
                                    @endif

                                </td>

                                <td class="p-3 text-center">
                                    @if($item->price_sale)
                                        <span class="text-red-600 font-bold">
                                            {{ number_format($item->price_sale, 0, ',', '.') }} đ
                                        </span>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>

                                {{-- QTY --}}
                                <td class="p-3 text-center">
                                    {{ $item->qty }}
                                </td>

                                {{-- STATUS --}}
                                <td class="p-3 text-center">
                                    <a href="{{ route('admin.product.status', $item->id) }}"
                                       class="px-3 py-1 rounded text-white text-sm
                                       {{ $item->status ? 'bg-green-500 hover:bg-green-600' : 'bg-gray-400 hover:bg-gray-500' }}">
                                        {{ $item->status ? 'ON' : 'OFF' }}
                                    </a>
                                </td>

                                {{-- ACTION --}}
                                <td class="p-3">
                                    <div class="flex justify-center items-center gap-2">

                                        {{-- EDIT --}}
                                        <a href="{{ route('admin.product.edit', $item->id) }}"
                                           class="min-w-[70px] text-center bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-md text-sm font-medium transition">
                                            Edit
                                        </a>
                                    
                                        {{-- TRASH --}}
                                        <form action="{{ route('admin.product.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Đưa vào thùng rác?')">
                                            @csrf
                                            @method('DELETE')
                                    
                                            <button
                                                class="min-w-[70px] bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md text-sm font-medium transition">
                                                Trash
                                            </button>
                                        </form>
                                    
                                    </div>
                                    
                                </td>

                            </tr>

                        @endforeach
                        </tbody>

                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="mt-4">
                    {{ $products->links() }}
                </div>

            </div>

        </div>
    </div>

</x-backend.layout>