#!/bin/bash

set -euo pipefail
umask 077

CONFIG="$HOME/.config/biblioraton/mysql-backup.cnf"

DESTINO="$HOME/Documents/BiblioRaton_Backups"

FECHA=$(date +%Y-%m-%d_%H-%M-%S)

ARCHIVO="$DESTINO/biblioteca_$FECHA.sql"

mkdir -p "$DESTINO"

trap 'rm -f "$ARCHIVO.tmp"' EXIT

mysqldump --defaults-file="$CONFIG" \
    --single-transaction \
    --no-tablespaces \
    --set-gtid-purged=OFF \
    --routines \
    --triggers \
    --events \
    biblioteca > "$ARCHIVO.tmp"

mv "$ARCHIVO.tmp" "$ARCHIVO"

echo "Respaldo generado correctamente"
echo "$ARCHIVO"