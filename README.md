# GoTickIT

Schoolproject voor IT Project (2de jaar Toegepaste Informatica, EhB).
GoTickIT wordt een webapp om minder eten te verspillen. Het project staat nog aan het begin:
dit is de basis waarop we verder bouwen.

## Waarmee we bouwen

- **Laravel 13 (PHP):** login, validatie en database-toegang zitten er al in.
- **Blade, CSS en JavaScript:** de schermen zitten in dezelfde Laravel-app, zo is er maar één project.
- **MySQL:** onze database, zowel om in te werken als voor de tests.

## Het project op je eigen computer zetten

Je hebt nodig: PHP 8.3 of nieuwer met Composer, Node.js 20 of nieuwer, MySQL 8 en Git.

```bash
git clone <link-naar-deze-repo> gotickit
cd gotickit
composer install
npm ci
cp .env.example .env
php artisan key:generate
```

Maak in MySQL twee databases: `gotickit_dev` om in te werken en `gotickit_test` voor de tests.
Zet je eigen MySQL-gebruiker en wachtwoord in `.env` (dat bestand gaat nooit naar GitHub).

```bash
php artisan migrate    # maakt de tabellen
npm run dev            # in een eerste terminal
php artisan serve      # in een tweede terminal, open daarna http://localhost:8000
php artisan test       # de tests uitvoeren
```
