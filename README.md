# SIPERA-UPI
Sistem Peminjaman Ruangan Kampus UPI, dibuat dengan Laravel dan Bootstrap 5
untuk tugas UAS Pemrograman Internet.

## Akun Contoh
Admin: admin@sipera.test / password
Peminjam: user@sipera.test / password

## Cara Menjalankan
1. cp .env.example .env
2. composer install
3. php artisan key:generate
4. Atur DB di .env, lalu: php artisan migrate:fresh --seed
5. npm install && npm run build
6. php artisan serve