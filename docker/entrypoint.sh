#!/bin/bash
set -e

LARAVEL_PATH=/var/www

echo "等待資料庫啟動..."
until php -r "try { new PDO('mysql:host=${DB_HOST};port=${DB_PORT}', '${DB_USERNAME}', '${DB_PASSWORD}'); exit(0);} catch (Exception \$e) { exit(1);}"; do
    sleep 2
done
echo "資料庫已啟動"

if [ ! -f "$LARAVEL_PATH/.env" ]; then
    echo "Laravel .env 不存在，正在建立..."
    cp $LARAVEL_PATH/.env.example $LARAVEL_PATH/.env
fi

if ! grep -q "^APP_KEY=.*\S" $LARAVEL_PATH/.env; then
    echo "沒有 APP_KEY，自動產生..."
    php artisan key:generate
fi

# storage link
if [ ! -L "$LARAVEL_PATH/public/storage" ]; then
    php artisan storage:link || true
fi

echo "同步 Docker .env → Laravel .env"
sed -i "s/^DB_CONNECTION=.*/DB_CONNECTION=${DB_CONNECTION}/" $LARAVEL_PATH/.env
sed -i "s/^DB_HOST=.*/DB_HOST=${DB_HOST}/" $LARAVEL_PATH/.env
sed -i "s/^DB_PORT=.*/DB_PORT=${DB_PORT}/" $LARAVEL_PATH/.env
sed -i "s/^DB_DATABASE=.*/DB_DATABASE=${DB_DATABASE}/" $LARAVEL_PATH/.env
sed -i "s/^DB_USERNAME=.*/DB_USERNAME=${DB_USERNAME}/" $LARAVEL_PATH/.env
sed -i "s/^DB_PASSWORD=.*/DB_PASSWORD=${DB_PASSWORD}/" $LARAVEL_PATH/.env
if [ "$APP_ENV" = "production" ]; then
    echo "生產環境：更新檔案 .env 中的 APP_ENV & APP_DEBUG"
    sed -i "s/^APP_ENV=.*/APP_ENV=${APP_ENV}/" $LARAVEL_PATH/.env
    sed -i "s/^APP_DEBUG=.*/APP_DEBUG=${APP_DEBUG}/" $LARAVEL_PATH/.env
fi

if [ "$APP_ENV" = "production" ]; then
    echo "生產環境：執行 migrate"
    php artisan migrate --force
else
    echo "開發環境：執行 migrate"
    php artisan migrate --force
    echo "開發環境：執行 seed"
    php artisan db:seed --force
fi

exec "$@"
