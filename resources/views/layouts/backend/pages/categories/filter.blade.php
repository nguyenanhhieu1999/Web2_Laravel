<div class="flex justify-between items-center mb-4">

    <!-- FILTER -->
    <form method="GET" class="flex gap-2">

        <select name="status" class="border px-3 py-2 rounded">
            <option value="">Tất cả trạng thái</option>
            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                Hiển thị
            </option>
            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                Ẩn
            </option>
        </select>

        <input type="text" name="name" value="{{ request('name') }}"
            placeholder="Nhập tên..."
            class="border px-3 py-2 rounded">

        <button class="bg-gray-600 text-white px-4 py-2 rounded">
            Lọc
        </button>
    </form>

    <!-- ACTION BUTTON -->
    <div class="flex gap-2">

        <a href="{{ route('admin.cate.trash') }}"
            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
            Thùng rác
        </a>
    </div>

</div>