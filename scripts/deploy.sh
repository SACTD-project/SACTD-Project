#!/bin/bash
set -euo pipefail

DEPLOYPATH="${1:-/home/dhanesha/sactd.dhaneshadistributors.site/}"
# Ensure trailing slash
DEPLOYPATH="${DEPLOYPATH%/}/"

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
REPO_DIR="$(cd "$SCRIPT_DIR/.." && pwd)"

echo "[deploy] Source: $REPO_DIR"
echo "[deploy] Target: $DEPLOYPATH"

/bin/mkdir -p "$DEPLOYPATH" "$DEPLOYPATH/uploads" "$DEPLOYPATH/storage"

if command -v rsync >/dev/null 2>&1; then
    echo "[deploy] Syncing application files with rsync (preserving live .env, uploads, storage, .well-known)..."
    rsync -a \
        --exclude='.git' \
        --exclude='.git/' \
        --exclude='.gitignore' \
        --exclude='.gitattributes' \
        --exclude='.cpanel.yml' \
        --exclude='.env' \
        --exclude='.env.example' \
        --exclude='Detabase' \
        --exclude='Detabase/' \
        --exclude='scripts' \
        --exclude='scripts/' \
        --exclude='docs' \
        --exclude='docs/' \
        --exclude='run_migration.php' \
        --exclude='uploads' \
        --exclude='uploads/' \
        --exclude='storage' \
        --exclude='storage/' \
        --exclude='error_log' \
        "$REPO_DIR/" "$DEPLOYPATH"

    if [ -d "$REPO_DIR/uploads" ]; then
        echo "[deploy] Copying new baseline files into uploads/ without overwriting live uploads..."
        rsync -a --ignore-existing "$REPO_DIR/uploads/" "$DEPLOYPATH/uploads/"
    fi
else
    echo "[deploy] rsync not found; falling back to /bin/cp..."
    for item in "$REPO_DIR"/* "$REPO_DIR"/.[!.]* "$REPO_DIR"/..?*; do
        [ -e "$item" ] || continue
        base="$(basename "$item")"
        case "$base" in
            .git|.gitignore|.gitattributes|.cpanel.yml|.env|.env.example|Detabase|scripts|docs|run_migration.php|uploads|storage|error_log)
                continue
                ;;
        esac
        /bin/cp -Rf "$item" "$DEPLOYPATH"
    done

    if [ -d "$REPO_DIR/uploads" ]; then
        echo "[deploy] Copying new baseline files into uploads/ without overwriting live uploads..."
        /bin/cp -Rn "$REPO_DIR/uploads/." "$DEPLOYPATH/uploads/" || true
    fi
fi

if [ -f "$REPO_DIR/storage/.htaccess" ]; then
    /bin/cp -f "$REPO_DIR/storage/.htaccess" "$DEPLOYPATH/storage/.htaccess"
fi

# Run tracked database migrations automatically if live .env is present
if [ -f "$DEPLOYPATH/.env" ]; then
    PHP_BIN=""
    if command -v php >/dev/null 2>&1; then
        PHP_BIN="$(command -v php)"
    elif [ -x /usr/local/bin/php ]; then
        PHP_BIN="/usr/local/bin/php"
    elif [ -x /usr/bin/php ]; then
        PHP_BIN="/usr/bin/php"
    fi

    if [ -n "$PHP_BIN" ]; then
        echo "[deploy] Running database migrations with $PHP_BIN..."
        "$PHP_BIN" "$REPO_DIR/scripts/migrate.php" \
            --env-file="$DEPLOYPATH/.env" \
            --migrations-dir="$REPO_DIR/Detabase/migrations"
    else
        echo "[deploy] WARNING: PHP CLI binary not found; skipping automatic database migrations."
        exit 1
    fi
else
    echo "[deploy] Skipping database migrations: $DEPLOYPATH/.env not found yet."
    echo "[deploy] Create $DEPLOYPATH/.env with cPanel MySQL credentials, then re-deploy."
fi

echo "[deploy] Deployment finished successfully."
