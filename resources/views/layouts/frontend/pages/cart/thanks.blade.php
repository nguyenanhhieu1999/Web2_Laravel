<x-frontend.layout>
    <x-slot:title>Đặt hàng thành công</x-slot:title>
    
    <div class="py-20 text-center">
        <div class="mb-6">
            <i class="fa-solid fa-circle-check text-green-500 text-7xl"></i>
        </div>
        <h1 class="text-4xl font-bold text-gray-800 mb-4">CẢM ƠN BẠN ĐÃ ĐẶT HÀNG!</h1>
        <p class="text-gray-600 mb-8 text-lg">Đơn hàng của bạn đã được tiếp nhận và đang trong quá trình xử lý.</p>
        
        <div class="flex justify-center gap-4">
            <a href="{{ route('site.home') }}" 
               class="bg-green-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-green-700 transition">
                Về trang chủ
            </a>
            <a href="{{ route('site.product.index') }}" 
               class="border border-green-600 text-green-600 px-8 py-3 rounded-lg font-bold hover:bg-green-50 transition">
                Tiếp tục mua sắm
            </a>
        </div>
    </div>
</x-frontend.layout>