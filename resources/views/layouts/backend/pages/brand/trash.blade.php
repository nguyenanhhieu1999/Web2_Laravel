<x-backend.layout>
    <x-slot:title>Thùng rác thương hiệu</x-slot:title>

    <div class="p-6">

        <!-- HEADER -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Thương hiệu đã xóa
            </h2>

            <a href="{{ route('admin.brand.index') }}"
               class="inline-flex items-center gap-2 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg shadow transition">
                ← Quay lại
            </a>
        </div>

        <!-- CARD -->
        <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">

            <table class="w-full text-sm text-gray-700">

                <!-- HEAD -->
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="p-3 text-center">#</th>
                        <th class="p-3 text-center">Hình</th>
                        <th class="p-3 text-left">Tên</th>
                        <th class="p-3 text-center">Slug</th>
                        <th class="p-3 text-center">Trạng thái</th>
                        <th class="p-3 text-center">Ngày xóa</th>
                        <th class="p-3 text-center">Chức năng</th>
                    </tr>
                </thead>

                <!-- BODY -->
                <tbody class="divide-y">

                    @forelse($brands as $item)
                    <tr class="hover:bg-gray-50 transition">

                        <!-- ID -->
                        <td class="p-3 text-center font-medium">
                            {{ $item->id }}
                        </td>

                        <!-- IMAGE -->
                        <td class="p-3 text-center">
                            @if($item->image)
                                <img src="{{ asset('storage/brands/'.$item->image) }}"
                                     class="w-12 h-12 object-cover rounded mx-auto">
                            @else
                                <div class="w-12 h-12 flex items-center justify-center bg-gray-100 rounded mx-auto text-gray-400 text-xs">
                                    No Img
                                </div>
                            @endif
                        </td>

                        <!-- NAME -->
                        <td class="p-3 font-semibold text-gray-800">
                            {{ $item->name }}
                        </td>

                        <!-- SLUG -->
                        <td class="p-3 text-center text-gray-500">
                            {{ $item->slug }}
                        </td>

                        <!-- STATUS -->
                        <td class="p-3 text-center">
                            <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-600 font-medium">
                                Đã xóa
                            </span>
                        </td>

                        <!-- DELETED -->
                        <td class="p-3 text-center text-gray-400 text-xs">
                            {{ $item->deleted_at }}
                        </td>

                        <!-- ACTION -->
                        <td class="p-3">
                            <div class="flex justify-center items-center gap-2">

                                {{-- RESTORE --}}
                                <form action="{{ route('admin.brand.restore', $item->id) }}" method="POST">
                                    @csrf
                                    <button
                                        class="min-w-[90px] bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-md text-sm font-medium transition">
                                        Restore
                                    </button>
                                </form>

                                {{-- DELETE --}}
                                <form action="{{ route('admin.brand.forceDelete', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Xóa vĩnh viễn?')">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="min-w-[90px] bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md text-sm font-medium transition">
                                        Xóa
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-10 text-gray-400">
                            Không có thương hiệu trong thùng rác
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="mt-4">
            {{ $brands->links() }}
        </div>

    </div>
</x-backend.layout>