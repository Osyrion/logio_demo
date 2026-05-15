.PHONY: up down install setup migrate seed fresh logs shell test clean

# ── Docker lifecycle ──────────────────────────────────────────────────────────

up:
	docker compose up -d

down:
	docker compose down

logs:
	docker compose logs -f

# ── First-time setup ──────────────────────────────────────────────────────────

install:
	docker compose run --rm php composer install

setup: up install migrate seed
	@echo "✅  Setup complete. API is at http://localhost/api/products/prod-001"

# ── Database ──────────────────────────────────────────────────────────────────

migrate:
	docker compose exec php php artisan migrate --force

seed:
	docker compose exec php php artisan db:seed --class=ProductSeeder

fresh:
	docker compose exec php php artisan migrate:fresh --seed

# ── Dev helpers ───────────────────────────────────────────────────────────────

shell:
	docker compose exec php bash

test:
	docker compose exec php php artisan test

key:
	docker compose exec php php artisan key:generate

# ── Cleanup (remove everything for post-interview teardown) ───────────────────

clean:
	docker compose down -v --rmi local
	@echo "✅  All containers, volumes, and local images removed."
