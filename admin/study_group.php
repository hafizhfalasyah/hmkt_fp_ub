<?php
    require_once __DIR__ . "/includes/helpers.php";

    // Koneksi database
    require_once __DIR__ . "/../config.php";
    require_admin();

    // Folder untuk menyimpan gambar dan PDF
    $upload_dir = __DIR__ . "/study_group/";
    $pdf_dir = __DIR__ . "/study_group/pdf/";

    // Total request melebihi post_max_size => $_POST kosong. Tampilkan pesan, jangan diam saja.
    guard_post_overflow('study_group.php');

    // Ambil dan validasi input teks form
    function read_study_group_input(): array
    {
        $data = [
            'group_name'  => trim($_POST['group_name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];

        $error = null;
        if ($data['group_name'] === '' || $data['description'] === '') {
            $error = 'Nama kelompok studi dan deskripsi wajib diisi.';
        } elseif (mb_strlen($data['group_name']) > 255) {
            $error = 'Nama kelompok studi maksimal 255 karakter.';
        }
        return [$data, $error];
    }

    /**
     * Simpan foto + PDF yang dipilih. Jika salah satu gagal, yang sudah tersimpan dibersihkan.
     * @return array [foto|null, pdf|null, error|null]
     */
    function save_study_group_files(string $upload_dir, string $pdf_dir): array
    {
        [$photo, $error] = save_image_upload($_FILES['photo'] ?? [], $upload_dir, "study_group/");
        if ($error !== null) {
            return [null, null, $error];
        }

        [$pdf, $error] = save_pdf_upload($_FILES['pdf'] ?? [], $pdf_dir, "study_group/pdf/");
        if ($error !== null) {
            delete_upload($photo, 'study_group');
            return [null, null, $error];
        }

        return [$photo, $pdf, null];
    }

    // Tambah Data
    if (isset($_POST['add'])) {
        csrf_guard('study_group.php', $_POST['csrf_token'] ?? null);
        [$data, $error] = read_study_group_input();
        $photo_path = null;
        $pdf_path = null;

        if ($error === null) {
            [$photo_path, $pdf_path, $error] = save_study_group_files($upload_dir, $pdf_dir);
        }

        if ($error === null) {
            try {
                $stmt = $conn->prepare("INSERT INTO study_group (group_name, description, photo, pdf) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $data['group_name'], $data['description'], $photo_path, $pdf_path);
                $stmt->execute();
                flash_set('success', 'Kelompok studi berhasil ditambahkan.');
            } catch (Throwable $e) {
                delete_upload($photo_path, 'study_group');
                delete_upload($pdf_path, 'study_group');
                flash_set('error', db_error_message($e, 'menyimpan kelompok studi'));
            }
        } else {
            flash_set('error', $error);
        }
        redirect('study_group.php');
    }

    // Update Data
    if (isset($_POST['update'])) {
        csrf_guard('study_group.php', $_POST['csrf_token'] ?? null);
        $id = (int) ($_POST['id'] ?? 0);
        [$data, $error] = read_study_group_input();

        $stmt = $conn->prepare("SELECT photo, pdf FROM study_group WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $current = $stmt->get_result()->fetch_assoc();
        if (!$current) {
            flash_set('error', 'Data kelompok studi tidak ditemukan.');
            redirect('study_group.php');
        }

        $new_photo = null;
        $new_pdf = null;
        if ($error === null) {
            [$new_photo, $new_pdf, $error] = save_study_group_files($upload_dir, $pdf_dir);
        }

        if ($error === null) {
            $photo_path = $new_photo ?? $current['photo'];
            $pdf_path = $new_pdf ?? $current['pdf'];
            try {
                $stmt = $conn->prepare("UPDATE study_group SET group_name=?, description=?, photo=?, pdf=? WHERE id=?");
                $stmt->bind_param("ssssi", $data['group_name'], $data['description'], $photo_path, $pdf_path, $id);
                $stmt->execute();
                if ($new_photo !== null) {
                    delete_upload($current['photo'], 'study_group');
                }
                if ($new_pdf !== null) {
                    delete_upload($current['pdf'], 'study_group');
                }
                flash_set('success', 'Kelompok studi berhasil diperbarui.');
            } catch (Throwable $e) {
                delete_upload($new_photo, 'study_group');
                delete_upload($new_pdf, 'study_group');
                flash_set('error', db_error_message($e, 'memperbarui kelompok studi'));
            }
        } else {
            flash_set('error', $error);
        }
        redirect('study_group.php');
    }

    // Hapus Data
    if (isset($_GET['delete'])) {
        csrf_guard('study_group.php', $_GET['csrf_token'] ?? null);
        $id = (int) $_GET['delete'];
        try {
            $stmt = $conn->prepare("SELECT photo, pdf FROM study_group WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $data = $stmt->get_result()->fetch_assoc();

            $stmt = $conn->prepare("DELETE FROM study_group WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            if ($data) {
                delete_upload($data['photo'], 'study_group');
                delete_upload($data['pdf'], 'study_group');
            }
            flash_set('success', 'Kelompok studi berhasil dihapus.');
        } catch (Throwable $e) {
            flash_set('error', db_error_message($e, 'menghapus kelompok studi'));
        }
        redirect('study_group.php');
    }

    // Variabel untuk Edit Data
    $edit_id = "";
    $edit_group_name = "";
    $edit_description = "";
    $edit_photo = "";
    $edit_pdf = "";

    // Jika tombol Edit ditekan, ambil data dari database
    if (isset($_GET['edit'])) {
        $stmt = $conn->prepare("SELECT * FROM study_group WHERE id=?");
        $edit_lookup = (int) $_GET['edit'];
        $stmt->bind_param("i", $edit_lookup);
        $stmt->execute();
        if ($row = $stmt->get_result()->fetch_assoc()) {
            $edit_id = $row['id'];
            $edit_group_name = $row['group_name'];
            $edit_description = $row['description'];
            $edit_photo = $row['photo'];
            $edit_pdf = $row['pdf'];
        }
    }

    // Pagination setup
    $limit = 10; // Jumlah data per halaman

    // Hitung total data
    $total_result = $conn->query("SELECT COUNT(*) AS total FROM study_group");
    $total_row = $total_result->fetch_assoc();
    $total_data = (int) $total_row['total'];
    $total_pages = max(1, (int) ceil($total_data / $limit));

    $page = min(current_page(), $total_pages);
    $offset = ($page - 1) * $limit;

    // Ambil data dengan limit dan offset
    $stmt = $conn->prepare("SELECT * FROM study_group ORDER BY id ASC LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    $active_menu = 'study_group';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelompok Studi | Admin</title>
    <link href="../css/output.css" rel="stylesheet">
    <script src="assets/image-upload.js" defer></script>
    <script src="assets/admin.js" defer></script>
</head>
<body class="bg-gray-100 flex">
    <?php include __DIR__ . "/includes/sidebar.php"; ?>

    <main class="flex-1 p-8 ml-64 h-screen overflow-auto">
        <div class="bg-white shadow-md p-4 rounded-lg mb-6">
            <h1 class="text-xl font-bold">Kelompok Studi</h1>
        </div>

        <?php echo flash_render(); ?>

        <form method="POST" <?php echo upload_form_attrs(); ?> class="mb-6">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo e($edit_id); ?>">
            <input type="text" name="group_name" placeholder="Kelompok Studi" required maxlength="255" class="border p-2 mr-2" value="<?php echo e($edit_group_name); ?>">
            <input type="text" name="description" placeholder="Deskripsi" required class="border p-2 mr-2" value="<?php echo e($edit_description); ?>">
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp,image/gif" class="border p-2 mr-2">
            <input type="file" name="pdf" accept=".pdf,application/pdf" class="border p-2 mr-2">

            <?php if (!empty($edit_photo)): ?>
                <img src="<?php echo e($edit_photo); ?>" alt="Foto Lama" class="w-10 h-10 inline-block">
            <?php endif; ?>

            <?php if (!empty($edit_pdf)): ?>
                <a href="<?php echo e($edit_pdf); ?>" target="_blank" class="text-blue-600 underline">📄 Lihat PDF</a>
            <?php endif; ?>

            <?php if ($edit_id): ?>
                <button type="submit" name="update" class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
                <a href="study_group.php" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
            <?php else: ?>
                <button type="submit" name="add" class="bg-blue-500 text-white px-4 py-2 rounded">Tambah</button>
            <?php endif; ?>
        </form>

        <!-- Catatan Tambahan -->
        <div class="text-gray-600 text-sm mt-1">
            <p>📌 <strong>Catatan:</strong></p>
            <ul class="list-disc ml-5">
                <li>Kolom dengan nama PDF merupakan data PPT yang nantinya dapat didownload oleh user</li>
                <li>Mohon isi data pada kolom PDF dengan file berformat .pdf</li>
                <li>Ukuran maksimal file PDF: <?php echo e(format_bytes(upload_limits()['file'])); ?> (batas server). Foto dikompresi otomatis sebelum diunggah.</li>
            </ul>
        </div>

        <table class="w-full bg-white shadow-md rounded-lg overflow-hidden mt-5">
            <thead>
                <tr class="bg-blue-500 text-white text-center">
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">Foto</th>
                    <th class="px-4 py-2">Kelompok Studi</th>
                    <th class="px-4 py-2">Deskripsi</th>
                    <th class="px-4 py-2">PDF</th>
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
                        <td class="px-4 py-2"><?php echo e($row['group_name']); ?></td>
                        <td class="px-4 py-2"><?php echo e($row['description']); ?></td>
                        <td class="px-4 py-2">
                            <?php if (!empty($row['pdf'])): ?>
                                <a href="<?php echo e($row['pdf']); ?>" target="_blank" class="text-blue-600 underline">Lihat PDF</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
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
