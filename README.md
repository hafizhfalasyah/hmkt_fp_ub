<h1 align="center"><b>🚀 HMKT FP UB — Organization Information & Management Platform</b></h1>

---

## 📌 Overview

**HMKT FP UB (Himpunan Mahasiswa Kehutanan Fakultas Pertanian Universitas Brawijaya)** is a centralized web-based platform developed to manage and deliver information related to the organization.

The website serves as an official digital hub that provides comprehensive information including organizational profiles, work programs, study groups, news, events, and merchandise. It is designed to enhance communication, transparency, and digital presence of the organization.

In addition, the system integrates external tools such as Google Forms and WhatsApp to streamline merchandise ordering and verification processes, demonstrating practical implementation of real-world workflow automation.

---

## 🎯 Key Highlights

- Centralized information system for student organization  
- Fully customizable content management (text & images)  
- Admin dashboard for full system control  
- Integration with Google Forms & WhatsApp for order validation  
- Designed to improve organizational digital presence  

---

## ✨ Features

- 🔐 Admin Authentication System (Login & Register)  
- 📊 Admin Dashboard for content management  
- 📝 Dynamic content management (Profile, Programs, News, etc.)  
- 🖼️ Fully customizable UI content (text & images)  
- 🛍️ Merchandise ordering via Google Forms  
- 📲 WhatsApp integration for order verification  

---

## 🛠️ Tech Stack

<p align="center">
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" height="50" alt="PHP"/>
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" height="50" alt="MySQL"/>
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg" height="50" alt="HTML"/>
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" height="50" alt="JavaScript"/>
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg" height="50" alt="Tailwind CSS"/>
</p>

<p align="center">
  <b>PHP</b> &nbsp; • &nbsp;
  <b>MySQL</b> &nbsp; • &nbsp;
  <b>HTML</b> &nbsp; • &nbsp;
  <b>JavaScript</b> &nbsp; • &nbsp;
  <b>Tailwind CSS</b>
</p>

---

## ⚙️ Requirements & Security

- **PHP 8.5** (recommended). Minimum patched versions: **8.5.12 / 8.4.27 / 8.3.36 / 8.2.35** — older builds are vulnerable to the critical RCE flaws CVE-2026-109618 and CVE-2026-109619 ("PHP2Shell"). The admin dashboard shows a warning when the server runs an unpatched PHP.
- MySQL / MariaDB with the `mysqli` and `fileinfo` extensions. Import `database/hmkt_ub.sql`, then create the first admin manually (`password_hash(..., PASSWORD_BCRYPT)`).
- Database settings live in `config.php` (or the `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` environment variables). Do not overwrite the server's `config.php` when deploying.
- Admin image uploads are compressed in the browser; PDF uploads and total request size are bound by `upload_max_filesize` / `post_max_size` (`admin/.user.ini`, `admin/.htaccess`).
- Upload folders block script execution. Register new admins only from the dashboard (login required); change passwords and remove admins in **Akun Admin**.
- No third-party scripts: Tailwind CSS is compiled locally (`npx tailwindcss@3.4.17 -i css/input.css -o css/output.css --minify`) and AOS / Swiper / Ionicons are self-hosted in `vendor/`.
- See [SECURITY.md](SECURITY.md) for the production checklist and recommended `.htaccess` rules.

---

## 🖼️ Screenshots

### [ Homepage ]
![Image](https://github.com/user-attachments/assets/d18d92b5-0002-42ce-9c95-7bdbbbd9575f)

### [ Organization Profile Page ]
![Image](https://github.com/user-attachments/assets/b20a93ff-29d6-46f6-9138-447feefb4548)
![Image](https://github.com/user-attachments/assets/dfeef86a-1ea4-4733-a6e4-06241892a931)
![Image](https://github.com/user-attachments/assets/f6e168f1-dd28-49d6-89bd-847e06791371)

### [ Admin Dashboard ]
![Image](https://github.com/user-attachments/assets/28c37ec5-5505-4ecb-8013-ca7637ec9c07)

---
