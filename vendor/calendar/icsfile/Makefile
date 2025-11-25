.DEFAULT_GOAL := help

.PHONY: help ## Show this help.
help:
	@fgrep -h "##" $(MAKEFILE_LIST) | fgrep -v fgrep | sed 's/\\$$//' | sed -e 's/\.PHONY:\([^#]*\)/\1:/g' | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-30s\033[0m %s\n", $$1, $$2}'

.PHONY: test phpstan csfixer install infection rector coverage

test: ## Run unit tests
	vendor/bin/phpunit --colors=always tests/

phpstan: ## Run PHPStan static analysis
	vendor/bin/phpstan analyse src/ tests/

csfixer: ## Run PHP CS Fixer
	vendor/bin/php-cs-fixer fix src/ tests/ --config=.php-cs-fixer.dist.php --allow-risky=yes

install: ## Install Composer vendors
	composer install

infection: ## Run Infection mutation tests
	vendor/bin/infection --threads=4 --min-msi=80 --min-covered-msi=90

rector: ## Run Rector refactoring
	vendor/bin/rector process src/ tests/

coverage: ## Show code coverage in terminal
	vendor/bin/phpunit --coverage-text --colors=always tests/
