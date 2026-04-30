<x-backend.layout>
    <x-slot:title>Danh mục</x-slot:title>
    
    <div class="p-6">
        <div class="grid grid-cols-12 gap-6">
    
            <!-- LEFT -->
            <div class="col-span-4">
                @include('layouts.backend.pages.categories.create')
            </div>

            <!-- RIGHT -->
            <div class="col-span-8 bg-white p-5 rounded-lg shadow">

                {{-- FILTER --}}
                @include('layouts.backend.pages.categories.filter')
            
                {{-- TABLE --}}
                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
            
                        {{-- HEAD --}}
                        <thead class="bg-gray-100 text-gray-700 text-sm">
                            <tr>
                                <th class="p-3 text-center">#</th>
                                {{-- <th class="p-3 text-center">Hình</th> --}}
                                <th class="p-3 text-left">Danh mục cha</th>
                                <th class="p-3 text-left">Tên</th>
                                <th class="p-3 text-center">Trạng thái</th>
                                <th class="p-3 text-center">Chức năng</th>
                            </tr>
                        </thead>
            
                        {{-- BODY --}}
                        <tbody>
                            @foreach($cates as $item)
                            <tr class="border-t hover:bg-gray-50 transition">
            
                                {{-- ID --}}
                                <td class="p-3 text-center">
                                    {{ $item->id }}
                                </td>
            
                                {{-- IMAGE --}}
                                {{-- <td>
                                    <img src="{{ asset('storage/categorys/'.$item->image) }}"
                                         width="50"
                                         class="rounded">
                                </td> --}}
                                
                                {{-- Parent ID --}}
                                <td class="p-3">
                                    {{ $item->parent->name ?? 'Danh mục cha' }}
                                </td>

                                {{-- NAME --}}
                                <td class="p-3">
                                    {{ $item->name }}
                                </td>
            
                                {{-- STATUS --}}
                                <td class="p-3 text-center">
                                    <a href="{{ route('admin.cate.status', $item->id) }}"
                                       class="px-3 py-1 rounded text-white text-sm font-medium
                                       {{ $item->status ? 'bg-green-500 hover:bg-green-600' : 'bg-gray-400 hover:bg-gray-500' }}">
                                        {{ $item->status ? 'ON' : 'OFF' }}
                                    </a>
                                </td>
            
                                {{-- ACTION --}}
                                <td class="p-3">
                                    <div class="flex justify-center gap-2">
            
                                        {{-- EDIT --}}
                                        <a href="{{ route('admin.cate.edit', $item->id) }}"
                                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                            Edit
                                        </a>
            
                                        {{-- DELETE --}}
                                        <form action="{{ route('admin.cate.destroy', $item->id) }}" method="POST"
                                              onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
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
                    {{ $cates->links() }}
                </div>
            
            </div>
    
        </div>
    </div>
    
    </x-backend.layout>