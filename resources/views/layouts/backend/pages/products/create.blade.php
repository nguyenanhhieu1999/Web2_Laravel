<div class="col-span-4">
    <div class="bg-white p-5 rounded-xl shadow h-full">

        <!-- TITLE -->
        <h2 class="font-semibold mb-5 text-lg border-b pb-2">
            {{ isset($product) ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm' }}
        </h2>

        <!-- FORM -->
        <form action="{{ isset($product) ? route('admin.product.update', $product->id) : route('admin.product.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-4">

            @csrf
            @if(isset($product))
                @method('PUT')
            @endif

            <!-- NAME -->
            <div>
                <label class="block text-sm font-medium mb-1">Tên sản phẩm</label>
                <input type="text" name="name"
                    value="{{ old('name', $product->name ?? '') }}"
                    class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-500">

                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- CATEGORY -->
            <div>
                <label class="block text-sm font-medium mb-1">Danh mục</label>
                <select name="category_id"
                    class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-500">

                    <option value="">-- Chọn danh mục --</option>

                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach

                </select>

                @error('category_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- BRAND -->
            <div>
                <label class="block text-sm font-medium mb-1">Thương hiệu</label>
                <select name="brand_id"
                    class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-500">

                    <option value="">-- Chọn brand --</option>

                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}"
                            {{ old('brand_id', $product->brand_id ?? '') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach

                </select>

                @error('brand_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- PRICE BUY -->
            <div>
                <label class="block text-sm font-medium mb-1">Giá nhập</label>
                <input type="number" name="price_buy"
                    value="{{ old('price_buy', $product->price_buy ?? '') }}"
                    class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-500">

                @error('price_buy')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- PRICE SALE -->
            <div>
                <label class="block text-sm font-medium mb-1">
                    Giá khuyến mãi
                </label>

                <input type="number" name="price_sale"
                    value="{{ old('price_sale', $product->price_sale ?? '') }}"
                    class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-500">

                <small class="text-gray-400">
                    Giá khuyến mãi phải <b>nhỏ hơn giá nhập</b> để được áp dụng
                </small>

                @error('price_sale')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- QTY -->
            <div>
                <label class="block text-sm font-medium mb-1">Số lượng</label>
                <input type="number" name="qty"
                    value="{{ old('qty', $product->qty ?? '') }}"
                    class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-500">

                @error('qty')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- IMAGE -->
            <div>
                <label class="block text-sm font-medium mb-1">Hình ảnh</label>
                <input type="file" name="image"
                    class="w-full border rounded px-3 py-2 bg-white">

                @if(isset($product) && $product->image)
                    <img src="{{ asset('storage/products/'.$product->image) }}"
                         class="mt-2 w-20 rounded shadow">
                @endif

                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- DESCRIPTION -->
            <div>
                <label class="block text-sm font-medium mb-1">Mô tả</label>
                <textarea name="description"
                    class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-500"
                    rows="2">{{ old('description', $product->description ?? '') }}</textarea>
            </div>

            <!-- DETAIL -->
            <div>
                <label class="block text-sm font-medium mb-1">Chi tiết</label>
                <textarea name="detail"
                    class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-500"
                    rows="3">{{ old('detail', $product->detail ?? '') }}</textarea>
            </div>

            <!-- STATUS -->
            <div>
                <label class="block text-sm font-medium mb-1">Trạng thái</label>
                <select name="status"
                    class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-500">

                    <option value="1" {{ old('status', $product->status ?? '') == 1 ? 'selected' : '' }}>
                        Hiển thị
                    </option>

                    <option value="0" {{ old('status', $product->status ?? '') == 0 ? 'selected' : '' }}>
                        Ẩn
                    </option>
                </select>

                @error('status')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- BUTTON -->
            <div class="pt-2 flex gap-2">
                <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded font-medium transition">
                    {{ isset($product) ? 'Cập nhật' : 'Thêm sản phẩm' }}
                </button>

                @if(isset($product))
                    <a href="{{ route('admin.product.index') }}"
                       class="w-full text-center bg-gray-400 hover:bg-gray-500 text-white py-2 rounded">
                        Hủy
                    </a>
                @endif
            </div>

        </form>
    </div>
</div>