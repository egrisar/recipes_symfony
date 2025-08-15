.PHONY: bash phpcbf-phpcs phpcs phpcbf build up down restart logs sonar phpstan phpunit-reset phpunit watch yarn-build yarn-watch yarn-install reset-db migration migrations-migrate migrations-diff fixtures-load

SONAR_TOKEN := $(shell grep ^SONAR_TOKEN= .env | cut -d '=' -f2)

migrations-diff:
	rm -f migrations/*.php
	docker compose exec php php bin/console doctrine:migrations:diff

migrations-migrate:
	docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

migration:
	${MAKE} migrations-diff
	${MAKE} migrations-migrate

fixtures-load--append:
	docker compose exec php php bin/console doctrine:fixtures:load --append --no-interaction

reset-db:
	rm -f migrations/*.php
	docker compose exec php php bin/console cache:clear
	docker compose exec php php bin/console doctrine:database:drop --force
	docker compose exec php php bin/console doctrine:database:create
	docker compose exec php php bin/console doctrine:migrations:diff
	docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction
	docker compose exec php php bin/console doctrine:fixtures:load --no-interaction

fixtures-load:
	docker compose exec php php bin/console doctrine:fixtures:load --no-interaction


# Ouvre un shell dans le conteneur PHP
bash:
	docker compose exec php bash

# Lancer les conteneurs Docker
build:
	docker compose up -d --build


# Lancer les conteneurs Docker
up:
	docker compose up -d --remove-orphans

# Stopper les conteneurs Docker
down:
	docker compose down

restart:
	${MAKE} down
	${MAKE} up

# Afficher les logs de tous les services
logs:
	docker compose logs -f

yarn-install:
	docker compose exec node yarn install

yarn-build:
	docker compose exec node yarn encore dev

yarn-watch:
	docker compose exec node  yarn encore dev --watch



## Lancer SonarScanner
sonar:
	./tools/sonar-scanner/bin/sonar-scanner -Dsonar.login=$(SONAR_TOKEN)


# Analyse statique avec PHPStan
phpstan:
	docker compose exec php php -d memory_limit=512M vendor/bin/phpstan analyse

# Lancer les tests PHPUnit
phpunit-reset:
	docker compose exec php php bin/console cache:clear --env=test
	docker compose exec php php bin/console doctrine:database:drop --force --env=test --if-exists
	docker compose exec php php bin/console doctrine:database:create --env=test
	docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction --env=test
	docker compose exec php php bin/console doctrine:fixtures:load --no-interaction --env=test

phpunit:
	$(MAKE) phpunit-reset
	docker compose exec php sh -c "php -d memory_limit=512M -d xdebug.mode=coverage ./vendor/bin/phpunit \
		--coverage-clover=report/coverage.xml"

#	docker compose exec php sh -c "php -d memory_limit=512M ./vendor/bin/phpunit --testdox --colors=never"

phpcbf:
	@./vendor/bin/phpcbf --standard=PSR12 src/ || true


phpcs:
	@./vendor/bin/phpcs --standard=PSR12 src/ || true


phpcbf-phpcs: phpcs phpcbf