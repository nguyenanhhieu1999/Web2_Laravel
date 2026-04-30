<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <title>{{ $title ?? "Amazin Food" }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{ $header ?? "" }}
</head>
<script>
    function openModal(productId) {
        fetch(`/product/modal/${productId}`) // ✅ sửa ở đây
            .then(response => response.text())
            .then(html => {
    
                document.getElementById('modalContent').innerHTML = html;
    
                document.getElementById('productModal').classList.remove('hidden');
                document.getElementById('productModal').classList.add('flex');
            })
            .catch(error => console.error('Error:', error));
    }
    
    function closeModal() {
        document.getElementById('productModal').classList.add('hidden');
        document.getElementById('productModal').classList.remove('flex');
    }
    </script>
<body class="flex flex-col min-h-screen bg-gray-50 text-gray-800">

    @include('layouts.frontend.partials.header')

    <main class="flex-1">
        {{ $slot }}
    </main>

    @include('layouts.frontend.partials.footer')  

    @include('layouts.frontend.partials.modal')

    {{ $footer ?? "" }}
</body>
</html>