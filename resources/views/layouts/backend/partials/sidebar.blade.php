<div class="flex flex-col space-y-2 p-6 border-r min-h-screen overflow-y-auto sticky top-0">

    <!-- DASHBOARD -->
    <p class="uppercase text-lg text-gray-600 tracking-wider font-semibold">Dashboard</p>

    <a href="{{ route('admin.dashboard') }}" 
       class="mb-3 capitalize font-medium hover:text-green-600 transition text-[15px]">
        <i class="fa-solid fa-chart-line mr-2"></i>
        Tổng quan
    </a>

    <!-- SẢN PHẨM -->
    <p class="uppercase text-lg text-gray-600 tracking-wider font-semibold">Sản phẩm</p>

    <a href="{{ route('admin.product.index') }}" 
       class="mb-3 capitalize font-medium hover:text-green-600 transition text-[15px]">
        <i class="fa-solid fa-carrot mr-2"></i>
        Tất cả sản phẩm
    </a>

    <a href="{{ route('admin.cate.index') }}" 
       class="mb-3 capitalize font-medium hover:text-green-600 transition text-[15px]">
        <i class="fa-solid fa-layer-group mr-2"></i>
        Danh mục
    </a>

    <a href="{{ route('admin.brand.index') }}" 
       class="mb-3 capitalize font-medium hover:text-green-600 transition text-[15px]">
        <i class="fa-solid fa-tags mr-2"></i>
        Thương hiệu
    </a>

    <!-- NGƯỜI DÙNG -->
    <p class="uppercase text-lg text-gray-600 tracking-wider font-semibold">Người dùng</p>

    <a href="{{ route('admin.user.index') }}" 
       class="mb-3 capitalize font-medium hover:text-green-600 transition text-[15px]">
        <i class="fa-solid fa-user mr-2"></i>
        Danh sách người dùng
    </a>

    <!-- ĐƠN HÀNG -->
    <p class="uppercase text-lg text-gray-600 tracking-wider font-semibold">Đơn hàng</p>

    <a href="{{ route('admin.order.index') }}" 
       class="mb-3 capitalize font-medium hover:text-green-600 transition text-[15px]">
        <i class="fa-solid fa-cart-shopping mr-2"></i>
        Tất cả đơn hàng
    </a>

    {{-- <a href="{{ route('admin.order.trash') }}" 
       class="mb-3 capitalize font-medium hover:text-green-600 transition text-[15px]">
        <i class="fa-solid fa-trash mr-2"></i>
        Thùng rác
    </a> --}}

    <!-- NỘI DUNG -->
    <p class="uppercase text-lg text-gray-600 tracking-wider font-semibold">Nội dung</p>

    <a href="{{ route('admin.post.index') }}" 
       class="mb-3 capitalize font-medium hover:text-green-600 transition text-[15px]">
        <i class="fa-solid fa-newspaper mr-2"></i>
        Bài viết
    </a>

    <a href="{{ route('admin.topic.index') }}" 
       class="mb-3 capitalize font-medium hover:text-green-600 transition text-[15px]">
        <i class="fa-solid fa-list mr-2"></i>
        Chủ đề
    </a>

    <!-- HỆ THỐNG -->
    <p class="uppercase text-lg text-gray-600 tracking-wider font-semibold">Hệ thống</p>

    <a href="{{ route('admin.banner.index') }}" 
       class="mb-3 capitalize font-medium hover:text-green-600 transition text-[15px]">
        <i class="fa-solid fa-image mr-2"></i>
        Banner
    </a>

    <a href="{{ route('admin.menu.index') }}" 
       class="mb-3 capitalize font-medium hover:text-green-600 transition text-[15px]">
        <i class="fa-solid fa-bars mr-2"></i>
        Menu
    </a>

    <a href="{{ route('admin.contact.index') }}" 
       class="mb-3 capitalize font-medium hover:text-green-600 transition text-[15px]">
        <i class="fa-solid fa-envelope mr-2"></i>
        Liên hệ
    </a>

    {{-- Logout --}}
    <p class="uppercase text-lg text-gray-600 tracking-wider font-semibold mt-6 border-t pt-4">Tài khoản</p>

    @if(Auth::check())
        <div class="flex flex-col space-y-2">
            <div class="flex items-center space-x-3 mb-2 px-2 py-3 bg-gray-50 rounded-lg">
                <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-white font-bold text-xs">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="flex flex-col overflow-hidden">
                    <span class="text-sm font-bold text-gray-800 truncate">{{ Auth::user()->name }}</span>
                    <span class="text-[10px] text-gray-400 italic">Quản trị viên</span>
                </div>
            </div>

            <form action="{{ route('admin.logout') }}" method="POST" id="logout-form">
                @csrf
                <button type="submit" 
                        class="w-full text-left mb-3 capitalize font-medium text-red-500 hover:text-red-700 hover:bg-red-50 p-2 rounded-lg transition text-[15px]">
                    <i class="fa-solid fa-right-from-bracket mr-2"></i>
                    Đăng xuất
                </button>
            </form>
        </div>
    @endif

</div>