<?php
    session_start();
    if (!isset($_SESSION['admin_logged_in'])) {
        header("Location: login.php");
        exit();
    }

    // Koneksi database
    require_once __DIR__ . "/../config.php";

    // Folder untuk menyimpan gambar
    $upload_dir = __DIR__ . "/information/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Variabel untuk Edit Data
    $edit_id = "";
    $edit_title = "";
    $edit_description = "";
    $edit_photo = "";

    // Jika tombol Edit ditekan, ambil data dari database
    if (isset($_GET['edit'])) {
        $edit_id = $_GET['edit'];
        $stmt = $conn->prepare("SELECT * FROM information WHERE id=?");
        $stmt->bind_param("i", $edit_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $edit_title = $row['title'];
            $edit_description = $row['description'];
            $edit_photo = $row['photo'];
        }
    }

    // Tambah Data
    if (isset($_POST['add'])) {
        $title = htmlspecialchars($_POST['title'], ENT_QUOTES, 'UTF-8');
        $description = htmlspecialchars($_POST['description'], ENT_QUOTES, 'UTF-8');
        $photo_path = null;

        if (!empty($_FILES['photo']['name'])) {
            $file_name = time() . "_" . basename($_FILES["photo"]["name"]);
            $target_file = $upload_dir . $file_name;
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo_path = "information/" . $file_name;
            }
        }

        $stmt = $conn->prepare("INSERT INTO information (title, description, photo) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $description, $photo_path);
        $stmt->execute();
        header("Location: information.php");
        exit();
    }

    // Update Data
    if (isset($_POST['btn_update'])) {
        $id = $_POST['id'];
        $title = htmlspecialchars($_POST['title'], ENT_QUOTES, 'UTF-8');
        $description = htmlspecialchars($_POST['description'], ENT_QUOTES, 'UTF-8');
        $photo_path = $_POST['existing_photo'];
    
        if (!empty($_FILES['photo']['name'])) {
            $file_name = time() . "_" . basename($_FILES["photo"]["name"]);
            $target_file = $upload_dir . $file_name;
    
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo_path = "information/" . $file_name;
    
                // Pastikan hanya file dalam folder information yang dihapus
                if (!empty($_POST['existing_photo'])) {
                    $old_file = basename($_POST['existing_photo']);
                    $old_path = $upload_dir . $old_file;
    
                    if (file_exists($old_path)) {
                        unlink($old_path);
                    }
                }
            }
        }
    
        $stmt = $conn->prepare("UPDATE information SET title=?, description=?, photo=? WHERE id=?");
        $stmt->bind_param("sssi", $title, $description, $photo_path, $id);
        $stmt->execute();
        header("Location: information.php");
        exit();
    }

    // Hapus Data
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $stmt = $conn->prepare("SELECT photo FROM information WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        
        if ($data && !empty($data['photo']) && file_exists(__DIR__ . "/" . $data['photo'])) {
            unlink(__DIR__ . "/" . $data['photo']);
        }

        $stmt = $conn->prepare("DELETE FROM information WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: information.php");
        exit();
    }

    // Ambil jumlah total data
    $result_count = $conn->query("SELECT COUNT(*) AS total FROM information");
    $row_count = $result_count->fetch_assoc();
    $total_records = $row_count['total'];

    // Tentukan jumlah data per halaman
    $limit = 10;
    $total_pages = ceil($total_records / $limit);

    // Ambil halaman saat ini dari parameter URL
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $page = max($page, 1); // Pastikan halaman minimal 1
    $offset = ($page - 1) * $limit;

    // Ambil data sesuai halaman
    $stmt = $conn->prepare("SELECT * FROM information ORDER BY id ASC LIMIT ?, ?");
    $stmt->bind_param("ii", $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">
    <aside class="w-64 bg-blue-900 text-white h-screen p-6 fixed">
        <h2 class="text-2xl font-bold mb-6">Admin Panel</h2>
        <nav>
            <ul>
                <li class="mb-4"><a href="dashboard.php" class="block py-2 px-4 rounded hover:bg-blue-700">🏠 Dashboard</a></li>
                <li class="mb-4"><a href="structure.php" class="block py-2 px-4 rounded hover:bg-blue-700">🏢 Struktur Organisasi</a></li>
                <li class="mb-4"><a href="program.php" class="block py-2 px-4 rounded hover:bg-blue-700">📋 Program Kerja</a></li>
                <li class="mb-4"><a href="information.php" class="block py-2 px-4 rounded bg-blue-700">ℹ️ Informasi</a></li>
                <li class="mb-4"><a href="study_group.php" class="block py-2 px-4 rounded hover:bg-blue-700">📚 Kelompok Studi</a></li>
                <li class="mb-4"><a href="merchandise.php" class="block py-2 px-4 rounded hover:bg-blue-700">🎁 Merchandise</a></li>
                <li class="mt-6"><a href="logout.php" class="block py-2 px-4 rounded bg-red-600 hover:bg-red-700">🔴 Logout</a></li>
            </ul>
        </nav>
    </aside>

    <main class="flex-1 p-8 ml-64 h-screen overflow-auto">
        <div class="bg-white shadow-md p-4 rounded-lg mb-6">
            <h1 class="text-xl font-bold">Informasi</h1>
        </div>

        <!-- Form Tambah / Edit Data -->
        <form method="POST" enctype="multipart/form-data" class="mb-6">
            <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
            <input type="text" name="title" placeholder="Judul" required class="border p-2 mr-2" value="<?php echo $edit_title; ?>">
            <textarea name="description" placeholder="Deskripsi" required 
            class="border p-2 mr-2 w-full h-32"><?php echo htmlspecialchars($edit_description); ?></textarea>
            <input type="file" name="photo" accept="image/*" class="border p-2 mr-2">

            <?php if (!empty($edit_photo)): ?>
                <img src="<?php echo $edit_photo; ?>" alt="Foto Lama" class="w-10 h-10 inline-block">
                <input type="hidden" name="existing_photo" value="<?php echo $edit_photo; ?>">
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
                    <th class="px-4 py-2">Nama Proker</th>
                    <th class="px-4 py-2">Deskripsi</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                    <tr class="border-b text-center">
                        <td class="px-4 py-2"><?php echo $no++; ?></td>
                        <td class="px-4 py-2">
                            <?php if (!empty($row['photo'])): ?>
                                <img src="<?php echo $row['photo']; ?>" alt="Foto" class="w-16 h-16 rounded-full mx-auto">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-2"><?php echo htmlspecialchars($row['title']); ?></td>
                        <td class="px-4 py-2"><?php echo nl2br(htmlspecialchars($row['description'])); ?></td>
                        <td class="px-4 py-2">
                            <a href="?edit=<?php echo $row['id']; ?>" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                            <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?');" class="bg-red-500 text-white px-2 py-1 rounded">Hapus</a>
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