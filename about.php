<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flavia - Tentang Kami</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
</head>

<body>
    <!-- ================= HEADER ================= -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-white px-6 md:px-20 py-4 shadow flex items-center justify-between">
        <img src="img/logo2.png" class="w-12" alt="Flavia Sportswear">

        <!-- Desktop Menu -->
        <nav class="hidden md:flex gap-8 font-semibold">
            <a href="index.php">BERANDA</a>
            <a href="about.php" class="text-red-600">TENTANG KAMI</a>
            <a href="pricelist.php">PRICELIST</a>
            <a href="cara-pesan.php">CARA PESAN</a>
            <a href="lacak.php">LACAK PESANAN</a>
        </nav>

        <div class="flex items-center gap-4">
            <a href="form-pesan.php" class="hidden md:block bg-red-600 px-4 py-3 rounded text-xs font-semibold text-white hover:bg-red-700">
                PESAN SEKARANG
            </a>
            <button id="openMenu" class="md:hidden text-2xl">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </header>

    <!-- ================= MOBILE MENU ================= -->
    <div id="mobileMenu"
        class="fixed top-0 right-0 h-full w-full max-w-sm bg-white
            translate-x-full transition-transform duration-300 ease-in-out
            z-50 flex flex-col">

        <!-- Close -->
        <div class="flex justify-end p-6">
            <button id="closeMenu" class="text-3xl">&times;</button>
        </div>

        <!-- Menu -->
        <nav class="flex flex-col items-center gap-10 mt-10 text-xl font-medium">
            <a href="index.php">BERANDA</a>
            <a href="about.php" class="text-red-600">TENTANG KAMI</a>
            <a href="pricelist.php">PRICELIST</a>
            <a href="cara-pesan.php">CARA PESAN</a>
            <a href="lacak.php">LACAK PESANAN</a>
            <a href="form-pesan.php" class="bg-red-600 px-4 py-3 rounded text-xs font-semibold text-white hover:bg-red-700">
                PESAN SEKARANG
            </a>
        </nav>
    </div>

    <main class="pt-16">
        <section class="px-6 md:px-20 py-10 flex flex-col items-center gap-8">
            <h1 class="text-3xl md:text-4xl font-bold">Sekilas <span class="text-red-600">
                    Tentang Kami
                </span></h1>
            <div class="w-full max-w-2xl rounded-xl overflow-hidden">
                <img src="img/flv.png" class="w-full h-full object-cover" alt="">
            </div>
            <p class="text-lg md:text-xl text-justify">
                Flavia Apparel merupakan penyedia layanan pembuatan custom jersey
                yang berfokus pada kebutuhan pakaian olahraga untuk berbagai
                kalangan, mulai dari tim amatir, komunitas, sekolah, hingga klub
                profesional. Layanan ini menawarkan fleksibilitas penuh bagi
                pelanggan untuk menentukan desain, warna, motif, bahan, ukuran, dan
                tambahan identitas tim sesuai keinginan. Dengan mengutamakan
                kualitas dan ketepatan waktu, Apparel Flavia menggunakan bahan
                olahraga yang nyaman, ringan, dan memiliki sirkulasi udara baik
                seperti dry-fit, hyget, dan polyester premium. Proses sablon atau
                printing dilakukan dengan teknologi sublimasi, sehingga menghasilkan
                warna yang tajam, awet, dan tidak mudah luntur.<br /><br />
                Selain itu, Apparel Flavia menyediakan dukungan desain gratis,
                konsultasi pemilihan bahan, serta layanan revisi agar pelanggan
                mendapatkan jersey yang sesuai harapan. Produksi dilakukan secara
                profesional dengan standar kontrol kualitas untuk memastikan setiap
                jersey layak pakai dan nyaman dalam aktivitas olahraga. Dengan
                layanan pembuatan jersey custom yang cepat, berkualitas, dan
                fleksibel, Apparel Flavia mampu memenuhi kebutuhan apparel olahraga
                untuk berbagai jenis olahraga seperti futsal, sepak bola, badminton,
                running, voli, dan lainnya.<br /><br />
            </p>
        </section>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-black border-t border-gray-600 text-center px-12 py-8">
        <div class="flex justify-center gap-3 mb-4">
            <a href="https://www.instagram.com/oliver.apparel/p/C7D_LZ5SGHJ/?img_index=1"><i class="fa-brands fa-instagram w-9 h-9 border border-gray-500 rounded-full flex items-center justify-center text-white hover:bg-gray-500 hover:text-black transition"></i></a>
            <a href="https://web.facebook.com/oliver.apparel/?locale=id_ID&_rdc=1&_rdr"><i class="fa-brands fa-facebook-f w-9 h-9 border border-gray-500 rounded-full flex items-center justify-center text-white hover:bg-gray-500 hover:text-black transition"></i></a>
            <a href="https://wa.me/628974609430?text=I'm%20interested%20in%20your%20car%20for%20sale"><i class="fa-brands fa-whatsapp w-9 h-9 border border-gray-500 rounded-full flex items-center justify-center text-white hover:bg-gray-500 hover:text-black transition"></i></a>
        </div>

        <div class="flex flex-wrap justify-center gap-4 text-white mb-4">
            <a href="index.php">BERANDA</a>
            <a href="about.php" class="text-red-600">TENTANG KAMI</a>
            <a href="pricelist.php">PRICELIST</a>
            <a href="cara-pesan.php">CARA PESAN</a>
            <a href="lacak.php">LACAK PESANAN</a>
        </div>

        <p class="text-white text-sm ">
            Jl. Cempaka No. 3, Semanggi, Pasar Kliwon, Surakarta 57117
        </p>
    </footer>

    <script>
        // HAMBURGER MENU
        const openMenu = document.getElementById("openMenu");
        const closeMenu = document.getElementById("closeMenu");
        const mobileMenu = document.getElementById("mobileMenu");

        function open() {
            mobileMenu.classList.remove("translate-x-full");
        }

        function close() {
            mobileMenu.classList.add("translate-x-full");
        }

        openMenu.addEventListener("click", open);
        closeMenu.addEventListener("click", close);

        document.querySelectorAll("#mobileMenu a").forEach(link => {
            link.addEventListener("click", close);
        });
    </script>
</body>

</html>