# Product Lookup — Interview Demo

Laravel 11 / PHP 8.4 demo aplikácia pre vyhľadávanie produktov s clean architecture.

## Technológie

| Vrstva       | Tech                    | Poznámka                               |
|--------------|-------------------------|----------------------------------------|
| Framework    | Laravel 11, PHP 8.4     |                                        |
| HTTP server  | nginx 1.25              |                                        |
| Primárny DB  | Elasticsearch 8.12      | single-node, 512 MB heap               |
| Fallback DB  | MySQL 8.0               | prepínanie cez `.env`                  |
| Cache        | Redis 7.2               | nekonečné TTL podľa zadania            |
| Hit counter  | Redis 7.2               | atomický INCR, thread-safe             |

## Architektúra

```
HTTP Request
    └─► ProductController::detail($id)
            └─► ProductService::getProduct($id)
                    ├─ ProductCacheInterface    (Redis)
                    ├─ ProductRepositoryInterface
                    │       ├─ ElasticSearchProductRepository  → IElasticSearchDriver
                    │       └─ MySQLProductRepository          → IMySQLDriver
                    └─ ProductCounterInterface  (Redis)
```

### Prepínanie drivera

```env
# .env
PRODUCT_DRIVER=elasticsearch   # default
PRODUCT_DRIVER=mysql           # fallback — zmeniť a reštartovať php kontajner
```

Bindingy sú v `AppServiceProvider`. Žiadny iný kód sa nemení.

---

## Inštalácia (prvé spustenie)

### 1. Závislosti

Projekt obsahuje len custom súbory — Laravel skeleton treba dogenerovať.

```bash
cp .env.example .env

# Zbuilduj PHP image
docker compose build php

# Scaffold Laravel do existujúceho adresára
docker compose run --rm php composer create-project laravel/laravel . --no-interaction

# Dôležité: ES klient musí byť verzia ^8.x (nie 9.x) — ES server je 8.12
docker compose run --rm php composer require elasticsearch/elasticsearch:^8.0 -W
```

### 2. Opravy po scaffoldingu

Laravel create-project vytvorí nekompletný `composer.json`. Skontroluj že sekcia `autoload` obsahuje aj Database namespacey:

```json
"autoload": {
    "psr-4": {
        "App\\": "app/",
        "Database\\Factories\\": "database/factories/",
        "Database\\Seeders\\": "database/seeders/"
    }
}
```

Ak tam `Database\\` riadky chýbajú, dopíš ich a spusti:

```bash
docker compose exec php composer dump-autoload
```

### 3. Registrácia API routes

V `bootstrap/app.php` Laravel 11 nemá API routes predvolene zapnuté. Buď:

```bash
docker compose exec php php artisan install:api
```

alebo manuálne pridaj `api:` riadok do `withRouting()` v `bootstrap/app.php`:

```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
```

### 4. Elasticsearch host v .env

```env
# Správne — celá URL vrátane protokolu a portu
ELASTICSEARCH_HOST=http://elasticsearch:9200

# Nesprávne — takto to nefunguje
ELASTICSEARCH_HOST=elasticsearch
ELASTICSEARCH_PORT=9200
```

### 5. Pridaj ES host do config/services.php

```php
'elasticsearch' => [
    'host' => env('ELASTICSEARCH_HOST', 'http://elasticsearch:9200'),
],
```

### 6. DatabaseSeeder

Skontroluj že `database/seeders/DatabaseSeeder.php` volá `ProductSeeder`:

```php
public function run(): void
{
    $this->call(ProductSeeder::class);
}
```

### 7. Spustenie

```bash
docker compose up -d

# Počkaj ~30 sekúnd kým nahodí Elasticsearch, potom:
docker compose exec php php artisan key:generate
docker compose exec php php artisan migrate
docker compose exec php php artisan db:seed --class=ProductSeeder
```

### 8. Overenie

```bash
# ES index musí existovať a obsahovať 5 produktov
curl http://localhost:9200/products/_count
# → {"count":5,...}

# API request
curl http://localhost/api/products/prod-001
# → {"id":"prod-001","name":"Wireless Headphones",...}
```

---

## Každodenné použitie

```bash
docker compose up -d       # spustiť
docker compose down        # zastaviť
make shell                 # bash v PHP kontajneri
```

---

## Prepínanie ES ↔ MySQL

Ak ES nefunguje alebo chceš testovať MySQL cestu:

```env
# .env
PRODUCT_DRIVER=mysql
```

```bash
docker compose exec php php artisan config:clear
# request na /api/products/prod-001 teraz ide cez MySQL
```

---

## API

### GET `/api/products/{id}`

```bash
curl http://localhost/api/products/prod-001
```

```json
{
    "id": "prod-001",
    "name": "Wireless Headphones",
    "description": "Over-ear noise cancelling",
    "price": 199.99,
    "attributes": { "color": "black", "weight": "250g" }
}
```

Dostupné testovacie ID: `prod-001` až `prod-005`

---

## Overenie Redis cache a counteru

```bash
# Po niekoľkých requestoch:
docker compose exec redis redis-cli keys "product:*"

# Counter — koľkokrát bol produkt vyžiadaný
docker compose exec redis redis-cli get "product:hits:prod-001"

# Cache — zakešovaná odpoveď
docker compose exec redis redis-cli get "product:cache:prod-001"
```

---

## Teardown po interview

```bash
docker compose down -v --rmi local
# Zmaže kontajnery, volumes (DB dáta) aj lokálne image
```

---

## Štruktúra projektu

```
app/
├── Contracts/
│   ├── ProductRepositoryInterface.php   # abstrakcia pre repo
│   ├── ProductCacheInterface.php        # abstrakcia pre cache
│   └── ProductCounterInterface.php      # abstrakcia pre counter
├── Drivers/
│   ├── IElasticSearchDriver.php         # z pdf zadania
│   ├── IMySQLDriver.php                 # z pdf zadania
│   ├── ElasticSearchDriver.php          # konkrétna implementácia
│   └── MySQLDriver.php                  # konkrétna implementácia
├── Repositories/
│   ├── ElasticSearchProductRepository.php
│   └── MySQLProductRepository.php
├── Cache/
│   └── RedisProductCache.php
├── Counter/
│   └── RedisProductCounter.php
├── Services/
│   └── ProductService.php               # business workflow
├── Http/Controllers/
│   └── ProductController.php
└── Providers/
    └── AppServiceProvider.php           # všetky IoC bindingy
config/
└── product.php                          # PRODUCT_DRIVER config
```

---

## Časté problémy

| Chyba | Príčina | Riešenie |
|-------|---------|----------|
| `Target class [ProductSeeder] does not exist` | Chýbajú `Database\\Seeders\\` v `composer.json` autoload | Dopísať + `composer dump-autoload` |
| `compatible-with=9` / 400 Bad Request | ES klient v9 vs ES server v8 | `composer require elasticsearch/elasticsearch:^8.0 -W` |
| `no such index [products]` | Seeder nebol spustený alebo zlyhala ES časť | `php artisan db:seed --class=ProductSeeder` |
| `No alive nodes` | Zlý formát `ELASTICSEARCH_HOST` | Musí byť `http://elasticsearch:9200` |
| 404 Not Found na `/api/products/...` | API routes nie sú registrované alebo `whereAlphaNumeric` constraint | `php artisan install:api`, zmazať constraint v `routes/api.php` |
