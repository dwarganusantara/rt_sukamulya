# Berkas Database

Struktur berkas SQL aplikasi:

- `database.sql` — dump database lengkap.
- `schema/base_schema.sql` — skema dasar untuk instalasi awal.
- `migrations/` — perubahan atau penambahan struktur database.
- `rollbacks/` — pembatalan migrasi yang tersedia.
- `seeds/` — data contoh pengumuman, agenda, dan galeri.
- `maintenance/` — utilitas pemeliharaan berisiko tinggi seperti reset data.

Selalu buat backup database sebelum menjalankan migrasi, rollback, atau skrip maintenance.
