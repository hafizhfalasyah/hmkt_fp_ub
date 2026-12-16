<?php
    require_once __DIR__ . "/includes/helpers.php";

    // Koneksi database
    require_once __DIR__ . "/../config.php";
    require_admin();

    // Folder untuk menyimpan gambar
    $upload_dir = __DIR__ . "/structure/";
    $upload_prefix = "structure/";

    // Total request melebihi post_max_size => $_POST kosong. Tampilkan pesan, jangan diam saja.
    guard_post_overflow('structure.php');

    // Ambil dan validasi input teks form
    function read_structure_input(): array
    {
        $data = [
            'name'     => trim($_POST['name'] ?? ''),
            'division' => trim($_POST['division'] ?? ''),
            'position' => trim($_POST['position'] ?? ''),
        ];

        $error = null;
        if ($data['name'] === '' || $data['division'] === '' || $data['position'] === '') {
            $error = 'Nama, divisi, dan jabatan wajib diisi.';
        } elseif (mb_strlen($data['name']) > 255 || mb_strlen($data['division']) > 255 || mb_strlen($data['position']) > 255) {
            $error = 'Nama, divisi, dan jabatan maksimal 255 karakter.';
        }
        return [$data, $error];
    }

    // Tambah Data
    if (isset($_POST['add'])) {
        csrf_guard('structure.php', $_POST['csrf_token'] ?? null);
        [$data, $error] = read_structure_input();
        $photo_path = null;

        if ($error === null) {
            [$photo_path, $error] = save_image_upload($_FILES['photo'] ?? [], $upload_dir, $upload_prefix);
        }

        if ($error === null) {
            try {
                $stmt = $conn->prepare("INSERT INTO structure (name, position, division, photo) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $data['name'], $data['position'], $data['division'], $photo_path);
                $stmt->execute();
                flash_set('success', 'Anggota struktur berhasil ditambahkan.');
            } catch (Throwable $e) {
                delete_upload($photo_path, 'structure');
                flash_set('error', db_error_message($e, 'menyimpan data struktur'));
            }
        } else {
            flash_set('error', $error);
        }
        redirect('structure.php');
    }

    // Hapus Data
    if (isset($_GET['delete'])) {
        csrf_guard('structure.php', $_GET['csrf_token'] ?? null);
        $id = (int) $_GET['delete'];
        try {
            $stmt = $conn->prepare("SELECT photo FROM structure WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $data = $stmt->get_result()->fetch_assoc();

            $stmt = $conn->prepare("DELETE FROM structure WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            if ($data) {
                delete_upload($data['photo'], 'structure');
            }
            flash_set('success', 'Anggota struktur berhasil dihapus.');
        } catch (Throwable $e) {
            flash_set('error', db_error_message($e, 'menghapus data struktur'));
        }
        redirect('structure.php');
    }

    // Update Data
    if (isset($_POST['update'])) {
        csrf_guard('structure.php', $_POST['csrf_token'] ?? null);
        $id = (int) ($_POST['id'] ?? 0);
        [$data, $error] = read_structure_input();

        $stmt = $conn->prepare("SELECT photo FROM structure WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $current = $stmt->get_result()->fetch_assoc();
        if (!$current) {
            flash_set('error', 'Data struktur tidak ditemukan.');
            redirect('structure.php');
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
                $stmt = $conn->prepare("UPDATE structure SET name=?, position=?, division=?, photo=? WHERE id=?");
                $stmt->bind_param("ssssi", $data['name'], $data['position'], $data['division'], $photo_path, $id);
                $stmt->execute();
                if ($new_photo !== null) {
                    delete_upload($current['photo'], 'structure');
                }
                flash_set('success', 'Data struktur berhasil diperbarui.');
            } catch (Throwable $e) {
                delete_upload($new_photo, 'structure');
                flash_set('error', db_error_message($e, 'memperbarui data struktur'));
            }
        } else {
            flash_set('error', $error);
        }
        redirect('structure.php');
    }

    // Variabel untuk Edit Data
    $edit_id = "";
    $edit_name = "";
    $edit_position = "";
    $edit_division = "";
    $edit_photo = "";

    // Jika tombol Edit ditekan, ambil data dari database
    if (isset($_GET['edit'])) {
        $stmt = $conn->prepare("SELECT * FROM structure WHERE id=?");
        $edit_lookup = (int) $_GET['edit'];
        $stmt->bind_param("i", $edit_lookup);
        $stmt->execute();
        if ($row = $stmt->get_result()->fetch_assoc()) {
            $edit_id = $row['id'];
            $edit_name = $row['name'];
            $edit_position = $row['position'];
            $edit_division = $row['division'];
            $edit_photo = $row['photo'];
        }
    }

    // Tentukan jumlah data per halaman
    $limit = 10;

    // Ambil total data untuk pagination
    $total_result = $conn->query("SELECT COUNT(*) as total FROM structure");
    $total_row = $total_result->fetch_assoc();
    $total_data = (int) $total_row['total'];
    $total_pages = max(1, (int) ceil($total_data / $limit));

    $page = min(current_page(), $total_pages);
    $offset = ($page - 1) * $limit;

    // Query dengan LIMIT dan OFFSET
    $stmt = $conn->prepare("SELECT * FROM structure ORDER BY id ASC LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    $active_menu = 'structure';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Organisasi | Admin</title>
    <link href="../css/output.css" rel="stylesheet">
    <script src="assets/image-upload.js" defer></script>
    <script src="assets/admin.js" defer></script>
</head>
<body class="bg-gray-100 flex">
    <?php include __DIR__ . "/includes/sidebar.php"; ?>

    <main class="flex-1 p-8 ml-64 h-screen overflow-auto">
        <div class="bg-white shadow-md p-4 rounded-lg mb-6">
            <h1 class="text-xl font-bold">Struktur Organisasi</h1>
        </div>

        <?php echo flash_render(); ?>

        <!-- Form Tambah / Edit Data -->
        <form method="POST" <?php echo upload_form_attrs(); ?> class="mb-6">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo e($edit_id); ?>">
            <input type="text" name="name" placeholder="Nama" required maxlength="255" class="border p-2 mr-2" value="<?php echo e($edit_name); ?>">
            <input type="text" name="division" placeholder="Divisi" required maxlength="255" class="border p-2 mr-2" value="<?php echo e($edit_division); ?>">
            <input type="text" name="position" placeholder="Jabatan" required maxlength="255" class="border p-2 mr-2" value="<?php echo e($edit_position); ?>">
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp,image/gif" class="border p-2 mr-2">

            <?php if (!empty($edit_photo)): ?>
                <img src="<?php echo e($edit_photo); ?>" alt="Foto Lama" class="w-10 h-10 inline-block">
            <?php endif; ?>

            <?php if ($edit_id): ?>
                <button type="submit" name="update" class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
                <a href="structure.php" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
            <?php else: ?>
                <button type="submit" name="add" class="bg-blue-500 text-white px-4 py-2 rounded">Tambah</button>
            <?php endif; ?>
        </form>

        <!-- Tabel Data -->
        <table class="w-full bg-white shadow-md rounded-lg overflow-hidden mt-5">
            <thead>
                <tr class="bg-blue-500 text-white text-center">
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">Foto</th>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Divisi</th>
                    <th class="px-4 py-2">Jabatan</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = $offset + 1; while ($row = $result->fetch_assoc()): ?>
                    <tr class="border-b text-center">
                        <td class="px-4 py-2"><?php echo $no++; ?></td>
                        <td class="px-4 py-2">
                            <?php if (!empty($row['photo'])): ?>
                                <img src="<?php echo e($row['photo']); ?>" alt="<?php echo e($row['name']); ?>" class="w-16 h-16 rounded-full mx-auto">
                            <?php else: ?>
                                <span class="text-gray-500">Tidak ada foto</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-2"><?php echo e($row['name']); ?></td>
                        <td class="px-4 py-2"><?php echo e($row['division']); ?></td>
                        <td class="px-4 py-2"><?php echo e($row['position']); ?></td>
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
