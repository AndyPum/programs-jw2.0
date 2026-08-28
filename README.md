# Instalar un nuevo Repositorio :

# Paso 1

composer install
npm install
npm audit fix
cp .env.example .env
php artisan key:generate
npm run build

# Paso 2

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=alboroto
DB_USERNAME=root
DB_PASSWORD=

# Paso 3

php artisan storage:link
php artisan migrate
php artisan db:seed

# Paso 4

Copiar carpeta de resouces/img/ejemplos al storage


# Paso 5

php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize
php artisan clear-compiled
php artisan serve

# Extras
php artisan thumbnails:generate --remote
php artisan lang:update


# usuario inicial

admin@admin.com
admin

# Migraciones

php artisan make:seeder SucursalSeeder
php artisan migrate:rollback --path=/database/migrations/2025_04_27_032325_create_log_table.php

# Seeder solo uno

php artisan db:seed --class=RolesSeeder
php artisan db:seed
php artisan migrate:fresh --seed
php artisan migrate --path=database/migrations/2025_08_12_044605_create_felplex_credential_table.php
php artisan migrate --path=database/migrations/0001_01_01_000009_create_olts.php


# en cpanel

/opt/cpanel/ea-php82/root/usr/bin/php artisan cache:clear
/opt/cpanel/ea-php82/root/usr/bin/php artisan config:clear
/opt/cpanel/ea-php82/root/usr/bin/php artisan route:clear
/opt/cpanel/ea-php82/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php82/root/usr/bin/php artisan view:clear
/opt/cpanel/ea-php82/root/usr/bin/php artisan clear-compiled

ln -s ../storage/app/public public/storage

#crear alias para cpanel
alias php82='/opt/cpanel/ea-php82/root/usr/bin/php'

echo "alias php='/opt/cpanel/ea-php82/root/usr/bin/php'" >> ~/.bashrc
source ~/.bashrc

