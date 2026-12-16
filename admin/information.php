<?php
    require_once __DIR__ . "/includes/helpers.php";

    // Koneksi database
    require_once __DIR__ . "/../config.php";
    require_admin();

    // Folder untuk menyimpan gambar
    $upload_dir = __DIR__ . "/information/";
    $upload_prefix = "information/";

    // Total request melebihi post_max_size => $_POST kosong. Tampilkan pesan, jangan diam saja.
    guard_post_overflow('information.php');

    // Data lama tersimpan dalam bentuk ter-encode (&quot; dll). Decode saat ditampilkan/diedit;
    // data baru disimpan apa adanya dan di-escape saat output.
    function plain_text($value): string
    {
        return htmlspecialchars_decode((string) ($value ?? ''), ENT_QUOTES);
    }

    // Ambil dan validasi input teks form
    function read_information_input(): array
    {
        $data = [
            'title'       => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];

        $error = null;
        if ($data['title'] === '' || $data['description'] === '') {
            $error = 'Judul dan deskripsi wajib diisi.';
        } elseif (mb_strlen($data['title']) > 255) {
            $error = 'Judul maksimal 255 karakter.';
        }
        return [$data, $error];
    }

    // Tambah Data
    if (isset($_POST['add'])) {
        csrf_guard('information.php', $_POST['csrf_token'] ?? null);
        [$data, $error] = read_information_input();
        $photo_path = null;

        if ($error === null) {
            [$photo_path, $error] = save_image_upload($_FILES['photo'] ?? [], $upload_dir, $upload_prefix);
        }

        if ($error === null) {
            try {
                $stmt = $conn->prepare("INSERT INTO information (title, description, photo) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $data['title'], $data['description'], $photo_path);
                $stmt->execute();
                flash_set('success', 'Informasi berhasil ditambahkan.');
            } catch (Throwable $e) {
                delete_upload($photo_path, 'information');
                flash_set('error', db_error_message($e, 'menyimpan informasi'));
            }
        } else {
            flash_set('error', $error);
        }
        redirect('information.php');
    }

    // Update Data
    if (isset($_POST['btn_update'])) {
        csrf_guard('information.php', $_POST['csrf_token'] ?? null);
        $id = (int) ($_POST['id'] ?? 0);
        [$data, $error] = read_information_input();

        $stmt = $conn->prepare("SELECT photo FROM information WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $current = $stmt->get_result()->fetch_assoc();
        if (!$current) {
            flash_set('error', 'Data informasi tidak ditemukan.');
            redirect('information.php');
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
                $stmt = $conn->prepare("UPDATE information SET title=?, description=?, photo=? WHERE id=?");
                $stmt->bind_param("sssi", $data['title'], $data['description'], $photo_path, $id);
                $stmt->execute();
                if ($new_photo !== null) {
                    delete_upload($current['photo'], 'information');
                }
                flash_set('success', 'Informasi berhasil diperbarui.');
            } catch (Throwable $e) {
                delete_upload($new_photo, 'information');
                flash_set('error', db_error_message($e, 'memperbarui informasi'));
            }
        } else {
            flash_set('error', $error);
        }
        redirect('information.php');
    }

    // Hapus Data
    if (isset($_GET['delete'])) {
        csrf_guard('information.php', $_GET['csrf_token'] ?? null);
        $id = (int) $_GET['delete'];
        try {
            $stmt = $conn->prepare("SELECT photo FROM information WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $data = $stmt->get_result()->fetch_assoc();

            $stmt = $conn->prepare("DELETE FROM information WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            if ($data) {
                delete_upload($data['photo'], 'information');
            }
            flash_set('success', 'Informasi berhasil dihapus.');
        } catch (Throwable $e) {
            flash_set('error', db_error_message($e, 'menghapus informasi'));
        }
        redirect('information.php');
    }

    // Variabel untuk Edit Data
    $edit_id = "";
    $edit_title = "";
    $edit_description = "";
    $edit_photo = "";

    // Jika tombol Edit ditekan, ambil data dari database
    if (isset($_GET['edit'])) {
        $stmt = $conn->prepare("SELECT * FROM information WHERE id=?");
        $edit_lookup = (int) $_GET['edit'];
        $stmt->bind_param("i", $edit_lookup);
        $stmt->execute();
        if ($row = $stmt->get_result()->fetch_assoc()) {
            $edit_id = $row['id'];
            $edit_title = plain_text($row['title']);
            $edit_description = plain_text($row['description']);
            $edit_photo = $row['photo'];
        }
    }

    // Ambil jumlah total data
    $result_count = $conn->query("SELECT COUNT(*) AS total FROM information");
    $row_count = $result_count->fetch_assoc();
    $total_records = (int) $row_count['total'];

    // Tentukan jumlah data per halaman
    $limit = 10;
    $total_pages = max(1, (int) ceil($total_records / $limit));

    // Ambil halaman saat ini dari parameter URL
    $page = min(current_page(), $total_pages);
    $offset = ($page - 1) * $limit;

    // Ambil data sesuai halaman
    $stmt = $conn->prepare("SELECT * FROM information ORDER BY id ASC LIMIT ?, ?");
    $stmt->bind_param("ii", $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $active_menu = 'information';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi | Admin</title>
    <link href="../css/output.css" rel="stylesheet">
    <script src="assets/image-upload.js" defer></script>
    <script src="assets/admin.js" defer></script>
</head>
<body class="bg-gray-100 flex">
    <?php include __DIR__ . "/includes/sidebar.php"; ?>

    <main class="flex-1 p-8 ml-64 h-screen overflow-auto">
        <div class="bg-white shadow-md p-4 rounded-lg mb-6">
            <h1 class="text-xl font-bold">Informasi</h1>
        </div>

        <?php echo flash_render(); ?>

        <!-- Form Tambah / Edit Data -->
        <form method="POST" <?php echo upload_form_attrs(); ?> class="mb-6">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo e($edit_id); ?>">
            <input type="text" name="title" placeholder="Judul" required maxlength="255" class="border p-2 mr-2" value="<?php echo e($edit_title); ?>">
            <textarea name="description" placeholder="Deskripsi" required
            class="border p-2 mr-2 w-full h-32"><?php echo e($edit_description); ?></textarea>
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp,image/gif" class="border p-2 mr-2">

            <?php if (!empty($edit_photo)): ?>
                <img src="<?php echo e($edit_photo); ?>" alt="Foto Lama" class="w-10 h-10 inline-block">
            <?php endif; ?>

            <?php if ($edit_id): ?>
                <button type="submit" name="btn_update" class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
                <a href="information.php" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
            <?php else: ?>
                <button type="submit" name="add" class="bg-blue-500 text-white px-4 py-2 rounded">Tambah</button>
            <?php endif; ?>
        </form>

        <table class="w-full bg-white shadow-md rounded-lg overflow-hidden">
            <thead>
                <tr class="bg-blue-500 text-white text-center">
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">Foto</th>
                    <th class="px-4 py-2">Judul</th>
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
                        <td class="px-4 py-2"><?php echo e(plain_text($row['title'])); ?></td>
                        <td class="px-4 py-2"><?php echo nl2br(e(plain_text($row['description']))); ?></td>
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
