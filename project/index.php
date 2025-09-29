<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GenBI Mengabdi 2025</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="../images/logo.png">
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-white text-gray-800">

    <!-- Navbar -->
    <nav class="bg-blue-700 p-4 flex justify-between items-center">
        <!-- Logo -->
        <div class="flex items-center space-x-2"><br>
            <a href="index.php">
                <img src="../assets/images/logo.png" alt="Logo"
                    class="h-8 w-auto object-contain transform scale-150 -ml-2">
            </a>
            <h1 class="text-lg font-bold text-white">Genbi Mengabdi 2025</h1>
        </div>

        <!-- Menu Desktop -->
        <ul class="hidden md:flex space-x-6 text-white font-semibold">
            <li><a href="index.php" class="hover:underline">Beranda</a></li>
            <li><a href="about.php" class="hover:underline">Tentang</a></li>
            <li><a href="proker.php" class="hover:underline">Proker</a></li>
            <li><a href="panitia.php" class="hover:underline">Panitia</a></li>
            <li><a href="lokasi.php" class="hover:underline">Lokasi</a></li>
        </ul>

        <!-- Hamburger Button (Mobile) -->
        <button id="menu-btn" class="md:hidden text-white text-3xl focus:outline-none">
            ☰
        </button>
    </nav>

    <!-- Sidebar Mobile Menu -->
    <div id="mobile-menu" class="fixed top-0 right-0 h-full w-64 bg-white shadow-lg hidden z-50">
        <div class="flex justify-end p-4">
            <button id="close-btn" class="text-black text-3xl">&times;</button>
        </div>
        <ul class="flex flex-col items-start px-6 space-y-6 text-lg font-semibold text-gray-800">
            <li><a href="index.php" class="hover:text-blue-600">Beranda</a></li>
            <li><a href="about.php" class="hover:text-blue-600">Tentang</a></li>
            <li><a href="proker.php" class="hover:text-blue-600">Proker</a></li>
            <li><a href="panitia.php" class="hover:text-blue-600">Panitia</a></li>
            <li><a href="lokasi.php" class="hover:text-blue-600">Lokasi</a></li>
        </ul>
    </div>

    <!-- HERO SECTION -->
    <section class="relative h-screen w-full bg-center bg-cover"
        style="background-image: url('../assets/images/genbi_mengabdi2025.jpg');">

        <!-- Overlay -->
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>

        <!-- Konten -->
        <div class="relative z-10 flex flex-col items-center justify-center h-full text-center text-white px-6">
            <h2 class="text-3xl md:text-5xl font-bold mb-4">
                Membangun Komunitas dan Memberdayakan Masyarakat
            </h2>
            <p class="text-lg md:text-xl mb-6 max-w-2xl">
                Kami hadir untuk berbagi dan berkontribusi melalui program GenBI Mengabdi di Pulau Pari.
            </p>
            <a href="#tentang" class="bg-white text-gray-900 px-6 py-2 rounded shadow hover:bg-gray-200">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </section>


    <!-- TESTIMONI -->
    <section class="bg-indigo-700 text-white py-16 px-6 text-center">
        <div class="max-w-3xl mx-auto">
            <p class="text-xl italic">“GenBI Mengabdi menjadi wadah kolaborasi nyata yang menghadirkan perubahan positif bagi masyarakat. Melalui sinergi dan kerja sama, setiap program yang dijalankan mampu memberikan dampak langsung, mulai dari peningkatan literasi ekonomi, aksi peduli lingkungan, hingga penguatan potensi sosial dan pariwisata lokal. Kegiatan ini bukan hanya tentang memberi, tetapi juga tentang belajar bersama, tumbuh bersama, dan memberdayakan satu sama lain. Semangat kebermanfaatan inilah yang menjadikan GenBI Mengabdi lebih dari sekadar program, melainkan sebuah gerakan yang membawa harapan baru. Inilah dedikasi GenBI Mengabdi di Pulau Pari.”</p>
            <br>
            <h4 class="mt-4 font-semibold">– Genbi Mengabdi 2025 –</h4>
        </div>
    </section>

    <!-- FITUR -->
    <section id="tentang" class="py-20 px-6 bg-white text-center">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl font-bold mb-10">Kenapa GenBI Mengabdi?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-left">
                <div>
                    <h3 class="text-xl font-semibold mb-2">📘 Edukasi Ekonomi</h3>
                    <p>Kami menyelenggarakan pelatihan literasi keuangan, QRIS, dan content creator untuk meningkatkan kemandirian masyarakat.</p>
                </div>
                <div>
                    <h3 class="text-xl font-semibold mb-2">🌱 Aksi Lingkungan</h3>
                    <p>Dari penanaman mangrove hingga pengolahan sampah, kami mendukung pelestarian lingkungan Pulau Pari secara nyata.</p>
                </div>
                <div>
                    <h3 class="text-xl font-semibold mb-2">🤝 Kolaborasi Sosial</h3>
                    <p>GenBI bersama warga lokal membangun sinergi dalam pengembangan UMKM dan potensi pariwisata daerah.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer id="kontak" class="bg-gray-900 text-white py-8 text-center">
        <div class="max-w-4xl mx-auto">
            <p class="mb-2">Kontak: genbimengabdi.contact@gmail.com | Instagram: @genbi.jakarta</p>
            <p>&copy; 2025 GenBI Mengabdi. All rights reserved.</p>
        </div>
    </footer>

    <!-- Script Toggle Menu (Hanya Sekali) -->
    <script>
        const menuBtn = document.getElementById('menu-btn');
        const closeBtn = document.getElementById('close-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.remove('hidden');
        });

        closeBtn.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
        });
    </script>

</body>

</html>