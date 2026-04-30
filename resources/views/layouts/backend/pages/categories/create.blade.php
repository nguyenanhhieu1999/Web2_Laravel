<div class="col-span-4">
    <div class="bg-white p-5 rounded-lg shadow h-full">

        <h2 class="font-semibold mb-5 text-lg border-b pb-2">
            {{ isset($cate) ? 'Cập nhật danh mục' : 'Thêm danh mục' }}
        </h2>

        {{-- FORM --}}
        <form action="{{ isset($cate) ? route('admin.cate.update', $cate->id) : route('admin.cate.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-4">

            @csrf
            @if(isset($cate))
                @method('PUT')
            @endif

            <!-- NAME -->
            <div>
                <label class="block text-sm font-medium mb-1">Tên danh mục</label>
                <input type="text" name="name"
                    value="{{ old('name', $cate->name ?? '') }}"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">

                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- PARENT -->
            <div>
                <label class="block text-sm font-medium mb-1">Danh mục cha</label>
                <select name="parent_id"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="">-- None --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('parent_id', $cate->parent_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- IMAGE -->
            {{-- <div>
                <label class="block text-sm font-medium mb-1">Hình ảnh</label>
                <input type="file" name="image"
                    class="w-full border rounded px-3 py-2 bg-white"> --}}

                {{-- HIỂN THỊ ẢNH CŨ --}}
                {{-- @if(isset($cate) && $cate->image)
                    <img src="{{ asset('storage/categorys/'.$cate->image) }}"
                         class="mt-2 w-20 rounded">
                @endif
            </div> --}}

            <!-- DESCRIPTION -->
            <div>
                <label class="block text-sm font-medium mb-1">Mô tả</label>
                <textarea name="description"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                    rows="3">{{ old('description', $cate->description ?? '') }}</textarea>
            </div>

            <!-- STATUS -->
            <div>
                <label class="block text-sm font-medium mb-1">Trạng thái</label>
                <select name="status"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="1" {{ old('status', $cate->status ?? '') == 1 ? 'selected' : '' }}>Hiển thị</option>
                    <option value="0" {{ old('status', $cate->status ?? '') == 0 ? 'selected' : '' }}>Ẩn</option>
                </select>
            </div>

            <!-- BUTTON -->
            <div class="pt-2 flex gap-2">
                <button
                    class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded font-medium transition">
                    {{ isset($cate) ? 'Cập nhật' : 'Lưu danh mục' }}
                </button>

                {{-- NÚT HỦY --}}
                @if(isset($cate))
                <a href="{{ route('admin.cate.index') }}"
                   class="w-full text-center bg-gray-400 hover:bg-gray-500 text-white py-2 rounded">
                    Hủy
                </a>
                @endif
            </div>

        </form>
    </div>
</div>