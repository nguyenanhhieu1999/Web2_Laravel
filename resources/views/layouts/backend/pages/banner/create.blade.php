<div class="bg-white p-5 rounded-xl shadow h-full">

    <h2 class="font-semibold mb-5 text-lg border-b pb-2">
        {{ isset($banner) ? 'Cập nhật banner' : 'Thêm banner' }}
    </h2>

    <form action="{{ isset($banner) ? route('admin.banner.update', $banner->id) : route('admin.banner.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-4">

        @csrf
        @if(isset($banner))
            @method('PUT')
        @endif

        <!-- NAME -->
        <div>
            <label class="text-sm">Tên banner</label>
            <input type="text" name="name"
                   value="{{ old('name', $banner->name ?? '') }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        <!-- LINK -->
        <div>
            <label class="text-sm">Link</label>
            <input type="text" name="link"
                   value="{{ old('link', $banner->link ?? '') }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        <!-- POSITION -->
        <div>
            <label class="text-sm">Vị trí</label>
            <input type="text" name="position"
                   value="{{ old('position', $banner->position ?? '') }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        {{-- <div>
            <label class="text-sm">Thứ tự</label>
            <input type="number" name="sort_order"
                   value="{{ old('sort_order', $banner->sort_order ?? 1) }}"
                   class="w-full border rounded px-3 py-2">
        </div> --}}

        <!-- IMAGE -->
        <div>
            <label class="text-sm">Hình ảnh</label>
            <input type="file" name="image" class="w-full border p-2">

            @if(isset($banner) && $banner->image)
                <img src="{{ asset('storage/banners/'.$banner->image) }}"
                     class="w-20 mt-2 rounded">
            @endif
        </div>

        <!-- DESCRIPTION -->
        <div>
            <label class="text-sm">Mô tả</label>
            <textarea name="description"
                      class="w-full border rounded px-3 py-2">{{ old('description', $banner->description ?? '') }}</textarea>
        </div>

        <!-- STATUS -->
        <div>
            @php
                $status = old('status', $banner->status ?? 1);
            @endphp

            <select name="status" class="w-full border px-3 py-2 rounded">
                <option value="1" {{ (string)$status === '1' ? 'selected' : '' }}>
                    Hiển thị
                </option>

                <option value="0" {{ (string)$status === '0' ? 'selected' : '' }}>
                    Ẩn
                </option>
            </select>
        </div>

        <!-- BUTTON -->
        <button class="w-full bg-green-600 text-white py-2 rounded">
            {{ isset($banner) ? 'Cập nhật' : 'Thêm banner' }}
        </button>

        @if(isset($banner))
            <a href="{{ route('admin.banner.index') }}"
               class="block text-center mt-2 bg-gray-400 text-white py-2 rounded">
                Hủy
            </a>
        @endif

    </form>
</div>