# ZIWG Azterketa – Arraun liga (1. ebaluazioko berreskurapena) · EBAZPENA

Azterketaren erreferentziazko ebazpena (Laravel + Breeze).

## Martxan jartzeko

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## Administratzailea (seeder-a)

- Emaila: admin@arraunliga.eus
- Pasahitza: Admin-12345

## Zuzentzeko testak

`tests/Feature/Zuzenketa` karpetako testekin zure proiektua probatu dezakezu. Ez dute factory berririk behar (`UserFactory` Breeze-rena bakarrik):

```bash
cp -R tests/Feature/Zuzenketa <zure-proiektua>/tests/Feature/
cd <zure-proiektua>
php artisan test --compact tests/Feature/Zuzenketa
```
