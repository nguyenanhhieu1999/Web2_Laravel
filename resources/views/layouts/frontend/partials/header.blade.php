<header class="text-white">
    <div class="bg-[#131921] mx-auto px-4 flex items-center gap-4 py-3">

        <!-- Logo -->
        <div class="text-2xl font-bold tracking-wide">
            <a href="{{ route('site.home') }}">
                Fresh<span class="text-green-400">Food</span>
            </a>
        </div>
        
        <!-- Search -->
        <form action="{{ route('site.product.search') }}" method="GET" class="flex flex-1">
            <input 
                type="text" 
                name="key"
                value="{{ request('key') }}"
                placeholder="Tìm kiếm thực phẩm sạch..."
                class="w-full px-4 py-2 text-black rounded-l-md focus:outline-none bg-white"
            >
            <button type="submit" class="bg-green-400 hover:bg-green-500 px-5 rounded-r-md text-black font-semibold transition-colors">
                 <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>

        <!-- Menu Right -->
        <div class="hidden md:flex items-center gap-6 text-sm">

            @if(Auth::check())
            <div class="flex items-center gap-3" x-data="{ openUser: false }">
                <div class="text-right">
                    <p class="text-xs text-gray-400">Xin chào,</p>
                    <p class="font-semibold text-white">{{ Auth::user()->name }}</p>
                </div>
                
                <div class="relative cursor-pointer" @click="openUser = !openUser" @click.away="openUser = false">
                    <img src="{{ asset('storage/users/' . (Auth::user()->image ?? 'default.png')) }}" 
                         class="w-10 h-10 rounded-full object-cover border-2 border-green-400 shadow-sm" 
                         alt="Avatar">
                    
                    <div x-show="openUser" 
                         x-transition
                         class="absolute right-0 mt-2 w-40 bg-white rounded-md shadow-lg py-2 z-50 border border-gray-100"
                         style="display: none;">
                        
                         <a href="{{ route('site.user.profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 border-b">
                            <i class="fa-solid fa-user mr-2 text-green-500"></i> Hồ sơ cá nhân
                        </a>
                        
                        <a href="{{ route('site.user.logout') }}" 
                           class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100 flex items-center gap-2">
                            <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
                        </a>
                    </div>
                </div>
            </div>
            @else
                <div class="hover:underline cursor-pointer">
                    <a href="{{ route('site.user.login') }}">
                        <p class="text-xs">Xin chào, Đăng nhập</p>
                        <p class="font-semibold text-white">Tài khoản</p>
                    </a>
                </div>
            @endif
        
            <div class="hover:underline cursor-pointer">
                <p class="text-xs">Đổi trả</p>
                <p class="font-semibold">& Đơn hàng</p>
            </div>
        
            <div class="relative cursor-pointer">
                <a href="{{ route('site.cart.index') }}">
                    <span class="text-xl">🛒</span>
                </a>
            </div>
        </div>

    </div>

    <!-- Second navbar -->
    <div class="bg-[#ffffff] mx-auto px-4 flex justify-center items-center gap-4 py-3 text-[#414c59] font-semibold border-b border-[#d3d3d3] shadow ">

        <!-- Danh mục AJAX -->
        <div class="relative" x-data="{ open: false }">
            <p @click="open = !open" class="cursor-pointer hover:text-[#1880e8] flex items-center gap-1">
                Danh Mục <i :class="open ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down'"></i>
            </p>

            <ul x-show="open" x-transition class="absolute bg-white shadow-lg mt-2 p-4 space-y-2 w-48 z-50">
                @foreach($categories as $category)
                    <li class="hover:bg-gray-100 rounded px-2 py-1 cursor-pointer"
                        onclick="filterCategory({{ $category->id }})">
                        {{ $category->name }}
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Các menu khác -->
        {{-- <div class="hidden hover:text-[#1880e8] md:block">
            <a href="#"><p>Sản Phẩm Hot</p></a>
        </div> --}}

        <div class="hidden hover:text-[#1880e8] lg:block">
            <a href="#"><p>Bán Chạy<span class="font-[15px] text-[#131921] pl-0.5">&#11206;</span></p></a>
        </div>

        {{-- <div class="hidden hover:text-[#1880e8] md:block">
            <a href="#"><p>Khuyến Mãi<i class="fa-solid fa-tag font-[15px] text-green-400 pl-0.5"></i></p></a>
        </div> --}}

        <div class="hover:text-[#1880e8] border-r border-[#d3d3d3] pr-6 lg:border-0">
            <a href="{{ route('site.contact.index') }}"><p>Liên Hệ</p></a>
        </div>

        <div class="hover:text-[#1880e8] pr-6 lg:border-r lg:border-[#d3d3d3]">
            <a href="{{ route('site.product.index') }}"><p>Tất Cả Sản Phẩm</p></a>
        </div>
    </div>
</header>

<!-- Alpine.js -->
<script src="//unpkg.com/alpinejs" defer></script>

<script>
    function filterCategory(categoryId) {
        fetch(`/ajax/products/category/${categoryId}`)
            .then(response => response.text())
            .then(html => {
                // Chèn nội dung sản phẩm mới vào div chứa sản phẩm
                document.querySelector('#product-body').innerHTML = html;
            })
            .catch(error => console.error('Error:', error));
    }
</script>