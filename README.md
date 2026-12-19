# SiagaKampus

Sistem mitigasi dan penanggulangan banjir area kampus Telkom University.

## Kebutuhan

PHP 8.3+, Composer, Node.js 20.19+, MySQL (kredensial minta ke PM).

## Menjalankan

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# isi DB_* di .env, lalu:
php artisan migrate
npm run dev          # terminal 1
php artisan serve    # terminal 2
```

## Aturan tim

- Satu branch per anggota: `NAMA_PBI_xx_yy_zz`. Jangan push ke `main`.
- Minimal 5 commit per PBI, lalu buka Pull Request.
- Jangan commit file `.env`.