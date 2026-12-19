# ============================================================
# DEPLOY SCRIPT — pancajayaequipment.hvmdigital.id
# Cara pakai: ./deploy
# ============================================================

$SSH_HOST = "46.202.186.86"
$SSH_PORT = "65002"
$SSH_USER = "u664715641"

Write-Host ""
Write-Host "==============================================" -ForegroundColor Cyan
Write-Host "  DEPLOY - pancajayaequipment.hvmdigital.id" -ForegroundColor Cyan
Write-Host "==============================================" -ForegroundColor Cyan
Write-Host ""

# ── STEP 1: Commit lokal ──────────────────────────────────
Write-Host "[1/3] Commit perubahan lokal..." -ForegroundColor Yellow
git add .
git commit -m "Deploy: update terbaru"

# ── STEP 2: Push ke GitHub ───────────────────────────────
Write-Host ""
Write-Host "[2/3] Push ke GitHub..." -ForegroundColor Yellow
git push origin main
if ($LASTEXITCODE -ne 0) {
    Write-Host "[ERROR] Gagal push ke GitHub!" -ForegroundColor Red
    pause
    exit 1
}
Write-Host "Push berhasil!" -ForegroundColor Green

# ── STEP 3: Deploy ke Hosting ────────────────────────────
Write-Host ""
Write-Host "[3/3] Deploy ke Hosting..." -ForegroundColor Yellow

# PENTING: Pakai @'...'@ (single-quote) agar PowerShell TIDAK expand variabel
# Semua $ di sini adalah milik bash, bukan PowerShell
$bashScript = @'
#!/bin/bash
DEPLOY_DIR="/home/u664715641/domains/pancajayaequipment.hvmdigital.id"
REPO_URL="https://github.com/dgtilhammln-cmd/pancajayaeuipment.hvmdigital.id.git"

