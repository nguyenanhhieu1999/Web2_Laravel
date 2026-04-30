<div class="bg-white p-5 rounded-xl shadow h-full">

    <!-- TITLE -->
    <h2 class="font-semibold mb-5 text-lg border-b pb-2">
        {{ isset($brand) ? 'Cập nhật thương hiệu' : 'Thêm thương hiệu' }}
    </h2>

    <!-- FORM -->
    <form method="POST"
          action="{{ isset($brand) ? route('admin.brand.update',$brand->id) : route('admin.brand.store') }}"
          enctype="multipart/form-data"
          class="space-y-4">

        @csrf
        @if(isset($brand)) @method('PUT') @endif

        <!-- NAME -->
        <div>
            <label class="block text-sm font-medium mb-1">Tên thương hiệu</label>
            <input type="text" name="name"
                   value="{{ old('name', $brand->name ?? '') }}"
                   placeholder="Nhập tên thương hiệu..."
                   class="w-full border rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none">

            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- IMAGE -->
        <div>
            <label class="block text-sm font-medium mb-1">Hình ảnh</label>
            <input type="file" name="image"
                   class="w-full border rounded-md px-3 py-2 bg-white">

            @if(isset($brand) && $brand->image)
                <img src="{{ asset('storage/brands/'.$brand->image) }}"
                     class="mt-2 w-20 h-20 object-cover rounded shadow">
            @endif

            @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- DESCRIPTION -->
        <div>
            <label class="block text-sm font-medium mb-1">Mô tả</label>
            <textarea name="description"
                      rows="3"
                      placeholder="Nhập mô tả..."
                      class="w-full border rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none">{{ old('description', $brand->description ?? '') }}</textarea>

            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- STATUS -->
        <div>
            <label class="block text-sm font-medium mb-1">Trạng thái</label>
            <select name="status"
                    class="w-full border rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none">

                <option value="1" {{ old('status', $brand->status ?? '') == 1 ? 'selected' : '' }}>
                    Hiển thị
                </option>

                <option value="0" {{ old('status', $brand->status ?? '') == 0 ? 'selected' : '' }}>
                    Ẩn
                </option>

            </select>

            @error('status')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- BUTTON -->
        <div class="pt-2 flex gap-2">
            <button
                class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-md font-medium transition">
                {{ isset($brand) ? 'Cập nhật' : 'Thêm thương hiệu' }}
            </button>

            @if(isset($brand))
                <a href="{{ route('admin.brand.index') }}"
                   class="w-full text-center bg-gray-400 hover:bg-gray-500 text-white py-2 rounded-md">
                    Hủy
                </a>
            @endif
        </div>

    </form>

</div>