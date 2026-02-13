<!-- HALAMAN LOGIN ADMIN -->
<?php
session_start();
include "../server/config.php";

$error = "";

if (isset($_SESSION['admin_login'])) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
    $admin = mysqli_fetch_assoc($q);

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_login'] = true;
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login Admin - Flavia Sportwear</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-black via-neutral-900 to-red-700 flex items-center justify-center px-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">

        <!-- HEADER BRAND -->
        <div class="bg-black text-white text-center py-6 px-4">
            <h1 class="text-2xl font-extrabold tracking-wide">
                FLAVIA <span class="text-red-500">SPORTWEAR</span>
            </h1>
            <p class="text-sm text-gray-300 mt-1">
                Sistem Admin Pemesanan Custom Jersey
            </p>
        </div>

        <!-- CONTENT -->
        <div class="p-8 space-y-6">

            <div class="text-center">
                <h2 class="text-xl font-bold text-gray-800">
                    Login Admin
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Silakan masuk untuk mengelola data pesanan
                </p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-300 text-red-700 p-3 rounded-lg text-sm text-center">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block font-semibold text-gray-700">Username</label>
                    <input type="text" name="username" required
                        class="w-full mt-2 border border-gray-300 rounded-lg px-4 py-3 
                        focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700">Password</label>
                    <input type="password" name="password" required
                        class="w-full mt-2 border border-gray-300 rounded-lg px-4 py-3 
                        focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                </div>

                <button type="submit" name="login"
                    class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold 
                    hover:bg-red-700 transition duration-200">
                    Login
                </button>
            </form>

            <!-- FOOTNOTE -->
            <div class="text-center text-xs text-gray-400 mt-6">
                © <?= date('Y') ?> Flavia Sportwear • Admin Panel
            </div>
        </div>
    </div>

</body>

</html>