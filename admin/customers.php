<!-- FILE UNTUK MENU CUSTOMER DI WEB ADMIN -->
<?php
require_once "auth.php";
include "../server/config.php";

/* ================= FILTER ================= */
$customerId = $_GET['customer_id'] ?? null;
$search = $_GET['search'] ?? '';

if ($customerId) {
    // PRIORITAS 1: Exact ID (klik dari orders)
    $stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
    $stmt->bind_param("i", $customerId);
    $stmt->execute();
    $customers = $stmt->get_result();
} elseif ($search) {
    // PRIORITAS 2: Manual search (fuzzy)
    $stmt = $conn->prepare("
        SELECT * FROM customers
        WHERE nama LIKE ?
           OR email LIKE ?
           OR nohp LIKE ?
        ORDER BY created_at DESC
    ");
    $like = "%$search%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $customers = $stmt->get_result();
} else {
    $customers = $conn->query("SELECT * FROM customers ORDER BY created_at DESC");
}

/* ================= COUNT STATISTICS ================= */
$count_all = $conn->query("SELECT COUNT(*) as total FROM customers")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Customer - Flavia Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.boxicons.com/3.0.6/fonts/basic/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        .dropdown-menu {
            opacity: 0;
            transform: translateY(-10px);
            transition: opacity 0.2s, transform 0.2s;
            pointer-events: none;
        }

        .dropdown-menu.active {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
    </style>
</head>

<body class="bg-sky-50 w-full flex h-screen p-4">

    <?php include 'sidebar.php'; ?>

    <main class="flex-1 px-8 flex flex-col gap-4 overflow-auto">
        <!-- HEADER -->
        <h1 class="text-3xl font-bold text-gray-900">Daftar Customer</h1>

        <!-- SEARCH BAR - MODERN DESIGN -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <form method="GET" class="space-y-4">
                <div class="flex gap-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-search text-gray-400"></i>
                        </div>
                        <input
                            type="text"
                            name="search"
                            value="<?= htmlspecialchars($search) ?>"
                            placeholder="Cari nama, email, atau nomor WhatsApp..."
                            class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                    </div>

                    <button type="submit" class="px-12 py-3 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 transition">
                        Cari
                    </button>

                    <?php if ($search): ?>
                        <a href="customers.php" class="px-6 py-3 bg-gray-100 text-gray-600 rounded-lg font-medium hover:bg-gray-200 transition">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>

                <div class="flex items-center justify-between text-sm text-gray-500">
                    <span>Total customer: <strong class="text-gray-900"><?= $count_all ?></strong></span>
                    <button type="button" id="addCustomerBtn" class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i> Tambah Customer
                    </button>
                </div>
            </form>
        </div>

        <!-- TABLE -->
        <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No WhatsApp</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if ($customers->num_rows > 0): ?>
                            <?php while ($c = $customers->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition" data-id="<?= $c['id'] ?>">
                                    <!-- AKSI DROPDOWN -->
                                    <td class="px-4 py-3">
                                        <div class="relative action-dropdown">
                                            <!-- Dots Button (Default) -->
                                            <button class="dots-btn text-gray-400 hover:text-gray-600 p-2 hover:bg-gray-100 rounded-lg transition" data-id="<?= $c['id'] ?>">
                                                <i class="fa-solid fa-ellipsis-h"></i>
                                            </button>

                                            <!-- Edit Controls (Hidden by default) -->
                                            <div class="edit-controls hidden flex gap-2" data-id="<?= $c['id'] ?>">
                                                <button class="save-btn bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-emerald-700 transition" data-id="<?= $c['id'] ?>">
                                                    <i class="fa-solid fa-check"></i> Simpan
                                                </button>
                                                <button class="cancel-btn bg-gray-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-gray-700 transition" data-id="<?= $c['id'] ?>">
                                                    <i class="fa-solid fa-times"></i> Batal
                                                </button>
                                            </div>

                                            <!-- Dropdown Menu -->
                                            <div class="dropdown-menu absolute left-0 mt-2 w-40 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-10" data-id="<?= $c['id'] ?>">
                                                <button class="edit-option w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-50 transition flex items-center gap-2" data-id="<?= $c['id'] ?>">
                                                    <i class="fa-solid fa-edit text-blue-600"></i>
                                                    <span>Edit</span>
                                                </button>
                                                <div class="border-t border-gray-100 my-1"></div>
                                                <button class="delete-option w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 transition flex items-center gap-2"
                                                    data-id="<?= $c['id'] ?>"
                                                    data-nama="<?= htmlspecialchars($c['nama']) ?>">
                                                    <i class="fa-solid fa-trash"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-4 py-3 text-gray-500">#<?= $c['id'] ?></td>

                                    <!-- NAMA (Editable) -->
                                    <td class="px-4 py-3">
                                        <span class="nama-text font-medium text-gray-900" data-id="<?= $c['id'] ?>">
                                            <?= htmlspecialchars($c['nama']) ?>
                                        </span>
                                        <input
                                            type="text"
                                            value="<?= htmlspecialchars($c['nama']) ?>"
                                            class="nama-input hidden border border-gray-300 px-3 py-1.5 rounded-lg w-full focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                            data-id="<?= $c['id'] ?>"
                                            placeholder="Nama customer">
                                    </td>

                                    <!-- EMAIL (Editable) -->
                                    <td class="px-4 py-3">
                                        <span class="email-text text-gray-700" data-id="<?= $c['id'] ?>">
                                            <?= htmlspecialchars($c['email']) ?>
                                        </span>
                                        <input
                                            type="email"
                                            value="<?= htmlspecialchars($c['email']) ?>"
                                            class="email-input hidden border border-gray-300 px-3 py-1.5 rounded-lg w-full focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                            data-id="<?= $c['id'] ?>"
                                            placeholder="email@example.com">
                                    </td>

                                    <!-- NO HP (Editable) -->
                                    <td class="px-4 py-3">
                                        <span class="nohp-text text-gray-700" data-id="<?= $c['id'] ?>">
                                            <?= htmlspecialchars($c['nohp']) ?>
                                        </span>
                                        <input
                                            type="text"
                                            value="<?= htmlspecialchars($c['nohp']) ?>"
                                            class="nohp-input hidden border border-gray-300 px-3 py-1.5 rounded-lg w-full focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                            data-id="<?= $c['id'] ?>"
                                            placeholder="08xxxxxxxxxx">
                                    </td>

                                    <td class="px-4 py-3 text-gray-500 text-xs">
                                        <?= date('d M Y H:i', strtotime($c['created_at'])) ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="p-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <i class="fa-solid fa-user-slash text-5xl mb-4"></i>
                                        <p class="text-lg font-medium text-gray-600">Tidak ada data customer</p>
                                        <?php if ($search): ?>
                                            <p class="text-sm mt-2 text-gray-500">Tidak ditemukan hasil untuk: <strong>"<?= htmlspecialchars($search) ?>"</strong></p>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- MODAL TAMBAH CUSTOMER -->
    <div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="bg-emerald-600 text-white p-6">
                <h2 class="text-xl font-bold flex items-center gap-2">
                    <i class="fa-solid fa-user-plus"></i> Tambah Customer Baru
                </h2>
            </div>
            <form id="addCustomerForm" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                    <input
                        type="text"
                        name="nama"
                        required
                        class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500"
                        placeholder="Nama lengkap">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input
                        type="email"
                        name="email"
                        required
                        class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500"
                        placeholder="email@example.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No WhatsApp</label>
                    <input
                        type="text"
                        name="nohp"
                        required
                        class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500"
                        placeholder="08xxxxxxxxxx">
                </div>
                <div class="flex justify-end gap-2 pt-4">
                    <button type="button" id="cancelAdd" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                        <i class="fa-solid fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="bg-red-600 text-white p-6">
                <h2 class="text-xl font-bold flex items-center gap-2">
                    <i class="fa-solid fa-trash"></i> Konfirmasi Hapus
                </h2>
            </div>
            <div class="p-6">
                <p class="text-gray-700 mb-4">Apakah Anda yakin ingin menghapus customer ini?</p>
                <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                    <p class="text-sm text-gray-600">Customer: <span id="deleteCustomerName" class="font-bold text-gray-800"></span></p>
                </div>
                <p class="text-xs text-red-600 mt-4 font-semibold flex items-start gap-2">
                    <i class="fa-solid fa-exclamation-triangle mt-0.5"></i>
                    <span>Tindakan ini tidak dapat dibatalkan!</span>
                </p>
            </div>
            <div class="p-4 bg-gray-50 flex justify-end gap-2 border-t border-gray-200">
                <button id="cancelDelete" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                    Batal
                </button>
                <button id="confirmDelete" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    <i class="fa-solid fa-trash"></i> Ya, Hapus Customer
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentEditId = null;
        let customerToDelete = null;

        /* ================= DROPDOWN TOGGLE ================= */
        document.querySelectorAll('.dots-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const id = btn.dataset.id;
                const dropdown = document.querySelector(`.dropdown-menu[data-id="${id}"]`);

                // Close all other dropdowns
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    if (menu !== dropdown) {
                        menu.classList.remove('active');
                    }
                });

                dropdown.classList.toggle('active');
            });
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.action-dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.remove('active');
                });
            }
        });

        /* ================= EDIT MODE ================= */
        document.querySelectorAll('.edit-option').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                currentEditId = id;

                // Hide dropdown and dots button
                document.querySelector(`.dropdown-menu[data-id="${id}"]`).classList.remove('active');
                document.querySelector(`.dots-btn[data-id="${id}"]`).classList.add('hidden');

                // Show edit controls
                document.querySelector(`.edit-controls[data-id="${id}"]`).classList.remove('hidden');

                // Show input fields
                document.querySelector(`.nama-text[data-id="${id}"]`).classList.add('hidden');
                document.querySelector(`.nama-input[data-id="${id}"]`).classList.remove('hidden');

                document.querySelector(`.email-text[data-id="${id}"]`).classList.add('hidden');
                document.querySelector(`.email-input[data-id="${id}"]`).classList.remove('hidden');

                document.querySelector(`.nohp-text[data-id="${id}"]`).classList.add('hidden');
                document.querySelector(`.nohp-input[data-id="${id}"]`).classList.remove('hidden');
            });
        });

        /* ================= CANCEL EDIT ================= */
        document.querySelectorAll('.cancel-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;

                // Show dots button
                document.querySelector(`.dots-btn[data-id="${id}"]`).classList.remove('hidden');

                // Hide edit controls
                document.querySelector(`.edit-controls[data-id="${id}"]`).classList.add('hidden');

                // Reset display
                document.querySelector(`.nama-text[data-id="${id}"]`).classList.remove('hidden');
                document.querySelector(`.nama-input[data-id="${id}"]`).classList.add('hidden');

                document.querySelector(`.email-text[data-id="${id}"]`).classList.remove('hidden');
                document.querySelector(`.email-input[data-id="${id}"]`).classList.add('hidden');

                document.querySelector(`.nohp-text[data-id="${id}"]`).classList.remove('hidden');
                document.querySelector(`.nohp-input[data-id="${id}"]`).classList.add('hidden');

                currentEditId = null;
            });
        });

        /* ================= SAVE CHANGES ================= */
        document.querySelectorAll('.save-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const id = btn.dataset.id;
                const nama = document.querySelector(`.nama-input[data-id="${id}"]`).value.trim();
                const email = document.querySelector(`.email-input[data-id="${id}"]`).value.trim();
                const nohp = document.querySelector(`.nohp-input[data-id="${id}"]`).value.trim();

                if (!nama || !email || !nohp) {
                    alert('Semua field harus diisi');
                    return;
                }

                if (!email.includes('@')) {
                    alert('Email tidak valid');
                    return;
                }

                const formData = new URLSearchParams();
                formData.append('action', 'update');
                formData.append('id', id);
                formData.append('nama', nama);
                formData.append('email', email);
                formData.append('nohp', nohp);

                try {
                    const res = await fetch('../server/customer-actions.php', {
                        method: 'POST',
                        body: formData
                    });

                    const data = await res.json();

                    if (data.status === 'success') {
                        alert('✅ Data berhasil disimpan!');
                        location.reload();
                    } else {
                        alert('❌ ' + data.msg);
                    }
                } catch (err) {
                    alert('❌ Terjadi kesalahan saat menyimpan data');
                }
            });
        });

        /* ================= HAPUS CUSTOMER ================= */
        document.querySelectorAll('.delete-option').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const nama = btn.dataset.nama;

                // Close dropdown
                document.querySelector(`.dropdown-menu[data-id="${id}"]`).classList.remove('active');

                customerToDelete = id;
                document.getElementById('deleteCustomerName').textContent = nama;
                document.getElementById('deleteModal').classList.remove('hidden');
                document.getElementById('deleteModal').classList.add('flex');
            });
        });

        document.getElementById('cancelDelete').addEventListener('click', () => {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
            customerToDelete = null;
        });

        document.getElementById('confirmDelete').addEventListener('click', async () => {
            if (!customerToDelete) return;

            const formData = new URLSearchParams();
            formData.append('action', 'delete');
            formData.append('id', customerToDelete);

            try {
                const res = await fetch('../server/customer-actions.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await res.json();

                if (data.status === 'success') {
                    alert('✅ Customer berhasil dihapus!');
                    location.reload();
                } else {
                    alert('❌ ' + data.msg);
                }
            } catch (err) {
                alert('❌ Terjadi kesalahan');
            }
        });

        /* ================= TAMBAH CUSTOMER ================= */
        document.getElementById('addCustomerBtn').addEventListener('click', () => {
            document.getElementById('addModal').classList.remove('hidden');
            document.getElementById('addModal').classList.add('flex');
        });

        document.getElementById('cancelAdd').addEventListener('click', () => {
            document.getElementById('addModal').classList.add('hidden');
            document.getElementById('addModal').classList.remove('flex');
            document.getElementById('addCustomerForm').reset();
        });

        document.getElementById('addCustomerForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(e.target);
            formData.append('action', 'create');

            try {
                const res = await fetch('../server/customer-actions.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await res.json();

                if (data.status === 'success') {
                    alert('✅ Customer berhasil ditambahkan!');
                    location.reload();
                } else {
                    alert('❌ ' + data.msg);
                }
            } catch (err) {
                alert('❌ Terjadi kesalahan');
            }
        });

        /* ================= CLOSE MODAL ON OUTSIDE CLICK ================= */
        [document.getElementById('addModal'), document.getElementById('deleteModal')].forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
            });
        });
    </script>
</body>

</html>