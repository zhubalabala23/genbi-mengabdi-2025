<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Kerja - Genbi Mengabdi 2025</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
            <a href="proker.php">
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

    <!-- Script untuk Toggle -->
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

    <!-- Hero Section -->
    <section class="bg-blue-100 py-16 px-4 text-center">
        <h2 class="text-3xl font-bold mb-2 text-blue-800">Program Kerja GenBI Mengabdi 2025</h2>
        <p class="max-w-2xl mx-auto text-gray-700 mt-4 text-lg">
            Program kerja (Proker) dirancang untuk memberikan dampak nyata bagi masyarakat Pulau Pari, dengan fokus pada edukasi, lingkungan, dan pemberdayaan ekonomi.
        </p>
    </section>

    <!-- Content -->
    <main class="py-12 px-6 max-w-5xl mx-auto space-y-10">

        <section class="text-center">
            <h3 class="text-xl font-semibold text-blue-800 mb-4">Edukasi Ekonomi</h3>
            <p>
                Pelatihan literasi keuangan, pengenalan QRIS, serta edukasi content creator pemula untuk meningkatkan kemandirian ekonomi masyarakat.
            </p>
        </section>


        <!-- Gambar rounded -->
        <div class="image-container flex justify-center mt-5">
            <img src="../assets/images/EdukasiEkonomi.png" alt="Kegiatan Edukasi Ekonomi"
                class="w-1/2 max-w-[800px] rounded-xl shadow-lg">
        </div>


        <section class="text-center">
            <h3 class="text-xl font-semibold text-blue-800 mb-4">Edukasi Pendidikan</h3>
            <p>
                Menghadirkan sinergi dengan masyarakat lokal melalui pengembangan UMKM, promosi pariwisata, serta aksi peduli sosial.
            </p>
        </section>

        <!-- Gambar rounded -->
        <div class="image-container flex justify-center mt-5">
            <img src="../assets/images/EdukasiPendidikan.png" alt="Kegiatan Edukasi Pendidikan"
                class="w-1/2 max-w-[800px] rounded-xl shadow-lg">
        </div>


        <section class="text-center">
            <h3 class="text-xl font-semibold text-blue-800 mb-4">Pariwisata</h3>
            <p>
                Kegiatan penanaman mangrove, edukasi pengelolaan sampah, dan pelestarian alam Pulau Pari yang melibatkan anak-anak dan warga lokal.
            </p>
        </section>

        <!-- Gambar rounded -->
        <div class="image-container flex justify-center mt-5">
            <img src="../assets/images/EdukasiPariwisata.png" alt="Kegiatan Edukasi Pariwisata"
                class="w-1/2 max-w-[800px] rounded-xl shadow-lg">
        </div>
    </main>

    <!-- FOOTER -->
    <footer id="kontak" class="bg-gray-900 text-white py-8 text-center">
        <div class="max-w-4xl mx-auto">
            <p class="mb-2">Kontak: genbimengabdi.contact@gmail.com | Instagram: @genbi.jakarta</p>
            <p>&copy; 2025 GenBI Mengabdi. All rights reserved.</p>
        </div>
    </footer>

    <!-- Script Toggle -->
    <script>
        const btn = document.getElementById("menu-btn");
        const menu = document.getElementById("menu");

        btn.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });
    </script>
</body>

</html>