deploy_target() {
    TARGET_DIR="$1"
    echo "=== Deploying to target: $TARGET_DIR ==="
    if [ -d "$TARGET_DIR/.git" ]; then
        echo "--- [UPDATE] Repo ada, menarik update dari GitHub..."
        cd "$TARGET_DIR"
        git fetch origin main
        git reset --hard origin/main
    elif [ -d "$TARGET_DIR" ]; then
        echo "--- Setup repo di $TARGET_DIR..."
        cd "$TARGET_DIR"
        git init -b main 2>/dev/null || git init
        git remote add origin "$REPO_URL" 2>/dev/null || git remote set-url origin "$REPO_URL"
        git fetch origin main
        git checkout -B main origin/main
        git reset --hard origin/main
    else
        echo "[ERROR] Folder $TARGET_DIR belum ada di Hostinger!"
        echo "Daftar folder di /home/u664715641/domains/:"
        ls -1 /home/u664715641/domains/ 2>/dev/null || true
        exit 1
    fi

    if [ ! -f "$TARGET_DIR/.env" ]; then
        echo "--- Membuat file .env baru di $TARGET_DIR..."
        cat << 'EOF' > "$TARGET_DIR/.env"
APP_NAME="Panca Jaya Equipment"
APP_ENV=production
APP_KEY=base64:8v7nZVLpqpXmf3DacvEgc4/ohLjd4ABdBqOc5hTG5rg=
APP_DEBUG=true
APP_URL=https://pancajayaequipment.hvmdigital.id

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID

APP_MAINTENANCE_DRIVER=file

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u664715641_PJE
DB_USERNAME=u664715641_PJE
DB_PASSWORD="#Ilhammaulana23"

SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=public
QUEUE_CONNECTION=database

CACHE_STORE=file

MAIL_MAILER=log
MAIL_SCHEME=null
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="info@pancajayaequipment.hvmdigital.id"
MAIL_FROM_NAME="${APP_NAME}"

VITE_APP_NAME="${APP_NAME}"
EOF
    else
        sed -i 's/APP_DEBUG=false/APP_DEBUG=true/g' "$TARGET_DIR/.env"
        sed -i 's|APP_URL=.*|APP_URL=https://pancajayaequipment.hvmdigital.id|g' "$TARGET_DIR/.env"
        sed -i 's|DB_DATABASE=.*|DB_DATABASE=u664715641_PJE|g' "$TARGET_DIR/.env"
        sed -i 's|DB_USERNAME=.*|DB_USERNAME=u664715641_PJE|g' "$TARGET_DIR/.env"
        sed -i 's|DB_PASSWORD=.*|DB_PASSWORD="#Ilhammaulana23"|g' "$TARGET_DIR/.env"
    fi

    if [ -d "$TARGET_DIR/.git" ]; then
        cd "$TARGET_DIR"
        php artisan migrate --force 2>/dev/null || true
        php artisan db:seed --class=DatabaseSeeder --force 2>/dev/null || true
        # Remove any static sitemap.xml so Laravel dynamically generates /sitemap.xml from DB
        rm -f "$TARGET_DIR/public/sitemap.xml" "$TARGET_DIR/public_html/sitemap.xml" "$TARGET_DIR/public_html/sitemap.xsl"
        mkdir -p "$TARGET_DIR/public_html"
        mkdir -p "$TARGET_DIR/public_html/images" "$TARGET_DIR/public_html/css" "$TARGET_DIR/public_html/js" "$TARGET_DIR/public_html/data"
        cp -rf "$TARGET_DIR/public/images/"* "$TARGET_DIR/public_html/images/" 2>/dev/null || true
        cp -rf "$TARGET_DIR/public/css/"* "$TARGET_DIR/public_html/css/" 2>/dev/null || true
        cp -rf "$TARGET_DIR/public/js/"* "$TARGET_DIR/public_html/js/" 2>/dev/null || true
        cp -rf "$TARGET_DIR/public/data/"* "$TARGET_DIR/public_html/data/" 2>/dev/null || true
        rm -f "$TARGET_DIR/public_html/default.php" "$TARGET_DIR/public_html/index.html" 2>/dev/null || true
        [ -f "$TARGET_DIR/public/index.php" ]  && cp -f "$TARGET_DIR/public/index.php"  "$TARGET_DIR/public_html/index.php"
        [ -f "$TARGET_DIR/public/.htaccess" ]  && cp -f "$TARGET_DIR/public/.htaccess"   "$TARGET_DIR/public_html/.htaccess"
        [ -f "$TARGET_DIR/public/robots.txt" ] && cp -f "$TARGET_DIR/public/robots.txt"  "$TARGET_DIR/public_html/robots.txt"
        [ -f "$TARGET_DIR/public/llms.txt" ]   && cp -f "$TARGET_DIR/public/llms.txt"    "$TARGET_DIR/public_html/llms.txt"
        # Copy proper favicon files (generated from storage/settings/favicon.png)
        [ -f "$TARGET_DIR/public/favicon.ico" ]       && cp -f "$TARGET_DIR/public/favicon.ico"       "$TARGET_DIR/public_html/favicon.ico"
        [ -f "$TARGET_DIR/public/favicon.png" ]       && cp -f "$TARGET_DIR/public/favicon.png"       "$TARGET_DIR/public_html/favicon.png"
        [ -f "$TARGET_DIR/public/favicon-32x32.png" ] && cp -f "$TARGET_DIR/public/favicon-32x32.png" "$TARGET_DIR/public_html/favicon-32x32.png"
        [ -f "$TARGET_DIR/public/favicon-16x16.png" ] && cp -f "$TARGET_DIR/public/favicon-16x16.png" "$TARGET_DIR/public_html/favicon-16x16.png"
        # Delete old Google HTML verification file
        rm -f "$TARGET_DIR/public_html/google2d6265e5f3ef15fd.html" 2>/dev/null || true
        rm -f "$TARGET_DIR/public_html/storage"
        ln -s "$TARGET_DIR/storage/app/public" "$TARGET_DIR/public_html/storage" 2>/dev/null || true
        chmod -R 775 "$TARGET_DIR/storage" "$TARGET_DIR/bootstrap/cache" 2>/dev/null || true
        php artisan view:clear
        php artisan cache:clear
        php artisan route:clear
        php artisan config:clear
        php artisan optimize
    fi
}

deploy_target "$DEPLOY_DIR"

echo ""
echo "--- Menjalankan artisan commands..."
cd "$DEPLOY_DIR"
php artisan migrate --force
php artisan db:seed --class=DatabaseSeeder --force

