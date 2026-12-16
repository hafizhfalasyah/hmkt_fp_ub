<?php
    require_once __DIR__ . "/includes/helpers.php";

    // Memasukkan file koneksi database
    require_once __DIR__ . "/../config.php";
    require_admin();

    // Ambil nama admin berdasarkan sesi login
    $admin_id = (int) ($_SESSION['admin_id'] ?? 0);
    $admin_name = "Admin"; // Default jika tidak ditemukan

    if ($admin_id > 0) {
        $stmt = $conn->prepare("SELECT name FROM admin WHERE id = ?");
        $stmt->bind_param("i", $admin_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if ($row) {
            $admin_name = $row['name'];
        }
        $stmt->close();
    }

    // Ambil jumlah total data dari tabel structure
    $structure_result = $conn->query("SELECT COUNT(*) AS total FROM structure");
    $structure_row = $structure_result->fetch_assoc();
    $total_structure = $structure_row['total'];

    // Ambil jumlah total data dari tabel program
    $program_result = $conn->query("SELECT COUNT(*) AS total FROM program");
    $program_row = $program_result->fetch_assoc();
    $total_program = $program_row['total'];

    // Ambil jumlah total data dari tabel information
    $information_result = $conn->query("SELECT COUNT(*) AS total FROM information");
    $information_row = $information_result->fetch_assoc();
    $total_information = $information_row['total'];

    // Ambil jumlah total data dari tabel study_group
    $study_group_result = $conn->query("SELECT COUNT(*) AS total FROM study_group");
    $study_group_row = $study_group_result->fetch_assoc();
    $total_study_group = $study_group_row['total'];

    // Ambil jumlah total data dari tabel merchandise
    $merchandise_result = $conn->query("SELECT COUNT(*) AS total FROM merchandise");
    $merchandise_row = $merchandise_result->fetch_assoc();
    $total_merchandise = $merchandise_row['total'];

    $active_menu = 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | Admin</title>
    <link href="../css/output.css" rel="stylesheet">
    <script src="assets/admin.js" defer></script>
</head>
<body class="bg-gray-100 flex">

    <?php include __DIR__ . "/includes/sidebar.php"; ?>

    <!-- Main Content -->
    <main class="flex-1 p-8 ml-64 h-screen overflow-auto">
        <!-- Header -->
        <div class="bg-white shadow-md p-4 rounded-lg flex justify-between items-center mb-6">
            <h1 class="text-xl font-bold">Welcome, <?php echo e($admin_name); ?></h1>
            <a href="register.php" class="bg-blue-500 text-white px-4 py-2 rounded text-sm">+ Tambah Admin</a>
        </div>

        <?php if ($php_notice = php_security_notice()): ?>
            <div role="alert" class="border bg-yellow-100 border-yellow-500 text-yellow-900 px-4 py-3 rounded mb-6">
                <strong>Peringatan keamanan:</strong> <?php echo e($php_notice); ?>
            </div>
        <?php endif; ?>

        <?php echo flash_render(); ?>

        <!-- Dashboard Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card 1 -->
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <h3 class="text-lg font-semibold">Struktur Organisasi</h3>
                <p class="text-3xl font-bold mt-2"><?php echo $total_structure; ?></p>
            </div>
            <!-- Card 2 -->
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <h3 class="text-lg font-semibold">Program Kerja</h3>
                <p class="text-3xl font-bold mt-2"><?php echo $total_program; ?></p>
            </div>
            <!-- Card 3 -->
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <h3 class="text-lg font-semibold">Informasi</h3>
                <p class="text-3xl font-bold mt-2"><?php echo $total_information; ?></p>
            </div>
            <!-- Card 4 -->
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <h3 class="text-lg font-semibold">Kelompok Studi</h3>
                <p class="text-3xl font-bold mt-2"><?php echo $total_study_group; ?></p>
            </div>
            <!-- Card 5 -->
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <h3 class="text-lg font-semibold">Merchandise</h3>
                <p class="text-3xl font-bold mt-2"><?php echo $total_merchandise; ?></p>
            </div>
        </div>
    </main>

</body>
</html>
