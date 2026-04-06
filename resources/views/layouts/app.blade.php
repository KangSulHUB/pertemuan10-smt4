<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Curriculum Vitae interaktif dan portofolio profesional. Menampilkan riwayat profil, pengalaman kerja, hingga proyek web design di bidang Sistem Informasi.">
    <title>Praktikum-1: CV Pribadi</title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <style>
        body {
            background-color: #eef7ee; /* Hijau daun lembut (light sage/mint) */
        }

        /* Navigasi */
        .navbar {
            transition: all 0.3s ease;
        }

        /* Interaksi pada Card Utama dan Konten */
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 12px !important;
        }
        
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(25, 135, 84, 0.15) !important;
        }

        /* Animasi Lembut pada Foto Profil */
        img.rounded-circle {
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), border-color 0.4s ease;
        }
        
        img.rounded-circle:hover {
            transform: scale(1.08) rotate(4deg);
            border-color: #198754 !important; /* Warna hijau daun tebal */
            box-shadow: 0 8px 20px rgba(25, 135, 84, 0.3) !important;
        }

        /* Transisi warna pada teks spesifik ketika card di-hover */
        .card:hover .card-title {
            color: #198754 !important;
            transition: color 0.3s ease;
        }
        
        /* Animasi tombol Badge */
        .badge {
            transition: all 0.3s ease;
        }
        .card:hover .badge {
            background-color: #198754 !important;
            color: white !important;
            border-color: #198754 !important;
        }
    </style>
</head>
<body>

    @include('partials.navbar')

    <!-- Konten Utama -->
    <main class="container-fluid px-2 py-4">
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmxc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
