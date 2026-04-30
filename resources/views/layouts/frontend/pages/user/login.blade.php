<x-frontend.layout>
    <x-slot:title>Đăng nhập - FreshFood</x-slot:title>

    <main class="flex items-center justify-center min-h-[70vh] bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-lg border border-gray-200">
            
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-[#0f1111]">
                    Đăng nhập tài khoản
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Chào mừng bạn quay trở lại với <span class="font-bold text-orange-500">FreshFood</span>
                </p>
            </div>

            <form class="mt-8 space-y-6" action="{{ route('site.user.dologin') }}" method="POST">
                @csrf
            
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 text-sm">
                        {{ session('error') }}
                    </div>
                @endif
            
                <div class="rounded-md shadow-sm -space-y-px">
                    <div class="mb-4">
                        <label for="username" class="block text-sm font-bold text-gray-700 mb-1 ml-1">Email hoặc Tên đăng nhập</label>
                        <input id="username" name="username" type="text" required value="{{ old('username') }}"
                            class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-orange-500 focus:border-orange-500 sm:text-sm transition-all" 
                            placeholder="example@mail.com hoặc user123">
                    </div>
            
                    <div class="mb-2">
                        <div class="flex justify-between items-center mb-1">
                            <label for="password" class="block text-sm font-bold text-gray-700 ml-1">Mật khẩu</label>
                            <a href="#" class="text-xs text-blue-600 hover:underline">Quên mật khẩu?</a>
                        </div>
                        <input id="password" name="password" type="password" required 
                            class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-orange-500 focus:border-orange-500 sm:text-sm transition-all" 
                            placeholder="••••••••">
                    </div>
                </div>
            
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" 
                        class="h-4 w-4 text-orange-500 focus:ring-orange-400 border-gray-300 rounded cursor-pointer">
                    <label for="remember" class="ml-2 block text-sm text-gray-900 cursor-pointer">
                        Ghi nhớ đăng nhập
                    </label>
                </div>
            
                <div>
                    <button type="submit" class="w-full py-3 text-white bg-orange-500 hover:bg-orange-600 rounded-lg font-bold shadow-md transition-all active:scale-95">
                        Đăng nhập ngay
                    </button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">Hoặc tiếp tục với</span>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-3">
                    <a href="#" class="w-full inline-flex justify-center py-2 px-4 border border-gray-300 rounded-lg shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        <i class="fa-brands fa-google text-red-500 mr-2 text-lg"></i> Google
                    </a>
                    <a href="#" class="w-full inline-flex justify-center py-2 px-4 border border-gray-300 rounded-lg shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        <i class="fa-brands fa-facebook text-blue-600 mr-2 text-lg"></i> Facebook
                    </a>
                </div>
            </div>

            <div class="text-center mt-8 pt-6 border-t border-gray-100">
                <p class="text-sm text-gray-600">
                    Bạn chưa có tài khoản? 
                    <a href="{{ route('site.user.register') }}" class="font-bold text-blue-600 hover:text-blue-500 transition-colors">Tham gia ngay</a>
                </p>
            </div>
        </div>
    </main>
</x-frontend.layout>