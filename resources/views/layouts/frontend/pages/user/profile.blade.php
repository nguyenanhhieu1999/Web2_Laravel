<x-frontend.layout>
    <x-slot:title>Hồ sơ cá nhân - FreshFood</x-slot:title>

    <main class="bg-gray-50 py-12" x-data="{ editMode: false }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
                
                <div class="relative h-32 bg-gradient-to-r from-green-400 to-green-600">
                    <div class="absolute -bottom-12 left-8">
                        <div class="relative">
                            <img src="{{ asset('storage/users/' . (Auth::user()->image ?? 'default.png')) }}" 
                                class="w-24 h-24 rounded-2xl object-cover border-4 border-white shadow-md bg-white" 
                                alt="Avatar">
                            <label x-show="editMode" class="absolute -bottom-2 -right-2 bg-orange-500 text-white p-2 rounded-full cursor-pointer hover:bg-orange-600 shadow-lg transition-all">
                                <i class="fa-solid fa-camera text-xs"></i>
                                <input type="file" form="updateProfileForm" name="image" class="hidden">
                            </label>
                        </div>
                    </div>
                </div>

                <div class="pt-16 pb-8 px-8">
                    <div class="flex justify-between items-start">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ Auth::user()->name }}</h1>
                            <p class="text-sm text-gray-500">Thành viên từ {{ Auth::user()->created_at->format('d/m/Y') }}</p>
                        </div>
                        <button @click="editMode = !editMode" 
                                :class="editMode ? 'bg-gray-100 text-gray-600' : 'bg-orange-500 text-white shadow-orange-200'"
                                class="px-6 py-2 rounded-lg font-bold transition-all shadow-lg active:scale-95 flex items-center gap-2">
                            <i :class="editMode ? 'fa-solid fa-xmark' : 'fa-solid fa-pen-to-square'"></i>
                            <span x-text="editMode ? 'Hủy bỏ' : 'Chỉnh sửa hồ sơ'"></span>
                        </button>
                    </div>

                    <form id="updateProfileForm" action="{{ route('site.user.profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                        @csrf
                        @method('PUT')

                        <div class="space-y-1">
                            <label class="text-sm font-bold text-gray-700 ml-1">Họ và tên</label>
                            <input type="text" name="name" :readonly="!editMode" value="{{ Auth::user()->name }}"
                                   :class="editMode ? 'bg-white border-orange-300 focus:ring-orange-500' : 'bg-gray-50 border-transparent'"
                                   class="w-full px-4 py-3 rounded-xl border transition-all outline-none">
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-bold text-gray-700 ml-1">Địa chỉ Email</label>
                            <input type="email" value="{{ Auth::user()->email }}" readonly
                                   class="w-full px-4 py-3 rounded-xl border border-transparent bg-gray-50 text-gray-500 outline-none">
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-bold text-gray-700 ml-1">Số điện thoại</label>
                            <input type="text" name="phone" :readonly="!editMode" value="{{ Auth::user()->phone }}"
                                   :class="editMode ? 'bg-white border-orange-300 focus:ring-orange-500' : 'bg-gray-50 border-transparent'"
                                   class="w-full px-4 py-3 rounded-xl border transition-all outline-none">
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-bold text-gray-700 ml-1">Tên đăng nhập</label>
                            <input type="text" value="{{ Auth::user()->username }}" readonly
                                   class="w-full px-4 py-3 rounded-xl border border-transparent bg-gray-50 text-gray-500 outline-none">
                        </div>

                        <div class="md:col-span-2 space-y-1">
                            <label class="text-sm font-bold text-gray-700 ml-1">Địa chỉ giao hàng</label>
                            <textarea name="address" :readonly="!editMode" rows="3"
                                      :class="editMode ? 'bg-white border-orange-300 focus:ring-orange-500' : 'bg-gray-50 border-transparent'"
                                      class="w-full px-4 py-3 rounded-xl border transition-all outline-none">{{ Auth::user()->address }}</textarea>
                        </div>

                        <div class="md:col-span-2 flex justify-end pt-4" x-show="editMode" x-transition>
                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-10 py-3 rounded-xl font-bold shadow-lg shadow-green-100 transition-all active:scale-95">
                                Lưu thay đổi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</x-frontend.layout>