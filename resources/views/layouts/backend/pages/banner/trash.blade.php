<x-backend.layout>
    <x-slot:title>Thùng rác Banner</x-slot:title>

    <div class="p-6">

        <div class="flex justify-between mb-5">
            <h2 class="text-xl font-bold">Banner đã xóa</h2>

            <a href="{{ route('admin.banner.index') }}"
               class="bg-gray-600 text-white px-4 py-2 rounded">
                Quay lại
            </a>
        </div>

        <div class="bg-white shadow rounded overflow-hidden">

            <table class="w-full text-sm">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">#</th>
                        <th class="p-3">Hình</th>
                        <th class="p-3">Tên</th>
                        <th class="p-3">Link</th>
                        <th class="p-3">Vị trí</th>
                        <th class="p-3">Chức năng</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($banners as $item)
                    <tr class="border-t">

                        <td class="p-3 text-center">{{ $item->id }}</td>

                        <td class="p-3 text-center">
                            <img src="{{ asset('storage/banners/'.$item->image) }}"
                                 class="w-12 h-12 mx-auto rounded">
                        </td>

                        <td class="p-3">{{ $item->name }}</td>

                        <td class="p-3 text-blue-500">{{ $item->link }}</td>

                        <td class="p-3 text-center">{{ $item->position }}</td>

                        <td class="p-3 flex justify-center gap-2">

                            <form action="{{ route('admin.banner.restore', $item->id) }}" method="POST">
                                @csrf
                                <button class="bg-green-500 text-white px-3 py-1 rounded">
                                    Restore
                                </button>
                            </form>

                            <form action="{{ route('admin.banner.forceDelete', $item->id) }}" method="POST"
                                  onsubmit="return confirm('Xóa vĩnh viễn?')">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-600 text-white px-3 py-1 rounded">
                                    Delete
                                </button>
                            </form>

                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center p-5 text-gray-400">
                            Không có banner trong thùng rác
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>

        </div>

        <div class="mt-4">
            {{ $banners->links() }}
        </div>

    </div>
</x-backend.layout>