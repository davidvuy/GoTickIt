# GoTickIT

Met GoTickIT willen we bijhouden wat er thuis nog ligt en wat eerst op moet. We maken de app voor IT Project aan de EhB met Laravel 13, Blade en MySQL.

## Lokaal starten

We gebruiken Git, PHP 8.3 of hoger, Composer en MySQL 8. Voor Vite heb je Node.js 20 (vanaf 20.19) of minstens 22.12 nodig.

```bash
git clone https://github.com/davidvuy/GoTickIt.git
cd GoTickIt
composer install
npm ci
cp .env.example .env
php artisan key:generate
```

Maak in MySQL twee databanken aan. We werken in `gotickit_dev`. De tests gebruiken `gotickit_test` en mogen die leegmaken.

Vul je MySQL-gebruikersnaam en wachtwoord in bij `DB_USERNAME` en `DB_PASSWORD` in `.env`.

```bash
php artisan migrate
npm run build
php artisan test
php artisan serve
```

Open [localhost:8000](http://localhost:8000). Als je aan de schermen werkt, kan je in een tweede terminal `npm run dev` laten draaien.
