<?php
    session_start();
    if (!isset($_SESSION['admin_logged_in'])) {
        header("Location: login.php");
        exit();
    }

    require_once __DIR__ . "/../config.php";

    $upload_dir = __DIR__ . "/merchandise/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Tambah Data Merchandise
    if (isset($_POST['add'])) {
        $merch_name = $_POST['merch_name'];
        $price = $_POST['price'];
        $description = $_POST['description'];
        $sizes = $_POST['sizes'];  // Array dari input user
        $image_paths = [];

        // Simpan merchandise ke database
        $stmt = $conn->prepare("INSERT INTO merchandise (merch_name, price, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sds", $merch_name, $price, $description);
        $stmt->execute();
        $merch_id = $stmt->insert_id;

        // Simpan Ukuran (Sizes)
        foreach ($sizes as $size) {
            if (!empty($size)) {
                $stmt = $conn->prepare("INSERT INTO merchandise_sizes (merch_id, size) VALUES (?, ?)");
                $stmt->bind_param("is", $merch_id, $size);
                $stmt->execute();
            }
        }

        // Simpan Gambar
        if (!empty($_FILES['photos']['name'][0])) {
            foreach ($_FILES['photos']['tmp_name'] as $key => $tmp_name) {
                if (!empty($_FILES['photos']['name'][$key])) {
                    $file_name = time() . "_" . basename($_FILES["photos"]["name"][$key]);
                    $target_file = $upload_dir . $file_name;

                    if (move_uploaded_file($tmp_name, $target_file)) {
                        $image_path = "merchandise/" . $file_name;
                        $image_paths[] = $image_path;

                        $stmt = $conn->prepare("INSERT INTO merchandise_images (merch_id, image_path) VALUES (?, ?)");
                        $stmt->bind_param("is", $merch_id, $image_path);
                        $stmt->execute();
                    }
                }
            }
        }

        header("Location: merchandise.php");
        exit();
    }

    // Hapus Data Merchandise
    if (isset($_GET['delete'])) {
        $merch_id = $_GET['delete'];

        // Hapus gambar dari server
        $stmt = $conn->prepare("SELECT image_path FROM merchandise_images WHERE merch_id = ?");
        $stmt->bind_param("i", $merch_id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $file_path = __DIR__ . "/" . $row['image_path'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

        // Hapus data terkait di database
        $conn->prepare("DELETE FROM merchandise_images WHERE merch_id = ?")->execute([$merch_id]);
        $conn->prepare("DELETE FROM merchandise_sizes WHERE merch_id = ?")->execute([$merch_id]);
        $conn->prepare("DELETE FROM merchandise WHERE id = ?")->execute([$merch_id]);

        header("Location: merchandise.php");
        exit();
    }

    // Pagination setup
    $limit = 10;
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
    $offset = ($page - 1) * $limit;
    
    $total_result = $conn->query("SELECT COUNT(*) AS total FROM merchandise");
    $total_row = $total_result->fetch_assoc();
    $total_data = $total_row['total'];
    $total_pages = ceil($total_data / $limit);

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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merchandise | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function addSizeInput() {
            const container = document.getElementById("size-container");
            const input = document.createElement("input");
            input.type = "text";
            input.name = "sizes[]";
            input.placeholder = "Ukuran (M, L, XL, dll)";
            input.classList.add("border", "p-2", "mr-2", "mt-2");
            container.appendChild(input);
        }

        function addImageInput() {
            const container = document.getElementById("image-container");
            const input = document.createElement("input");
            input.type = "file";
            input.name = "photos[]";
            input.accept = "image/*";
            input.classList.add("border", "p-2", "mr-2", "mt-2");
            container.appendChild(input);
        }
    </script>
</head>
<body class="bg-gray-100 flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-blue-900 text-white h-screen p-6 fixed">
        <h2 class="text-2xl font-bold mb-6">Admin Panel</h2>
        <nav>
            <ul>
                <li class="mb-4"><a href="dashboard.php" class="block py-2 px-4 rounded hover:bg-blue-700">🏠 Dashboard</a></li>
                <li class="mb-4"><a href="structure.php" class="block py-2 px-4 rounded hover:bg-blue-700">🏢 Struktur Organisasi</a></li>
                <li class="mb-4"><a href="program.php" class="block py-2 px-4 rounded hover:bg-blue-700">📋 Program Kerja</a></li>
                <li class="mb-4"><a href="information.php" class="block py-2 px-4 rounded hover:bg-blue-700">ℹ️ Informasi</a></li>
                <li class="mb-4"><a href="study_group.php" class="block py-2 px-4 rounded hover:bg-blue-700">📚 Kelompok Studi</a></li>
                <li class="mb-4"><a href="merchandise.php" class="block py-2 px-4 rounded bg-blue-700">🎁 Merchandise</a></li>
                <li class="mt-6"><a href="logout.php" class="block py-2 px-4 rounded bg-red-600 hover:bg-red-700">🔴 Logout</a></li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 ml-64 h-screen overflow-auto">
        <div class="bg-white shadow-md p-4 rounded-lg mb-6">
            <h1 class="text-xl font-bold">Merchandise</h1>
        </div>

        <!-- Form Tambah Merchandise -->
        <form method="POST" enctype="multipart/form-data" class="mb-6">
            <input type="text" name="merch_name" placeholder="Nama Merchandise" required class="border p-2 mr-2">
            <input type="number" name="price" placeholder="Harga" required class="border p-2 mr-2">
            <input type="text" name="description" placeholder="Deskripsi" required class="border p-2 mr-2">

            <div id="size-container">
                <input type="text" name="sizes[]" placeholder="Ukuran (M, L, XL, dll)" required class="border p-2 mr-2">
            </div>
            <button type="button" onclick="addSizeInput()" class="bg-green-500 text-white px-4 py-2 rounded mt-2">+ Tambah Ukuran</button>

            <br><br>

            <label class="block font-bold mt-2">Upload Gambar:</label>
            <div id="image-container">
                <input type="file" name="photos[]" accept="image/*" required class="border p-2 mt-2">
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
                <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                    <tr class="border-b text-center">
                        <td class="px-4 py-2"><?= $no++; ?></td>
                        <td class="px-4 py-2">
                            <?php foreach (explode("|", $row['images']) as $img): ?>
                                <img src="<?= $img ?>" width="50">
                            <?php endforeach; ?>
                        </td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['merch_name']); ?></td>
                        <td class="px-4 py-2"><?= $row['price']; ?></td>
                        <td class="px-4 py-2"><?= $row['sizes']; ?></td>
                        <td class="px-4 py-2">
                            <a href="?delete=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')" class="bg-red-500 text-white px-4 py-2 rounded">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="mt-4 flex justify-center">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>" class="px-4 py-2 bg-blue-500 text-white rounded mr-2">Previous</a>
            <?php endif; ?>

            <span class="px-4 py-2 bg-gray-200 rounded"><?php echo "Page $page of $total_pages"; ?></span>

            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>" class="px-4 py-2 bg-blue-500 text-white rounded ml-2">Next</a>
            <?php endif; ?>
        </div>

    </main>
</body>
</html>
