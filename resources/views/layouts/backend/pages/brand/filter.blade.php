<div class="flex flex-wrap justify-between items-center gap-3 mb-4">

    <!-- FILTER -->
    <form method="GET" class="flex flex-wrap gap-2">

        <!-- SEARCH -->
        <input type="text" name="name" value="{{ request('name') }}"
            placeholder="Nhập tên thương hiệu..."
            class="border px-3 py-2 rounded-md text-sm focus:ring-2 focus:ring-blue-500 outline-none">

        <!-- STATUS -->
        <select name="status"
            class="border px-3 py-2 rounded-md text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            <option value="">Tất cả trạng thái</option>
            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                Hiển thị
            </option>
            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                Ẩn
            </option>
        </select>

        <!-- SUBMIT -->
        <button
            class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm transition">
            Lọc
        </button>

        <!-- RESET -->
        <a href="{{ route('admin.brand.index') }}"
           class="bg-gray-300 hover:bg-gray-400 px-4 py-2 rounded-md text-sm transition">
            Reset
        </a>

    </form>

    <!-- ACTION -->
    <div class="flex gap-2">
        <a href="{{ route('admin.brand.trash') }}"
           class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md text-sm transition shadow-sm">
            Thùng rác
        </a>
    </div>

</div>