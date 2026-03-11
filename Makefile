PHP_VERSION ?= 8.3
VERSION ?= $$(git rev-parse --verify HEAD)
USER = $$(id -u)
ARGS = $(filter-out $@,$(MAKECMDGOALS))

# https://marmelab.com/blog/2016/02/29/auto-documented-makefile.html
.PHONY: help
.DEFAULT_GOAL := help

help: ## Display this help screen
	@awk 'BEGIN {FS = ":.*##"; printf "\nUsage:\n  make \033[36m<target>\033[0m\n"} /^[a-zA-Z_-]+:.*?##/ { printf "  \033[36m%-15s\033[0m %s\n", $$1, $$2 } /^##@/ { printf "\n\033[1m%s\033[0m\n", substr($$0, 5) } ' $(MAKEFILE_LIST)

composer: ## composer install
	docker run --init -it --rm -u ${USER} -v "$$(pwd):/app" -w /app \
		composer:latest \
		composer install --optimize-autoloader --ignore-platform-reqs

composer-up: ## composer update
	docker run --init -it --rm -u ${USER} -v "$$(pwd):/app" -w /app \
		composer:latest \
		composer update --no-cache --ignore-platform-reqs

composer-dump: ## composer dump-autoload
	docker run --init -it --rm -u ${USER} -v "$$(pwd):/app" -w /app \
		composer:latest \
		composer dump-autoload

composer-cli: ## composer console
	docker run --init -it --rm -u ${USER} -v "$$(pwd):/app" -w /app \
		composer:latest \
		sh

cr: ## composer require
	docker run --init -it --rm -u ${USER} -v "$$(pwd):/app" -w /app \
		composer:latest \
		composer require $(ARGS) --ignore-platform-reqs

fix: ## run fix tools
	docker run --init -it --rm -u ${USER} -v "$$(pwd):/app" -w /app \
		composer:latest \
		composer fix

check: ## run analysis tools
	docker run --init -it --rm -u ${USER} -v "$$(pwd):/app" -w /app \
		composer:latest \
		composer check

psalm: ## psalm
	docker run --init -it --rm -u ${USER} -v "$$(pwd):/app" -w /app \
		ghcr.io/kuaukutsu/php:${PHP_VERSION}-cli \
		./vendor/bin/psalm --php-version=${PHP_VERSION} --no-cache --show-info=true

phpstan: ## phpstan
	docker run --init -it --rm -u ${USER} -v "$$(pwd):/app" -w /app \
		ghcr.io/kuaukutsu/php:${PHP_VERSION}-cli \
		./vendor/bin/phpstan analyse -c phpstan.neon

phpunit: ## phpunit
	docker run --init -it --rm -v "$$(pwd):/app" -u ${USER} -w /app \
		ghcr.io/kuaukutsu/php:${PHP_VERSION}-cli \
		./vendor/bin/phpunit

fixcs: ## php-cs-fixer
	docker run --init -it --rm -u ${USER} -v "$$(pwd):/app" -w /app \
		ghcr.io/kuaukutsu/php:${PHP_VERSION}-cli \
		./vendor/bin/php-cs-fixer fix --diff --verbose

rector: ## rector
	docker run --init -it --rm -u ${USER} -v "$$(pwd):/app" -w /app \
		ghcr.io/kuaukutsu/php:${PHP_VERSION}-cli \
		./vendor/bin/rector

tests:
	- docker build --target tests -t app_cli .docker/php/cli
	- docker run --init -it --rm \
		-u $(USER) \
		-v "$$(pwd):/app" \
		-w /app \
		app_cli ./vendor/bin/phpunit \
			--configuration phpunit.xml.dist \
			--coverage-xml=/app/runtime/coverage/coverage-xml \
			--coverage-clover=/app/runtime/coverage/clover.xml \
			--log-junit=/app/runtime/coverage/phpunit.junit.xml
	- docker run --init -it --rm \
		-u $(USER) \
		-v "$$(pwd):/app" \
		-w /app \
		app_cli ./vendor/bin/infection \
			--coverage=/app/runtime/coverage \
			--threads=max \
			--skip-initial-tests
	- docker image rm -f app_cli
.PHONY: tests

## App

app:
	- docker run --init -it --rm \
		-u $(USER) \
		-v "$$(pwd)/src:/app/src" \
		-v "$$(pwd)/example:/app/example" \
		-v "$$(pwd)/runtime:/app/runtime" \
		-v "$$(pwd)/vendor:/app/vendor" \
		-w /app/example \
		ghcr.io/kuaukutsu/php:${PHP_VERSION}-cli sh -l

dev:
	- docker build --target devel -t app_cli .docker/php/cli
	- docker run --init -it --rm \
		--add-host=host.docker.internal:host-gateway \
		--env-file .docker/environment/base.env \
		-u $(USER) \
		-v "$$(pwd)/src:/app/src" \
		-v "$$(pwd)/example:/app/example" \
		-v "$$(pwd)/runtime:/app/runtime" \
		-v "$$(pwd)/vendor:/app/vendor" \
		-w /app/example \
		app_cli sh -l
	- docker image rm -f app_cli
.PHONY: dev

# Спец-правило, чтобы Makefile не ругался на неизвестные команды (аргументы)
%:
	@:
