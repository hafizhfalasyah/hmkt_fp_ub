<?php
    require_once __DIR__ . "/includes/helpers.php";
    require_once __DIR__ . "/../config.php";
    admin_session_start();

    // Sudah login (dan sesi masih valid): langsung ke dashboard
    if (!empty($_SESSION['admin_logged_in']) && !empty($_SESSION['admin_id'])) {
        redirect("dashboard.php");
    }

    $max_per_email = 5;
    $max_per_ip = 20;

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = trim($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $email_key = 'email:' . strtolower($email);
        $ip_key = 'ip:' . client_ip();

        $wait = max(throttle_blocked($email_key, $max_per_email), throttle_blocked($ip_key, $max_per_ip));

        if (!csrf_valid($_POST['csrf_token'] ?? null)) {
            $error = "Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.";
        } elseif ($wait > 0) {
            $error = "Terlalu banyak percobaan login. Coba lagi dalam " . ceil($wait / 60) . " menit.";
        } else {
            // Ambil data admin dari database
            $stmt = $conn->prepare("SELECT id, name, password FROM admin WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $admin = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            // password_verify selalu dijalankan (hash tiruan bila email tidak ada)
            // supaya waktu respon tidak membocorkan email yang terdaftar.
            $valid = password_verify($password, $admin['password'] ?? DUMMY_PASSWORD_HASH) && $admin;

            if ($valid) {
                throttle_reset($email_key);
                if (password_needs_rehash($admin['password'], PASSWORD_BCRYPT)) {
                    $new_hash = password_hash($password, PASSWORD_BCRYPT);
                    $upd = $conn->prepare("UPDATE admin SET password = ? WHERE id = ?");
                    $upd->bind_param("si", $new_hash, $admin['id']);
                    $upd->execute();
                    $admin['password'] = $new_hash;
                }
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = (int) $admin['id'];
                $_SESSION['email'] = $email;
                $_SESSION['pwfp'] = password_fingerprint($admin['password']);
                $_SESSION['login_time'] = time();
                $_SESSION['last_active'] = time();
                unset($_SESSION['csrf_token']);
                redirect("dashboard.php");
            }

            throttle_hit($email_key);
            throttle_hit($ip_key);
            $error = "Email atau password salah!";
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link href="../css/output.css" rel="stylesheet">
</head>
<body class="flex items-center justify-center h-screen bg-gray-100">
    <div class="bg-white p-8 rounded-lg shadow-lg w-96">
        <h2 class="text-2xl font-semibold text-center mb-4">Login Admin</h2>

        <?php if (isset($error)) : ?>
            <p class="text-red-500 text-sm text-center"><?php echo e($error); ?></p>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" required autocomplete="username" value="<?php echo e($_POST['email'] ?? ''); ?>" class="mt-1 block w-full p-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password" class="mt-1 block w-full p-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition">Login</button>
        </form>
    </div>
</body>
</html>
