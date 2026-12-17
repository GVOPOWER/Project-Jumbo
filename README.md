# Project Jumbo – productbeheer

Een medewerker beheert de producten van de bakkerij. De klant ziet in de winkel alleen artikelen die beschikbaar zijn. Deze lokale VOEP-werkversie is gebaseerd op [GVOPOWER/Project-Jumbo op 67b4fea8](https://github.com/GVOPOWER/Project-Jumbo/tree/67b4fea808508484819ce8f59ee1ed94d54706e1).

## De tests uitvoeren

Gebruik een uitgepakte, aparte projectmap met PHP, Composer 2 en de extensies voor onder meer SQLite (PDO), mbstring, XML, DOM en fileinfo. De gecontroleerde omgeving gebruikte PHP 8.5.4, Laravel 12.15.0 en PHPUnit 11.5.20. Voer in de map met `composer.json` de volgende opdrachten uit.

```sh
composer install --no-scripts --no-plugins
php vendor/bin/phpunit --testdox
```

De volledige suite telt 27 tests met 130 controles. Daarvan zijn 25 tests voor deze oefening geschreven. De twee meegeleverde Laravel-voorbeelden tellen mee in het totaal. Een van die voorbeelden controleert alleen of `true` waar is. Voor alleen het nieuwe werk gebruik je de volgende opdracht.

```sh
php vendor/bin/phpunit --testdox tests/Feature/Voep tests/Unit/ProductStatusTest.php
```

Er is geen bestaande database, server, eigen account of .env-bestand nodig. De tests maken hun eigen records in SQLite in het geheugen. Als er een externe database of andere omgeving is ingesteld, stopt de testopzet vóór de migraties. Gebruik dan een schone kopie zonder opgeslagen configuratie of externe databasevariabelen.

## Waar moet je kijken?

- A01–A04 en B01–B04 controleren aanmaken en bekijken. W01–W04 en V01–V04 controleren wijzigen en verwijderen. Deze staan in `tests/Feature/Voep`.
- Het formulier stuurt bij een uitgevinkt vakje de waarde 0. De gedeelde Blade-weergave staat in `resources/views/employee/products/_availability.blade.php`. Het model kent het veld en zet het om naar een boolean. De controller controleert de status bij beide schrijfhandelingen.
- T01–T05 controleren de werking van de keuze Beschikbaar. U01 is een afzonderlijke unittest van het productmodel in `tests/Unit/ProductStatusTest.php`.
- H01–H03 controleren de categorietellers, een gefilterde lijst en het behoud van de keuze na een foutieve prijs. Het totaal naast Alle bakkerijproducten telt de zichtbare artikelen van alle categorieën.
- De werkversie gebruikt een aangepast `composer.lock`. De oorspronkelijke versie van Pint paste niet bij `composer.json`. Voor PHP 8.5 zijn ook Nette Schema en Utils bijgewerkt. Composer verwijderde het niet meer vereiste laravel/ui uit de lockfile.

## Git en herkomst

De lokale oefenbranches zijn samengevoegd op `voep/werkversie`. De nieuwe commits zijn door Codex gemaakt op 17 december 2026. De eigen bijdrage, beoordeling door een groepsgenoot, het publiceren en de uiteindelijke GitHub-merge staan nog open. Bekijk de wijzigingen en voer de tests zelf uit voordat je ze gebruikt.

```sh
git log --graph --oneline 67b4fea8..voep/werkversie
git show dcf736c0
git diff dcf736c0..3bdb32a0 -- app resources
```

De git-opdrachten werken in de repository met de lokale branches. In het losse bronarchief staat geen .git-map. De instructies bij de Git-bundel leggen uit hoe je de geschiedenis opent.

<details>
<summary>Oorspronkelijke informatie over Laravel</summary>

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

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

</details>
