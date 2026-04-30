<header class="bg-[#131921] text-white shadow">

    <div class="flex items-center justify-between px-6 py-3">

        <!-- LEFT: LOGO -->
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" 
               class="text-2xl font-bold tracking-wide">
                Fresh<span class="text-orange-400">Food</span>
            </a>
        </div>

        {{-- <!-- CENTER: SEARCH -->
        <div class="hidden md:flex flex-1 mx-6">
            <input type="text" placeholder="Tìm sản phẩm, danh mục..."
                class="w-full px-4 py-2 rounded-l bg-white text-black outline-none">

            <button class="bg-orange-400 px-4 rounded-r">
                <i class="fa-solid fa-search text-white"></i>
            </button>
        </div> --}}

        <!-- RIGHT: ACTION -->
        <div class="flex items-center gap-6 text-sm">

            <!-- Notification -->
            <div class="relative cursor-pointer hover:text-orange-400">
                <i class="fa-solid fa-bell text-xl"></i>

                <!-- Badge -->
                <span class="absolute -top-2 -right-2 bg-red-500 text-xs px-1 rounded-full">
                    3
                </span>
            </div>

            <!-- User -->
            <div class="flex items-center gap-2 cursor-pointer hover:text-orange-400">
                <i class="fa-solid fa-user text-xl"></i>
                <span class="hidden md:block">Admin</span>
            </div>

            {{-- <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="hover:text-orange-400">
                    <i class="fa-solid fa-right-from-bracket text-xl"></i>
                </button>
            </form> --}}

        </div>

    </div>

</header>