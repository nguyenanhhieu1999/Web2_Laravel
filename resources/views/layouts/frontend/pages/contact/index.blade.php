<x-frontend.layout>
    <x-slot:title>Liên hệ</x-slot:title>
    <div class="bg-gray-200 min-h-screen py-6">

        <div class="w-[80%] mx-auto">

            <!-- Header thông tin -->
            <div class="bg-white rounded-xl py-6 px-6 mb-6 shadow">
                <p class="text-3xl font-semibold">
                    Đội chăm sóc khách hàng FreshFood
                </p>
                <p class="mt-3 text-gray-700">
                    Chúng tôi muốn lắng nghe câu hỏi và ý kiến đóng góp từ bạn. Hãy phản hồi cho FreshFood biết vấn đề của bạn nhé! Chúng tôi sẽ liên hệ lại bạn trong vòng 24h.
                </p>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 relative">
                    <strong class="font-bold">Thành công!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Form liên hệ -->
            <div class="bg-white rounded-xl p-6 shadow">
                <form action="{{ route('site.contact.store') }}" method="POST">
                    @csrf

                    <!-- Vai trò -->
                    <label class="font-semibold">Bạn cần hỗ trợ với vai trò:</label>
                    <select name="role" class="border w-full px-4 py-3 mb-6 rounded">
                        <option value="buyer">Người mua</option>
                        <option value="seller">Người bán</option>
                    </select>

                    <!-- Email -->
                    <label class="font-semibold">Email</label>
                    <p class="text-sm text-gray-500 mb-1">Vui lòng cung cấp email đã xác minh của bạn</p>
                    <input type="email" name="email" class="border w-full px-4 py-3 mb-6 rounded" required>

                    <!-- Xác nhận Email -->
                    <label class="font-semibold">Xác nhận Email</label>
                    <input type="email" name="email_confirmation" class="border w-full px-4 py-3 mb-6 rounded" required>

                    <!-- Vấn đề -->
                    <label class="font-semibold">Bạn thắc mắc về vấn đề nào?</label>
                    <select name="issue" class="border w-full px-4 py-3 mb-6 rounded">
                        <option value="shipping">Vận chuyển</option>
                        <option value="returns">Trả hàng & hoàn tiền</option>
                        <option value="payment">Thanh toán</option>
                        <option value="other">Khác</option>
                    </select>

                    <!-- Nội dung phản hồi -->
                    <label class="font-semibold">Nội dung phản hồi</label>
                    <p class="text-sm text-gray-500 mb-1">Điền thêm thông tin chi tiết về thắc mắc/ vấn đề của bạn</p>
                    <textarea name="content" class="border w-full px-4 py-3 rounded mb-4" rows="4" placeholder="Nhập giá trị ở đây..." required></textarea>

                    <!-- Đồng ý -->
                    <div class="flex items-center mb-4">
                        <input type="checkbox" name="agree" class="mr-2" required>
                        <span>Bằng việc nhấn "Gửi", tôi đồng ý cho FreshFood thu thập và xử lý dữ liệu cá nhân theo Chính sách bảo mật.</span>
                    </div>

                    <!-- Submit -->
                    <x-ui.btn type="submit" content="Gửi"/>

                </form>
            </div>

        </div>

    </div>
</x-frontend.layout>