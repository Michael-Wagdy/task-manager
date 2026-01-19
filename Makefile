# Variables
DOCKER_COMPOSE = docker compose
DOCKER_EXEC = $(DOCKER_COMPOSE) exec app
PHP = php

# Determine if we should use Docker prefix (Default: Yes)
ifeq ($(DOCKER), 0)
    EXEC = 
else
    EXEC = $(DOCKER_EXEC)
endif

.PHONY: help up down build setup test fix-style migrate seed

help:
	@echo "Usage:"
	@echo "  make <command>          - Run command inside Docker"
	@echo "  make <command> DOCKER=0 - Run command on local machine"

# --- Docker Control ---
up:
	$(DOCKER_COMPOSE) up -d

down:
	$(DOCKER_COMPOSE) down

build:
	$(DOCKER_COMPOSE) up -d --build

# --- Application Setup ---
setup:
	$(EXEC) composer install
	$(EXEC) cp .env.example .env || true
	$(EXEC) $(PHP) artisan key:generate
	$(EXEC) $(PHP) artisan migrate:fresh --seed

# --- Database & Testing ---
migrate:
	$(EXEC) $(PHP) artisan migrate

seed:
	$(EXEC) $(PHP) artisan db:seed

test:
	$(EXEC) $(PHP) artisan test

# --- Code Quality (PSR-12) ---
fix-style:
	$(EXEC) ./vendor/bin/pint --preset psr12