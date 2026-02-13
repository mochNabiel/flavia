<!-- HALAMAN EDIT OPSI FORM PEMESANAN DI WEB ADMIN -->
<?php 
require_once "auth.php";
include "../server/config.php"; 
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Opsi - Flavia Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href='https://cdn.boxicons.com/3.0.6/fonts/basic/boxicons.min.css' rel='stylesheet'>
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
        <h1 class="text-3xl font-bold text-gray-900">Opsi Form Pemesanan</h1>

        <!-- GRID CARDS -->
        <div class="w-full flex gap-6">
            <?php
            $opsi_arr = [
                'bahan_options' => ['title' => 'Bahan', 'icon' => 'fa-shirt', 'color' => 'blue', 'key' => 'bahan'],
                'pola_options' => ['title' => 'Pola', 'icon' => 'fa-palette', 'color' => 'purple', 'key' => 'pola'],
                'kerah_options' => ['title' => 'Kerah', 'icon' => 'fa-border-top-left', 'color' => 'orange', 'key' => 'kerah'],
            ];

            foreach ($opsi_arr as $tbl => $config):
                $res = $conn->query("SELECT * FROM {$tbl} ORDER BY id ASC");
                $count = $res->num_rows;
                $color = $config['color'];
            ?>
                <div class="flex-1 bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden">
                    <!-- HEADER CARD -->
                    <div class="bg-gradient-to-r from-<?= $color ?>-500 to-<?= $color ?>-600 text-white p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                                <i class="fa-solid <?= $config['icon'] ?> text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg"><?= $config['title'] ?></h3>
                                <p class="text-xs text-white/80"><?= $count ?> opsi</p>
                            </div>
                        </div>
                    </div>

                    <!-- LIST ITEMS -->
                    <div class="p-4 max-h-96 overflow-y-auto">
                        <?php if ($count > 0): ?>
                            <ul class="space-y-2" id="list-<?= $tbl ?>">
                                <?php while ($o = $res->fetch_assoc()): ?>
                                    <li class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition group" data-id="<?= $o['id'] ?>">
                                        <!-- TEXT MODE -->
                                        <span class="option-text flex-1 font-medium text-gray-700" data-tbl="<?= $tbl ?>" data-id="<?= $o['id'] ?>">
                                            <?= htmlspecialchars($o['nama']) ?>
                                        </span>

                                        <!-- EDIT MODE -->
                                        <input
                                            type="text"
                                            value="<?= htmlspecialchars($o['nama']) ?>"
                                            class="option-input hidden flex-1 border border-gray-300 px-3 py-1.5 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-<?= $color ?>-500"
                                            data-tbl="<?= $tbl ?>"
                                            data-id="<?= $o['id'] ?>">

                                        <!-- ACTION BUTTONS -->
                                        <div class="flex items-center gap-2">
                                            <!-- Default Actions -->
                                            <div class="action-btns flex gap-1" data-id="<?= $o['id'] ?>">
                                                <button class="edit-btn text-blue-600 hover:text-blue-700 p-1.5 hover:bg-blue-50 rounded transition"
                                                    data-tbl="<?= $tbl ?>"
                                                    data-id="<?= $o['id'] ?>"
                                                    title="Edit">
                                                    <i class="fa-solid fa-edit text-sm"></i>
                                                </button>
                                                <button class="delete-btn text-red-600 hover:text-red-700 p-1.5 hover:bg-red-50 rounded transition"
                                                    data-tbl="<?= $tbl ?>"
                                                    data-id="<?= $o['id'] ?>"
                                                     data-nama="<?= htmlspecialchars($o['nama']) ?>"
                                                    title="Hapus">
                                                    <i class="fa-solid fa-trash text-sm"></i>
                                                </button>
                                            </div>

                                            <!-- Edit Mode Actions -->
                                            <div class="edit-actions hidden gap-1" data-id="<?= $o['id'] ?>">
                                                <button class="save-btn text-emerald-600 hover:text-emerald-700 p-1.5 hover:bg-emerald-50 rounded transition"
                                                    data-tbl="<?= $tbl ?>"
                                                    data-id="<?= $o['id'] ?>"
                                                    title="Simpan">
                                                    <i class="fa-solid fa-check text-sm"></i>
                                                </button>
                                                <button class="cancel-btn text-gray-600 hover:text-gray-700 p-1.5 hover:bg-gray-100 rounded transition"
                                                    data-tbl="<?= $tbl ?>"
                                                    data-id="<?= $o['id'] ?>"
                                                    title="Batal">
                                                    <i class="fa-solid fa-times text-sm"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                        <?php else: ?>
                            <div class="text-center py-8 text-gray-400">
                                <i class="fa-solid fa-inbox text-3xl mb-2"></i>
                                <p class="text-sm">Belum ada opsi</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- ADD FORM -->
                    <div class="p-4 bg-gray-50 border-t border-gray-200">
                        <form class="add-form flex gap-2" data-tbl="<?= $tbl ?>">
                            <input
                                type="text"
                                name="nama"
                                placeholder="Tambah <?= $config['title'] ?>..."
                                required
                                class="flex-1 border border-gray-300 px-3 py-2 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-<?= $color ?>-500">
                            <button
                                type="submit"
                                class="px-4 py-2 bg-<?= $color ?>-600 text-white rounded-lg hover:bg-<?= $color ?>-700 transition text-sm font-medium">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <!-- MODAL KONFIRMASI HAPUS -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="bg-red-600 text-white p-6">
                <h2 class="text-xl font-bold flex items-center gap-2">
                    <i class="fa-solid fa-trash"></i> Konfirmasi Hapus
                </h2>
            </div>
            <div class="p-6">
                <p class="text-gray-700 mb-4">Apakah Anda yakin ingin menghapus opsi ini?</p>
                <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                    <p class="text-sm text-gray-600">Opsi: <span id="deleteOptionName" class="font-bold text-gray-800"></span></p>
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
                    <i class="fa-solid fa-trash"></i> Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        let optionToDelete = null;

        /* ================= TAMBAH OPSI ================= */
        document.querySelectorAll('.add-form').forEach(form => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();

                const tbl = form.dataset.tbl;
                const nama = form.querySelector('input[name="nama"]').value.trim();

                if (!nama) {
                    alert('Nama opsi tidak boleh kosong');
                    return;
                }

                const formData = new URLSearchParams();
                formData.append('action', 'create');
                formData.append('tbl', tbl);
                formData.append('nama', nama);

                try {
                    const res = await fetch('../server/options-actions.php', {
                        method: 'POST',
                        body: formData
                    });

                    const data = await res.json();

                    if (data.status === 'success') {
                        alert('✅ Opsi berhasil ditambahkan!');
                        location.reload();
                    } else {
                        alert('❌ ' + data.msg);
                    }
                } catch (err) {
                    alert('❌ Terjadi kesalahan saat menambah opsi');
                }
            });
        });

        /* ================= EDIT MODE ================= */
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const tbl = btn.dataset.tbl;

                // Hide text, show input
                document.querySelector(`.option-text[data-tbl="${tbl}"][data-id="${id}"]`).classList.add('hidden');
                document.querySelector(`.option-input[data-tbl="${tbl}"][data-id="${id}"]`).classList.remove('hidden');

                // Hide default actions, show edit actions
                document.querySelector(`.action-btns[data-id="${id}"]`).classList.add('hidden');
                document.querySelector(`.edit-actions[data-id="${id}"]`).classList.remove('hidden');
                document.querySelector(`.edit-actions[data-id="${id}"]`).classList.add('flex');

                // Focus input
                document.querySelector(`.option-input[data-tbl="${tbl}"][data-id="${id}"]`).focus();
            });
        });

        /* ================= CANCEL EDIT ================= */
        document.querySelectorAll('.cancel-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const tbl = btn.dataset.tbl;

                // Show text, hide input
                document.querySelector(`.option-text[data-tbl="${tbl}"][data-id="${id}"]`).classList.remove('hidden');
                document.querySelector(`.option-input[data-tbl="${tbl}"][data-id="${id}"]`).classList.add('hidden');

                // Show default actions, hide edit actions
                document.querySelector(`.action-btns[data-id="${id}"]`).classList.remove('hidden');
                document.querySelector(`.edit-actions[data-id="${id}"]`).classList.add('hidden');
                document.querySelector(`.edit-actions[data-id="${id}"]`).classList.remove('flex');

                // Reset input value
                const originalText = document.querySelector(`.option-text[data-tbl="${tbl}"][data-id="${id}"]`).textContent.trim();
                document.querySelector(`.option-input[data-tbl="${tbl}"][data-id="${id}"]`).value = originalText;
            });
        });

        /* ================= SAVE EDIT ================= */
        document.querySelectorAll('.save-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const id = btn.dataset.id;
                const tbl = btn.dataset.tbl;
                const input = document.querySelector(`.option-input[data-tbl="${tbl}"][data-id="${id}"]`);
                const nama = input.value.trim();

                if (!nama) {
                    alert('Nama opsi tidak boleh kosong');
                    input.focus();
                    return;
                }

                const formData = new URLSearchParams();
                formData.append('action', 'update');
                formData.append('tbl', tbl);
                formData.append('id', id);
                formData.append('nama', nama);

                try {
                    const res = await fetch('../server/options-actions.php', {
                        method: 'POST',
                        body: formData
                    });

                    const data = await res.json();

                    if (data.status === 'success') {
                        alert('✅ Opsi berhasil diperbarui!');
                        location.reload();
                    } else {
                        alert('❌ ' + data.msg);
                    }
                } catch (err) {
                    alert('❌ Terjadi kesalahan saat menyimpan perubahan');
                }
            });
        });

        /* ================= DELETE OPSI ================= */
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const tbl = btn.dataset.tbl;
                const nama = btn.dataset.nama;

                optionToDelete = {
                    id,
                    tbl
                };
                document.getElementById('deleteOptionName').textContent = nama;
                document.getElementById('deleteModal').classList.remove('hidden');
                document.getElementById('deleteModal').classList.add('flex');
            });
        });

        document.getElementById('cancelDelete').addEventListener('click', () => {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
            optionToDelete = null;
        });

        document.getElementById('confirmDelete').addEventListener('click', async () => {
            if (!optionToDelete) return;

            const formData = new URLSearchParams();
            formData.append('action', 'delete');
            formData.append('tbl', optionToDelete.tbl);
            formData.append('id', optionToDelete.id);

            try {
                const res = await fetch('../server/options-actions.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await res.json();

                if (data.status === 'success') {
                    alert('✅ Opsi berhasil dihapus!');
                    location.reload();
                } else {
                    alert('❌ ' + data.msg);
                }
            } catch (err) {
                alert('❌ Terjadi kesalahan saat menghapus opsi');
            }
        });

        /* ================= CLOSE MODAL ON OUTSIDE CLICK ================= */
        document.getElementById('deleteModal').addEventListener('click', (e) => {
            if (e.target === document.getElementById('deleteModal')) {
                document.getElementById('deleteModal').classList.add('hidden');
                document.getElementById('deleteModal').classList.remove('flex');
                optionToDelete = null;
            }
        });

        /* ================= ENTER KEY TO SAVE ================= */
        document.querySelectorAll('.option-input').forEach(input => {
            input.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const id = input.dataset.id;
                    const tbl = input.dataset.tbl;
                    document.querySelector(`.save-btn[data-tbl="${tbl}"][data-id="${id}"]`).click();
                }
            });
        });
    </script>
</body>

</html>