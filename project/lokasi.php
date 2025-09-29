<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lokasi GenBI Mengabdi 2025</title>
    <script src="https://cdn.tailwindcss.com"></script>

<body class="bg-white text-gray-800">

    <!-- Navbar -->
    <nav class="bg-blue-700 p-4 flex justify-between items-center">
        <!-- Logo -->
        <div class="flex items-center space-x-2"><br>
            <a href="lokasi.php">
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

    <!-- KONTEN UTAMA -->
    <main class="py-12 px-6 max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10">

        <!-- Info Lokasi -->
        <div>
            <h2 class="text-2xl font-bold text-blue-800 mb-4">Lokasi GenBI Mengabdi 2025</h2>
            <br>
            <p class="text-lg font-semibold">Pulau Pari, Kepulauan Seribu</p>
            <p class="text-red-600">DKI Jakarta, Indonesia</p>

            <p class="mt-4">
                📍 <span class="font-medium">Lokasi:</span> Balai Pertemuan Warga Pulau Pari
            </p>
            <p>
                📅 <span class="font-medium">Tanggal:</span> 10 – 12 September 2025
            </p>
            <p>
                📞 <span class="font-medium">Kontak:</span> +62 812-3456-7890
            </p>
            <p>
                ✉️ <span class="font-medium">Email:</span> genbimengabdi.contact@gmail.com
            </p>
        </div>

        <!-- Google Maps -->
        <div>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7964.335696608739!2d106.6105697!3d-5.8574829!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6a0b25c320625b%3A0xc274db7aca5d695c!2sPulau%20Pari!5e0!3m2!1sid!2sid!4v1695631234567!5m2!1sid!2sid"
                width="100%"
                height="300"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </main>

    <!-- Form Pesan -->
    <section class="py-12 px-6 max-w-4xl mx-auto">
        <h2 class="text-2xl font-bold text-blue-800 mb-6">Tulis Pesan untuk Panitia</h2>
        <form action="send_message.php" method="POST" class="space-y-4">
            <input type="text" name="nama" placeholder="Nama Anda" required
                class="w-full border p-3 rounded-lg">
            <input type="email" name="email" placeholder="E-mail Anda" required
                class="w-full border p-3 rounded-lg">
            <textarea name="pesan" placeholder="Silahkan tulis pesan Anda di sini" rows="5" required
                class="w-full border p-3 rounded-lg"></textarea>
            <button type="submit" class="bg-blue-700 text-white px-6 py-3 rounded-lg hover:bg-blue-800">
                Kirim Pesan
            </button>
        </form>
    </section>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-white py-8 text-center">
        <div class="max-w-4xl mx-auto">
            <p class="mb-2">Kontak: genbimengabdi.contact@gmail.com | Instagram: @genbi.jakarta</p>
            <p>&copy; 2025 GenBI Mengabdi. All rights reserved.</p>
        </div>
    </footer>

</body>

</html>