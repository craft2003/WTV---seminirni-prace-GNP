<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Stránky projektu

Na `/` se hádá náhodně vylosovaná postava. Na Domů je také mřížka s portréty.
Na `/katalog` je tabulka postav a kliknutím na jméno se otevře detail.

### Kde co upravit

- `routes/web.php` propojuje adresy se stránkami.
- `resources/views/layout.blade.php` obsahuje společnou HTML hlavičku a navigaci.
- `app/Http/Controllers/GameController.php` losuje postavu a vyhodnocuje tipy.
- `resources/views/welcome.blade.php` obsahuje hru a mřížku postav.
- `resources/views/catalog.blade.php` obsahuje katalog.
- `resources/views/champion.blade.php` zobrazuje detail a statistiky postavy.
- `database/migrations/` vytváří tabulky `champions` a `game_rounds`.
- `database/seeders/ChampionSeeder.php` obsahuje seznam postav ze zdrojového CSV.
- `public/img/` obsahuje obrázky. Databáze ukládá cesty jako `img/Aatrox.png`.

### Spuštění

Je potřeba PHP 8.2 nebo novější a Composer. V terminálu v této složce spusť:

```sh
composer install
```

Pokud ještě nemáš `.env`, zkopíruj `.env.example` jako `.env`. Potom spusť:

```sh
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Otevři adresu vypsanou v terminálu, obvykle `http://127.0.0.1:8000`.
Pro místní spuštění je v `.env.example` nastavená SQLite a hodnoty
`SESSION_DRIVER=file` a `CACHE_STORE=file`. Příkaz `migrate --seed` vytvoří
tabulky a nahraje postavy. Samotný seznam postav lze později obnovit příkazem
`php artisan db:seed --class=ChampionSeeder`. Uložená kola tím zůstanou v databázi.

---

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
