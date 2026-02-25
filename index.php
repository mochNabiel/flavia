<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Flavia - Beranda</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
</head>

<body class="font-sans text-black">

    <!-- ================= HEADER ================= -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-white px-6 md:px-20 py-4 shadow flex items-center justify-between">
        <img src="img/logo2.png" class="w-12" alt="Flavia Sportswear">

        <!-- Desktop Menu -->
        <nav class="hidden md:flex gap-8 font-semibold">
            <a href="index.php" class="text-red-600">BERANDA</a>
            <a href="about.php">TENTANG KAMI</a>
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
            <a href="index.php" class="text-red-600">BERANDA</a>
            <a href="about.php">TENTANG KAMI</a>
            <a href="pricelist.php">PRICELIST</a>
            <a href="cara-pesan.php">CARA PESAN</a>
            <a href="lacak.php">LACAK PESANAN</a>
            <a href="form-pesan.php" class="bg-red-600 px-4 py-3 rounded text-xs font-semibold text-white hover:bg-red-700">
                PESAN SEKARANG
            </a>
        </nav>
    </div>

    <main class="pt-16">
        <!-- ================= HERO ================= -->
        <section class="relative min-h-screen flex items-center px-6 md:px-20">
            <div class="absolute inset-0 bg-cover bg-center" style="background-image:url('img/flv.png')"></div>
            <div class="absolute inset-0 bg-black/70"></div>

            <div class="relative z-10 max-w-2xl text-white">
                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight">
                    PESAN
                    <span class="text-red-600">JERSEY</span> <br>
                    GAK PAKE <br>
                    <span class="text-red-600">RIBET</span> LAGI
                </h1>
                <p class="mt-6 text-gray-200 text-lg">
                    Produksi jersey custom berkualitas tinggi untuk tim, komunitas, dan event olahraga.
                </p>

                <div class="mt-8 flex flex-col items-center md:flex-row gap-4">
                    <a href="form-pesan.php" class="w-full md:w-fit bg-red-600 hover:bg-red-700 px-8 py-4 flex items-center justify-center rounded font-semibold">
                        PESAN SEKARANG
                    </a>
                    <a href="lacak.php" class="w-full md:w-fit border border-white px-8 py-4 flex items-center justify-center rounded">
                        LACAK PESANAN
                    </a>
                </div>
            </div>
        </section>

        <!-- ================= WHY CHOOSE US ================= -->
        <section class="py-20 px-6 md:px-20">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold">KENAPA PILIH <span class="text-red-600">FLAVIA</span></h2>
                <p class="text-gray-400 mt-3">Dipercaya banyak tim untuk hasil jersey yang nyaman, rapi, dan tepat waktu.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
                <div>
                    <i class="fa-solid fa-shirt text-red-600 text-4xl"></i>
                    <h3 class="mt-4 font-bold">Desain Custom</h3>
                    <p class="text-gray-400 mt-2">Bebas request</p>
                </div>
                <div>
                    <i class="fa-solid fa-fire text-red-600 text-4xl"></i>
                    <h3 class="mt-4 font-bold">Bahan Premium</h3>
                    <p class="text-gray-400 mt-2">Nyaman dipakai</p>
                </div>
                <div>
                    <i class="fa-solid fa-bolt text-red-600 text-4xl"></i>
                    <h3 class="mt-4 font-bold">Proses Cepat</h3>
                    <p class="text-gray-400 mt-2">Tepat waktu</p>
                </div>
                <div>
                    <i class="fa-solid fa-truck text-red-600 text-4xl"></i>
                    <h3 class="mt-4 font-bold">Kirim Nasional</h3>
                    <p class="text-gray-400 mt-2">Seluruh Indonesia</p>
                </div>
            </div>
        </section>

        <!-- ================= JENIS JERSEY ================= -->
        <section class="bg-black text-white py-20 px-6 md:px-20">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold">
                    <span class="text-red-600">GALERI</span> KAMI
                </h2>
                <p class="mt-3 text-gray-500 max-w-xl mx-auto">
                    Pilih model jersey favoritmu dengan desain sporty & modern.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                <!-- ITEM -->
                <div class="gallery-item relative overflow-hidden rounded-xl group shadow-md cursor-pointer">
                    <img src="img/flv1.png" class="gallery-img w-full h-full object-contain transition-transform duration-300 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                        <span class="text-white uppercase tracking-widest text-sm">Preview</span>
                    </div>
                </div>

                <div class="gallery-item relative overflow-hidden rounded-xl group shadow-md cursor-pointer">
                    <img src="img/flv2.png" class="gallery-img w-full h-full object-contain transition-transform duration-300 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                        <span class="text-white uppercase tracking-widest text-sm">Preview</span>
                    </div>
                </div>

                <div class="gallery-item relative overflow-hidden rounded-xl group shadow-md cursor-pointer">
                    <img src="img/flv3.png" class="gallery-img w-full h-full object-contain transition-transform duration-300 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                        <span class="text-white uppercase tracking-widest text-sm">Preview</span>
                    </div>
                </div>

                <div class="gallery-item relative overflow-hidden rounded-xl group shadow-md cursor-pointer">
                    <img src="img/flv4.png" class="gallery-img w-full h-full object-contain transition-transform duration-300 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                        <span class="text-white uppercase tracking-widest text-sm">Preview</span>
                    </div>
                </div>

                <div class="gallery-item relative overflow-hidden rounded-xl group shadow-md cursor-pointer">
                    <img src="img/flv5.png" class="gallery-img w-full h-full object-contain transition-transform duration-300 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                        <span class="text-white uppercase tracking-widest text-sm">Preview</span>
                    </div>
                </div>

                <div class="gallery-item relative overflow-hidden rounded-xl group shadow-md cursor-pointer">
                    <img src="img/flv6.png" class="gallery-img w-full h-full object-contain transition-transform duration-300 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                        <span class="text-white uppercase tracking-widest text-sm">Preview</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= MODAL ================= -->
        <div id="imageModal" class="fixed inset-0 bg-black/80 hidden items-center justify-center z-50">
            <button id="closeModal" class="absolute top-5 right-5 text-white text-4xl">&times;</button>
            <button id="prevBtn" class="absolute left-5 md:left-16 text-white text-4xl">❮</button>

            <div class="max-w-5xl w-full px-4 text-center">
                <img id="modalImage" class="w-full max-h-[80vh] object-contain mx-auto">
                <p id="imageIndex" class="text-gray-300 mt-4"></p>
            </div>

            <button id="nextBtn" class="absolute right-5 md:right-16 text-white text-4xl">❯</button>
        </div>

        <!-- ================= FAQ ================= -->
        <section class="bg-white py-20 px-6 md:px-20">
            <div class="max-w-3xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold">FREQUENTLY ASKED <span class="text-red-600">QUESTIONS</span></h2>
                    <p class="text-gray-500 mt-3">
                        Temukan jawaban seputar pemesanan jersey di Flavia Sportswear.
                    </p>
                </div>

                <div class="space-y-4">

                    <!-- ITEM -->
                    <div class="faq-item border border-gray-200 rounded-xl overflow-hidden">
                        <button class="faq-header w-full flex justify-between items-center gap-5 p-5 font-semibold text-left">
                            <span>Apakah bisa pesan jersey selain futsal?</span>
                            <i class="fa-solid fa-chevron-down transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out px-5">
                            <p class="text-gray-600 pb-5">
                                Bisa. Flavia melayani pembuatan jersey untuk berbagai kebutuhan seperti futsal,
                                sepak bola, basket, voli, komunitas, hingga event olahraga.
                            </p>
                        </div>
                    </div>

                    <!-- ITEM -->
                    <div class="faq-item border border-gray-200 rounded-xl overflow-hidden">
                        <button class="faq-header w-full flex justify-between items-center gap-5 p-5 font-semibold text-left">
                            <span>Berapa minimal pemesanan jersey?</span>
                            <i class="fa-solid fa-chevron-down transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out px-5">
                            <p class="text-gray-600 pb-5">
                                Minimal pemesanan menyesuaikan jenis produk. Silakan hubungi admin Flavia
                                untuk informasi jumlah minimal pemesanan.
                            </p>
                        </div>
                    </div>

                    <!-- ITEM -->
                    <div class="faq-item border border-gray-200 rounded-xl overflow-hidden">
                        <button class="faq-header w-full flex justify-between items-center gap-5 p-5 font-semibold text-left">
                            <span>Berapa lama proses produksi?</span>
                            <i class="fa-solid fa-chevron-down transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out px-5">
                            <p class="text-gray-600 pb-5">
                                Proses produksi memakan waktu sekitar 7–14 hari kerja setelah desain disetujui
                                dan pembayaran DP dilakukan.
                            </p>
                        </div>
                    </div>

                    <!-- ITEM -->
                    <div class="faq-item border border-gray-200 rounded-xl overflow-hidden">
                        <button class="faq-header w-full flex justify-between items-center gap-5 p-5 font-semibold text-left">
                            <span>Apakah bisa custom nama dan nomor?</span>
                            <i class="fa-solid fa-chevron-down transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out px-5">
                            <p class="text-gray-600 pb-5">
                                Bisa. Setiap jersey dapat dicustom dengan nama dan nomor pemain sesuai permintaan.
                            </p>
                        </div>
                    </div>

                    <!-- ITEM -->
                    <div class="faq-item border border-gray-200 rounded-xl overflow-hidden">
                        <button class="faq-header w-full flex justify-between items-center gap-5 p-5 font-semibold text-left">
                            <span>Bagaimana cara pemesanan?</span>
                            <i class="fa-solid fa-chevron-down transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out px-5">
                            <p class="text-gray-600 pb-5">
                                Pemesanan dapat dilakukan melalui website atau langsung menghubungi admin
                                Flavia melalui WhatsApp untuk konsultasi desain.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <!-- ================= CTA ================= -->
        <section class="bg-black py-20 px-6 md:px-20 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white">SIAP BUAT JERSEY TIM KAMU?</h2>
            <a href="form-pesan.php" class="inline-block mt-8 bg-red-600 px-10 py-4 rounded font-semibold text-white">
                PESAN SEKARANG
            </a>
        </section>

        <!-- ================= FEEDBACK ================= -->
        <section class="bg-white py-20 px-6 md:px-20">
            <div class="max-w-4xl mx-auto bg-neutral-50 rounded-3xl p-8 md:p-12 shadow-sm border border-neutral-100">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="text-3xl font-bold leading-tight">BERIKAN <span class="text-red-600">MASUKAN</span> UNTUK KAMI</h2>
                        <p class="mt-4 text-gray-600">
                            Kepuasan pelanggan adalah prioritas kami. Ceritakan pengalaman Anda atau berikan saran agar kami bisa melayani lebih baik lagi.
                        </p>
                        <div class="mt-8 space-y-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-red-50 text-red-600 rounded-full flex items-center justify-center">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-400">Email Kami</p>
                                    <p class="font-semibold text-neutral-800">oliver.apparel@gmail.com</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <form id="feedbackForm" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                                <input type="text" name="nama" placeholder="Nama Anda" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-red-600/20 focus:border-red-600 transition shadow-sm bg-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" name="email" placeholder="email@example.com" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-red-600/20 focus:border-red-600 transition shadow-sm bg-white">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Komentar / Masukan</label>
                            <textarea name="komentar" rows="4" placeholder="Tuliskan komentar atau masukan Anda di sini..." required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-red-600/20 focus:border-red-600 transition shadow-sm bg-white"></textarea>
                        </div>
                        <button type="submit" id="submitFeedback" class="w-full bg-red-600 hover:bg-neutral-800 text-white font-bold py-4 rounded-xl transition-all shadow-lg hover:shadow-red-600/20 flex items-center justify-center gap-2 group">
                            <span>Kirim Masukan</span>
                            <i class="fa-solid fa-paper-plane group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </form>
                </div>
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
            <a href="index.php" class="text-red-600">BERANDA</a>
            <a href="about.php">TENTANG KAMI</a>
            <a href="pricelist.php">PRICELIST</a>
            <a href="cara-pesan.php">CARA PESAN</a>
            <a href="lacak.php">LACAK PESANAN</a>
        </div>

        <p class="text-white text-sm">
            Jl. Cempaka No. 3, Semanggi, Pasar Kliwon, Surakarta 57117
        </p>
    </footer>

    <!-- ================= SCRIPT ================= -->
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

        // FAQ ACCORDION
        const faqHeaders = document.querySelectorAll(".faq-header");

        faqHeaders.forEach(header => {
            header.addEventListener("click", () => {
                const item = header.parentElement;
                const content = item.querySelector(".faq-content");
                const icon = header.querySelector("i");

                // Close other items
                document.querySelectorAll(".faq-item").forEach(i => {
                    if (i !== item) {
                        i.querySelector(".faq-content").style.maxHeight = null;
                        i.querySelector("i").classList.remove("rotate-180");
                    }
                });

                // Toggle current
                if (content.style.maxHeight) {
                    content.style.maxHeight = null;
                    icon.classList.remove("rotate-180");
                } else {
                    content.style.maxHeight = content.scrollHeight + "px";
                    icon.classList.add("rotate-180");
                }
            });
        });

        const items = document.querySelectorAll(".gallery-item");
        const images = document.querySelectorAll(".gallery-img");

        const modal = document.getElementById("imageModal");
        const modalImage = document.getElementById("modalImage");
        const imageIndex = document.getElementById("imageIndex");

        let currentIndex = 0;

        items.forEach((item, index) => {
            item.addEventListener("click", () => {
                currentIndex = index;
                modal.classList.remove("hidden");
                modal.classList.add("flex");
                updateImage();
            });
        });

        function updateImage() {
            modalImage.src = images[currentIndex].src;
            imageIndex.textContent = `${currentIndex + 1} / ${images.length}`;
        }

        document.getElementById("closeModal").onclick = () => {
            modal.classList.add("hidden");
            modal.classList.remove("flex");
        };

        document.getElementById("nextBtn").onclick = () => {
            currentIndex = (currentIndex + 1) % images.length;
            updateImage();
        };

        document.getElementById("prevBtn").onclick = () => {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            updateImage();
        };

        // FEEDBACK FORM SUBMISSION
        const feedbackForm = document.getElementById("feedbackForm");
        const submitBtn = document.getElementById("submitFeedback");

        feedbackForm.addEventListener("submit", function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const originalBtnText = submitBtn.innerHTML;
            
            // Loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Mengirim...</span>
            `;

            fetch('server/feedback-actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert(data.msg);
                    feedbackForm.reset();
                } else {
                    alert(data.msg || 'Terjadi kesalahan');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan sistem. Silakan coba lagi.');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            });
        });
    </script>

</body>

</html>