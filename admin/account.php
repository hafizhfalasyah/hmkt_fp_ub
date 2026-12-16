<?php
    require_once __DIR__ . "/includes/helpers.php";
    require_once __DIR__ . "/../config.php";
    admin_session_start();
    require_admin();

    $self_id = (int) $_SESSION['admin_id'];

    // Ganti password sendiri
    if (isset($_POST['change_password'])) {
        csrf_guard('account.php', $_POST['csrf_token'] ?? null);

        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $key = 'pwchange:' . $self_id;

        $stmt = $conn->prepare("SELECT password FROM admin WHERE id = ?");
        $stmt->bind_param("i", $self_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (throttle_blocked($key, 5) > 0) {
            flash_set('error', 'Terlalu banyak percobaan. Coba lagi beberapa menit lagi.');
        } elseif (!$row || !password_verify($current, $row['password'])) {
            throttle_hit($key);
            flash_set('error', 'Password saat ini salah.');
        } elseif (strlen($new) < MIN_PASSWORD_LENGTH) {
            flash_set('error', 'Password baru minimal ' . MIN_PASSWORD_LENGTH . ' karakter.');
        } elseif ($new !== $confirm) {
            flash_set('error', 'Konfirmasi password baru tidak cocok.');
        } elseif (hash_equals($current, $new)) {
            flash_set('error', 'Password baru harus berbeda dari password saat ini.');
        } else {
            try {
                $hash = password_hash($new, PASSWORD_BCRYPT);
                $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE id = ?");
                $stmt->bind_param("si", $hash, $self_id);
                $stmt->execute();
                throttle_reset($key);

                // Sesi lain milik akun ini otomatis tidak berlaku (sidik jari password berubah).
                session_regenerate_id(true);
                $_SESSION['pwfp'] = password_fingerprint($hash);
                flash_set('success', 'Password berhasil diganti. Sesi login di perangkat lain otomatis dikeluarkan.');
            } catch (Throwable $e) {
                flash_set('error', db_error_message($e, 'mengganti password'));
            }
        }
        redirect('account.php');
    }

    // Hapus admin lain
    if (isset($_GET['delete'])) {
        csrf_guard('account.php', $_GET['csrf_token'] ?? null);
        $id = (int) $_GET['delete'];
        $total = (int) $conn->query("SELECT COUNT(*) AS total FROM admin")->fetch_assoc()['total'];

        if ($id === $self_id) {
            flash_set('error', 'Anda tidak dapat menghapus akun yang sedang dipakai.');
        } elseif ($total <= 1) {
            flash_set('error', 'Admin terakhir tidak dapat dihapus.');
        } else {
            try {
                $stmt = $conn->prepare("DELETE FROM admin WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                flash_set($stmt->affected_rows > 0 ? 'success' : 'error',
                    $stmt->affected_rows > 0 ? 'Akun admin dihapus dan sesinya langsung tidak berlaku.' : 'Akun admin tidak ditemukan.');
            } catch (Throwable $e) {
                flash_set('error', db_error_message($e, 'menghapus akun admin'));
            }
        }
        redirect('account.php');
    }

    $admins = $conn->query("SELECT id, name, email, created_at FROM admin ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
    $active_menu = 'account';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Admin | Admin</title>
    <link href="../css/output.css" rel="stylesheet">
    <script src="assets/admin.js" defer></script>
</head>
<body class="bg-gray-100 flex">
    <?php include __DIR__ . "/includes/sidebar.php"; ?>

    <main class="flex-1 p-8 ml-64 h-screen overflow-auto">
        <div class="bg-white shadow-md p-4 rounded-lg mb-6 flex justify-between items-center">
            <h1 class="text-xl font-bold">Akun Admin</h1>
            <a href="register.php" class="bg-blue-500 text-white px-4 py-2 rounded text-sm">+ Tambah Admin</a>
        </div>

        <?php echo flash_render(); ?>

        <section class="bg-white shadow-md p-6 rounded-lg mb-6 max-w-xl">
            <h2 class="text-lg font-semibold mb-4">Ganti Password</h2>
            <form method="POST" class="space-y-3">
                <?php echo csrf_field(); ?>
                <input type="password" name="current_password" placeholder="Password saat ini" required autocomplete="current-password" class="border p-2 w-full">
                <input type="password" name="new_password" placeholder="Password baru (min. <?php echo MIN_PASSWORD_LENGTH; ?> karakter)" required minlength="<?php echo MIN_PASSWORD_LENGTH; ?>" autocomplete="new-password" class="border p-2 w-full">
                <input type="password" name="confirm_password" placeholder="Ulangi password baru" required minlength="<?php echo MIN_PASSWORD_LENGTH; ?>" autocomplete="new-password" class="border p-2 w-full">
                <button type="submit" name="change_password" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan Password</button>
            </form>
        </section>

        <section>
            <h2 class="text-lg font-semibold mb-3">Daftar Admin</h2>
            <p class="text-sm text-gray-600 mb-3">Hapus akun yang tidak dikenal. Akun yang dihapus langsung kehilangan akses.</p>
            <table class="w-full bg-white shadow-md rounded-lg overflow-hidden">
                <thead>
                    <tr class="bg-blue-500 text-white text-center">
                        <th class="px-4 py-2">No</th>
                        <th class="px-4 py-2">Nama</th>
                        <th class="px-4 py-2">Email</th>
                        <th class="px-4 py-2">Dibuat</th>
                        <th class="px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($admins as $admin): ?>
                        <tr class="border-b text-center">
                            <td class="px-4 py-2"><?php echo $no++; ?></td>
                            <td class="px-4 py-2"><?php echo e($admin['name']); ?><?php echo (int) $admin['id'] === $self_id ? ' <span class="text-xs text-green-700">(Anda)</span>' : ''; ?></td>
                            <td class="px-4 py-2"><?php echo e($admin['email']); ?></td>
                            <td class="px-4 py-2"><?php echo e($admin['created_at']); ?></td>
                            <td class="px-4 py-2">
                                <?php if ((int) $admin['id'] !== $self_id): ?>
                                    <a href="?delete=<?php echo (int) $admin['id']; ?>&<?php echo csrf_query(); ?>" data-confirm="Hapus akun admin ini? Tindakan tidak bisa dibatalkan." class="bg-red-500 text-white px-2 py-1 rounded">Hapus</a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
