#!/usr/bin/env sh
set -eu

: "${APACHE_SERVER_NAME:=localhost}"

envsubst '${APACHE_SERVER_NAME}' \
  < /etc/apache2/conf-available/servername.conf.template \
  > /etc/apache2/conf-available/servername.conf

a2enconf servername >/dev/null

exec docker-php-entrypoint "$@"
