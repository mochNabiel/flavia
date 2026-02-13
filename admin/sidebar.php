<!-- SIDEBAR ADMIN -->
<?php
$current_page = basename($_SERVER['PHP_SELF']); // ambil nama file saat ini
?>
<aside class="w-64 p-4 rounded-2xl bg-white shadow-md flex flex-col h-full">
    <div class="flex items-center gap-2 px-4 py-3 font-semibold mb-6">
        <img src="../img/logo2.png" alt="Flavia Logo" class="w-8">
        <span class="text-lg">Flavia Admin</span>
    </div>
    <nav class="flex-1 flex flex-col justify-between">
        <div class="space-y-2">
            <a href="dashboard.php" class="flex items-center gap-2 px-4 py-3 rounded-lg transition
                <?php if ($current_page == 'dashboard.php') echo 'bg-sky-50 text-sky-500'; ?> hover:bg-sky-50 hover:text-sky-500">
                <i class='bx bx-dashboard text-xl'></i> Dashboard
            </a>
            <a href="orders.php" class="flex items-center gap-2 px-4 py-3 rounded-lg transition
                <?php if ($current_page == 'orders.php') echo 'bg-sky-50 text-sky-500'; ?> hover:bg-sky-50 hover:text-sky-500">
                <i class='bx bx-basket text-xl'></i> Pesanan
            </a>
            <a href="customers.php" class="flex items-center gap-2 px-4 py-3 rounded-lg transition
                <?php if ($current_page == 'customers.php') echo 'bg-sky-50 text-sky-500'; ?> hover:bg-sky-50 hover:text-sky-500">
                <i class='bx bx-user text-xl'></i> Customer
            </a>
            <a href="options.php" class="flex items-center gap-2 px-4 py-3 rounded-lg transition
                <?php if ($current_page == 'options.php') echo 'bg-sky-50 text-sky-500'; ?> hover:bg-sky-50 hover:text-sky-500">
                <i class='bx bx-cog text-xl'></i> Opsi
            </a>
        </div>
        <a href="logout.php" class="flex items-center gap-2 px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 transition">
            <i class='bx bx-arrow-out-right-square-half text-xl'></i> Logout
        </a>
    </nav>
</aside>