<div class="flex justify-between items-center mb-4 gap-2 flex-wrap">

    <form method="GET" class="flex gap-2 flex-wrap">

        <!-- STATUS -->
        <select name="status" class="border px-3 py-2 rounded">
            <option value="">Tất cả</option>
            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>ON</option>
            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>OFF</option>
        </select>

        <!-- POSITION -->
        <input type="text" name="position"
               value="{{ request('position') }}"
               placeholder="Vị trí..."
               class="border px-3 py-2 rounded">

        <!-- NAME -->
        <input type="text" name="name"
               value="{{ request('name') }}"
               placeholder="Tên banner..."
               class="border px-3 py-2 rounded">

        <button class="bg-gray-600 text-white px-4 py-2 rounded">
            Lọc
        </button>

        <a href="{{ route('admin.banner.index') }}"
           class="bg-gray-300 px-4 py-2 rounded">
            Reset
        </a>

    </form>

    <a href="{{ route('admin.banner.trash') }}"
       class="bg-red-500 text-white px-4 py-2 rounded">
        Thùng rác
    </a>

</div>