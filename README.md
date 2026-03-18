# Final Project Laravel Backend

## Deskripsi

Project backend Laravel 9 untuk pendataan barang, kategori, dan pembuatan faktur/invoice.

## Fitur

- Login dan Register User
- Role Admin dan User
- CRUD Kategori
- CRUD Barang
- Upload Foto Barang
- Katalog Barang
- Validasi Stok Habis
- Faktur / Invoice
- Cetak Faktur

## Akun Admin

- Email: admin@gmail.com
- Password: admin123

## Akun User

- Email: user@gmail.com
- Password: user123

## Seeder

- AdminSeeder
- UserSeeder
- CategorySeeder

## Factory

- UserFactory
- CategoryFactory
- ProductFactory

## Cara Menjalankan

1. composer install
2. npm install
3. copy .env.example menjadi .env
4. php artisan key:generate
5. atur database di file .env
6. php artisan migrate
7. php artisan db:seed
8. php artisan storage:link
9. php artisan serve
10. npm run dev
