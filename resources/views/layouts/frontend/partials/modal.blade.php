<div id="productModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-[90%] md:w-[800px] rounded-xl p-6 relative max-h-[90vh] overflow-y-auto">

        <!-- Nút đóng -->
        <button onclick="closeModal()" class="absolute top-3 right-3 text-xl">✖</button>

        <!-- Nội dung sẽ load bằng AJAX -->
        <div id="modalContent"></div>

    </div>
</div>