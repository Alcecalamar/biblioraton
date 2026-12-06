
#!/bin/bash

set -euo pipefail
umask 077

CONFIG="$HOME/.config/biblioraton/mysql-backup.cnf"

ARCHIVO="${1:-}"

BASE="biblioteca_prueba_$(date +%Y%m%d_%H%M%S)"

if [ ! -r "$CONFIG" ]; then
    echo "Error: no se encuentra la configuracion"
    exit 1
fi

if [ -z "$ARCHIVO" ] || [ ! -s "$ARCHIVO" ]; then
    echo "Error: indica un respaldo SQL valido"
    exit 1
fi

if grep -Eiq '^[[:space:]]*(USE[[:space:]]|CREATE[[:space:]]+DATABASE|DROP[[:space:]]+DATABASE)' "$ARCHIVO"; then
    echo "Error: el respaldo contiene instrucciones de cambio de base"
    exit 1
fi

echo "Creando base de datos de prueba: $BASE"

mysql --defaults-file="$CONFIG" \
    -e "CREATE DATABASE $BASE CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;"

mysql --defaults-file="$CONFIG" \
    "$BASE" < "$ARCHIVO"

echo "Restauracion completada correctamente"
echo "Base restaurada: $BASE"

mysql --defaults-file="$CONFIG" \
    "$BASE" -e "SHOW TABLES;"

mysql --defaults-file="$CONFIG" \
    "$BASE" -e "SHOW TRIGGERS;"

mysql --defaults-file="$CONFIG" \
    -e "SHOW PROCEDURE STATUS WHERE Db = '$BASE';"
