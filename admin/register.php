<?php
    require_once __DIR__ . "/includes/helpers.php";
    // Pendaftaran admin baru hanya boleh dilakukan oleh admin yang sudah login.
    require_once __DIR__ . "/../config.php";
    require_admin();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        csrf_guard('register.php', $_POST['csrf_token'] ?? null);

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        // Validasi input
        if ($name === '' || $email === '' || $password === '') {
            $error = "Semua kolom harus diisi!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Format email tidak valid!";
        } elseif (mb_strlen($name) > 100 || mb_strlen($email) > 100) {
            $error = "Nama dan email maksimal 100 karakter!";
        } elseif (strlen($password) < MIN_PASSWORD_LENGTH) {
            $error = "Password minimal " . MIN_PASSWORD_LENGTH . " karakter!";
        } else {
            // Cek apakah email sudah terdaftar
            $stmt = $conn->prepare("SELECT id FROM admin WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $error = "Email sudah digunakan, silakan gunakan email lain!";
            } else {
                // Hash password menggunakan bcrypt
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);

                // Simpan ke database
                $stmt = $conn->prepare("INSERT INTO admin (name, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $name, $email, $hashed_password);

                if ($stmt->execute()) {
                    flash_set('success', "Admin baru berhasil didaftarkan.");
                    redirect("dashboard.php");
                } else {
                    $error = "Terjadi kesalahan, coba lagi!";
                }
            }
            $stmt->close();
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Admin</title>
    <link href="../css/output.css" rel="stylesheet">
</head>
<body class="flex items-center justify-center h-screen bg-gray-100">
    <div class="bg-white p-8 rounded-lg shadow-lg w-96">
        <h2 class="text-2xl font-semibold text-center mb-4">Tambah Admin</h2>

        <?php if (isset($error)) : ?>
            <p class="text-red-500 text-sm text-center"><?php echo e($error); ?></p>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                <input type="text" id="name" name="name" required maxlength="100" value="<?php echo e($_POST['name'] ?? ''); ?>" class="mt-1 block w-full p-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" required maxlength="100" value="<?php echo e($_POST['email'] ?? ''); ?>" class="mt-1 block w-full p-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password" required minlength="10" class="mt-1 block w-full p-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition">Daftarkan Admin</button>
        </form>

        <p class="text-sm text-center text-gray-600 mt-4">
            <a href="dashboard.php" class="text-blue-500 hover:underline">&larr; Kembali ke Dashboard</a>
        </p>
    </div>
</body>
</html>
