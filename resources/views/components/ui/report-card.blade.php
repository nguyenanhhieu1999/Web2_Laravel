<div class="flex flex-col border border-[#d3d3d3] rounded-lg p-6 bg-white">
    <!-- Header với icon & % tăng giảm -->
    <div class="flex flex-row justify-between items-center">
        <i class="text-green-600 fa-solid fa-carrot"></i> <!-- icon thực phẩm -->
        <span class="rounded-full text-white bg-green-500 text-xs p-2">
                15%<i class="fa-solid fa-angle-up"></i> <!-- tăng trưởng -->
        </span>
    </div>

    <!-- Body với số liệu -->
    <div class="mt-8 text-center">
        <h1 class="font-extrabold text-3xl">{{ $count ?? 120 }}</h1>
        <p class="text-gray-500">{{ $label ?? 'Sản phẩm bán ra' }}</p>
    </div>
</div>