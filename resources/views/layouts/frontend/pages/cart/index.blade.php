<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<x-frontend.layout>
    <x-slot:title>Giỏ Hàng & Thanh Toán</x-slot:title>

    <main class="text-[#0f1111] mt-8 mb-16 w-[95%] mx-auto">
        <form action="{{ route('site.cart.checkout') }}" method="POST" id="checkout-form">
            @csrf
            <div class="flex flex-col lg:flex-row gap-8">
                
                <div class="lg:w-2/3 space-y-8">
                    
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
                            <i class="fa-solid fa-cart-shopping text-green-600"></i>
                            Giỏ hàng của bạn
                        </h2>

                        <div class="hidden md:grid grid-cols-12 gap-4 pb-4 border-b text-sm font-semibold text-gray-500 uppercase">
                            <div class="col-span-6">Sản phẩm</div>
                            <div class="col-span-2 text-center">Giá</div>
                            <div class="col-span-2 text-center">Số lượng</div>
                            <div class="col-span-2 text-right">Thành tiền</div>
                        </div>

                        <div class="divide-y divide-gray-100">
                            @forelse($cart as $id => $details)
                            <div class="grid grid-cols-12 gap-4 py-6 items-center cart-item-row" data-id="{{ $id }}">
                                <div class="col-span-12 md:col-span-6 flex items-center gap-4">
                                    <img src="{{ asset('storage/products/' . $details['image']) }}" 
                                         class="w-20 h-20 object-cover rounded-lg border">
                                    <div>
                                        <p class="font-bold text-lg leading-tight">{{ $details['name'] }}</p>
                                        <p class="text-gray-400 text-xs mt-1">Mã sản phẩm: #{{ $id }}</p>
                                        <button type="button" class="text-red-500 text-sm mt-2 hover:underline btn-remove-cart">
                                            <i class="fa-solid fa-trash-can mr-1"></i> Xóa sản phẩm
                                        </button>
                                    </div>
                                </div>

                                <div class="col-span-4 md:col-span-2 text-center">
                                    <span class="price-val font-medium" data-price="{{ $details['price'] }}">
                                        {{ number_format($details['price']) }}
                                    </span><span class="text-xs">đ</span>
                                </div>

                                <div class="col-span-4 md:col-span-2 flex justify-center">
                                    <input type="number" value="{{ $details['quantity'] }}" min="1" 
                                           class="w-16 h-10 text-center border rounded-lg focus:ring-2 focus:ring-green-500 update-cart-qty">
                                </div>

                                <div class="col-span-4 md:col-span-2 text-right font-bold text-green-600 subtotal">
                                    {{ number_format($details['price'] * $details['quantity']) }} vnđ
                                </div>
                            </div>
                            @empty
                            <div class="py-20 text-center">
                                <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png" class="w-32 mx-auto mb-4 opacity-20">
                                <p class="text-gray-500">Giỏ hàng của bạn đang trống.</p>
                                <a href="{{ route('site.product.index') }}" class="inline-block mt-4 text-green-600 font-bold border border-green-600 px-6 py-2 rounded-full hover:bg-green-50 transition">Mua sắm ngay</a>
                            </div>
                            @endforelse
                        </div>
                    </div>

                    @if(count($cart) > 0)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
                            <i class="fa-solid fa-location-dot text-orange-500"></i>
                            Thông tin nhận hàng
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700">Họ và tên người nhận</label>
                                <input type="text" name="name" value="{{ Auth::user()->name }}" required
                                       class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 bg-gray-50">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700">Số điện thoại</label>
                                <input type="text" name="phone" value="{{ Auth::user()->phone }}" required
                                       class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 bg-gray-50">
                            </div>
                            <div class="col-span-1 md:col-span-2 space-y-2">
                                <label class="text-sm font-bold text-gray-700">Địa chỉ chi tiết</label>
                                <input type="text" name="address" value="{{ Auth::user()->address }}" required
                                       class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 bg-gray-50">
                            </div>
                            <div class="col-span-1 md:col-span-2 space-y-2">
                                <label class="text-sm font-bold text-gray-700">Ghi chú cho đơn hàng</label>
                                <textarea name="note" rows="3" placeholder="Ví dụ: Giao hàng giờ hành chính..."
                                          class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 bg-gray-50"></textarea>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                @if(count($cart) > 0)
                <div class="lg:w-1/3">
                    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 sticky top-6">
                        <h3 class="text-xl font-bold mb-6 border-b pb-4">Tóm tắt đơn hàng</h3>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Tạm tính</span>
                                <span class="font-medium text-black"><span id="total-amount">{{ number_format($total) }}</span> vnđ</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Phí vận chuyển</span>
                                <span class="text-green-600 font-medium">Miễn phí</span>
                            </div>
                            <div class="border-t pt-4 flex justify-between">
                                <span class="text-lg font-bold text-gray-800">Tổng cộng</span>
                                <span class="text-2xl font-black text-orange-600 total-display">{{ number_format($total) }} vnđ</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-black py-4 rounded-xl shadow-orange-200 shadow-lg transform transition active:scale-95 flex items-center justify-center gap-3 text-lg">
                            <i class="fa-solid fa-shield-check"></i>
                            XÁC NHẬN ĐẶT HÀNG
                        </button>

                        <div class="mt-6 space-y-3">
                            <p class="text-xs text-gray-400 text-center italic">
                                * Kiểm tra lại thông tin trước khi nhấn đặt hàng.
                            </p>
                            <div class="flex justify-center gap-4 grayscale opacity-50">
                                <i class="fa-brands fa-cc-visa text-2xl"></i>
                                <i class="fa-brands fa-cc-mastercard text-2xl"></i>
                                <i class="fa-solid fa-money-bill-transfer text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </form>
    </main>

    <script>
        $(document).ready(function() {
            function updateCartTotal() {
                let grandTotal = 0;
                $(".subtotal").each(function() {
                    let val = $(this).text().replace(/[^0-9]/g, '');
                    if (val) grandTotal += parseInt(val);
                });
                
                let formatted = grandTotal.toLocaleString();
                $("#total-amount").text(formatted); 
                $(".total-display").text(formatted + " vnđ"); 
            }

            $(".update-cart-qty").on('change keyup click', function () {
                let row = $(this).closest('.cart-item-row');
                let id = row.data("id");
                let quantity = parseInt($(this).val());
                let price = parseFloat(row.find(".price-val").data("price"));

                if (isNaN(quantity) || quantity < 1) {
                    quantity = 1;
                    $(this).val(1);
                }

                let subtotal = quantity * price;
                row.find(".subtotal").text(subtotal.toLocaleString() + " vnđ");
                updateCartTotal();

                $.ajax({
                    url: '{{ route("site.cart.update") }}',
                    method: "PATCH",
                    data: {
                        _token: '{{ csrf_token() }}', 
                        id: id, 
                        quantity: quantity
                    }
                });
            });

            $(document).on('click', ".btn-remove-cart", function (e) {
                e.preventDefault();
                let row = $(this).closest('.cart-item-row');
                let id = row.data("id");

                if(confirm("Bạn muốn xóa sản phẩm này?")) {
                    $.ajax({
                        url: '{{ route("site.cart.remove") }}',
                        method: "DELETE",
                        data: {
                            _token: '{{ csrf_token() }}', 
                            id: id
                        },
                        success: function () {
                            row.fadeOut(300, function() {
                                $(this).remove();
                                updateCartTotal();
                                if($(".cart-item-row").length == 0) location.reload();
                            });
                        }
                    });
                }
            });
        });
    </script>
</x-frontend.layout>