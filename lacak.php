<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flavia - Lacak Pesanan</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
</head>

<body class="flex flex-col min-h-screen bg-gray-50">
    <!-- ================= HEADER ================= -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-white px-6 md:px-20 py-4 shadow flex items-center justify-between">
        <img src="img/logo2.png" class="w-12" alt="Flavia Sportswear">

        <!-- Desktop Menu -->
        <nav class="hidden md:flex gap-8 font-semibold">
            <a href="index.php">BERANDA</a>
            <a href="about.php">TENTANG KAMI</a>
            <a href="pricelist.php">PRICELIST</a>
            <a href="cara-pesan.php">CARA PESAN</a>
            <a href="lacak.php" class="text-red-600">LACAK PESANAN</a>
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
            <a href="cara-pesan.php">CARA PESAN</a>
            <a href="lacak.php" class="text-red-600">LACAK PESANAN</a>
            <a href="form-pesan.php" class="bg-red-600 px-4 py-3 rounded text-xs font-semibold text-white hover:bg-red-700">
                PESAN SEKARANG
            </a>
        </nav>
    </div>

    <main class="flex-1 pt-28 px-6 md:px-20 py-10">
        <!-- FORM LACAK -->
        <section id="trackingForm" class="w-full mx-auto p-8 max-w-2xl bg-white border border-gray-300 rounded-2xl shadow-xl flex flex-col items-center gap-4">
            <div class="w-full flex flex-col justify-center items-center gap-2">
                <h1 class="text-3xl md:text-4xl font-bold">Lacak <span class="text-red-600">Pesanan</span></h1>
                <p class="text-neutral-600 text-center">Masukkan Email dan Nomor Invoice untuk melihat status pesanan Anda.</p>
            </div>

            <form id="formLacak" class="w-full flex flex-col gap-4">
                <div class="w-full flex flex-col gap-2">
                    <label for="email" class="text-lg font-semibold text-gray-600">Email</label>
                    <input type="email" id="email" required placeholder="Contoh: flavia@example.com"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                </div>
                <div class="w-full flex flex-col gap-2">
                    <label for="invoice" class="text-lg font-semibold text-gray-600">Nomor Invoice</label>
                    <input type="text" id="invoice" required placeholder="Contoh: FLV-YYYYMMDD-001"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                </div>
                <div class="w-full flex flex-col md:flex-row gap-3 mt-4">
                    <button type="submit" class="w-full md:w-1/2 bg-red-600 text-white font-semibold py-3 rounded-lg hover:bg-red-700 transition">
                        <i class="fa-solid fa-search mr-2"></i> Lacak Pesanan
                    </button>
                    <button type="button" id="resetBtn" class="w-full md:w-1/2 border border-gray-400 text-gray-700 font-semibold py-3 rounded-lg hover:bg-gray-100 transition">
                        <i class="fa-solid fa-rotate-right mr-2"></i> Reset
                    </button>
                </div>
            </form>
        </section>

        <!-- HASIL TRACKING -->
        <section id="trackingResult" class="hidden w-full mx-auto max-w-4xl mt-8 space-y-6">
            <!-- INFO PESANAN -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-red-600 to-red-700 text-white p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold">Detail Pesanan</h2>
                            <p class="text-red-100 text-sm mt-1">Informasi lengkap pesanan Anda</p>
                        </div>
                        <button id="backBtn" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg transition">
                            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
                        </button>
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    <!-- STATUS BADGE -->
                    <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                        <div>
                            <p class="text-sm text-gray-500">Status Pesanan</p>
                            <div id="orderStatusBadge" class="mt-1"></div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Invoice</p>
                            <p id="displayInvoice" class="font-bold text-lg text-gray-900"></p>
                        </div>
                    </div>

                    <!-- GRID INFO -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Nama Tim</p>
                            <p id="displayNamaTim" class="font-semibold text-gray-900"></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Pemesan</p>
                            <p id="displayCustomer" class="font-semibold text-gray-900"></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Email</p>
                            <p id="displayEmail" class="font-semibold text-gray-900"></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">No WhatsApp</p>
                            <p id="displayNohp" class="font-semibold text-gray-900"></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Jumlah Jersey</p>
                            <p id="displayJumlah" class="font-semibold text-gray-900"></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Tanggal Pesan</p>
                            <p id="displayTanggal" class="font-semibold text-gray-900"></p>
                        </div>
                    </div>

                    <!-- PAYMENT INFO -->
                    <div class="bg-gray-50 rounded-xl p-4 space-y-3 border border-gray-200">
                        <h3 class="font-bold text-gray-900 mb-3">Informasi Pembayaran</h3>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Total Harga</span>
                            <span id="displayTotal" class="font-bold text-lg text-gray-900"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Sudah Bayar (DP)</span>
                            <span id="displayDP" class="font-semibold text-green-600"></span>
                        </div>
                        <div class="border-t border-gray-300 pt-3 flex justify-between items-center">
                            <span class="text-gray-900 font-semibold">Sisa Pembayaran</span>
                            <span id="displaySisa" class="font-bold text-xl"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STATUS TIMELINE -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-red-600 to-red-700 text-white p-6">
                    <h2 class="text-2xl font-bold">Timeline Produksi</h2>
                    <p class="text-red-100 text-sm mt-1">Progres pembuatan pesanan Anda</p>
                </div>

                <div class="p-6">
                    <div id="timelineContainer" class="space-y-4">
                        <!-- Timeline will be inserted here -->
                    </div>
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
            <a href="index.php">BERANDA</a>
            <a href="about.php">TENTANG KAMI</a>
            <a href="pricelist.php">PRICELIST</a>
            <a href="cara-pesan.php">CARA PESAN</a>
            <a href="lacak.php" class="text-red-600">LACAK PESANAN</a>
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

        // FORMAT RUPIAH
        function formatRupiah(angka) {
            return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
        }

        // FORMAT DATE
        function formatDate(dateStr) {
            const date = new Date(dateStr);
            const options = {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            };
            return date.toLocaleDateString('id-ID', options);
        }

        function formatDateTime(dateStr) {
            const date = new Date(dateStr);
            const options = {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            return date.toLocaleDateString('id-ID', options);
        }

        // FORM SUBMIT - LACAK PESANAN
        document.getElementById('formLacak').addEventListener('submit', async (e) => {
            e.preventDefault();

            const email = document.getElementById('email').value.trim();
            const invoice = document.getElementById('invoice').value.trim();

            if (!email || !invoice) {
                alert('Mohon isi email dan nomor invoice');
                return;
            }

            try {
                const res = await fetch(`./server/lacak-actions.php?email=${encodeURIComponent(email)}&invoice=${encodeURIComponent(invoice)}`);
                const data = await res.json();

                if (data.status === 'success') {
                    displayOrderInfo(data.order, data.timeline);
                } else {
                    alert('❌ ' + data.msg);
                }
            } catch (err) {
                alert('❌ Terjadi kesalahan saat melacak pesanan');
                console.error(err);
            }
        });

        // DISPLAY ORDER INFO
        function displayOrderInfo(order, timeline) {
            // Hide form, show result
            document.getElementById('trackingForm').classList.add('hidden');
            document.getElementById('trackingResult').classList.remove('hidden');

            // Populate order details
            document.getElementById('displayInvoice').textContent = order.invoice;
            document.getElementById('displayNamaTim').textContent = order.nama_tim;
            document.getElementById('displayCustomer').textContent = order.customer_nama;
            document.getElementById('displayEmail').textContent = order.customer_email;
            document.getElementById('displayNohp').textContent = order.customer_nohp;
            document.getElementById('displayJumlah').textContent = order.jumlah_jersey + ' pcs';
            document.getElementById('displayTanggal').textContent = formatDate(order.created_at);
            document.getElementById('displayTotal').textContent = formatRupiah(order.total_harga);
            document.getElementById('displayDP').textContent = formatRupiah(order.dp);

            const sisa = parseInt(order.sisa);
            const sisaElement = document.getElementById('displaySisa');
            sisaElement.textContent = formatRupiah(sisa);

            if (sisa > 0) {
                sisaElement.classList.add('text-orange-600');
                sisaElement.classList.remove('text-green-600');
            } else {
                sisaElement.classList.add('text-green-600');
                sisaElement.classList.remove('text-orange-600');
            }

            // Status badge
            const statusBadge = document.getElementById('orderStatusBadge');
            if (order.is_completed == 1) {
                statusBadge.innerHTML = '<span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold bg-green-100 text-green-700"><i class="fa-solid fa-check-circle"></i> Pesanan Selesai</span>';
            } else {
                statusBadge.innerHTML = '<span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold bg-blue-100 text-blue-700"><i class="fa-solid fa-clock"></i> Dalam Proses</span>';
            }

            // Render timeline
            renderTimeline(timeline, order.status_id);

            // Scroll to result
            document.getElementById('trackingResult').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        // RENDER TIMELINE
        function renderTimeline(statuses, currentStatusId) {
            const container = document.getElementById('timelineContainer');
            container.innerHTML = '';

            statuses.forEach((status, index) => {
                const isActive = status.log !== null;
                const isCurrent = status.id == currentStatusId;
                const isLast = index === statuses.length - 1;

                const div = document.createElement('div');
                div.className = 'flex items-start gap-4';

                div.innerHTML = `
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition ${
                            isActive 
                                ? 'bg-green-500 text-white border-2 border-green-500' 
                                : isCurrent
                                    ? 'bg-blue-500 text-white border-2 border-blue-500'
                                    : 'bg-gray-200 text-gray-500 border-2 border-gray-300'
                        }">
                            ${isActive ? '<i class="fa-solid fa-check"></i>' : index + 1}
                        </div>
                        ${!isLast ? '<div class="w-0.5 h-16 ' + (isActive ? 'bg-green-300' : 'bg-gray-200') + '"></div>' : ''}
                    </div>
                    
                    <div class="flex-1 pb-8">
                        <div class="bg-gray-50 rounded-lg p-4 border ${
                            isActive 
                                ? 'border-green-300 bg-green-50' 
                                : isCurrent 
                                    ? 'border-blue-300 bg-blue-50'
                                    : 'border-gray-200'
                        }">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="font-bold text-lg ${
                                        isActive ? 'text-green-700' : isCurrent ? 'text-blue-700' : 'text-gray-700'
                                    }">${status.nama}</h3>
                                    ${status.deskripsi ? '<p class="text-sm text-gray-600 mt-1">' + status.deskripsi + '</p>' : ''}
                                    ${status.log ? `
                                        <div class="mt-2 flex items-center gap-2 text-xs text-gray-500">
                                            <i class="fa-solid fa-clock"></i>
                                            <span>${formatDateTime(status.log.created_at)}</span>
                                        </div>
                                    ` : ''}
                                </div>
                                ${isActive ? '<span class="text-xs font-semibold text-green-600 bg-green-100 px-2 py-1 rounded-full">SELESAI</span>' : ''}
                                ${isCurrent && !isActive ? '<span class="text-xs font-semibold text-blue-600 bg-blue-100 px-2 py-1 rounded-full">SAAT INI</span>' : ''}
                            </div>
                        </div>
                    </div>
                `;

                container.appendChild(div);
            });
        }

        // BACK BUTTON
        document.getElementById('backBtn').addEventListener('click', () => {
            document.getElementById('trackingResult').classList.add('hidden');
            document.getElementById('trackingForm').classList.remove('hidden');
            document.getElementById('formLacak').reset();

            // Scroll to form
            document.getElementById('trackingForm').scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        });

        // RESET BUTTON
        document.getElementById('resetBtn').addEventListener('click', () => {
            document.getElementById('formLacak').reset();
            document.getElementById('email').focus();
        });
    </script>
</body>

</html>