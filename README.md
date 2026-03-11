    docker compose run -u $(id -u) --rm php composer install
    docker compose run --rm php php doctrine.php orm:schema-tool:update --force
    docker compose run --rm php php test.php
