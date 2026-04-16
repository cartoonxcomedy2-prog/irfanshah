#!/usr/bin/env bash
set -euo pipefail

PORT_VALUE="${PORT:-10000}"

sed -ri "s/Listen [0-9]+/Listen ${PORT_VALUE}/g" /etc/apache2/ports.conf
sed -ri "s/:([0-9]+)>/:${PORT_VALUE}>/g" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
