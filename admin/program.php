<?php
    session_start();
    if (!isset($_SESSION['admin_logged_in'])) {
        header("Location: login.php");
        exit();
    }

    // Koneksi database
    require_once __DIR__ . "/../config.php";

    // Folder untuk menyimpan gambar
    $upload_dir = __DIR__ . "/program/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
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
        $edit_id = $_GET['edit'];
        $stmt = $conn->prepare("SELECT * FROM program WHERE id=?");
        $stmt->bind_param("i", $edit_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $edit_program_name = $row['program_name'];
            $edit_program_place = $row['program_place'];
            $edit_program_date = $row['program_date'];
            $edit_description = $row['description'];
            $edit_photo = $row['photo'];
        }
    }

    // Tambah Data
    if (isset($_POST['add'])) {
        $program_name = $_POST['program_name'];
        $program_place = $_POST['program_place'];
        $program_date = $_POST['program_date'];
        $description = $_POST['description'];
        $photo_path = null;

        if (!empty($_FILES['photo']['name'])) {
            $file_name = time() . "_" . basename($_FILES["photo"]["name"]);
            $target_file = $upload_dir . $file_name;
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo_path = "program/" . $file_name;
            }
        }

        $stmt = $conn->prepare("INSERT INTO program (program_name, program_place, program_date, description, photo) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $program_name, $program_place, $program_date, $description, $photo_path);
        $stmt->execute();
        header("Location: program.php");
        exit();
    }

    // Update Data
    if (isset($_POST['update'])) {
        $id = $_POST['id'];
        $program_name = $_POST['program_name'];
        $program_place = $_POST['program_place'];
        $program_date = $_POST['program_date'];
        $description = $_POST['description'];
        $photo_path = $_POST['existing_photo'];

        if (!empty($_FILES['photo']['name'])) {
            $file_name = time() . "_" . basename($_FILES["photo"]["name"]);
            $target_file = $upload_dir . $file_name;
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo_path = "program/" . $file_name;

                if (!empty($_POST['existing_photo']) && file_exists(__DIR__ . "/" . $_POST['existing_photo'])) {
                    unlink(__DIR__ . "/" . $_POST['existing_photo']);
                }
            }
        }

        $stmt = $conn->prepare("UPDATE program SET program_name=?, program_place=?, program_date=?, description=?, photo=? WHERE id=?");
        $stmt->bind_param("sssssi", $program_name, $program_place, $program_date, $description, $photo_path, $id);
        $stmt->execute();
        header("Location: program.php");
        exit();
    }

    // Hapus Data
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $stmt = $conn->prepare("SELECT photo FROM program WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        
        if ($data && !empty($data['photo']) && file_exists(__DIR__ . "/" . $data['photo'])) {
            unlink(__DIR__ . "/" . $data['photo']);
        }

        $stmt = $conn->prepare("DELETE FROM program WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: program.php");
        exit();
    }

    // Ambil jumlah total data
    $result_count = $conn->query("SELECT COUNT(*) AS total FROM program");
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
    $stmt = $conn->prepare("SELECT * FROM program ORDER BY id ASC LIMIT ?, ?");
    $stmt->bind_param("ii", $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Kerja | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">
    <aside class="w-64 bg-blue-900 text-white h-screen p-6 fixed">
        <h2 class="text-2xl font-bold mb-6">Admin Panel</h2>
        <nav>
            <ul>
                <li class="mb-4"><a href="dashboard.php" class="block py-2 px-4 rounded hover:bg-blue-700">🏠 Dashboard</a></li>
                <li class="mb-4"><a href="structure.php" class="block py-2 px-4 rounded hover:bg-blue-700">🏢 Struktur Organisasi</a></li>
                <li class="mb-4"><a href="program.php" class="block py-2 px-4 rounded bg-blue-700">📋 Program Kerja</a></li>
                <li class="mb-4"><a href="information.php" class="block py-2 px-4 rounded hover:bg-blue-700">ℹ️ Informasi</a></li>
                <li class="mb-4"><a href="study_group.php" class="block py-2 px-4 rounded hover:bg-blue-700">📚 Kelompok Studi</a></li>
                <li class="mb-4"><a href="merchandise.php" class="block py-2 px-4 rounded hover:bg-blue-700">🎁 Merchandise</a></li>
                <li class="mt-6"><a href="logout.php" class="block py-2 px-4 rounded bg-red-600 hover:bg-red-700">🔴 Logout</a></li>
            </ul>
        </nav>
    </aside>

    <main class="flex-1 p-8 ml-64 h-screen overflow-auto">
        <div class="bg-white shadow-md p-4 rounded-lg mb-6">
            <h1 class="text-xl font-bold">Program Kerja</h1>
        </div>

        <!-- Form Tambah / Edit Data -->
        <form method="POST" enctype="multipart/form-data" class="mb-6">
            <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
            <input type="text" name="program_name" placeholder="Nama Proker" required class="border p-2 mr-2" value="<?php echo $edit_program_name; ?>">
            <input type="text" name="program_place" placeholder="Tempat Proker" required class="border p-2 mr-2" value="<?php echo $edit_program_place; ?>">
            <input type="date" name="program_date" placeholder="Tanggal Proker" required class="border p-2 mr-2" value="<?php echo $edit_program_date; ?>">
            <input type="text" name="description" placeholder="Deskripsi" required class="border p-2 mr-2" value="<?php echo $edit_description; ?>">
            <input type="file" name="photo" accept="image/*" class="border p-2 mr-2">

            <?php if (!empty($edit_photo)): ?>
                <img src="<?php echo $edit_photo; ?>" alt="Foto Lama" class="w-10 h-10 inline-block">
                <input type="hidden" name="existing_photo" value="<?php echo $edit_photo; ?>">
            <?php endif; ?>

            <?php if ($edit_id): ?>
                <button type="submit" name="update" class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
                <a href="structure.php" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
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
                        <td class="px-4 py-2"><?php echo htmlspecialchars($row['program_name']); ?></td>
                        <td class="px-4 py-2"><?php echo htmlspecialchars($row['program_place']); ?></td>
                        <td class="px-4 py-2"><?php echo htmlspecialchars($row['program_date']); ?></td>
                        <td class="px-4 py-2"><?php echo htmlspecialchars($row['description']); ?></td>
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