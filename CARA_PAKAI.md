# Cara pakai

Butuh PHP 8.3+, Composer, Node.js, dan MySQL.

1. `composer create-project laravel/laravel portal-univ`
2. Salin folder app, database, resources, dan routes dari ZIP ini ke portal-univ (timpa bila ditanya).
3. Buat database MySQL `portal_univ`.
4. Di `.env` isi: DB_CONNECTION=mysql, DB_HOST=127.0.0.1, DB_PORT=3306,
   DB_DATABASE=portal_univ, DB_USERNAME, DB_PASSWORD, dan ADMIN_PASSWORD (buat sendiri).
   Hapus tanda # di depan baris DB_ bila ada.
5. `npm install` lalu `npm install alpinejs`
6. `php artisan migrate --seed`
7. Terminal 1: `php artisan serve`. Terminal 2: `npm run dev`.
8. Buka http://127.0.0.1:8000. Login admin: admin@example.com dengan ADMIN_PASSWORD.

Belum termasuk: deploy Vercel/Supabase dan tampilan slider hero.
