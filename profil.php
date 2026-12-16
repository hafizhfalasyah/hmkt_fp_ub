<?php
    include 'config.php'; // Panggil file koneksi database

    $structure_query = "SELECT * FROM structure";
    $structure_result = $conn->query($structure_query);

    $structure_data = [];
    while ($row = $structure_result->fetch_assoc()) {
        $structure_data[] = $row;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil | HMKT FP UB</title>
    

    <!-- CSS -->
    <link href="/css/input.css" rel="stylesheet">
    <link href="/css/output.css" rel="stylesheet">

    <link rel="stylesheet" href="/vendor/aos/aos.css" />
</head>
<body>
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
                            <a href="index.php" class="lg:nav lg:relative text-base text-[#303129] group-hover:text-[#4C662B] py-2 mx-8 flex xl:text-lg">Beranda</a>
                        </li>
                        <li class="relative group">
                            <div class="flex items-center justify-between px-8 py-2 cursor-pointer">
                                <a class="lg:nav-drop lg:relative lg:active text-base text-[#4C662B] flex xl:text-lg">Tentang</a>
                                <button class="dropdown-toggle" data-dropdown="tentang">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-700 lg:ml-2 xl:h-5 xl:w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 011.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                            <ul id="dropdown-tentang" class="hidden absolute left-8 top-full mt-2 bg-white border border-gray-200 shadow-lg rounded-lg z-50">
                                <li>
                                    <a href="profil.php" class="block text-base text-[#303129] py-2 px-4 underline xl:text-lg xl:whitespace-nowrap">Profil</a>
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
                            <a href="merch.php" class="lg:nav lg:relative text-base text-[#303129] py-2 mx-8 flex group-hover:text-[#4C662B] xl:text-lg">Merchandise</a>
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

    <!-- Profil Start -->
    <section id="profil" class="pt-36 px-5 xl:px-20">
        <div class="container lg:mt-20">
            <div class="relative">
                <div class="bg-about-1 absolute top-[5px] left-[10px] w-[6rem] h-[5.5rem] bg-cover bg-center z-[-50] lg:w-[13rem] lg:h-[12rem] lg:top-[-50px] lg:left-[70px] xl:w-[18rem] xl:h-[25rem]"></div>
                <div class="bg-about-2 absolute bottom-[50px] right-[0px] w-[5.5rem] h-[6rem] bg-cover bg-center z-[-50] lg:w-[12rem] lg:h-[13rem] lg:bottom-[20px] lg:right-[60px] xl:w-[22rem] xl:h-[28rem]"></div>
                
                <div class="text-center px-4 relative">
                    <p class="font-extralight text-[#818181] text-sm xl:text-lg">Tentang Kami</p>
                    <h1 class="mt-2 text-xl font-extrabold leading-tight text-[#23281c] text-outline z-10 lg:text-5xl xl:text-[5rem] xl:leading-[1.2]">
                        Kenal Lebih Dekat <br />
                        dengan Himpunan Mahasiswa <br />
                        Kehutanan Universitas Brawijaya
                    </h1>

                    <div class="mt-10 cursor-pointer flex items-center justify-center xl:mt-28">
                        <p class="font-extralight text-[#818181] text-sm xl:text-lg">Gulir ke bawah</p>
                        <img src="/img/about/about arrow.svg" class="ml-1 size-8 xl:ml-2 xl:size-10">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Profil End -->

    <!-- Visi & Misi Start -->
    <section id="visimisi" class="pt-36">
        <div class="bg-[#111f00] text-white px-5 py-10 rounded-[1.5rem] xl:px-20 xl:py-20">
            <div class="flex flex-col space-y-2 px-3">
                <div class="flex items-center justify-between space-x-4">
                    <h1 class="text-lg font-bold lg:text-3xl xl:text-4xl" data-aos="fade-right" data-aos-duration="1000">Visi</h1>
                    <p class="text-[0.5rem] font-extralight text-[#cbc7b5] text-justify max-w-[200px] lg:text-sm lg:max-w-[350px] xl:text-lg xl:max-w-[450px]" data-aos="fade-left" data-aos-duration="1000">
                        Dengan visi dan misi ini, HMKT diharapkan dapat menjadi motor penggerak bagi kelestarian hutan dan pembangunan berkelanjutan.
                    </p>
                </div>
                <div class="w-full border-t border-[#939393] mt-2"></div>
            </div>
            <h1 class="text-md text-[#cfeda1] mt-4 uppercase px-2 text-justify lg:text-4xl lg:mt-10" data-aos="zoom-in" data-aos-duration="1000">Menciptakan kualitas sumber daya mahasiswa yang mampu mewujudkan hutan yang lestari dan menjadikan HMKT UB sebagai pusat interaksi dan kegiatan mahasiswa kehutanan.</h1>
            <div class="flex flex-col items-start space-y-2 mt-8 px-3 lg:mt-20">
                <h1 class="text-lg font-bold lg:text-3xl xl:text-4xl" data-aos="fade-right" data-aos-duration="1000">Misi</h1>
                <div class="w-full border-t border-[#939393]"></div>
            </div>
            <div class="flex justify-center mt-4 px-3 lg:mt-10">
                <div class="flex flex-wrap justify-center gap-6 lg:gap-8 xl:gap-10">
                    <div class="flex flex-col items-center text-center" data-aos="zoom-in" data-aos-duration="1000">
                        <img src="/img/misi/misi-1.svg" class="w-[150px] xl:w-[250px]">
                        <p class="text-xs font-extralight mt-3 text-[#cbc7b5] w-[150px] xl:w-[250px] xl:text-lg xl:mt-5">
                            Meningkatkan peran serta partisipasi mahasiswa kehutanan dalam pengelolaan hutan.
                        </p>
                    </div>
                    <div class="flex flex-col items-center text-center" data-aos="zoom-in" data-aos-duration="1000">
                        <img src="/img/misi/misi-2.svg" class="w-[150px] xl:w-[250px]">
                        <p class="text-xs font-extralight mt-3 text-[#cbc7b5] w-[150px] xl:w-[250px] xl:text-lg xl:mt-5">
                            Melakukan pengaderan kepada mahasiswa kehutanan dengan menanamkan korsa rimbawan dan sembilan nilai dasar rimbawan.
                        </p>
                    </div>
                    <div class="flex flex-col items-center text-center" data-aos="zoom-in" data-aos-duration="1000">
                        <img src="/img/misi/misi-3.svg" class="w-[150px] xl:w-[250px]">
                        <p class="text-xs font-extralight mt-3 text-[#cbc7b5] w-[150px] xl:w-[250px] xl:text-lg xl:mt-5">
                            Berperan aktif dalam menanggapi isu-isu kehutanan baik tataran lokal, regional, nasional, maupun internasional.
                        </p>
                    </div>
                </div>
            </div>                        
        </div>
    </section>
    <!-- Viisi & Misi End -->
    
    <!-- Buku Pedoman Start -->
    <section id="buku-pedoman" class="pt-36 px-5 xl:px-20">
      <div class="container" data-aos="fade-up" data-aos-duration="1000">
        <div class="relative overflow-hidden rounded-[1.5rem] border shadow-md bg-gradient-to-br from-[#111f00] via-[#1a2a06] to-[#253a0b]">
          <!-- aksen background -->
          <div class="pointer-events-none absolute -top-10 -left-10 w-40 h-40 rounded-full opacity-20 bg-[#4C662B] blur-2xl"></div>
          <div class="pointer-events-none absolute -bottom-10 -right-10 w-52 h-52 rounded-full opacity-10 bg-[#cfeda1] blur-3xl"></div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center p-6 md:p-10 xl:p-16">
            <!-- Teks -->
            <div class="text-white">
              <p class="uppercase tracking-widest text-xs text-[#cfeda1]/80 mb-2">Dokumen Resmi</p>
              <h2 class="text-2xl font-extrabold leading-snug lg:text-4xl xl:text-5xl">
                Buku Pedoman HMKT 2025/2026
              </h2>
              <p class="mt-4 text-[#cbc7b5] text-sm md:text-base">
                Pindai QR di samping untuk membaca atau mengunduh versi digital buku pedoman resmi.
                Kami juga menyediakan tombol unduh langsung bila Anda mengakses melalui perangkat seluler.
              </p>

              <div class="mt-6 flex flex-wrap items-center gap-3">
                <a href="/img/bukped/Buku%20Pedoman%20HMKT%202526.pdf" download
                   class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-[#cfeda1] text-[#111f00] font-semibold hover:brightness-95 transition">
                  Unduh Langsung (PDF)
                </a>
                <button type="button" id="openQrModal"
                        class="inline-flex items-center justify-center px-5 py-3 rounded-full border border-[#cfeda1]/60 text-white hover:bg-white/10 transition">
                  Tampilkan QR (Perbesar)
                </button>
              </div>

              <!-- metadata opsional -->
              <div class="mt-4 text-xs text-[#cbc7b5]/80">
                Terbit: 2025 • Format: PDF
              </div>
            </div>

            <!-- QR -->
            <div class="flex md:justify-end justify-center">
              <div class="hidden md:block bg-white/95 p-4 rounded-xl shadow-inner">
                <img src="/img/bukped/Buku Pedoman HMKT 2526.png" alt="QR Buku Pedoman HMKT"
                     class="block mx-auto w-[220px] h-[220px] object-contain" />
                <p class="mt-3 text-center text-xs text-[#111f00]/70">Scan dengan kamera ponsel Anda</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal QR -->
      <div id="qrModal"
           class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/60 p-4">
        <div class="relative w-full max-w-md rounded-2xl bg-white p-6">
          <button type="button" id="closeQrModal"
                  class="absolute -top-3 -right-3 bg-white rounded-full shadow p-2 hover:scale-105 transition">
            <ion-icon name="close-outline" class="w-6 h-6"></ion-icon>
          </button>
          <h3 class="text-center font-bold text-[#111f00] text-lg">Buku Pedoman HMKT FP UB</h3>
          <div class="mt-4 bg-white p-4 rounded-xl border text-center">
            <img src="/img/bukped/Buku Pedoman HMKT 2526.png" alt="QR Buku Pedoman HMKT (Perbesar)" class="mx-auto w-[260px] h-[260px] object-contain" />
          </div>
        </div>
      </div>
    </section>
    <!-- Buku Pedoman End -->

    <!-- Structure Start -->
    <section id="struktur-organisasi" class="pt-36 px-5 xl:px-20">
        <div class="container flex flex-col">
            <div class="w-full items-center px-4 text-center" data-aos="fade-down" data-aos-duration="1000">
                <h1 class="text-3xl font-bold lg:text-5xl lg:font-extrabold xl:text-7xl">Struktur</h1>
                <h2 class="text-3xl font-bold mt-1 text-[#4C662B] italic lg:text-5xl lg:font-extrabold xl:text-7xl">Organisasi</h2>
            </div>

            <!-- BPI - Ketum -->
            <div class="flex flex-col items-center space-y-5 mt-10 px-3 lg:mt-20 xl:mt-40">
                <div class="flex items-center justify-between w-full space-x-4">
                    <h1 class="text-xl font-extrabold lg:text-2xl xl:text-4xl" data-aos="fade-right" data-aos-duration="1000">BPI - Ketum</h1>
                    <div class="flex space-x-2" data-aos="fade-left" data-aos-duration="1000">
                        <button id="prev-btn-ketum">
                            <ion-icon name="chevron-back-outline" class="w-5 h-5 cursor-pointer text-[#111f00] xl:w-7 xl:h-7 hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                        <button id="next-btn-ketum">
                            <ion-icon name="chevron-forward-outline" class="w-5 h-5 cursor-pointer text-[#111f00] xl:w-7 xl:h-7 hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                    </div>
                </div>
            
                <div class="relative w-full bg-[#FFFFFF] text-center py-10 px-6 rounded-[1rem] border shadow-md">
                    <div id="profile-container-ketum" class="flex flex-row items-center justify-center">
                        <?php foreach ($structure_data as $row): ?>
                            <?php if ($row['division'] === 'Badan Pengurus Inti' && $row['position'] === 'Ketua Umum'): ?>
                                <!-- Profile -->
                                <div class="profile-card flex flex-col items-center justify-center lg:px-10" data-aos="zoom-in" data-aos-duration="800">
                                    <img src="<?= 'admin/' . htmlspecialchars($row['photo'] ?? ''); ?>" alt="<?= htmlspecialchars($row['name']); ?>" class="mx-auto w-[400px] h-full object-cover rounded-lg" />
                                    <h1 class="text-xl font-extrabold mt-5"><?= htmlspecialchars($row['name']); ?></h1>
                                    <p class="text-sm font-normal mt-2"><?= htmlspecialchars($row['position']); ?></p>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>    
                        
            <!-- BPI - Sekum -->
            <div class="flex flex-col items-center space-y-5 mt-10 px-3 lg:mt-20 xl:mt-40">
                <!-- Header Section -->
                <div class="flex items-center justify-between w-full space-x-4">
                    <h1 class="text-2xl font-extrabold lg:text-2xl xl:text-4xl" data-aos="fade-right" data-aos-duration="1000">BPI - Sekum</h1>
                    <div class="flex space-x-2" data-aos="fade-left" data-aos-duration="1000">
                        <button id="prev-btn-sekum">
                            <ion-icon name="chevron-back-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                        <button id="next-btn-sekum">
                            <ion-icon name="chevron-forward-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                    </div>
                </div>
            
                <div class="relative w-full bg-[#FFFFFF] text-center py-10 px-6 rounded-[1rem] border shadow-md">
                    <div id="profile-container-sekum" class="flex flex-row items-center justify-center">
                        <?php foreach ($structure_data as $row): ?>
                            <?php if ($row['division'] === 'Badan Pengurus Inti' && $row['position'] === 'Sekretaris Umum'): ?>
                                <!-- Profile -->
                                <div class="profile-card flex flex-col items-center justify-center lg:px-10" data-aos="zoom-in" data-aos-duration="800">
                                    <img src="<?= 'admin/' . htmlspecialchars($row['photo'] ?? ''); ?>" alt="<?= htmlspecialchars($row['name']); ?>" class="mx-auto w-[400px] h-full object-cover rounded-lg" />
                                    <h1 class="text-xl font-extrabold mt-5"><?= htmlspecialchars($row['name']); ?></h1>
                                    <p class="text-sm font-normal mt-2"><?= htmlspecialchars($row['position']); ?></p>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- BPI - Bendum -->
            <div class="flex flex-col items-center space-y-5 mt-10 px-3 lg:mt-20 xl:mt-40">
                <!-- Header Section -->
                <div class="flex items-center justify-between w-full space-x-4">
                    <h1 class="text-2xl font-extrabold lg:text-2xl xl:text-4xl" data-aos="fade-right" data-aos-duration="1000">BPI - Bendum</h1>
                    <div class="flex space-x-2" data-aos="fade-left" data-aos-duration="1000">
                        <button id="prev-btn-bendum">
                            <ion-icon name="chevron-back-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                        <button id="next-btn-bendum">
                            <ion-icon name="chevron-forward-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                    </div>
                </div>
            
                <div class="relative w-full bg-[#FFFFFF] text-center py-10 px-6 rounded-[1rem] border shadow-md">
                    <div id="profile-container-bendum" class="flex flex-row items-center justify-center">
                        <?php foreach ($structure_data as $row): ?>
                            <?php if ($row['division'] === 'Badan Pengurus Inti' && $row['position'] === 'Bendahara Umum'): ?>
                                <!-- Profile -->
                                <div class="profile-card flex flex-col items-center justify-center lg:px-10" data-aos="zoom-in" data-aos-duration="800">
                                    <img src="<?= 'admin/' . htmlspecialchars($row['photo'] ?? ''); ?>" alt="<?= htmlspecialchars($row['name']); ?>" class="mx-auto w-[400px] h-full object-cover rounded-lg" />
                                    <h1 class="text-xl font-extrabold mt-5"><?= htmlspecialchars($row['name']); ?></h1>
                                    <p class="text-sm font-normal mt-2"><?= htmlspecialchars($row['position']); ?></p>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Biro Kesekretariatan -->
            <div class="flex flex-col items-center space-y-5 mt-10 px-3 lg:mt-20 xl:mt-40">
                <!-- Header Section -->
                <div class="flex items-center justify-between w-full space-x-4">
                    <h1 class="text-2xl font-extrabold lg:text-2xl xl:text-4xl" data-aos="fade-right" data-aos-duration="1000">Biro Kesekretariatan</h1>
                    <div class="flex space-x-2" data-aos="fade-left" data-aos-duration="1000">
                        <button id="prev-btn-kesekretariatan">
                            <ion-icon name="chevron-back-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                        <button id="next-btn-kesekretariatan">
                            <ion-icon name="chevron-forward-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                    </div>
                </div>
            
                <div class="relative w-full bg-[#FFFFFF] text-center py-10 px-6 rounded-[1rem] border shadow-md">
                    <div id="profile-container-kesekretariatan" class="flex flex-row items-center justify-center">
                        <?php foreach ($structure_data as $row): ?>
                            <?php if ($row['division'] === 'Biro Kesekretariatan'): ?>
                                <!-- Profile -->
                                <div class="profile-card flex flex-col items-center justify-center lg:px-10" data-aos="zoom-in" data-aos-duration="800">
                                    <img src="<?= 'admin/' . htmlspecialchars($row['photo'] ?? ''); ?>" alt="<?= htmlspecialchars($row['name']); ?>" class="mx-auto w-[400px] h-full object-cover rounded-lg" />
                                    <h1 class="text-xl font-extrabold mt-5"><?= htmlspecialchars($row['name']); ?></h1>
                                    <p class="text-sm font-normal mt-2"><?= htmlspecialchars($row['position']); ?></p>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Biro Usaha -->
            <div class="flex flex-col items-center space-y-5 mt-10 px-3 lg:mt-20 xl:mt-40">
                <!-- Header Section -->
                <div class="flex items-center justify-between w-full space-x-4">
                    <h1 class="text-2xl font-extrabold lg:text-2xl xl:text-4xl" data-aos="fade-right" data-aos-duration="1000">Biro Usaha</h1>
                    <div class="flex space-x-2" data-aos="fade-left" data-aos-duration="1000">
                        <button id="prev-btn-usaha">
                            <ion-icon name="chevron-back-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                        <button id="next-btn-usaha">
                            <ion-icon name="chevron-forward-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                    </div>
                </div>
            
                <div class="relative w-full bg-[#FFFFFF] text-center py-10 px-6 rounded-[1rem] border shadow-md">
                    <div id="profile-container-usaha" class="flex flex-row items-center justify-center">
                        <?php foreach ($structure_data as $row): ?>
                            <?php if ($row['division'] === 'Biro Usaha'): ?>
                                <!-- Profile -->
                                <div class="profile-card flex flex-col items-center justify-center lg:px-10" data-aos="zoom-in" data-aos-duration="800">
                                    <img src="<?= 'admin/' . htmlspecialchars($row['photo'] ?? ''); ?>" alt="<?= htmlspecialchars($row['name']); ?>" class="mx-auto w-[400px] h-full object-cover rounded-lg" />
                                    <h1 class="text-xl font-extrabold mt-5"><?= htmlspecialchars($row['name']); ?></h1>
                                    <p class="text-sm font-normal mt-2"><?= htmlspecialchars($row['position']); ?></p>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Biro Medkominfo -->
            <div class="flex flex-col items-center space-y-5 mt-10 px-3 lg:mt-20 xl:mt-40">
                <!-- Header Section -->
                <div class="flex items-center justify-between w-full space-x-4">
                    <h1 class="text-2xl font-extrabold lg:text-2xl xl:text-4xl" data-aos="fade-right" data-aos-duration="1000">Biro Medkominfo</h1>
                    <div class="flex space-x-2" data-aos="fade-left" data-aos-duration="1000">
                        <button id="prev-btn-medkominfo">
                            <ion-icon name="chevron-back-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                        <button id="next-btn-medkominfo">
                            <ion-icon name="chevron-forward-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                    </div>
                </div>
            
                <div class="relative w-full bg-[#FFFFFF] text-center py-10 px-6 rounded-[1rem] border shadow-md">
                    <div id="profile-container-medkominfo" class="flex flex-row items-center justify-center">
                        <?php foreach ($structure_data as $row): ?>
                            <?php if ($row['division'] === 'Biro Medkominfo'): ?>
                                <!-- Profile -->
                                <div class="profile-card flex flex-col items-center justify-center lg:px-10" data-aos="zoom-in" data-aos-duration="800">
                                    <img src="<?= 'admin/' . htmlspecialchars($row['photo'] ?? ''); ?>" alt="<?= htmlspecialchars($row['name']); ?>" class="mx-auto w-[400px] h-full object-cover rounded-lg" />
                                    <h1 class="text-xl font-extrabold mt-5"><?= htmlspecialchars($row['name']); ?></h1>
                                    <p class="text-sm font-normal mt-2"><?= htmlspecialchars($row['position']); ?></p>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Hubungan Luar -->
            <div class="flex flex-col items-center space-y-5 mt-10 px-3 lg:mt-20 xl:mt-40">
                <!-- Header Section -->
                <div class="flex items-center justify-between w-full space-x-4">
                    <h1 class="text-2xl font-extrabold lg:text-2xl xl:text-4xl" data-aos="fade-right" data-aos-duration="1000">Hubungan Luar</h1>
                    <div class="flex space-x-2" data-aos="fade-left" data-aos-duration="1000">
                        <button id="prev-btn-hubunganLuar">
                            <ion-icon name="chevron-back-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                        <button id="next-btn-hubunganLuar">
                            <ion-icon name="chevron-forward-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                    </div>
                </div>
            
                <div class="relative w-full bg-[#FFFFFF] text-center py-10 px-6 rounded-[1rem] border shadow-md">
                    <div id="profile-container-hubunganLuar" class="flex flex-row items-center justify-center">
                        <?php foreach ($structure_data as $row): ?>
                            <?php if ($row['division'] === 'Hubungan Luar'): ?>
                                <!-- Profile -->
                                <div class="profile-card flex flex-col items-center justify-center lg:px-10" data-aos="zoom-in" data-aos-duration="800">
                                    <img src="<?= 'admin/' . htmlspecialchars($row['photo'] ?? ''); ?>" alt="<?= htmlspecialchars($row['name']); ?>" class="mx-auto w-[400px] h-full object-cover rounded-lg" />
                                    <h1 class="text-xl font-extrabold mt-5"><?= htmlspecialchars($row['name']); ?></h1>
                                    <p class="text-sm font-normal mt-2"><?= htmlspecialchars($row['position']); ?></p>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- PSDM -->
            <div class="flex flex-col items-center space-y-5 mt-10 px-3 lg:mt-20 xl:mt-40">
                <!-- Header Section -->
                <div class="flex items-center justify-between w-full space-x-4">
                    <h1 class="text-2xl font-extrabold lg:text-2xl xl:text-4xl" data-aos="fade-right" data-aos-duration="1000">PSDM</h1>
                    <div class="flex space-x-2" data-aos="fade-left" data-aos-duration="1000">
                        <button id="prev-btn-psdm">
                            <ion-icon name="chevron-back-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                        <button id="next-btn-psdm">
                            <ion-icon name="chevron-forward-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                    </div>
                </div>
            
                <div class="relative w-full bg-[#FFFFFF] text-center py-10 px-6 rounded-[1rem] border shadow-md">
                    <div id="profile-container-psdm" class="flex flex-row items-center justify-center">
                        <?php foreach ($structure_data as $row): ?>
                            <?php if ($row['division'] === 'PSDM'): ?>
                                <!-- Profile -->
                                <div class="profile-card flex flex-col items-center justify-center lg:px-10" data-aos="zoom-in" data-aos-duration="800">
                                    <img src="<?= 'admin/' . htmlspecialchars($row['photo'] ?? ''); ?>" alt="<?= htmlspecialchars($row['name']); ?>" class="mx-auto w-[400px] h-full object-cover rounded-lg" />
                                    <h1 class="text-xl font-extrabold mt-5"><?= htmlspecialchars($row['name']); ?></h1>
                                    <p class="text-sm font-normal mt-2"><?= htmlspecialchars($row['position']); ?></p>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Sosial Lingkungan -->
            <div class="flex flex-col items-center space-y-5 mt-10 px-3 lg:mt-20 xl:mt-40">
                <!-- Header Section -->
                <div class="flex items-center justify-between w-full space-x-4">
                    <h1 class="text-2xl font-extrabold lg:text-2xl xl:text-4xl" data-aos="fade-right" data-aos-duration="1000">Sosial Lingkungan</h1>
                    <div class="flex space-x-2" data-aos="fade-left" data-aos-duration="1000">
                        <button id="prev-btn-sosialLingkungan">
                            <ion-icon name="chevron-back-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                        <button id="next-btn-sosialLingkungan">
                            <ion-icon name="chevron-forward-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                    </div>
                </div>
            
                <div class="relative w-full bg-[#FFFFFF] text-center py-10 px-6 rounded-[1rem] border shadow-md">
                    <div id="profile-container-sosialLingkungan" class="flex flex-row items-center justify-center">
                        <?php foreach ($structure_data as $row): ?>
                            <?php if ($row['division'] === 'Sosial Lingkungan'): ?>
                                <!-- Profile -->
                                <div class="profile-card flex flex-col items-center justify-center lg:px-10" data-aos="zoom-in" data-aos-duration="800">
                                    <img src="<?= 'admin/' . htmlspecialchars($row['photo'] ?? ''); ?>" alt="<?= htmlspecialchars($row['name']); ?>" class="mx-auto w-[400px] h-full object-cover rounded-lg" />
                                    <h1 class="text-xl font-extrabold mt-5"><?= htmlspecialchars($row['name']); ?></h1>
                                    <p class="text-sm font-normal mt-2"><?= htmlspecialchars($row['position']); ?></p>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Keprofesian -->
            <div class="flex flex-col items-center space-y-5 mt-10 px-3 lg:mt-20 xl:mt-40">
                <!-- Header Section -->
                <div class="flex items-center justify-between w-full space-x-4">
                    <h1 class="text-2xl font-extrabold lg:text-2xl xl:text-4xl" data-aos="fade-right" data-aos-duration="1000">Keprofesian</h1>
                    <div class="flex space-x-2" data-aos="fade-left" data-aos-duration="1000">
                        <button id="prev-btn-keprofesian">
                            <ion-icon name="chevron-back-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                        <button id="next-btn-keprofesian">
                            <ion-icon name="chevron-forward-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                    </div>
                </div>
            
                <div class="relative w-full bg-[#FFFFFF] text-center py-10 px-6 rounded-[1rem] border shadow-md">
                    <div id="profile-container-keprofesian" class="flex flex-row items-center justify-center">
                        <?php foreach ($structure_data as $row): ?>
                            <?php if ($row['division'] === 'Keprofesian'): ?>
                                <!-- Profile -->
                                <div class="profile-card flex flex-col items-center justify-center lg:px-10" data-aos="zoom-in" data-aos-duration="800">
                                    <img src="<?= 'admin/' . htmlspecialchars($row['photo'] ?? ''); ?>" alt="<?= htmlspecialchars($row['name']); ?>" class="mx-auto w-[400px] h-full object-cover rounded-lg" />
                                    <h1 class="text-xl font-extrabold mt-5"><?= htmlspecialchars($row['name']); ?></h1>
                                    <p class="text-sm font-normal mt-2"><?= htmlspecialchars($row['position']); ?></p>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Kerumahtanggaan -->
            <div class="flex flex-col items-center space-y-5 mt-10 px-3 lg:mt-20 xl:mt-40">
                <!-- Header Section -->
                <div class="flex items-center justify-between w-full space-x-4">
                    <h1 class="text-2xl font-extrabold lg:text-2xl xl:text-4xl" data-aos="fade-right" data-aos-duration="1000">Kerumahtanggaan</h1>
                    <div class="flex space-x-2" data-aos="fade-left" data-aos-duration="1000">
                        <button id="prev-btn-kerumahtanggaan">
                            <ion-icon name="chevron-back-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                        <button id="next-btn-kerumahtanggaan">
                            <ion-icon name="chevron-forward-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                    </div>
                </div>
            
                <div class="relative w-full bg-[#FFFFFF] text-center py-10 px-6 rounded-[1rem] border shadow-md">
                    <div id="profile-container-kerumahtanggaan" class="flex flex-row items-center justify-center">
                        <?php foreach ($structure_data as $row): ?>
                            <?php if ($row['division'] === 'Kerumahtanggaan'): ?>
                                <!-- Profile -->
                                <div class="profile-card flex flex-col items-center justify-center lg:px-10" data-aos="zoom-in" data-aos-duration="800">
                                    <img src="<?= 'admin/' . htmlspecialchars($row['photo'] ?? ''); ?>" alt="<?= htmlspecialchars($row['name']); ?>" class="mx-auto w-[400px] h-full object-cover rounded-lg" />
                                    <h1 class="text-xl font-extrabold mt-5"><?= htmlspecialchars($row['name']); ?></h1>
                                    <p class="text-sm font-normal mt-2"><?= htmlspecialchars($row['position']); ?></p>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Advokesma -->
            <div class="flex flex-col items-center space-y-5 mt-10 px-3 lg:mt-20 xl:mt-40">
                <!-- Header Section -->
                <div class="flex items-center justify-between w-full space-x-4">
                    <h1 class="text-2xl font-extrabold lg:text-2xl xl:text-4xl" data-aos="fade-right" data-aos-duration="1000">Advokesma</h1>
                    <div class="flex space-x-2" data-aos="fade-left" data-aos-duration="1000">
                        <button id="prev-btn-advokesma">
                            <ion-icon name="chevron-back-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                        <button id="next-btn-advokesma">
                            <ion-icon name="chevron-forward-outline" class="w-5 h-5 cursor-pointer xl:w-7 xl:h-7 text-[#111f00] hover:text-[#cfeda1] hover:bg-[#111f00] hover:rounded-full p-1"></ion-icon>
                        </button>
                    </div>
                </div>
            
                <div class="relative w-full bg-[#FFFFFF] text-center py-10 px-6 rounded-[1rem] border shadow-md">
                    <div id="profile-container-advokesma" class="flex flex-row items-center justify-center">
                        <?php foreach ($structure_data as $row): ?>
                            <?php if ($row['division'] === 'Advokesma'): ?>
                                <!-- Profile -->
                                <div class="profile-card flex flex-col items-center justify-center lg:px-10" data-aos="zoom-in" data-aos-duration="800">
                                    <img src="<?= 'admin/' . htmlspecialchars($row['photo'] ?? ''); ?>" alt="<?= htmlspecialchars($row['name']); ?>" class="mx-auto w-[400px] h-full object-cover rounded-lg" />
                                    <h1 class="text-xl font-extrabold mt-5"><?= htmlspecialchars($row['name']); ?></h1>
                                    <p class="text-sm font-normal mt-2"><?= htmlspecialchars($row['position']); ?></p>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- Structure End -->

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
                            <a href="https://www.instagram.com/hmkt_fpub?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer" class="inline-block text-sm text-[#303129] hover:text-[#374e14] xl:text-lg">Instagram</a>
                        </li>
                        <li>
                            <a href="https://www.linkedin.com/in/hmkt-fp-ub-bb5402314/" target="_blank" rel="noopener noreferrer" class="inline-block text-sm text-[#303129] hover:text-[#374e14] xl:text-lg">Linkedin</a>
                        </li>
                        <li>
                            <a href="https://www.youtube.com/@hmkt_fpub" target="_blank" rel="noopener noreferrer" class="inline-block text-sm text-[#303129] hover:text-[#374e14] xl:text-lg">Youtube</a>
                        </li>
                        <li>
                            <a href="https://www.tiktok.com/@hmkt.fp.ub" target="_blank" rel="noopener noreferrer" class="inline-block text-sm text-[#303129] hover:text-[#374e14] xl:text-lg">Tiktok</a>
                        </li>
                        <li>
                            <a href="https://x.com/hmkt_fpub" target="_blank" rel="noopener noreferrer" class="inline-block text-sm text-[#303129] hover:text-[#374e14] xl:text-lg">X</a>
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
                <a class="btn btn-whatsapp text-white" href="https://wa.me/+62895630648778" target="_blank" rel="noopener noreferrer">Chat Sekarang</a>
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
    <!-- Floating HelpDesk End -->

    <!-- JS -->
    <script src="/js/script.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Daftar semua container divisi
            const divisions = [
                'ketum',
                'sekum',
                'bendum',
                'kesekretariatan',
                'usaha',
                'medkominfo',
                'hubunganLuar',
                'psdm',
                'sosialLingkungan',
                'keprofesian',
                'kerumahtanggaan',
                'advokesma'
            ];

            divisions.forEach(function (div) {
                const container = document.getElementById(`profile-container-${div}`);
                const prevBtn = document.getElementById(`prev-btn-${div}`);
                const nextBtn = document.getElementById(`next-btn-${div}`);

                if (container) {
                    const profiles = container.querySelectorAll('.profile-card');
                    if (profiles.length <= 3) {
                        // Sembunyikan tombol jika data <= 3
                        if (prevBtn) prevBtn.style.display = 'none';
                        if (nextBtn) nextBtn.style.display = 'none';
                    }
                }
            });
        });
    </script>
    
    <!--Modal QR-->
    <script>
      const qrModal = document.getElementById('qrModal');
      const openQrModalBtn = document.getElementById('openQrModal');
      const closeQrModalBtn = document.getElementById('closeQrModal');
    
      if (openQrModalBtn && qrModal) {
        openQrModalBtn.addEventListener('click', () => {
          qrModal.classList.remove('hidden');
          qrModal.classList.add('flex');
        });
      }
      if (closeQrModalBtn && qrModal) {
        closeQrModalBtn.addEventListener('click', () => {
          qrModal.classList.add('hidden');
          qrModal.classList.remove('flex');
        });
      }
      if (qrModal) {
        qrModal.addEventListener('click', (e) => {
          if (e.target === qrModal) {
            qrModal.classList.add('hidden');
            qrModal.classList.remove('flex');
          }
        });
      }
    </script>

    <!-- Ionicons -->
    <script type="module" src="/vendor/ionicons/ionicons.esm.js"></script>
    <script nomodule src="/vendor/ionicons/ionicons.js"></script>

    <script src="/vendor/aos/aos.js"></script>
    <script>
      AOS.init();
    </script>
</body>
</html>