<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panitia GenBI Mengabdi 2025</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white text-gray-800">

    <!-- Navbar -->
    <nav class="bg-blue-700 p-4 flex justify-between items-center">
        <!-- Logo -->
        <div class="flex items-center space-x-2"><br>
            <a href="panitia.php">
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

    <!-- HERO -->
    <section class="bg-blue-100 py-16 px-4 text-center">
        <h2 class="text-3xl font-bold mb-2 text-blue-800">Panitia GenBI Mengabdi 2025</h2>
        <p class="max-w-2xl mx-auto text-gray-700 mt-4 text-lg">
            Inilah para panitia yang berkontribusi dalam menyukseskan kegiatan GenBI Mengabdi 2025 di Pulau Pari.
        </p>
    </section>

    <!-- CARD PANITIA -->
    <main class="py-12 px-6 max-w-6xl mx-auto relative">
        <!-- Tombol Kiri -->
        <button onclick="scrollCards(-250)"
            class="absolute left-0 top-1/2 -translate-y-1/2 bg-blue-700 text-white w-10 h-10 rounded-full flex items-center justify-center shadow-lg hover:bg-blue-800 focus:outline-none z-10">
            &#8249;
        </button>

        <!-- Container Card -->
        <div id="cardScroll" class="flex space-x-6 overflow-x-auto scrollbar-hide pb-4 scroll-smooth">
            <!-- Card 1 -->
            <div class="flex-shrink-0 w-56">
                <div
                    class="overflow-hidden rounded-lg shadow-lg transform transition duration-300 hover:scale-105">
                    <img src="../assets/panitia/8.jpg" alt="Panitia 1" class="w-full h-80 object-cover">
                </div>
                <p class="text-center mt-2 font-medium text-gray-800">Project Officer dan Vice Project Officer</p>
            </div>

            <!-- Card 2 -->
            <div class="flex-shrink-0 w-56">
                <div
                    class="overflow-hidden rounded-lg shadow-lg transform transition duration-300 hover:scale-105">
                    <img src="../assets/panitia/9.jpg" alt="Panitia 2" class="w-full h-80 object-cover">
                </div>
                <p class="text-center mt-2 font-medium text-gray-800">BPH Genbidi</p>
            </div>

            <!-- Card 3 -->
            <div class="flex-shrink-0 w-56">
                <div
                    class="overflow-hidden rounded-lg shadow-lg transform transition duration-300 hover:scale-105">
                    <img src="../assets/panitia/10.jpg" alt="Panitia 3" class="w-full h-80 object-cover">
                </div>
                <p class="text-center mt-2 font-medium text-gray-800">BPHI Genbi Jakarta</p>
            </div>

            <!-- Card 4 -->
            <div class="flex-shrink-0 w-56">
                <div
                    class="overflow-hidden rounded-lg shadow-lg transform transition duration-300 hover:scale-105">
                    <img src="../assets/panitia/11.jpg" alt="Panitia 4" class="w-full h-80 object-cover">
                </div>
                <p class="text-center mt-2 font-medium text-gray-800">Logistik</p>
            </div>

            <!-- Card 5 -->
            <div class="flex-shrink-0 w-56">
                <div
                    class="overflow-hidden rounded-lg shadow-lg transform transition duration-300 hover:scale-105">
                    <img src="../assets/panitia/12.jpg" alt="Panitia 5" class="w-full h-80 object-cover">
                </div>
                <p class="text-center mt-2 font-medium text-gray-800">Sekretaris dan Bendahara</p>
            </div>

            <!-- Card 6 -->
            <div class="flex-shrink-0 w-56">
                <div
                    class="overflow-hidden rounded-lg shadow-lg transform transition duration-300 hover:scale-105">
                    <img src="../assets/panitia/13.jpg" alt="Panitia 6" class="w-full h-80 object-cover">
                </div>
                <p class="text-center mt-2 font-medium text-gray-800">Akomodasi</p>
            </div>

            <!-- Card 7 -->
            <div class="flex-shrink-0 w-56">
                <div
                    class="overflow-hidden rounded-lg shadow-lg transform transition duration-300 hover:scale-105">
                    <img src="../assets/panitia/14.jpg" alt="Panitia 7" class="w-full h-80 object-cover">
                </div>
                <p class="text-center mt-2 font-medium text-gray-800">PDD</p>
            </div>

            <!-- Card 8 -->
            <div class="flex-shrink-0 w-56">
                <div
                    class="overflow-hidden rounded-lg shadow-lg transform transition duration-300 hover:scale-105">
                    <img src="../assets/panitia/15.jpg" alt="Panitia 8" class="w-full h-80 object-cover">
                </div>
                <p class="text-center mt-2 font-medium text-gray-800">Curicullum</p>
            </div>

            <!-- Card 9 -->
            <div class="flex-shrink-0 w-56">
                <div
                    class="overflow-hidden rounded-lg shadow-lg transform transition duration-300 hover:scale-105">
                    <img src="../assets/panitia/16.jpg" alt="Panitia 9" class="w-full h-80 object-cover">
                </div>
                <p class="text-center mt-2 font-medium text-gray-800">Event</p>
            </div>

            <!-- Card 10 -->
            <div class="flex-shrink-0 w-56">
                <div
                    class="overflow-hidden rounded-lg shadow-lg transform transition duration-300 hover:scale-105">
                    <img src="../assets/panitia/17.jpg" alt="Panitia 10" class="w-full h-80 object-cover">
                </div>
                <p class="text-center mt-2 font-medium text-gray-800">Health Care</p>
            </div>
        </div>


        <!-- Tombol Kanan -->
        <button onclick="scrollCards(250)"
            class="absolute right-0 top-1/2 -translate-y-1/2 bg-blue-700 text-white w-10 h-10 rounded-full flex items-center justify-center shadow-lg hover:bg-blue-800 focus:outline-none z-10">
            &#8250;
        </button>
    </main>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-white py-8 text-center">
        <div class="max-w-4xl mx-auto">
            <p class="mb-2">Kontak: genbimengabdi.contact@gmail.com | Instagram: @genbi.jakarta</p>
            <p>&copy; 2025 GenBI Mengabdi. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function scrollCards(value) {
            const container = document.getElementById("cardScroll");
            container.scrollLeft += value;
        }
    </script>

</body>

</html>