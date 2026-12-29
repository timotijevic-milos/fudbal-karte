# Fudbal karte

Web aplikacija za online prodaju karata za fudbalske utakmice, rađena kao projektni zadatak iz predmeta **Uvod u softversko inženjerstvo** (RAF, 2026/2027).

Autor: Miloš Timotijević, IT 52/2024

Kupac bira utakmicu i sektor, sistem proverava broj slobodnih mesta u sektoru, pravi porudžbinu sa rezervisanim kartama, a posle (simuliranog) plaćanja karte dobijaju status *plaćena*. Kupac može da otkaže porudžbinu pre početka utakmice. Kontrolor na ulazu proverava kartu po šifri. Administrator upravlja utakmicama, sektorima, porudžbinama i kartama.

## Slučajevi upotrebe

| UC | Naziv | Uloga | Gde u kodu |
|---|---|---|---|
| UC1 (referentni) | Kupovina karte uz proveru slobodnih mesta u sektoru | kupac | `ShopController@buy`, `Sector::availableSeats()` |
| UC2 | Otkazivanje porudžbine pre utakmice | kupac | `MyOrderController@cancel`, `Order::canBeCancelled()` |
| UC3 | Provera karte na ulazu po šifri | kontrolor | `TicketCheckController@store`, `Ticket::canEnter()` |
| UC4 | Puštanje karata u prodaju (unos utakmice i sektora) | administrator | `GameController@store`, `SectorController@store` |

Stanja karte: `rezervisana` → `placena` → `iskoriscena`, ili `otkazana`.
Stanja porudžbine: `kreirana` → `placena`, ili `otkazana`.

## Tehnologije

- PHP 8.2+ (projekat je zaključan na PHP 8.2 platformu u `composer.json`), Laravel 12
- Laravel Breeze (autentifikacija, Blade + Tailwind CSS), Laravel Sanctum (API tokeni)
- Laravel Blueprint (generisanje modela, migracija, kontrolera, fabrika i seedera iz `draft.yaml`)
- SQLite baza podataka (jedan fajl, nije potreban poseban server baze)
- Node.js 20+ i npm (Vite build frontend resursa)
- PHPUnit (testovi), Laravel Pint (stil koda), GitHub Actions (CI)

## Potrebni alati

| Alat | Verzija | Provera |
|---|---|---|
| PHP | 8.2 ili novija, sa ekstenzijama `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo` | `php -v`, `php -m` |
| Composer | 2.x | `composer -V` |
| Node.js + npm | Node 20.19+ | `node -v` |
| Git | bilo koja novija | `git --version` |

**Windows (XAMPP):** ako `php -m` ne prikazuje `pdo_sqlite` i `sqlite3`, u fajlu `C:\xampp\php\php.ini` ukloniti `;` ispred redova `extension=pdo_sqlite` i `extension=sqlite3`.

## Preuzimanje i pokretanje

```bash
git clone https://github.com/timotijevic-milos/fudbal-karte.git
cd fudbal-karte

# 1. PHP i JS zavisnosti
composer install
npm install

# 2. .env fajl i ključ aplikacije
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate

# 3. Baza podataka (SQLite) i demo podaci
touch database/database.sqlite   # Windows: type nul > database\database.sqlite
php artisan migrate --seed

# 4. Frontend resursi
npm run build

# 5. Pokretanje
php artisan serve
```

Aplikacija je dostupna na **http://127.0.0.1:8000**. Zaustavljanje: `Ctrl + C` u terminalu.

Za razvoj (automatsko osvežavanje CSS/JS) umesto `npm run build` u drugom terminalu pokrenuti `npm run dev`.

Ponovno postavljanje baze na početne demo podatke: `php artisan migrate:fresh --seed`

## Demo korisnici

Lozinka za sve naloge: **`password`**

| Uloga | Email |
|---|---|
| Administrator | `admin@karte.test` |
| Kupac | `kupac@karte.test` |
| Kupac | `kupac2@karte.test` |
| Kontrolor | `kontrolor@karte.test` |

Demo šifre karata za proveru na ulazu (prijava kao kontrolor, meni *Provera karte*):

| Šifra | Stanje | Rezultat provere |
|---|---|---|
| `FK-DEMO0001`, `FK-DEMO0002` | plaćena | ulaz odobren (posle toga karta je iskorišćena) |
| `FK-DEMO0003` | rezervisana | odbijeno: karta nije plaćena |
| `FK-DEMO0006` | iskorišćena | odbijeno: karta je već iskorišćena |

