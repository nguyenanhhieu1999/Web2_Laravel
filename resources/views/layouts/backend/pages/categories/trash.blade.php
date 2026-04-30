<x-backend.layout>
    <x-slot:title>Thùng rác</x-slot:title>

    <div class="p-6">

        <!-- HEADER -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Danh mục đã xóa
            </h2>

            <a href="{{ route('admin.cate.index') }}"
               class="inline-flex items-center gap-2 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg shadow transition">
                Quay lại
            </a>
        </div>

        <!-- CARD -->
        <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">

            <table class="w-full text-sm text-gray-700">

                <!-- HEAD -->
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="p-3 text-center">#</th>
                        <th class="p-3 text-left">Tên</th>
                        <th class="p-3 text-center">Trạng thái</th>
                        <th class="p-3 text-center">Chức năng</th>
                    </tr>
                </thead>

                <!-- BODY -->
                <tbody class="divide-y">

                    @forelse($cates as $item)
                    <tr class="hover:bg-gray-50 transition">

                        <!-- ID -->
                        <td class="p-3 text-center font-medium">
                            {{ $item->id }}
                        </td>

                        <!-- NAME -->
                        <td class="p-3 font-semibold text-gray-800">
                            {{ $item->name }}
                        </td>

                        <!-- STATUS -->
                        <td class="p-3 text-center">
                            <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-600 font-medium">
                                Đã xóa
                            </span>
                        </td>

                        <!-- ACTION -->
                        <td class="p-3 text-center">
                            <div class="flex justify-center gap-2">
                        
                                {{-- RESTORE --}}
                                <form action="{{ route('admin.cate.restore', $item->id) }}" method="POST">
                                    @csrf
                                    <button
                                        class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg text-sm shadow transition">
                                        Restore
                                    </button>
                                </form>
                        
                                {{-- FORCE DELETE --}}
                                <form action="{{ route('admin.cate.forceDelete', $item->id) }}" method="POST"
                                      onsubmit="return confirm('Xóa vĩnh viễn? Không thể khôi phục!')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm shadow">
                                        Xóa
                                    </button>
                                </form>
                        
                            </div>
                        </td>

                        

                    </tr>
                    @empty

                    <!-- EMPTY -->
                    <tr>
                        <td colspan="4" class="text-center py-10 text-gray-400">
                            Không có dữ liệu trong thùng rác
                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="mt-4">
            {{ $cates->links() }}
        </div>

    </div>
</x-backend.layout>