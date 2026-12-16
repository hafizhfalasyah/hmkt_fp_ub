<?php
    require_once __DIR__ . "/includes/helpers.php";
    require_admin();

    require_once __DIR__ . "/../config.php";

    $upload_dir = __DIR__ . "/merchandise/";
    $upload_prefix = "merchandise/";

    // Total request melebihi post_max_size => $_POST kosong. Tampilkan pesan, jangan diam saja.
    guard_post_overflow('merchandise.php');

    // Tambah Data Merchandise
    if (isset($_POST['add'])) {
        csrf_guard('merchandise.php', $_POST['csrf_token'] ?? null);

        $merch_name = trim($_POST['merch_name'] ?? '');
        $price_raw = trim((string) ($_POST['price'] ?? ''));
        $description = trim($_POST['description'] ?? '');
        $sizes = array_values(array_filter(
            array_map('trim', (array) ($_POST['sizes'] ?? [])),
            function ($size) { return $size !== ''; }
        ));

        $error = null;
        if ($merch_name === '' || $description === '' || $price_raw === '') {
            $error = 'Nama, harga, dan deskripsi wajib diisi.';
        } elseif (!is_numeric($price_raw) || (float) $price_raw < 0 || (float) $price_raw > 99999999.99) {
            $error = 'Harga tidak valid.';
        } elseif (mb_strlen($merch_name) > 255) {
            $error = 'Nama merchandise maksimal 255 karakter.';
        } elseif (!$sizes) {
            $error = 'Minimal satu ukuran wajib diisi.';
        } elseif (array_filter($sizes, function ($size) { return mb_strlen($size) > 50; })) {
            $error = 'Setiap ukuran maksimal 50 karakter.';
        }
        $price = (float) $price_raw;

        // Simpan semua gambar lebih dulu; jika ada yang gagal, batalkan seluruhnya.
        $image_paths = [];
        if ($error === null) {
            foreach (normalize_files($_FILES['photos'] ?? []) as $index => $file) {
                [$path, $upload_error] = save_image_upload($file, $upload_dir, $upload_prefix, 'Gambar ke-' . ($index + 1));
                if ($upload_error !== null) {
                    $error = $upload_error;
                    break;
                }
                if ($path !== null) {
                    $image_paths[] = $path;
                }
            }
            if ($error === null && !$image_paths) {
                $error = 'Minimal satu gambar wajib diunggah.';
            }
        }

        if ($error === null) {
            try {
                $conn->begin_transaction();

                // Simpan merchandise ke database
                $stmt = $conn->prepare("INSERT INTO merchandise (merch_name, price, description) VALUES (?, ?, ?)");
                $stmt->bind_param("sds", $merch_name, $price, $description);
                $stmt->execute();
                $merch_id = $stmt->insert_id;

                // Simpan Ukuran (Sizes)
                $stmt = $conn->prepare("INSERT INTO merchandise_sizes (merch_id, size) VALUES (?, ?)");
                foreach ($sizes as $size) {
                    $stmt->bind_param("is", $merch_id, $size);
                    $stmt->execute();
                }

                // Simpan Gambar
                $stmt = $conn->prepare("INSERT INTO merchandise_images (merch_id, image_path) VALUES (?, ?)");
                foreach ($image_paths as $image_path) {
                    $stmt->bind_param("is", $merch_id, $image_path);
                    $stmt->execute();
                }

                $conn->commit();
                flash_set('success', 'Merchandise berhasil ditambahkan.');
            } catch (Throwable $e) {
                $conn->rollback();
                foreach ($image_paths as $image_path) {
                    delete_upload($image_path, 'merchandise');
                }
                flash_set('error', db_error_message($e, 'menyimpan merchandise'));
            }
        } else {
            foreach ($image_paths as $image_path) {
                delete_upload($image_path, 'merchandise');
            }
            flash_set('error', $error);
        }
        redirect('merchandise.php');
    }

    // Hapus Data Merchandise
    if (isset($_GET['delete'])) {
        csrf_guard('merchandise.php', $_GET['csrf_token'] ?? null);
        $merch_id = (int) $_GET['delete'];

        try {
            $stmt = $conn->prepare("SELECT image_path FROM merchandise_images WHERE merch_id = ?");
            $stmt->bind_param("i", $merch_id);
            $stmt->execute();
            $old_images = array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'image_path');

            // Hapus data terkait di database
            $conn->begin_transaction();
            foreach (["merchandise_images" => "merch_id", "merchandise_sizes" => "merch_id", "merchandise" => "id"] as $table => $column) {
                $stmt = $conn->prepare("DELETE FROM $table WHERE $column = ?");
                $stmt->bind_param("i", $merch_id);
                $stmt->execute();
            }
            $conn->commit();

            // Hapus gambar dari server setelah data berhasil dihapus
            foreach ($old_images as $image_path) {
                delete_upload($image_path, 'merchandise');
            }
            flash_set('success', 'Merchandise berhasil dihapus.');
        } catch (Throwable $e) {
            $conn->rollback();
            flash_set('error', db_error_message($e, 'menghapus merchandise'));
        }
        redirect('merchandise.php');
    }

    // Pagination setup
    $limit = 10;
    $total_result = $conn->query("SELECT COUNT(*) AS total FROM merchandise");
    $total_row = $total_result->fetch_assoc();
    $total_data = (int) $total_row['total'];
    $total_pages = max(1, (int) ceil($total_data / $limit));

    $page = min(current_page(), $total_pages);
    $offset = ($page - 1) * $limit;

    // Ambil Data Merchandise dengan Pagination
    $query = "SELECT m.*,
                    GROUP_CONCAT(DISTINCT ms.size ORDER BY ms.size ASC SEPARATOR ', ') AS sizes,
                    GROUP_CONCAT(DISTINCT mi.image_path ORDER BY mi.image_path ASC SEPARATOR '|') AS images
            FROM merchandise m
            LEFT JOIN merchandise_sizes ms ON m.id = ms.merch_id
            LEFT JOIN merchandise_images mi ON m.id = mi.merch_id
            GROUP BY m.id
            ORDER BY m.id ASC
            LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    $active_menu = 'merchandise';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merchandise | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="assets/image-upload.js" defer></script>
    <script>
        function addSizeInput() {
            const container = document.getElementById("size-container");
            const input = document.createElement("input");
            input.type = "text";
            input.name = "sizes[]";
            input.placeholder = "Ukuran (M, L, XL, dll)";
            input.maxLength = 50;
            input.classList.add("border", "p-2", "mr-2", "mt-2");
            container.appendChild(input);
        }

        function addImageInput() {
            const container = document.getElementById("image-container");
            const input = document.createElement("input");
            input.type = "file";
            input.name = "photos[]";
            input.accept = "image/jpeg,image/png,image/webp,image/gif";
            input.classList.add("border", "p-2", "mr-2", "mt-2");
            container.appendChild(input);
        }
    </script>
