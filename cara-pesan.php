<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flavia - Cara Pesan</title>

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
            <a href="about.php">TENTANG KAMI</a>
            <a href="pricelist.php">PRICELIST</a>
            <a href="cara-pesan.php" class="text-red-600">CARA PESAN</a>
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
            <a href="about.php">TENTANG KAMI</a>
            <a href="pricelist.php">PRICELIST</a>
            <a href="cara-pesan.php" class="text-red-600">CARA PESAN</a>
            <a href="lacak.php">LACAK PESANAN</a>
            <a href="form-pesan.php" class="bg-red-600 px-4 py-3 rounded text-xs font-semibold text-white hover:bg-red-700">
                PESAN SEKARANG
            </a>
        </nav>
    </div>

    <main class="pt-16">
        <section class="px-6 md:px-20 py-10 flex flex-col items-center gap-8">
            <h1 class="text-3xl md:text-4xl font-bold">Cara <span class="text-red-600">
                    Pemesanan
                </span></h1>
            <div class=" text-lg md:text-xl text-justify">
                <p>
                    Proses pemesanan di Apparel Flavia dirancang sederhana, cepat, dan
                    fleksibel agar pelanggan dapat memperoleh kebutuhan apparel olahraga
                    dengan mudah. Berikut alur singkat cara order:<br /><br />
                </p>
                <ol class="list-decimal pl-6 space-y-6">
                    <li class="font-bold">
                        Konsultasi dan Pengajuan Desain
                        <p class="font-normal mt-2">
                            Pelanggan dapat menghubungi tim Flavia melalui WhatsApp,
                            Instagram, atau website untuk menyampaikan kebutuhan: jenis
                            olahraga, model jersey, warna, nama–nomor pemain, serta jumlah
                            pesanan. Jika belum memiliki desain, pelanggan dapat meminta
                            bantuan desainer Flavia.
                        </p>
                    </li>

                    <li class="font-bold">
                        Pembuatan dan Revisi Desain
                        <p class="font-normal mt-2">
                            Tim desainer Flavia membuat desain sesuai permintaan. Pelanggan
                            dapat melakukan revisi hingga desain final sesuai keinginan.
                        </p>
                    </li>

                    <li class="font-bold">
                        Konfirmasi Pesanan dan Pembayaran DP
                        <p class="font-normal mt-2">
                            Setelah desain disetujui, pelanggan melakukan konfirmasi jumlah,
                            ukuran, dan bahan. Pelanggan kemudian membayar uang muka (DP)
                            sebagai tanda jadi produksi.
                        </p>
                    </li>

                    <li class="font-bold">
                        Proses Produksi
                        <p class="font-normal mt-2">
                            Jersey diproduksi menggunakan bahan dan teknik printing
                            berkualitas. Lama produksi disesuaikan dengan antrian dan jumlah
                            pesanan.
                        </p>
                    </li>

                    <li class="font-bold">
                        Quality Control dan Pelunasan
                        <p class="font-normal mt-2">
                            Setelah selesai, jersey diperiksa oleh tim QC untuk memastikan
                            tidak ada cacat. Pelanggan kemudian melakukan pelunasan sebelum
                            barang dikirim.
                        </p>
                    </li>

                    <li class="font-bold">
                        Pengiriman atau Pengambilan Barang
                        <p class="font-normal mt-2">
                            Pesanan dikirim ke alamat pelanggan melalui jasa ekspedisi atau
                            dapat diambil langsung di tempat produksi.
                        </p>
                    </li>
                </ol>

            </div>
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
            <a href="about.php">TENTANG KAMI</a>
            <a href="pricelist.php">PRICELIST</a>
            <a href="cara-pesan.php" class="text-red-600">CARA PESAN</a>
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