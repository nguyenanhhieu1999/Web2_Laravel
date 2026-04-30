<div class="flex flex-wrap justify-between items-center gap-3 mb-4">

    <!-- FILTER -->
    <form method="GET" class="flex flex-wrap gap-2">

        <!-- STATUS -->
        <select name="status" class="border px-3 py-2 rounded">
            <option value="">Tất cả trạng thái</option>
            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                Hiển thị
            </option>
            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                Ẩn
            </option>
        </select>

        <!-- CATEGORY -->
        <select name="category_id" class="border px-3 py-2 rounded">
            <option value="">Tất cả danh mục</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}"
                    {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        <!-- BRAND -->
        <select name="brand_id" class="border px-3 py-2 rounded">
            <option value="">Tất cả thương hiệu</option>
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}"
                    {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                    {{ $brand->name }}
                </option>
            @endforeach
        </select>

        <!-- SEARCH NAME -->
        <input type="text" name="name" value="{{ request('name') }}"
            placeholder="Nhập tên sản phẩm..."
            class="border px-3 py-2 rounded">

        <!-- SUBMIT -->
        <button class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
            Lọc
        </button>

        <!-- RESET -->
        <a href="{{ route('admin.product.index') }}"
           class="bg-gray-300 hover:bg-gray-400 px-4 py-2 rounded">
            Reset
        </a>
    </form>

    <!-- ACTION BUTTON -->
    <div class="flex gap-2">
        <a href="{{ route('admin.product.trash') }}"
            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
            Thùng rác
        </a>
    </div>

</div>