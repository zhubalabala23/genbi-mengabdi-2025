<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tentang GenBI Mengabdi 2025</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .logo {
            width: 600%;
            /* atur lebar */
            height: 400%;
            /* biar proporsional */
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-blue-700 p-4 flex justify-between items-center">
        <!-- Logo -->
        <div class="flex items-center space-x-2"><br>
            <a href="about.php">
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



    <!-- Main Content -->
    <main class="container mx-auto px-4 py-12">
        <section class="text-center mb-12">
            <h2 class="text-3xl font-bold text-blue-800 mb-4">Tentang GenBI Mengabdi 2025</h2>
            <p class="max-w-3xl mx-auto text-lg text-gray-700">
                <strong>GenBI Mengabdi 2025</strong> adalah program pengabdian masyarakat yang diinisiasi oleh <strong>GenBI Jakarta</strong> — komunitas mahasiswa penerima beasiswa dari Bank Indonesia.
                Kegiatan ini dilaksanakan di <strong>Pulau Pari, Kepulauan Seribu</strong>, dengan tujuan untuk memberikan kontribusi nyata kepada masyarakat dalam bentuk edukasi, pemberdayaan ekonomi, dan pelestarian lingkungan.
            </p>
        </section>

        <section class="grid md:grid-cols-2 gap-8">
            <div class="bg-white rounded-lg p-6 shadow">
                <h3 class="text-xl font-semibold text-blue-700 mb-2">Tujuan Kegiatan</h3>
                <ul class="list-disc list-inside text-gray-700">
                    <li>Meningkatkan literasi ekonomi masyarakat lokal</li>
                    <li>Memberikan pelatihan teknologi keuangan seperti QRIS & e-wallet</li>
                    <li>Mendorong kreativitas melalui pelatihan content creator</li>
                    <li>Mengedukasi anak-anak tentang pengolahan sampah & lingkungan</li>
                    <li>Menanamkan semangat kolaboratif dan pengabdian mahasiswa</li>
                </ul>
            </div>

            <div class="bg-white rounded-lg p-6 shadow">
                <h3 class="text-xl font-semibold text-blue-700 mb-2">Ruang Lingkup Program</h3>
                <ul class="list-disc list-inside text-gray-700">
                    <li>Edukasi ekonomi dan keuangan (QRIS, CBPR, PENGOLAHAN SAMPAH, CONTENT CREATOR)</li>
                    <li>Pelatihan konten kreatif digital</li>
                    <li>Workshop pengelolaa n sampah untuk anak-anak madrasah</li>
                    <li>Kegiatan lingkungan seperti penanaman mangrove</li>
                    <li>Interaksi langsung dan pemberdayaan masyarakat lokal</li>
                </ul>
            </div>
        </section>

        <section class="text-center mt-12">
            <p class="text-lg text-gray-600">Bersama GenBI, mari wujudkan generasi muda yang berdampak, peduli, dan berdaya untuk Indonesia!</p>
        </section>
    </main>

    <!-- FOOTER -->
    <footer id="kontak" class="bg-gray-900 text-white py-8 text-center">
        <div class="max-w-4xl mx-auto">
            <p class="mb-2">Kontak: genbimengabdi.contact@gmail.com | Instagram: @genbi.jakarta</p>
            <p>&copy; 2025 GenBI Mengabdi. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>