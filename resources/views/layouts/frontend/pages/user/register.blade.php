<x-frontend.layout>
    <x-slot:title>Đăng ký tài khoản - FreshFood</x-slot:title>

    <main class="flex items-center justify-center min-h-[80vh] bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-lg border border-gray-200">
            
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-[#0f1111]">
                    Tạo tài khoản mới
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Trở thành thành viên của <span class="font-bold text-orange-500">FreshFood</span> ngay hôm nay
                </p>
            </div>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 text-sm">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="mt-8 space-y-4" action="{{ route('site.user.doregister') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-700 mb-1 ml-1">Họ và tên</label>
                        <input id="name" name="name" type="text" required value="{{ old('name') }}"
                            class="appearance-none rounded-lg relative block w-full px-3 py-2.5 border border-gray-300 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-orange-500 focus:border-orange-500 sm:text-sm" 
                            placeholder="Nguyễn Văn A">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="username" class="block text-sm font-bold text-gray-700 mb-1 ml-1">Tên đăng nhập</label>
                            <input id="username" name="username" type="text" required value="{{ old('username') }}"
                                class="appearance-none rounded-lg relative block w-full px-3 py-2.5 border border-gray-300 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-orange-500 focus:border-orange-500 sm:text-sm" 
                                placeholder="user123">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-bold text-gray-700 mb-1 ml-1">Số điện thoại</label>
                            <input id="phone" name="phone" type="text" required value="{{ old('phone') }}"
                                class="appearance-none rounded-lg relative block w-full px-3 py-2.5 border border-gray-300 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-orange-500 focus:border-orange-500 sm:text-sm" 
                                placeholder="09xx...">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-700 mb-1 ml-1">Địa chỉ Email</label>
                        <input id="email" name="email" type="email" required value="{{ old('email') }}"
                            class="appearance-none rounded-lg relative block w-full px-3 py-2.5 border border-gray-300 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-orange-500 focus:border-orange-500 sm:text-sm" 
                            placeholder="example@mail.com">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-bold text-gray-700 mb-1 ml-1">Mật khẩu</label>
                        <input id="password" name="password" type="password" required 
                            class="appearance-none rounded-lg relative block w-full px-3 py-2.5 border border-gray-300 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-orange-500 focus:border-orange-500 sm:text-sm" 
                            placeholder="••••••••">
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-bold text-gray-700 mb-1 ml-1">Địa chỉ</label>
                        <textarea id="address" name="address" rows="2"
                            class="appearance-none rounded-lg relative block w-full px-3 py-2.5 border border-gray-300 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-orange-500 focus:border-orange-500 sm:text-sm" 
                            placeholder="Số nhà, tên đường, quận/huyện...">{{ old('address') }}</textarea>
                    </div>

                    <div>
                        <label for="image" class="block text-sm font-bold text-gray-700 mb-1 ml-1">Ảnh đại diện</label>
                        <input id="image" name="image" type="file" 
                            class="appearance-none rounded-lg relative block w-full px-3 py-2 border border-gray-300 text-gray-900 focus:outline-none focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3 text-white bg-orange-500 hover:bg-orange-600 rounded-lg font-bold shadow-md transition-all active:scale-95">
                        Đăng ký tài khoản
                    </button>
                </div>
            </form>

            <div class="text-center mt-8 pt-6 border-t border-gray-100">
                <p class="text-sm text-gray-600">
                    Đã có tài khoản? 
                    <a href="{{ route('site.user.login') }}" class="font-bold text-blue-600 hover:text-blue-500 transition-colors">Đăng nhập ngay</a>
                </p>
            </div>
        </div>
    </main>
</x-frontend.layout>