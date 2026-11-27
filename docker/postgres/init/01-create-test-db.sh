#!/bin/bash
# Creates the PHPUnit database in the same PostgreSQL instance (requirements Q9).
# Executed by the official postgres image ONLY when the data directory is empty
# (first start of a new volume). Existing volumes need a manual CREATE DATABASE or `down -v`.
set -euo pipefail

: "${DB_TEST_DATABASE:?DB_TEST_DATABASE must be set}"

psql -v ON_ERROR_STOP=1 \
     -v test_db="$DB_TEST_DATABASE" \
     -v owner="$POSTGRES_USER" \
     --username "$POSTGRES_USER" --dbname "$POSTGRES_DB" <<'SQL'
CREATE DATABASE :"test_db" OWNER :"owner";
SQL
