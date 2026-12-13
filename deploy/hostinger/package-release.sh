#!/usr/bin/env bash
set -euo pipefail

# Mengemas rilis produksi siap unggah untuk Hostinger Business:
#   dist/hostinger-release/laravel-app/  -> unggah ke ~/domains/pusatgta6.id/laravel-app/
#   dist/hostinger-release/public_html/  -> unggah ke ~/domains/pusatgta6.id/public_html/

ROOT_DIR="$(cd "$(dirname "$0")/../.." && pwd)"
OUT_DIR="${ROOT_DIR}/dist/hostinger-release"

echo "==> 1. Menjalankan uji PHPUnit & Vite build produksi..."
cd "${ROOT_DIR}"
php artisan test --compact
npm run build

echo "==> 2. Menyiapkan folder dist/hostinger-release/..."
rm -rf "${OUT_DIR}"
mkdir -p "${OUT_DIR}/laravel-app" "${OUT_DIR}/public_html"

rsync -a \
  --exclude='.git' \
  --exclude='node_modules' \
  --exclude='dist' \
  --exclude='tests' \
  --exclude='.env' \
  --exclude='database/database.sqlite' \
  --exclude='public/storage' \
  --exclude='storage/logs/*.log' \
  --exclude='storage/framework/cache/data/*' \
  --exclude='storage/framework/sessions/*' \
  --exclude='storage/framework/views/*' \
  "${ROOT_DIR}/" "${OUT_DIR}/laravel-app/"

rsync -a \
  --exclude='storage' \
  "${ROOT_DIR}/public/" "${OUT_DIR}/public_html/"

cp "${ROOT_DIR}/deploy/hostinger/public_html-index.php" "${OUT_DIR}/public_html/index.php"
cp "${ROOT_DIR}/deploy/hostinger/public_html-.htaccess" "${OUT_DIR}/public_html/.htaccess"

echo "==> Selesai! Paket rilis siap di: ${OUT_DIR}"
echo "    - Unggah isi laravel-app/ ke ~/domains/pusatgta6.id/laravel-app/"
echo "    - Unggah isi public_html/ ke ~/domains/pusatgta6.id/public_html/"