## REST API

Resurs **utakmice** (`/api/games`), JSON odgovori. GET rute su javne, a izmene zahtevaju token administratora.

| Metoda | Ruta | Namena | Status |
|---|---|---|---|
| POST | `/api/login` | dobijanje tokena (email + lozinka) | 200 / 401 |
| GET | `/api/games` | kolekcija utakmica sa sektorima i slobodnim mestima | 200 |
| GET | `/api/games/{id}` | jedna utakmica | 200 / 404 |
| POST | `/api/games` | nova utakmica (admin) | 201 / 401 / 403 / 422 |
| PUT | `/api/games/{id}` | izmena utakmice (admin) | 200 / 401 / 403 / 422 |
| DELETE | `/api/games/{id}` | brisanje utakmice (admin) | 204 / 401 / 403 |

Primeri (aplikacija mora biti pokrenuta sa `php artisan serve`):

```bash
# kolekcija utakmica
curl -i http://127.0.0.1:8000/api/games -H "Accept: application/json"

# token administratora
curl -X POST http://127.0.0.1:8000/api/login -H "Accept: application/json" \
     -d "email=admin@karte.test" -d "password=password"

# nova utakmica (TOKEN zameniti vrednoscu iz prethodnog odgovora)
curl -i -X POST http://127.0.0.1:8000/api/games -H "Accept: application/json" \
     -H "Authorization: Bearer TOKEN" \
     -d "home_team=Partizan" -d "away_team=TSC" -d "stadium=Stadion Partizana" -d "starts_at=2027-02-01 18:00"
```

Zaglavlje `Accept: application/json` je obavezno da bi greške (401, 422) stigle kao JSON.

## Testovi

```bash
php artisan test                                   # svi testovi
php artisan test --filter=PurchaseTicketTest       # jedna test klasa
php artisan test --filter=test_kontrolor_pusta_placenu_kartu_samo_jednom   # jedan test
```

| Fajl | Vrsta | Šta proverava |
|---|---|---|
| `tests/Unit/TicketTest.php` | unit | pravila ulaza po stanju karte, format šifre |
| `tests/Unit/OrderTest.php` | unit | pravila otkazivanja i plaćanja porudžbine, granica: vreme početka utakmice |
| `tests/Feature/PurchaseTicketTest.php` | feature | UC1: kupovina i slobodna mesta, granične vrednosti (0, 1, 4 i 5 karata, poslednje mesto, početak utakmice), pogrešan sektor |
| `tests/Feature/CancelOrderTest.php` | feature | plaćanje i UC2: otkazivanje, zabrana posle početka utakmice, tuđa porudžbina (403) |
| `tests/Feature/TicketCheckTest.php` | feature | UC3: plaćena karta prolazi samo jednom, nepostojeća i neplaćena se odbijaju, kupac nema pristup |
| `tests/Feature/PublishGameTest.php` | feature | UC4: administrator unosi utakmicu i sektor, kupac ih vidi; stranice administracije |
| `tests/Feature/GameApiTest.php` | feature | REST API: čitanje, unos, izmena, brisanje i kodovi 200, 201, 204, 401, 403, 404, 422 |

Provera stila koda: `vendor/bin/pint --test` (samo provera), `vendor/bin/pint` (automatska ispravka).

## Kontinuirana integracija

`.github/workflows/ci.yml` se pokreće na svaki push (na svim granama) i na pull request. Ima dva posla: proveru stila (`pint --test`) i testove (`php artisan test`). Ako bilo koji ne prođe, workflow je neuspešan.

## Struktura projekta (najvažnije)

```
draft.yaml                      Blueprint specifikacija modela i kontrolera
app/Models/                     Game, Sector, Order, Ticket, User (+ poslovna pravila)
app/Http/Controllers/           ShopController (UC1), MyOrderController (placanje, UC2),
                                TicketCheckController (UC3), resource kontroleri za admina
app/Http/Controllers/Api/       GameController (REST API), AuthTokenController (token)
app/Http/Middleware/            EnsureUserHasRole (pristup po ulozi)
database/migrations/            tabele games, sectors, orders, tickets, + role u users
database/seeders/               demo korisnici i podaci
resources/views/                Blade stranice (shop, my-orders, ticket-check, admin CRUD)
routes/web.php, routes/api.php  web i API rute
tests/Unit, tests/Feature       automatizovani testovi
docs/dijagrami/                 UML, ER i relacioni dijagram, slike prototipa
```

## Licenca

MIT, vidi fajl [LICENSE](LICENSE).
