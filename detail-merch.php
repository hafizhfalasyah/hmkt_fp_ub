<?php
    include 'config.php';

    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        die("Invalid request.");
    }

    $id = $_GET['id'];

    // Ambil detail merchandise
    $stmt = $conn->prepare("SELECT merch_name, description, price FROM merchandise WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("Merchandise not found.");
    }

    $merchandise = $result->fetch_assoc();
    $stmt->close();

    // Ambil semua gambar merchandise
    $stmt = $conn->prepare("SELECT image_path FROM merchandise_images WHERE merch_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $images = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // Ambil semua ukuran merchandise dari tabel merchandise_sizes
    $stmt = $conn->prepare("SELECT size FROM merchandise_sizes WHERE merch_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $sizes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // Konversi hasil query ke array satu dimensi
    $sizes = array_map(fn($row) => $row['size'], $sizes);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($merchandise['merch_name']) ?> | HMKT FP UB</title>
    
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- ICON -->
    <link rel="shortcut icon" href="/img/" type="image/x-icon">

    <!-- CSS -->
    <link href="/css/input.css" rel="stylesheet">
    <link href="/css/output.css" rel="stylesheet">

    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <!-- Swiper.js CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css">

    <style>
        .swiper-button-next, .swiper-button-prev {
            color: #303129 !important;
        }
        .swiper-button-next:hover, .swiper-button-prev:hover {
            color: #4C662B !important;
        }
        .swiper-pagination-bullet {
            background-color: #303129 !important;
        }
        .swiper-pagination-bullet-active {
            background-color: #303129 !important;
        }
    </style>

</head>
<body class="bg-white text-[#303129]">
    <!-- Header Start -->
    <header class="absolute top-0 left-0 w-full flex items-center z-10 px-5 xl:px-20">
        <div class="container">
            <div class="flex items-center justify-between relative lg:flex lg:justify-between">
                <!-- Logo -->
                <a href="index.php">
                    <img src="/img/Logo HMKT UB Header.svg" alt="Logo HMKT UB" 
                        class="block py-6 w-[12rem] xl:w-[20rem]">
                </a>                
    
                <!-- Navbar Menu -->
                <nav id="nav-menu" class="hidden absolute py-5 bg-white shadow-lg rounded-lg max-w-[250px] w-full right-4 top-full lg:flex lg:justify-center lg:flex-grow lg:static lg:bg-transparent lg:max-w-full lg:shadow-none lg:rounded-none">
                    <ul class="block lg:flex">
                        <li class="group">
                            <a href="index.php" class="lg:nav lg:relative text-base text-[#303129] py-2 mx-8 flex xl:text-lg">Beranda</a>
                        </li>
                        <li class="relative group">
                            <div class="flex items-center justify-between px-8 py-2 cursor-pointer">
                                <a class="lg:nav-drop lg:relative text-base text-[#303129] flex group-hover:text-[#4C662B] xl:text-lg">Tentang</a>
                                <button class="dropdown-toggle" data-dropdown="tentang">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-700 lg:ml-2 xl:h-5 xl:w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 011.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                            <ul id="dropdown-tentang" class="hidden absolute left-8 top-full mt-2 bg-white border border-gray-200 shadow-lg rounded-lg z-50">
                                <li>
                                    <a href="profil.php" class="block text-base text-[#303129] py-2 px-4 hover:underline xl:text-lg xl:whitespace-nowrap">Profil</a>
                                </li>
                                <li>
                                    <a href="proker.php" class="block text-base text-[#303129] py-2 px-4 hover:underline xl:text-lg xl:whitespace-nowrap">Program Kerja</a>
                                </li>
                            </ul>
                        </li>
                        <li class="relative group">
                            <div class="flex items-center justify-between px-8 py-2 cursor-pointer">
                                <a class="lg:nav-drop lg:relative text-base text-[#303129] flex group-hover:text-[#4C662B] xl:text-lg">Kegiatan</a>
                                <button class="dropdown-toggle" data-dropdown="kegiatan">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-700 lg:ml-2 xl:h-5 xl:w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 011.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                            <ul id="dropdown-kegiatan" class="hidden absolute left-8 top-full mt-2 bg-white border border-gray-200 shadow-lg rounded-lg z-50">
                                <li>
                                    <a href="informasi.php#kelompok-studi" class="block text-base text-[#303129] py-2 px-4 hover:underline xl:text-lg xl:whitespace-nowrap">Kelompok Studi</a>
                                </li>
                                <li>
                                    <a href="informasi.php" class="block text-base text-[#303129] py-2 px-4 hover:underline xl:text-lg xl:whitespace-nowrap">Informasi</a>
                                </li>
                            </ul>
                        </li>
                        <li class="group">
                            <a href="merch.php" class="lg:nav lg:relative lg:active text-base text-[#4C662B] py-2 mx-8 flex group-hover:text-[#4C662B] xl:text-lg">Merchandise</a>
                        </li>
    
                        <!-- Kontak Kami button (Mobile) -->
                        <li class="group mt-4 flex justify-center lg:hidden">
                            <a href="mailto:hmktfpub@gmail.com" class="text-base text-[#303129] py-2 px-4 inline-block border border-[#303129] rounded-full hover:bg-[#4C662B] hover:text-white">
                                Kontak Kami
                            </a>
                        </li>
                    </ul>
                </nav>
    
                <!-- Kontak Kami button (Desktop) -->
                <a href="mailto:hmktfpub@gmail.com" class="hidden lg:inline-block text-base text-[#303129] py-3 px-8 border border-[#303129] rounded-full hover:bg-[#4C662B] hover:text-white whitespace-nowrap lg:px-6 xl:text-lg xl:px-8">
                    Kontak Kami
                </a>
    
                <!-- Hamburger Menu -->
                <button id="hamburger" name="hamburger" type="button" class="block absolute right-4 lg:hidden">
                    <span class="hamburger-line transition duration-300 ease-in-out origin-top-left"></span>
                    <span class="hamburger-line transition duration-300 ease-in-out"></span>
                    <span class="hamburger-line transition duration-300 ease-in-out origin-bottom-left"></span>
                </button>
            </div>
        </div>
    </header>
    <!-- Header End -->

    <!-- Detail Merchandise Start -->
    <section id="detail-merch" class="pt-36 px-5 xl:px-20 flex justify-center">
        <div class="container mx-auto px-5 py-10 flex flex-col lg:flex-row items-center justify-between gap-10">
            
            <!-- Gambar Produk -->
            <div class="w-full lg:w-1/2">
                <div class="relative w-full h-[400px]">
                    <?php if (count($images) > 1): ?>
                        <div class="swiper mySwiper h-full">
                            <div class="swiper-wrapper">
                                <?php foreach ($images as $image): ?>
                                    <div class="swiper-slide">
                                        <img src="<?= 'admin/' . htmlspecialchars($image['image_path'] ?? '') ?>" 
                                            alt="<?= htmlspecialchars($merchandise['merch_name']) ?>" 
                                            class="w-full h-full object-contain rounded-lg shadow-md">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-pagination"></div>
                        </div>
                    <?php else: ?>
                        <img src="<?= 'admin/' . htmlspecialchars($images[0]['image_path'] ?? 'default.jpg') ?>" 
                            alt="<?= htmlspecialchars($merchandise['merch_name']) ?>" 
                            class="w-full h-full object-contain rounded-lg shadow-md">
                    <?php endif; ?>
                </div>
            </div>

            <!-- Detail Produk -->
            <div class="w-full lg:w-1/2 lg:pl-10 mt-6 lg:mt-0">
                <h1 class="text-4xl font-bold text-[#303129]"><?= htmlspecialchars($merchandise['merch_name']) ?></h1>
                <p class="text-gray-700 text-lg mt-4"><?= nl2br(htmlspecialchars($merchandise['description'])) ?></p>
                <p class="text-2xl font-semibold text-[#4C662B] mt-4">Rp<?= number_format($merchandise['price'], 0, ',', '.') ?></p>

                <!-- Pilihan Ukuran -->
                <?php if (!empty($sizes)): ?>
                    <div class="mt-4">
                        <label class="block text-gray-700 font-semibold">Pilih Ukuran:</label>
                        <div class="flex space-x-2 mt-2">
                            <?php foreach ($sizes as $size): ?>
                                <label class="cursor-pointer">
                                    <input type="radio" name="size" value="<?= htmlspecialchars($size) ?>" class="hidden peer" required>
                                    <span class="size-option px-4 py-2 border border-gray-500 rounded-lg text-gray-700 font-bold peer-checked:bg-[#303129] peer-checked:text-white transition">
                                        <?= htmlspecialchars($size) ?>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Pilihan Jumlah -->
                <div class="mt-4">
                    <label for="quantity" class="block text-gray-700 font-semibold">Jumlah:</label>
                    <input type="number" id="quantity" min="1" value="1" class="border rounded-md w-16 px-2 py-1">
                </div>

                <!-- Tombol Pesan Sekarang -->
                <div class="mt-6 flex space-x-4">
                    <a href="https://wa.me/+6287700331903" id="orderButton" target="_blank" 
                        class="flex cursor-pointer items-center px-6 py-3 bg-[#111f00] text-[#CFEDA1] text-lg font-bold rounded-lg hover:shadow-lg hover:opacity-80 transition duration-300 ease-in-out">
                        🛒 Pesan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- Detail Merchandise End -->

    <!-- Footer Start -->
    <footer class="pt-36 px-5 xl:px-20">
        <div class="container">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-y-12 lg:gap-x-8">
                <div class="w-full">
                    <img src="/img/Logo HMKT UB Footer.svg" alt="" class="w-[12rem] mx-0 xl:w-[17rem] xl:mx-auto">
                </div>
                <div class="w-full">
                    <h3 class="font-semibold text-lg mb-2.5 text-left xl:font-extrabold xl:text-2xl xl:mb-4">Quick Links</h3>
                    <ul>
                        <li>
                            <a href="index.php" class="inline-block text-sm text-[#303129] hover:text-[#374e14] xl:text-lg">Beranda</a>
                        </li>
                        <li>
                            <a href="profil.php" class="inline-block text-sm text-[#303129] hover:text-[#374e14] xl:text-lg">Tentang</a>
                        </li>
                        <li>
                            <a href="informasi.php" class="inline-block text-sm text-[#303129] hover:text-[#374e14] xl:text-lg">Kegiatan</a>
                        </li>
                        <li>
                            <a href="merch.php" class="inline-block text-sm text-[#303129] hover:text-[#374e14] xl:text-lg">Merchandise</a>
                        </li>
                    </ul>
                </div>
                <div class="w-full">
                    <h3 class="font-semibold text-lg mb-2.5 text-left xl:font-extrabold xl:text-2xl xl:mb-4">Sosial Media</h3>
                    <ul>
                        <li>
                            <a href="https://www.instagram.com/hmkt_fpub?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" class="inline-block text-sm text-[#303129] hover:text-[#374e14] xl:text-lg">Instagram</a>
                        </li>
                        <li>
                            <a href="https://www.linkedin.com/in/hmkt-fp-ub-bb5402314/" target="_blank" class="inline-block text-sm text-[#303129] hover:text-[#374e14] xl:text-lg">Linkedin</a>
                        </li>
                        <li>
                            <a href="https://www.youtube.com/@hmkt_fpub" target="_blank" class="inline-block text-sm text-[#303129] hover:text-[#374e14] xl:text-lg">Youtube</a>
                        </li>
                        <li>
                            <a href="https://www.tiktok.com/@hmkt.fp.ub" target="_blank" class="inline-block text-sm text-[#303129] hover:text-[#374e14] xl:text-lg">Tiktok</a>
                        </li>
                        <li>
                            <a href="https://x.com/hmkt_fpub" target="_blank" class="inline-block text-sm text-[#303129] hover:text-[#374e14] xl:text-lg">X</a>
                        </li>
                    </ul>
                </div>
                <div class="w-full">
                    <h3 class="font-semibold text-lg mb-2.5 text-left xl:font-extrabold xl:text-2xl xl:mb-4">Alamat</h3>
                    <ul>
                        <li>
                            <a href="#" class="inline-block text-sm text-[#303129] hover:text-[#374e14] xl:text-lg">
                                Ketawanggede,<br> Lowokwaru, <br> Malang, 65145
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="w-full pt-12 xl:mt-10 xl:mb-5">
                <p class="font-medium text-sm text-center text-[#303129] mb-5 xl:text-lg">
                    ©️ 2024 HMKT UB, All rights reserved
                </p>
            </div>
        </div>
    </footer>
    <!-- Footer End -->

    <!-- Floating HelpDesk Start -->
    <div class="WA_Chat_Widget" data-position="bottom-right">
        <div class="WA_ChatBox">
            <div class="WA_ChatBox_Header">
                <div class="avatarBox">
                    <img src="/img/Logo HMKT.jpg">
                </div>
                <div class="infoBox">
                    <h4 class="name">Support HMKT FP UB</h4>
                    <span class="answer_time">Online</span>
                </div>
                <button class="WA_Close" onclick="hideChatbox()">
                    <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512">
                        <path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM175 175c-9.4 9.4-9.4 24.6 0 33.9l47 47-47 47c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l47-47 47 47c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-47-47 47-47c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-47 47-47-47c-9.4-9.4-24.6-9.4-33.9 0z" />
                    </svg>
                </button>
            </div>
            <div class="WA_ChatBox_Body">
                <div class="message">
                    <h4 class="username">Support HMKT FP UB</h4>
                    <div class="message_content">
                        <p>Hi, ada yang bisa kami bantu?</p>
                    </div>
                </div>
            </div>
            <div class="WA_ChatBox_Footer">
                <a class="btn btn-whatsapp text-white" href="https://wa.me/+62895630648778" target="_blank">Chat Sekarang</a>
            </div>
        </div>
        <div class="WA_FloatingButton hover:shadow-lg" onclick="toggleChatbox()">
            <svg xmlns="http://www.w3.org/2000/svg" fill="#4FCE5D" viewBox="0 0 90 90">
                <path
                    d="M90 43.841c0 24.213-19.779 43.841-44.182 43.841a44.256 44.256 0 01-21.357-5.455L0 90l7.975-23.522a43.38 43.38 0 01-6.34-22.637C1.635 19.628 21.416 0 45.818 0 70.223 0 90 19.628 90 43.841zM45.818 6.982c-20.484 0-37.146 16.535-37.146 36.859 0 8.065 2.629 15.534 7.076 21.61L11.107 79.14l14.275-4.537A37.122 37.122 0 0045.819 80.7c20.481 0 37.146-16.533 37.146-36.857S66.301 6.982 45.818 6.982zm22.311 46.956c-.273-.447-.994-.717-2.076-1.254-1.084-.537-6.41-3.138-7.4-3.495-.993-.358-1.717-.538-2.438.537-.721 1.076-2.797 3.495-3.43 4.212-.632.719-1.263.809-2.347.271-1.082-.537-4.571-1.673-8.708-5.333-3.219-2.848-5.393-6.364-6.025-7.441-.631-1.075-.066-1.656.475-2.191.488-.482 1.084-1.255 1.625-1.882.543-.628.723-1.075 1.082-1.793.363-.717.182-1.344-.09-1.883-.27-.537-2.438-5.825-3.34-7.977-.902-2.15-1.803-1.792-2.436-1.792-.631 0-1.354-.09-2.076-.09s-1.896.269-2.889 1.344c-.992 1.076-3.789 3.676-3.789 8.963 0 5.288 3.879 10.397 4.422 11.113.541.716 7.49 11.92 18.5 16.223C58.2 65.771 58.2 64.336 60.186 64.156c1.984-.179 6.406-2.599 7.312-5.107.9-2.512.9-4.663.631-5.111z">
                </path>
            </svg>
        </div>
    </div>

    <!-- JS -->
    <script src="/js/script.js"></script>

    <!-- Floating HelpDesk JS -->
    <script>
        let isChatboxVisible = false;
        const chatbox = document.querySelector(".WA_Chat_Widget .WA_ChatBox");

        function hideChatbox() {
            isChatboxVisible = false;
            chatbox.classList.add("hide"); // Tambahkan class hide
            setTimeout(() => {
                chatbox.style.display = "none"; // Sembunyikan setelah animasi selesai
                chatbox.classList.remove("show", "hide"); // Reset class
            }, 300);
        }

        function toggleChatbox() {
            isChatboxVisible = !isChatboxVisible;
            if (isChatboxVisible) {
                chatbox.style.display = "block"; // Tampilkan pop-up
                setTimeout(() => chatbox.classList.add("show"), 10); // Tambahkan animasi setelah sedikit delay
            } else {
                hideChatbox();
            }
        }
    </script>

    <!-- Google Form JS -->
    <!-- <script>
        document.getElementById('orderButton').addEventListener('click', function(event) {
            let selectedSize = document.querySelector('input[name="size"]:checked');
            let quantity = document.getElementById('quantity').value;
            
            if (!selectedSize) {
                alert("Pilih ukuran terlebih dahulu!");
                event.preventDefault();
                return;
            }

            let size = encodeURIComponent(selectedSize.value);
            let merchName = encodeURIComponent("<?= $merchandise['merch_name'] ?>");
            let price = "<?= number_format($merchandise['price'], 0, ',', '.') ?>";
            let totalPrice = encodeURIComponent("Rp" + (parseInt(price.replace(/\./g, '')) * quantity).toLocaleString('id-ID'));

            let googleFormUrl = "https://docs.google.com/forms/d/e/1FAIpQLSfi4k286MVsuF1EiD3ZdfxacMV6BdLZb4PKIram9XhGp7SmNA/viewform?usp=pp_url" +
                "&entry.356041170=" + merchName +
                "&entry.1093937199=" + totalPrice +
                "&entry.170961155=" + size +
                "&entry.80309589=" + encodeURIComponent(quantity);

            this.href = googleFormUrl;
        });
    </script> -->

    <!-- Swiper.js JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            loop: true,
            spaceBetween: 10,
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
        });
    </script>

    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
      AOS.init();
    </script>

</body>
</html>
