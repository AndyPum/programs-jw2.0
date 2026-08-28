# Instalar un nuevo Repositorio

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
DB_DATABASE=programsjw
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