echo "--- Fix storage symlink & sync public_html..."
mkdir -p "$DEPLOY_DIR/public_html"
if [ -f "$DEPLOY_DIR/public/index.php" ]; then
    cp -f "$DEPLOY_DIR/public/index.php" "$DEPLOY_DIR/public_html/index.php"
fi
if [ -f "$DEPLOY_DIR/public/.htaccess" ]; then
    cp -f "$DEPLOY_DIR/public/.htaccess" "$DEPLOY_DIR/public_html/.htaccess"
fi
# Copy robots.txt & llms.txt to public_html
if [ -f "$DEPLOY_DIR/public/robots.txt" ]; then
    cp -f "$DEPLOY_DIR/public/robots.txt" "$DEPLOY_DIR/public_html/robots.txt"
fi
if [ -f "$DEPLOY_DIR/public/llms.txt" ]; then
    cp -f "$DEPLOY_DIR/public/llms.txt" "$DEPLOY_DIR/public_html/llms.txt"
fi
# Remove any static sitemap.xml so Laravel dynamically generates /sitemap.xml from DB
rm -f "$DEPLOY_DIR/public/sitemap.xml" "$DEPLOY_DIR/public_html/sitemap.xml" "$DEPLOY_DIR/public_html/sitemap.xsl"
# Copy proper favicon files (generated from storage/settings/favicon.png)
[ -f "$DEPLOY_DIR/public/favicon.ico" ]       && cp -f "$DEPLOY_DIR/public/favicon.ico"       "$DEPLOY_DIR/public_html/favicon.ico"
[ -f "$DEPLOY_DIR/public/favicon.png" ]       && cp -f "$DEPLOY_DIR/public/favicon.png"       "$DEPLOY_DIR/public_html/favicon.png"
[ -f "$DEPLOY_DIR/public/favicon-32x32.png" ] && cp -f "$DEPLOY_DIR/public/favicon-32x32.png" "$DEPLOY_DIR/public_html/favicon-32x32.png"
[ -f "$DEPLOY_DIR/public/favicon-16x16.png" ] && cp -f "$DEPLOY_DIR/public/favicon-16x16.png" "$DEPLOY_DIR/public_html/favicon-16x16.png"
# Remove old Google Search Console HTML verification file
rm -f "$DEPLOY_DIR/public_html/google2d6265e5f3ef15fd.html" 2>/dev/null || true
echo "--- Copied robots.txt, llms.txt, favicon files to public_html!"
rm -f "$DEPLOY_DIR/public_html/storage"
ln -s "$DEPLOY_DIR/storage/app/public" "$DEPLOY_DIR/public_html/storage"
chmod -R 775 "$DEPLOY_DIR/storage" "$DEPLOY_DIR/bootstrap/cache"
echo "--- Symlink storage & public_html OK!"

php artisan view:clear
php artisan cache:clear
php artisan route:clear
php artisan config:clear
php artisan optimize
php artisan view:cache
php artisan event:cache

echo ""
echo "--- Konversi gambar ke WebP (batch)..."
php artisan images:optimize-webp 2>/dev/null || echo "(WebP batch: skip, sudah dikonversi)"

echo ""
echo "--- DEPLOY SELESAI! ---"
'@

# PENTING: Bersihkan Windows CRLF (\r\n) menjadi Linux LF (\n) agar bash tidak error
$bashScript = $bashScript.Replace("`r`n", "`n").Replace("`r", "`n")

# Tulis script ke file temp berformat Unix LF lalu pipe ke SSH bash -s
$tmpScript = "$env:TEMP\deploy_pancajayaeuipment.sh"
[System.IO.File]::WriteAllText($tmpScript, $bashScript, (New-Object System.Text.UTF8Encoding($false)))

Get-Content $tmpScript -Raw | & ssh -p $SSH_PORT -o ConnectTimeout=30 -o ServerAliveInterval=20 -o ServerAliveCountMax=6 -o StrictHostKeyChecking=no "${SSH_USER}@${SSH_HOST}" "tr -d '\r' | bash"

Remove-Item $tmpScript -ErrorAction SilentlyContinue

Write-Host ""
Write-Host "==============================================" -ForegroundColor Green
Write-Host "  Deploy Berhasil!" -ForegroundColor Green
Write-Host "  https://pancajayaequipment.hvmdigital.id" -ForegroundColor Green
Write-Host "==============================================" -ForegroundColor Green