</head>
<body class="bg-gray-100 flex">
    <?php include __DIR__ . "/includes/sidebar.php"; ?>

    <!-- Main Content -->
    <main class="flex-1 p-8 ml-64 h-screen overflow-auto">
        <div class="bg-white shadow-md p-4 rounded-lg mb-6">
            <h1 class="text-xl font-bold">Merchandise</h1>
        </div>

        <?php echo flash_render(); ?>

        <!-- Form Tambah Merchandise -->
        <form method="POST" <?php echo upload_form_attrs(); ?> class="mb-6">
            <?php echo csrf_field(); ?>
            <input type="text" name="merch_name" placeholder="Nama Merchandise" required maxlength="255" class="border p-2 mr-2">
            <input type="number" name="price" placeholder="Harga" required min="0" step="any" class="border p-2 mr-2">
            <input type="text" name="description" placeholder="Deskripsi" required class="border p-2 mr-2">

            <div id="size-container">
                <input type="text" name="sizes[]" placeholder="Ukuran (M, L, XL, dll)" required maxlength="50" class="border p-2 mr-2">
            </div>
            <button type="button" onclick="addSizeInput()" class="bg-green-500 text-white px-4 py-2 rounded mt-2">+ Tambah Ukuran</button>

            <br><br>

            <label class="block font-bold mt-2">Upload Gambar:</label>
            <div id="image-container">
                <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp,image/gif" required class="border p-2 mt-2">
            </div>
            <button type="button" onclick="addImageInput()" class="bg-green-500 text-white px-4 py-2 rounded mt-2">+ Tambah Gambar</button>

            <br><br>

            <button type="submit" name="add" class="bg-blue-500 text-white px-4 py-2 rounded">Tambah</button>
        </form>

        <!-- Tabel Merchandise -->
        <table class="w-full bg-white shadow-md rounded-lg overflow-hidden">
            <thead>
                <tr class="bg-blue-500 text-white text-center">
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">Foto</th>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Harga</th>
                    <th class="px-4 py-2">Ukuran</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = $offset + 1; while ($row = $result->fetch_assoc()): ?>
                    <tr class="border-b text-center">
                        <td class="px-4 py-2"><?php echo $no++; ?></td>
                        <td class="px-4 py-2">
                            <?php if (!empty($row['images'])): ?>
                                <?php foreach (explode("|", $row['images']) as $img): ?>
                                    <img src="<?php echo e($img); ?>" width="50" class="inline-block" alt="">
                                <?php endforeach; ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-2"><?php echo e($row['merch_name']); ?></td>
                        <td class="px-4 py-2"><?php echo e($row['price']); ?></td>
                        <td class="px-4 py-2"><?php echo e($row['sizes']); ?></td>
                        <td class="px-4 py-2">
                            <a href="?delete=<?php echo (int) $row['id']; ?>&<?php echo csrf_query(); ?>" onclick="return confirm('Yakin ingin menghapus?')" class="bg-red-500 text-white px-4 py-2 rounded">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <?php echo render_pagination($page, $total_pages); ?>
    </main>
</body>
</html>
