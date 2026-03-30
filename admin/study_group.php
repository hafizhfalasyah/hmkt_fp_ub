<?php
    session_start();
    if (!isset($_SESSION['admin_logged_in'])) {
        header("Location: login.php");
        exit();
    }

    // Koneksi database
    require_once __DIR__ . "/../config.php";

    // Folder untuk menyimpan gambar dan PDF
    $upload_dir = __DIR__ . "/study_group/";
    $pdf_dir = __DIR__ . "/study_group/pdf/";

    // Pastikan folder untuk menyimpan file ada
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    if (!is_dir($pdf_dir)) {
        mkdir($pdf_dir, 0777, true);
    }

    // Variabel untuk Edit Data
    $edit_id = "";
    $edit_group_name = "";
    $edit_description = "";
    $edit_photo = "";
    $edit_pdf = "";

    // Jika tombol Edit ditekan, ambil data dari database
    if (isset($_GET['edit'])) {
        $edit_id = $_GET['edit'];
        $stmt = $conn->prepare("SELECT * FROM study_group WHERE id=?");
        $stmt->bind_param("i", $edit_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $edit_group_name = $row['group_name'];
            $edit_description = $row['description'];
            $edit_photo = $row['photo'];
            $edit_pdf = $row['pdf'];
        }
    }

    // Tambah Data
    if (isset($_POST['add'])) {
        $group_name = $_POST['group_name'];
        $description = $_POST['description'];
        $photo_path = null;
        $pdf_path = null;

        // Upload foto
        if (!empty($_FILES['photo']['name'])) {
            $file_name = time() . "_" . basename($_FILES["photo"]["name"]);
            $target_file = $upload_dir . $file_name;
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo_path = "study_group/" . $file_name;
            }
        }

        // Upload PDF
        if (!empty($_FILES['pdf']['name'])) {
            $pdf_tmp_name = $_FILES["pdf"]["tmp_name"];
            $pdf_original_name = $_FILES["pdf"]["name"];
            $pdf_mime = mime_content_type($pdf_tmp_name);
            $pdf_ext = strtolower(pathinfo($pdf_original_name, PATHINFO_EXTENSION));

            $allowed_pdf_mime = ['application/pdf'];
            $allowed_pdf_ext = ['pdf'];

            if (in_array($pdf_mime, $allowed_pdf_mime) && in_array($pdf_ext, $allowed_pdf_ext)) {
                $pdf_name = time() . "_" . basename($pdf_original_name);
                $pdf_file = $pdf_dir . $pdf_name;

                if (move_uploaded_file($pdf_tmp_name, $pdf_file)) {
                    $pdf_path = "study_group/pdf/" . $pdf_name;
                }
            } else {
                die("❌ Gagal upload: Hanya file PDF yang diizinkan.");
            }
        }

        $stmt = $conn->prepare("INSERT INTO study_group (group_name, description, photo, pdf) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $group_name, $description, $photo_path, $pdf_path);
        $stmt->execute();
        header("Location: study_group.php");
        exit();
    }

    // Update Data
    if (isset($_POST['update'])) {
        $id = $_POST['id'];
        $group_name = $_POST['group_name'];
        $description = $_POST['description'];
        $photo_path = $_POST['existing_photo'];
        $pdf_path = $_POST['existing_pdf'];

        // Update Foto
        if (!empty($_FILES['photo']['name'])) {
            $file_name = time() . "_" . basename($_FILES["photo"]["name"]);
            $target_file = $upload_dir . $file_name;
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo_path = "study_group/" . $file_name;

                // Hapus foto lama
                if (!empty($_POST['existing_photo']) && file_exists(__DIR__ . "/" . $_POST['existing_photo'])) {
                    unlink(__DIR__ . "/" . $_POST['existing_photo']);
                }
            }
        }

        // Update PDF
        if (!empty($_FILES['pdf']['name'])) {
            $pdf_tmp_name = $_FILES["pdf"]["tmp_name"];
            $pdf_original_name = $_FILES["pdf"]["name"];
            $pdf_mime = mime_content_type($pdf_tmp_name);
            $pdf_ext = strtolower(pathinfo($pdf_original_name, PATHINFO_EXTENSION));

            $allowed_pdf_mime = ['application/pdf'];
            $allowed_pdf_ext = ['pdf'];

            if (in_array($pdf_mime, $allowed_pdf_mime) && in_array($pdf_ext, $allowed_pdf_ext)) {
                $pdf_name = time() . "_" . basename($pdf_original_name);
                $pdf_file = $pdf_dir . $pdf_name;

                if (move_uploaded_file($pdf_tmp_name, $pdf_file)) {
                    $pdf_path = "study_group/pdf/" . $pdf_name;

                    // Hapus PDF lama
                    if (!empty($_POST['existing_pdf']) && file_exists(__DIR__ . "/" . $_POST['existing_pdf'])) {
                        unlink(__DIR__ . "/" . $_POST['existing_pdf']);
                    }
                }
            } else {
                die("❌ Gagal upload: File harus dalam format PDF.");
            }
        }

        $stmt = $conn->prepare("UPDATE study_group SET group_name=?, description=?, photo=?, pdf=? WHERE id=?");
        $stmt->bind_param("ssssi", $group_name, $description, $photo_path, $pdf_path, $id);
        $stmt->execute();
        header("Location: study_group.php");
        exit();
    }

    // Hapus Data
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $stmt = $conn->prepare("SELECT photo, pdf FROM study_group WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        
        // Hapus Foto
        if ($data && !empty($data['photo']) && file_exists(__DIR__ . "/" . $data['photo'])) {
            unlink(__DIR__ . "/" . $data['photo']);
        }

        // Hapus PDF
        if ($data && !empty($data['pdf']) && file_exists(__DIR__ . "/" . $data['pdf'])) {
            unlink(__DIR__ . "/" . $data['pdf']);
        }

        $stmt = $conn->prepare("DELETE FROM study_group WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: study_group.php");
        exit();
    }

    // Pagination setup
    $limit = 10; // Jumlah data per halaman
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    // Hitung total data
    $total_result = $conn->query("SELECT COUNT(*) AS total FROM study_group");
    $total_row = $total_result->fetch_assoc();
    $total_data = $total_row['total'];
    $total_pages = ceil($total_data / $limit);

    // Ambil data dengan limit dan offset
    $stmt = $conn->prepare("SELECT * FROM study_group ORDER BY id ASC LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelompok Studi | Admin</title>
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
                <li class="mb-4"><a href="information.php" class="block py-2 px-4 rounded hover:bg-blue-700">ℹ️ Informasi</a></li>
                <li class="mb-4"><a href="study_group.php" class="block py-2 px-4 rounded bg-blue-700">📚 Kelompok Studi</a></li>
                <li class="mb-4"><a href="merchandise.php" class="block py-2 px-4 rounded hover:bg-blue-700">🎁 Merchandise</a></li>
                <li class="mt-6"><a href="logout.php" class="block py-2 px-4 rounded bg-red-600 hover:bg-red-700">🔴 Logout</a></li>
            </ul>
        </nav>
    </aside>

    <main class="flex-1 p-8 ml-64 h-screen overflow-auto">
        <div class="bg-white shadow-md p-4 rounded-lg mb-6">
            <h1 class="text-xl font-bold">Kelompok Studi</h1>
        </div>

        <form method="POST" enctype="multipart/form-data" class="mb-6">
            <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
            <input type="text" name="group_name" placeholder="Kelompok Studi" required class="border p-2 mr-2" value="<?php echo $edit_group_name; ?>">
            <input type="text" name="description" placeholder="Deskripsi" required class="border p-2 mr-2" value="<?php echo $edit_description; ?>">
            <input type="file" name="photo" accept="image/*" class="border p-2 mr-2">
            <input type="file" name="pdf" accept=".pdf" class="border p-2 mr-2">

            <?php if (!empty($edit_photo)): ?>
                <img src="<?php echo $edit_photo; ?>" alt="Foto Lama" class="w-10 h-10 inline-block">
                <input type="hidden" name="existing_photo" value="<?php echo $edit_photo; ?>">
            <?php endif; ?>

            <?php if (!empty($edit_pdf)): ?>
                <a href="<?php echo $edit_pdf; ?>" target="_blank" class="text-blue-600 underline">📄 Lihat PDF</a>
                <input type="hidden" name="existing_pdf" value="<?php echo $edit_pdf; ?>">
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
                        <td class="px-4 py-2"><?php echo htmlspecialchars($row['group_name']); ?></td>
                        <td class="px-4 py-2"><?php echo htmlspecialchars($row['description']); ?></td>
                        <td class="px-4 py-2">
                            <?php if (!empty($row['pdf'])): ?>
                                <a href="<?php echo $row['pdf']; ?>" target="_blank" class="text-blue-600 underline">Lihat PDF</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-2">
                            <a href="?edit=<?php echo $row['id']; ?>" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                            <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?');" class="bg-red-500 text-white px-2 py-1 rounded">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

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
