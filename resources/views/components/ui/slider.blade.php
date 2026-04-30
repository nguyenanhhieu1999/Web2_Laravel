
<div class="relative max-w-6xl aspect-[16/5] mx-auto overflow-hidden rounded-lg shadow-lg">

    <div class="mySlide absolute inset-0 opacity-100 z-10 transition-opacity duration-700">
        <img src="{{ asset('storage/banners/banner2.jpg') }}"
             class="w-full h-full object-cover"
             alt="Banner 1">
    </div>

    <div class="mySlide absolute inset-0 opacity-0 z-0 transition-opacity duration-700">
        <img src="{{ asset('storage/banners/banner1.jpg') }}"
             class="w-full h-full object-cover"
             alt="Banner 2">
    </div>

    <div class="mySlide absolute inset-0 opacity-0 z-0 transition-opacity duration-700">
        <img src="{{ asset('storage/banners/banner3.jpg') }}"
             class="w-full h-full object-cover"
             alt="Banner 3">
    </div>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {

    const slides = document.querySelectorAll(".mySlide");
    if (!slides.length) return;

    let slideIndex = 0;

    function showSlide(n) {
        slideIndex = (n + slides.length) % slides.length;

        slides.forEach((slide, i) => {
            slide.classList.remove("opacity-100", "z-10");
            slide.classList.add("opacity-0", "z-0");
        });

        slides[slideIndex].classList.add("opacity-100", "z-10");
        slides[slideIndex].classList.remove("opacity-0", "z-0");
    }

    function nextSlide() {
        showSlide(slideIndex + 1);
    }

    window.plusSlides = function (n) {
        if (n > 0) nextSlide();
        else showSlide(slideIndex - 1);
    }

    showSlide(0);
    setInterval(nextSlide, 5000);
    });
    </script>