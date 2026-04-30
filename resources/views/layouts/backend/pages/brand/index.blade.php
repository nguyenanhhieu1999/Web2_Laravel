<x-backend.layout>
    <x-slot:title>Thương hiệu</x-slot:title>
    
    <div class="p-6">
        <div class="grid grid-cols-12 gap-6">
    
            <!-- LEFT -->
            <div class="col-span-4">
                @include('layouts.backend.pages.brand.create')
            </div>
    
            <!-- RIGHT -->
            <div class="col-span-8 bg-white p-5 rounded-xl shadow">
    
                {{-- FILTER --}}
                @include('layouts.backend.pages.brand.filter')
    
                {{-- TABLE --}}
                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
    
                        {{-- HEAD --}}
                        <thead class="bg-gray-100 text-gray-700 text-sm">
                            <tr>
                                <th class="p-3 text-center">#</th>
                                <th class="p-3 text-center">Hình</th>
                                <th class="p-3 text-left">Tên</th>
                                <th class="p-3 text-left">Slug</th>
                                <th class="p-3 text-center">Trạng thái</th>
                                <th class="p-3 text-center">Chức năng</th>
                            </tr>
                        </thead>
    
                        {{-- BODY --}}
                        <tbody>
                        @foreach($brands as $item)
                            <tr class="border-t hover:bg-gray-50 transition">
    
                                {{-- ID --}}
                                <td class="p-3 text-center">
                                    {{ $item->id }}
                                </td>
    
                                {{-- IMAGE --}}
                                <td class="p-3 text-center">
                                    <img
                                        src="{{ $item->image ? asset('storage/brands/'.$item->image) : asset('images/no-image.png') }}"
                                        class="w-12 h-12 object-cover rounded mx-auto shadow-sm">
                                </td>
    
                                {{-- NAME --}}
                                <td class="p-3 font-medium">
                                    {{ $item->name }}
                                </td>
    
                                {{-- SLUG --}}
                                <td class="p-3 text-gray-500 text-sm">
                                    {{ $item->slug }}
                                </td>
    
                                {{-- STATUS --}}
                                <td class="p-3 text-center">
                                    <a href="{{ route('admin.brand.status',$item->id) }}"
                                       class="px-3 py-1 rounded text-white text-sm font-medium transition
                                       {{ $item->status ? 'bg-green-500 hover:bg-green-600' : 'bg-gray-400 hover:bg-gray-500' }}">
                                        {{ $item->status ? 'ON' : 'OFF' }}
                                    </a>
                                </td>
    
                                {{-- ACTION --}}
                                <td class="p-3">
                                    <div class="flex justify-center items-center gap-2">
    
                                        {{-- EDIT --}}
                                        <a href="{{ route('admin.brand.edit',$item->id) }}"
                                           class="min-w-[70px] text-center bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-md text-sm font-medium transition">
                                            Edit
                                        </a>
    
                                        {{-- DELETE --}}
                                        <form action="{{ route('admin.brand.destroy',$item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Bạn có chắc muốn xóa?')">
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
                    {{ $brands->links() }}
                </div>
    
            </div>
    
        </div>
    </div>
    
    </x-backend.layout>