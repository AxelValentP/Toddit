<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

About Laravel
Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

Simple, fast routing engine.

Powerful dependency injection container.

Multiple back-ends for session and cache storage.

Expressive, intuitive database ORM.

Database agnostic schema migrations.

Robust background job processing.

Real-time event broadcasting.

Laravel is accessible, powerful, and provides tools required for large, robust applications.

Learning Laravel
Laravel has the most extensive and thorough documentation and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the Laravel Bootcamp, where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, Laracasts can help. Laracasts contains over 2000 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

Laravel Sponsors
We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel Patreon page.

Premium Partners
Vehikl

Tighten Co.

Kirschbaum Development Group

64 Robots

Cubet Techno Labs

Cyber-Duck

Many

Webdock, Fast VPS Hosting

DevSquad

Curotec

OP.GG

WebReinvent

Lendio

Contributing
Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the Laravel documentation.

Code of Conduct
In order to ensure that the Laravel community is welcoming to all, please review and abide by the Code of Conduct.

Security Vulnerabilities
If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via taylor@laravel.com. All security vulnerabilities will be promptly addressed.

License
The Laravel framework is open-sourced software licensed under the MIT license.

Setup Guide for This Application
Berikut adalah langkah-langkah untuk menginstal dan menjalankan proyek ini di lingkungan lokal Anda.

Prerequisites
PHP 8.1 or higher

Composer

Node.js & NPM

Database (e.g., MySQL, MariaDB)

1. Clone the Repository
   Gunakan git untuk meng-clone proyek ini ke mesin lokal Anda.

git clone [https://github.com/axelvalentprayogo/Tgs_Tekweb.git](https://github.com/axelvalentprayogo/Tgs_Tekweb.git)
cd Tgs_Tekweb

2. Install Dependencies
   Instal semua dependency PHP dan JavaScript yang dibutuhkan.

# Install PHP dependencies

composer install

# Install JavaScript dependencies

npm install

3. Setup Environment File
   Salin file .env.example menjadi .env dan konfigurasikan koneksi database Anda.

cp .env.example .env

Setelah itu, buka file .env dan ubah baris berikut sesuai dengan konfigurasi database Anda:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=password_anda

4. Generate Application Key
   Setiap aplikasi Laravel membutuhkan kunci enkripsi yang unik.

php artisan key:generate

5. Run Migrations and Seed the Database
   Perintah ini akan membuat semua tabel database dan mengisinya dengan data sampel (users, posts, comments, etc.).

php artisan migrate:fresh --seed

6. Build Assets
   Compile file JavaScript dan CSS menggunakan Vite.

npm run dev

7. Serve the Application
   Jalankan server development lokal Laravel.

php artisan serve

Aplikasi Anda sekarang akan berjalan di http://127.0.0.1:8000.

Default Login
Setelah proses seeding selesai, Anda bisa login menggunakan akun mana pun yang dibuat oleh seeder. Periksa UserFactory.php atau DatabaseSeeder.php untuk detail email, atau gunakan kredensial umum ini:

Email: Cek salah satu email dari database Anda setelah seeding.

Password: password
