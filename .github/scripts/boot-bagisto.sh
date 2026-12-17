#!/usr/bin/env bash
#
# Boots a published Bagisto image with this package installed, for the Playwright suite.
#
# Required: BAGISTO_IMAGE   e.g. webkul/bagisto:2.5.2-nginx-mysql
# Optional: BAGISTO_CONTAINER (bagisto), BAGISTO_PORT (8080),
#           PACKAGE_DIR (the repository root), PACKAGE_VERSION (2.5.2)
#
# The service provider is picked up by Laravel package discovery, so nothing is added to
# bootstrap/providers.php. The PHP runtime is restarted after the install because the
# image's opcache never revalidates the files the install changes.
#
# Mailpit shares the container's network and takes the mail the image sends to
# 127.0.0.1:2525. QUEUE_CONNECTION=sync runs mail and price reindexing before the tests
# check them.

set -euo pipefail

: "${BAGISTO_IMAGE:?Set BAGISTO_IMAGE, e.g. webkul/bagisto:2.5.2-nginx-mysql}"

CONTAINER="${BAGISTO_CONTAINER:-bagisto}"
PORT="${BAGISTO_PORT:-8080}"
APP_URL="http://127.0.0.1:${PORT}"
PACKAGE_DIR="${PACKAGE_DIR:-$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)}"
PACKAGE_VERSION="${PACKAGE_VERSION:-2.5.2}"
APP_DIR=/var/www/bagisto
PACKAGE_MOUNT=/opt/pre-order

echo "::group::Start Bagisto Image (${BAGISTO_IMAGE})"
docker run -d \
    --name "${CONTAINER}" \
    -p "${PORT}:80" \
    -e APP_URL="${APP_URL}" \
    -e QUEUE_CONNECTION=sync \
    "${BAGISTO_IMAGE}"

docker run -d \
    --name "${CONTAINER}-mailpit" \
    --network "container:${CONTAINER}" \
    -e MP_SMTP_BIND_ADDR=0.0.0.0:2525 \
    axllent/mailpit

curl --silent --fail --output /dev/null \
    --retry 60 --retry-delay 2 --retry-all-errors \
    "${APP_URL}/"
echo "::endgroup::"

echo "::group::Copy Package Into Container"
docker exec "${CONTAINER}" mkdir -p "${PACKAGE_MOUNT}"

tar -C "${PACKAGE_DIR}" \
    --exclude=./.git \
    --exclude=./node_modules \
    --exclude=./tests \
    -cf - . | docker exec -i "${CONTAINER}" tar -C "${PACKAGE_MOUNT}" -xf -
echo "::endgroup::"

echo "::group::Install Pre-Order (${PACKAGE_VERSION})"
docker exec -w "${APP_DIR}" "${CONTAINER}" composer config repositories.pre-order \
    "{\"type\":\"path\",\"url\":\"${PACKAGE_MOUNT}\",\"options\":{\"symlink\":true,\"versions\":{\"bagisto/bagisto-pre-order\":\"${PACKAGE_VERSION}\"}}}"

docker exec -w "${APP_DIR}" "${CONTAINER}" composer require \
    "bagisto/bagisto-pre-order:${PACKAGE_VERSION}" \
    --update-no-dev --no-interaction --no-progress

docker exec -w "${APP_DIR}" "${CONTAINER}" php artisan optimize:clear --no-interaction
docker exec -w "${APP_DIR}" "${CONTAINER}" php artisan pre-order:install --no-interaction
docker exec -w "${APP_DIR}" "${CONTAINER}" php artisan optimize --no-interaction
docker exec -w "${APP_DIR}" "${CONTAINER}" chown -R www-data:www-data storage bootstrap/cache
echo "::endgroup::"

echo "::group::Reload PHP Runtime"
docker exec "${CONTAINER}" sh -c \
    'for program in php-fpm apache2 lsphp openlitespeed; do
        if supervisorctl status "$program" >/dev/null 2>&1; then
            supervisorctl restart "$program";
        fi;
    done'

curl --silent --fail --output /dev/null \
    --retry 30 --retry-delay 2 --retry-all-errors \
    "${APP_URL}/admin/login"

curl --silent --fail --output /dev/null "${APP_URL}/"
echo "::endgroup::"

echo "Bagisto is ready at ${APP_URL} with bagisto/bagisto-pre-order ${PACKAGE_VERSION}."
