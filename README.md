# Project Jumbo – productbeheer

Een medewerker beheert de producten van de bakkerij. De klant ziet in de winkel alleen artikelen die beschikbaar zijn. Deze VOEP-werkversie is gebaseerd op [GVOPOWER/Project-Jumbo op 67b4fea8](https://github.com/GVOPOWER/Project-Jumbo/tree/67b4fea808508484819ce8f59ee1ed94d54706e1).

## De tests uitvoeren

Gebruik een aparte projectmap met PHP, Composer 2 en de extensies voor onder meer SQLite (PDO), mbstring, XML, DOM en fileinfo. De gecontroleerde omgeving gebruikte PHP 8.5.4, Laravel 12.15.0 en PHPUnit 11.5.20. Haal de werkversie op in een nieuwe map. Als je het bronarchief al hebt uitgepakt, begin dan in de map met `composer.json` bij de derde regel.

```sh
git clone --branch voep/werkversie https://github.com/GVOPOWER/Project-Jumbo.git Jumbo-voep
cd Jumbo-voep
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

## Versiebeheer en herkomst

Op 17 december 2026 zijn de wijzigingen met Codex voorbereid en via het gekoppelde GitHub-account gepubliceerd. Iedere overgezette commit noemt de bijbehorende lokale broncommit. De zes branches zijn samengevoegd op [voep/werkversie](https://github.com/GVOPOWER/Project-Jumbo/tree/voep/werkversie). Dezelfde bronbestanden zijn in de geteste lokale versie en in [a1725263](https://github.com/GVOPOWER/Project-Jumbo/commit/a1725263353ee7b35267794de7036528520afcb9) terug te vinden. De wijzigingen zijn nog niet door de groep beoordeeld of naar `main` overgenomen.

| Branch | Wijziging | Merge op de werkversie |
| --- | --- | --- |
| [voep/02-installatie](https://github.com/GVOPOWER/Project-Jumbo/tree/voep/02-installatie) | Installeerbare pakketversies | [092aa51d](https://github.com/GVOPOWER/Project-Jumbo/commit/092aa51d24d190f76040ef57ccad42b88813c934) |
| [voep/07-productbeheer](https://github.com/GVOPOWER/Project-Jumbo/tree/voep/07-productbeheer) | Zestien controlescenario’s voor productbeheer | [3ec747b6](https://github.com/GVOPOWER/Project-Jumbo/commit/3ec747b64ae29e0fca34dd247ce15e1317de331a) |
| [voep/08-beschikbaarheid](https://github.com/GVOPOWER/Project-Jumbo/tree/voep/08-beschikbaarheid) | Status bewaren, valideren en tonen | [095b5f68](https://github.com/GVOPOWER/Project-Jumbo/commit/095b5f68653bca4165b342cfd0c30f0993aa1e6a) |
| [voep/02-testomgeving](https://github.com/GVOPOWER/Project-Jumbo/tree/voep/02-testomgeving) | Tijdelijke tabellen voor de startpaginatest | [60fd7707](https://github.com/GVOPOWER/Project-Jumbo/commit/60fd7707fba3edc86b596d3b237d07aaa687a5f0) |
| [voep/07-hertest](https://github.com/GVOPOWER/Project-Jumbo/tree/voep/07-hertest) | Categorie en zichtbare resultaten gelijk tellen | [b74c5d25](https://github.com/GVOPOWER/Project-Jumbo/commit/b74c5d25234145d664b661d58906b7772d0e8858) |
| [voep/02-readme](https://github.com/GVOPOWER/Project-Jumbo/tree/voep/02-readme) | Installatie en testuitleg | [a1725263](https://github.com/GVOPOWER/Project-Jumbo/commit/a1725263353ee7b35267794de7036528520afcb9) |

## Een test zien falen en slagen

De eerste proef op [69691868](https://github.com/GVOPOWER/Project-Jumbo/commit/696918689b8cce9ccad30d7e54db7cee50b9b390) verwacht een nul voor een verborgen artikel en vindt een één. Vijf van de zes tests falen. Na de reparatie op [496cae79](https://github.com/GVOPOWER/Project-Jumbo/commit/496cae794540d5eddee6c664acb878242f387212) en de opschoning op [2f3127af](https://github.com/GVOPOWER/Project-Jumbo/commit/2f3127afd526d295c4b0d7c9f8accff1e0968238) slagen alle zes met 35 controles.

Gebruik voor onderstaande stappen een schone Git-kopie met de geïnstalleerde pakketten. Voer de regels één voor één uit. De eerste mislukte testrun hoort bij de demonstratie. De laatste regel brengt je terug naar de werkversie.

```sh
git log --graph --oneline 67b4fea8..voep/werkversie
git switch --detach 69691868
php vendor/bin/phpunit --testdox tests/Feature/Voep/BeschikbaarheidTest.php tests/Unit/ProductStatusTest.php
git switch --detach 496cae79
php vendor/bin/phpunit --testdox tests/Feature/Voep/BeschikbaarheidTest.php tests/Unit/ProductStatusTest.php
git switch --detach 2f3127af
php vendor/bin/phpunit --testdox tests/Feature/Voep/BeschikbaarheidTest.php tests/Unit/ProductStatusTest.php
git switch voep/werkversie
```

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
