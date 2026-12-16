<?php
    require_once __DIR__ . "/includes/helpers.php";

    // Koneksi database
    require_once __DIR__ . "/../config.php";
    require_admin();

    // Folder untuk menyimpan gambar
    $upload_dir = __DIR__ . "/program/";
    $upload_prefix = "program/";

    // Total request melebihi post_max_size => $_POST kosong. Tampilkan pesan, jangan diam saja.
    guard_post_overflow('program.php');

    // Ambil dan validasi input teks form
    function read_program_input(): array
    {
        $data = [
            'program_name'  => trim($_POST['program_name'] ?? ''),
            'program_place' => trim($_POST['program_place'] ?? ''),
            'program_date'  => trim($_POST['program_date'] ?? ''),
            'description'   => trim($_POST['description'] ?? ''),
        ];

        $error = null;
        if ($data['program_name'] === '' || $data['program_place'] === '' || $data['program_date'] === '' || $data['description'] === '') {
            $error = 'Semua kolom wajib diisi.';
        } elseif (mb_strlen($data['program_name']) > 255) {
            $error = 'Nama proker maksimal 255 karakter.';
        } elseif (mb_strlen($data['program_place']) > 50) {
            $error = 'Tempat proker maksimal 50 karakter.';
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['program_date'])) {
            $error = 'Format tanggal tidak valid.';
        }
        return [$data, $error];
    }

    // Tambah Data
    if (isset($_POST['add'])) {
        csrf_guard('program.php', $_POST['csrf_token'] ?? null);
        [$data, $error] = read_program_input();
        $photo_path = null;

        if ($error === null) {
            [$photo_path, $error] = save_image_upload($_FILES['photo'] ?? [], $upload_dir, $upload_prefix);
        }

        if ($error === null) {
            try {
                $stmt = $conn->prepare("INSERT INTO program (program_name, program_place, program_date, description, photo) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $data['program_name'], $data['program_place'], $data['program_date'], $data['description'], $photo_path);
                $stmt->execute();
                flash_set('success', 'Program kerja berhasil ditambahkan.');
            } catch (Throwable $e) {
                delete_upload($photo_path, 'program');
                flash_set('error', db_error_message($e, 'menyimpan program kerja'));
            }
        } else {
            flash_set('error', $error);
        }
        redirect('program.php');
    }

    // Update Data
    if (isset($_POST['update'])) {
        csrf_guard('program.php', $_POST['csrf_token'] ?? null);
        $id = (int) ($_POST['id'] ?? 0);
        [$data, $error] = read_program_input();

        $stmt = $conn->prepare("SELECT photo FROM program WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $current = $stmt->get_result()->fetch_assoc();
        if (!$current) {
            flash_set('error', 'Data program kerja tidak ditemukan.');
            redirect('program.php');
        }

        $photo_path = $current['photo'];
        $new_photo = null;
        if ($error === null) {
            [$new_photo, $error] = save_image_upload($_FILES['photo'] ?? [], $upload_dir, $upload_prefix);
        }

        if ($error === null) {
            if ($new_photo !== null) {
                $photo_path = $new_photo;
            }
            try {
                $stmt = $conn->prepare("UPDATE program SET program_name=?, program_place=?, program_date=?, description=?, photo=? WHERE id=?");
                $stmt->bind_param("sssssi", $data['program_name'], $data['program_place'], $data['program_date'], $data['description'], $photo_path, $id);
                $stmt->execute();
                if ($new_photo !== null) {
                    delete_upload($current['photo'], 'program');
                }
                flash_set('success', 'Program kerja berhasil diperbarui.');
            } catch (Throwable $e) {
                delete_upload($new_photo, 'program');
                flash_set('error', db_error_message($e, 'memperbarui program kerja'));
            }
        } else {
            flash_set('error', $error);
        }
        redirect('program.php');
    }

    // Hapus Data
    if (isset($_GET['delete'])) {
        csrf_guard('program.php', $_GET['csrf_token'] ?? null);
        $id = (int) $_GET['delete'];
        try {
            $stmt = $conn->prepare("SELECT photo FROM program WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $data = $stmt->get_result()->fetch_assoc();

            $stmt = $conn->prepare("DELETE FROM program WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            if ($data) {
                delete_upload($data['photo'], 'program');
            }
            flash_set('success', 'Program kerja berhasil dihapus.');
        } catch (Throwable $e) {
            flash_set('error', db_error_message($e, 'menghapus program kerja'));
        }
        redirect('program.php');
    }

    // Variabel untuk Edit Data
    $edit_id = "";
    $edit_program_name = "";
    $edit_program_place = "";
    $edit_program_date = "";
    $edit_description = "";
    $edit_photo = "";

    // Jika tombol Edit ditekan, ambil data dari database
    if (isset($_GET['edit'])) {
        $stmt = $conn->prepare("SELECT * FROM program WHERE id=?");
        $edit_lookup = (int) $_GET['edit'];
        $stmt->bind_param("i", $edit_lookup);
        $stmt->execute();
        if ($row = $stmt->get_result()->fetch_assoc()) {
            $edit_id = $row['id'];
            $edit_program_name = $row['program_name'];
            $edit_program_place = $row['program_place'];
            $edit_program_date = $row['program_date'];
            $edit_description = $row['description'];
            $edit_photo = $row['photo'];
        }
    }

    // Ambil jumlah total data
    $result_count = $conn->query("SELECT COUNT(*) AS total FROM program");
    $row_count = $result_count->fetch_assoc();
    $total_records = (int) $row_count['total'];

    // Tentukan jumlah data per halaman
    $limit = 10;
    $total_pages = max(1, (int) ceil($total_records / $limit));

    // Ambil halaman saat ini dari parameter URL
    $page = min(current_page(), $total_pages);
    $offset = ($page - 1) * $limit;

    // Ambil data sesuai halaman
    $stmt = $conn->prepare("SELECT * FROM program ORDER BY id ASC LIMIT ?, ?");
    $stmt->bind_param("ii", $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $active_menu = 'program';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Kerja | Admin</title>
    <link href="../css/output.css" rel="stylesheet">
    <script src="assets/image-upload.js" defer></script>
    <script src="assets/admin.js" defer></script>
</head>
<body class="bg-gray-100 flex">
    <?php include __DIR__ . "/includes/sidebar.php"; ?>

    <main class="flex-1 p-8 ml-64 h-screen overflow-auto">
        <div class="bg-white shadow-md p-4 rounded-lg mb-6">
            <h1 class="text-xl font-bold">Program Kerja</h1>
        </div>

        <?php echo flash_render(); ?>

        <!-- Form Tambah / Edit Data -->
        <form method="POST" <?php echo upload_form_attrs(); ?> class="mb-6">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo e($edit_id); ?>">
            <input type="text" name="program_name" placeholder="Nama Proker" required maxlength="255" class="border p-2 mr-2" value="<?php echo e($edit_program_name); ?>">
            <input type="text" name="program_place" placeholder="Tempat Proker" required maxlength="50" class="border p-2 mr-2" value="<?php echo e($edit_program_place); ?>">
            <input type="date" name="program_date" placeholder="Tanggal Proker" required class="border p-2 mr-2" value="<?php echo e($edit_program_date); ?>">
            <input type="text" name="description" placeholder="Deskripsi" required class="border p-2 mr-2" value="<?php echo e($edit_description); ?>">
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp,image/gif" class="border p-2 mr-2">

            <?php if (!empty($edit_photo)): ?>
                <img src="<?php echo e($edit_photo); ?>" alt="Foto Lama" class="w-10 h-10 inline-block">
            <?php endif; ?>

            <?php if ($edit_id): ?>
                <button type="submit" name="update" class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
                <a href="program.php" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
            <?php else: ?>
                <button type="submit" name="add" class="bg-blue-500 text-white px-4 py-2 rounded">Tambah</button>
            <?php endif; ?>
        </form>

        <table class="w-full bg-white shadow-md rounded-lg overflow-hidden">
            <thead>
                <tr class="bg-blue-500 text-white text-center">
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">Foto</th>
                    <th class="px-4 py-2">Nama Proker</th>
                    <th class="px-4 py-2">Tempat Proker</th>
                    <th class="px-4 py-2">Tanggal Proker</th>
                    <th class="px-4 py-2">Deskripsi</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = $offset + 1; while ($row = $result->fetch_assoc()): ?>
                    <tr class="border-b text-center">
                        <td class="px-4 py-2"><?php echo $no++; ?></td>
                        <td class="px-4 py-2">
                            <?php if (!empty($row['photo'])): ?>
                                <img src="<?php echo e($row['photo']); ?>" alt="Foto" class="w-16 h-16 rounded-full mx-auto">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-2"><?php echo e($row['program_name']); ?></td>
                        <td class="px-4 py-2"><?php echo e($row['program_place']); ?></td>
                        <td class="px-4 py-2"><?php echo e($row['program_date']); ?></td>
                        <td class="px-4 py-2"><?php echo e($row['description']); ?></td>
                        <td class="px-4 py-2">
                            <a href="?edit=<?php echo (int) $row['id']; ?>" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                            <a href="?delete=<?php echo (int) $row['id']; ?>&<?php echo csrf_query(); ?>" data-confirm="Yakin ingin menghapus?" class="bg-red-500 text-white px-2 py-1 rounded">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <?php echo render_pagination($page, $total_pages); ?>
    </main>
</body>
</html>
