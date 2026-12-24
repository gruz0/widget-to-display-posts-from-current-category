.PHONY: help start stop clean shell setup lint

help:
	@echo 'Available targets:'
	@echo '  make start   Run WordPress on http://localhost:8000/'
	@echo '  make stop    Stop WordPress and keep its database'
	@echo '  make clean   Stop WordPress and delete its database'
	@echo '  make shell   Open a shell inside the WordPress container'
	@echo '  make setup   Install the code style tools and the Git hook'
	@echo '  make lint    Check the code style'

start:
	docker compose up -d

stop:
	docker compose down

clean:
	docker compose down -v

shell:
	docker compose exec wordpress bash

setup:
	composer install
	cp bin/pre-commit .git/hooks/pre-commit

lint:
	composer lint
