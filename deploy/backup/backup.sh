#!/bin/sh
# Consistent snapshot of the three application assets that live on this host:
# the MySQL database and every retained private document version.
# Run: docker compose -f compose.production.yml --profile backup run --rm backup
# Copy ./backups off-host (encrypted) after each run; a backup on the same disk is not a backup.
set -eu
umask 077
stamp=$(date -u +%Y%m%dT%H%M%SZ)
target="/backups/$stamp"
mkdir -p "$target"

# Password via an option file, never on the command line (visible in `ps`).
cnf=$(mktemp)
trap 'rm -f "$cnf"' EXIT
printf '[client]\nuser=%s\npassword=%s\nhost=%s\n' "$DB_USERNAME" "$DB_PASSWORD" "$DB_HOST" > "$cnf"

mysqldump --defaults-extra-file="$cnf" --single-transaction --routines --triggers --no-tablespaces \
    "$DB_DATABASE" | gzip -9 > "$target/database.sql.gz"
tar -C /documents -czf "$target/documents.tar.gz" .
(cd "$target" && sha256sum database.sql.gz documents.tar.gz > SHA256SUMS)

find /backups -mindepth 1 -maxdepth 1 -type d -mtime +"${BACKUP_RETENTION_DAYS:-14}" -exec rm -rf {} +
echo "Backup selesai: $target"
