<?php include "server/config.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Flavia - Form Pemesanan</title>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
</head>

<body class="bg-neutral-50">

  <!-- ================= HEADER ================= -->
  <header class="fixed top-0 left-0 right-0 z-50 bg-white px-6 md:px-20 py-4 shadow flex items-center justify-between">
    <img src="img/logo2.png" class="w-12" alt="Flavia Sportswear">

    <nav class="hidden md:flex gap-8 font-semibold">
      <a href="index.php">BERANDA</a>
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
  <div id="mobileMenu" class="fixed top-0 right-0 h-full w-full max-w-sm bg-white translate-x-full transition-transform duration-300 ease-in-out z-50 flex flex-col">
    <div class="flex justify-end p-6">
      <button id="closeMenu" class="text-3xl">&times;</button>
    </div>

    <nav class="flex flex-col items-center gap-10 mt-10 text-xl font-medium">
      <a href="index.php">BERANDA</a>
      <a href="about.php">TENTANG KAMI</a>
      <a href="pricelist.php">PRICELIST</a>
      <a href="cara-pesan.php">CARA PESAN</a>
      <a href="lacak.php">LACAK PESANAN</a>
      <a href="form-pesan.php" class="bg-red-600 px-4 py-3 rounded text-xs font-semibold text-white hover:bg-red-700">
        PESAN SEKARANG
      </a>
    </nav>
  </div>

  <!-- ================= MAIN ================= -->
  <main class="pt-28 px-6 md:px-20 py-10">
    <section class="w-full mx-auto max-w-3xl bg-white p-6 md:p-8 md:border md:border-gray-200 md:rounded-2xl md:shadow-xl flex flex-col gap-6">

      <!-- Heading -->
      <div class="text-center">
        <h1 class="text-3xl md:text-4xl font-bold">
          Pemesanan <span class="text-emerald-600">Custom Jersey</span>
        </h1>
        <p class="text-gray-500 mt-2">
          Lengkapi data berikut untuk memesan jersey custom sesuai kebutuhan tim Anda.
        </p>
      </div>

      <!-- ================= FORM ================= -->
      <form id="orderForm" class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label class="font-semibold text-gray-700">Nama Pemesan</label>
          <input type="text" id="nama" name="nama" placeholder="Masukkan nama pemesan" class="w-full mt-2 rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
        </div>

        <div>
          <label class="font-semibold text-gray-700">Email Pemesan</label>
          <input type="email" id="email" name="email" placeholder="Contoh: flavia@example.com" class="w-full mt-2 rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
        </div>

        <div>
          <label class="font-semibold text-gray-700">Nomor Telefon / WhatsApp</label>
          <input type="text" id="nohp" name="nohp" placeholder="Contoh: +6281234567890" class="w-full mt-2 rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
        </div>

        <div>
          <label class="font-semibold text-gray-700">Nama Tim</label>
          <input type="text" id="tim" name="tim" placeholder="Contoh: Flavia FC" class="w-full mt-2 rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
        </div>

        <div>
          <label class="font-semibold text-gray-700">Jumlah Jersey</label>
          <input type="number" id="jumlah" name="jumlah" placeholder="Jumlah jersey" class="w-full mt-2 rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
        </div>

        <div>
          <label class="font-semibold text-gray-700">Bahan Jersey</label>
          <select id="bahan" name="bahan" class="w-full mt-2 rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
            <option value="" selected disabled>Pilih Bahan</option>
            <?php
            $res = $conn->query("SELECT * FROM bahan_options");
            while ($r = $res->fetch_assoc()) {
              echo "<option value='{$r['id']}'>{$r['nama']}</option>";
            }
            ?>
          </select>
        </div>

        <div>
          <label class="font-semibold text-gray-700">Pola Jersey</label>
          <select id="pola" name="pola" class="w-full mt-2 rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
            <option value="" selected disabled>Pilih Pola</option>
            <?php
            $res = $conn->query("SELECT * FROM pola_options");
            while ($r = $res->fetch_assoc()) {
              echo "<option value='{$r['id']}'>{$r['nama']}</option>";
            }
            ?>
          </select>
        </div>

        <div>
          <label class="font-semibold text-gray-700">Jenis Kerah</label>
          <select id="kerah" name="kerah" class="w-full mt-2 rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
            <option value="" selected disabled>Pilih Kerah</option>
            <?php
            $res = $conn->query("SELECT * FROM kerah_options");
            while ($r = $res->fetch_assoc()) {
              echo "<option value='{$r['id']}'>{$r['nama']}</option>";
            }
            ?>
          </select>
        </div>

        <div class="md:col-span-2">
          <label class="font-semibold text-gray-700">Catatan Tambahan</label>
          <textarea id="catatan" name="catatan" rows="4" placeholder="Contoh: Warna dominan merah, font nama punggung Arial" class="w-full mt-2 rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition"></textarea>
        </div>

        <div class="md:col-span-2">
          <button type="submit" class="w-full bg-emerald-600 text-white font-semibold py-4 rounded-lg hover:bg-emerald-700 transition">
            Pesan via WhatsApp
          </button>
        </div>
      </form>

      <!-- Info -->
      <div class="bg-emerald-50 border border-emerald-200 text-sm text-gray-700 rounded-lg p-4 md:col-span-2">
        📌 <strong>Referensi desain jersey</strong><br>
        Gambar atau contoh desain dapat dikirim melalui WhatsApp setelah klik
        <b>Pesan via WhatsApp</b>.
      </div>

    </section>
  </main>

  <!-- ================= FOOTER ================= -->
  <footer class="bg-black border-t border-gray-600 text-center px-12 py-8 mt-20">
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

    openMenu.addEventListener("click", () => mobileMenu.classList.remove("translate-x-full"));
    closeMenu.addEventListener("click", () => mobileMenu.classList.add("translate-x-full"));
    document.querySelectorAll("#mobileMenu a").forEach(link => link.addEventListener("click", () => mobileMenu.classList.add("translate-x-full")));

    // FORM SUBMISSION
    document.getElementById("orderForm").addEventListener("submit", function(e) {
      e.preventDefault();

      // Validasi client-side
      const nama = document.getElementById("nama").value.trim();
      const email = document.getElementById("email").value.trim();
      const nohp = document.getElementById("nohp").value.trim();
      const tim = document.getElementById("tim").value.trim();
      const jumlah = document.getElementById("jumlah").value;
      const bahan = document.getElementById("bahan").value;
      const pola = document.getElementById("pola").value;
      const kerah = document.getElementById("kerah").value;

      if (!nama || !email || !nohp || !tim || !jumlah || !bahan || !pola || !kerah) {
        alert("Semua field wajib diisi!");
        return;
      }

      const formData = new URLSearchParams(new FormData(this));
      const submitBtn = this.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerHTML;

      submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses...';
      submitBtn.disabled = true;

      fetch("./server/form-pesan-actions.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded"
          },
          body: formData.toString()
        })
        .then(res => res.json())
        .then(data => {
          if (data.status === "success") {
            alert("✅ Pesanan berhasil dibuat!\n\nInvoice: " + data.invoice + "\n\nAnda akan diarahkan ke WhatsApp untuk melanjutkan pesanan.");
            window.open(data.wa_link, "_blank");
            setTimeout(() => window.location.reload(), 1000);
          } else {
            alert("❌ " + data.msg);
          }
        })
        .catch(() => {
          alert("❌ Terjadi kesalahan. Silakan coba lagi atau hubungi admin.");
        })
        .finally(() => {
          submitBtn.innerHTML = originalText;
          submitBtn.disabled = false;
        });
    });
  </script>

</body>

</html>