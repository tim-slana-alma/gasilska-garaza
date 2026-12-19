# Gasilska garaža

Aplikacija za evidenco gasilskih vozil in servisov, izdelana v Laravelu 13.
Vozilo ima lahko več servisov. Tuji ključ services.vehicle_id kaže na vehicles.id.

## Lokalni zagon v prazni mapi po kloniranju

Potrebuješ PHP 8.3 ali novejši, Composer 2 in razširitev SQLite.

```bash
composer install
cp -n .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate --seed
php artisan test
php artisan serve
```

## StudentSail

Za produkcijo uporabi MariaDB, APP_ENV=production, APP_DEBUG=false,
SESSION_SECURE_COOKIE=true in APP_URL z izpitno poddomeno HTTPS.
Primer za Nginx je v deploy/ispit.conf. Zamenjaj UPORABNIK in nastavi
geslo za spremembe v /etc/nginx/garaza.htpasswd. Javna mapa je public/.
CSS in pisave so že vključeni. Projekt ne zahteva Node.js.
