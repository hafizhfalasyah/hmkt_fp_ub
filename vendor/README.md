# Pustaka pihak ketiga (self-hosted)

Disalin utuh dari paket resminya agar situs tidak memuat skrip dari CDN eksternal (risiko supply chain).

| Folder | Paket | Versi |
|---|---|---|
| `aos/` | aos | 3.0.0-beta.6 |
| `swiper/` | swiper | 14.5.0 |
| `ionicons/` | ionicons | 7.1.0 (hanya ikon `chevron-back-outline`, `chevron-forward-outline`, `close-outline`) |

Untuk menambah ikon Ionicons, salin `svg/<nama>.svg` dari paket `ionicons@7.1.0` (`dist/ionicons/svg/`).
Untuk memperbarui pustaka, unduh versi baru dari npm dan ganti isi foldernya; jangan memakai tag `latest`/`next`.
