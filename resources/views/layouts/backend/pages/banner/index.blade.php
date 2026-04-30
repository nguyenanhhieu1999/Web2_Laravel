<x-backend.layout>
    <x-slot:title>Banner</x-slot:title>

    <div class="p-6">
        <div class="grid grid-cols-12 gap-6">

            <!-- LEFT: CREATE -->
            <div class="col-span-4">
                @include('layouts.backend.pages.banner.create')
            </div>

            <!-- RIGHT: LIST -->
            <div class="col-span-8 bg-white p-5 rounded-lg shadow">

                {{-- FILTER --}}
                @include('layouts.backend.pages.banner.filter')

                {{-- TABLE --}}
                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-200 rounded-lg overflow-hidden">

                        <thead class="bg-gray-100 text-gray-700 text-sm">
                            <tr>
                                <th class="p-3 text-center">#</th>
                                <th class="p-3 text-center">Hình</th>
                                <th class="p-3 text-left">Tên</th>
                                <th class="p-3 text-left">Link</th>
                                <th class="p-3 text-center">Vị trí</th>
                                {{-- <th class="p-3 text-center">Thứ tự</th> --}}
                                <th class="p-3 text-center">Trạng thái</th>
                                <th class="p-3 text-center">Chức năng</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach($banners as $item)
                            <tr class="border-t hover:bg-gray-50">

                                <td class="p-3 text-center">{{ $item->id }}</td>

                                <td class="p-3 text-center">
                                    <img src="{{ $item->image ? asset('storage/banners/'.$item->image) : asset('images/no-image.png') }}"
                                         class="w-12 h-12 object-cover rounded mx-auto">
                                </td>

                                <td class="p-3 font-medium">{{ $item->name }}</td>

                                <td class="p-3 text-blue-500">
                                    <a href="{{ $item->link }}" target="_blank">
                                        {{ $item->link }}
                                    </a>
                                </td>

                                <td class="p-3 text-center">
                                    {{ $item->position ?? '—' }}
                                </td>

                                {{-- <td class="p-3 text-center">
                                    {{ $item->sort_order }}
                                </td> --}}

                                <td class="p-3 text-center">
                                    <a href="{{ route('admin.banner.status', $item->id) }}"
                                       class="px-3 py-1 rounded text-white text-sm
                                       {{ $item->status ? 'bg-green-500' : 'bg-gray-400' }}">
                                        {{ $item->status ? 'ON' : 'OFF' }}
                                    </a>
                                </td>

                                <td class="p-3">
                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('admin.banner.edit', $item->id) }}"
                                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.banner.destroy', $item->id) }}" method="POST"
                                              onsubmit="return confirm('Đưa vào thùng rác?')">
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

                <div class="mt-4">
                    {{ $banners->links() }}
                </div>

            </div>
        </div>
    </div>
</x-backend.layout>