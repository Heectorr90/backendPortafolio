# backendPortafolio

backend Laravel reutilizable para portafolio

- DashForge: es un constructor de dashboards dinámicos
- Blog-app: Sistema de blog con roles, administración de posts y almacenamiento en la nube.

# Clonar repositorio

git clone https://github.com/Heectorr90/backendPortafolio.git
cd tu-repo

# Instalar dependencias

composer install

# Configurar variables de entorno

Modifica el archivo .env:

cp .env
DB_DATABASE=nombre_db
DB_USERNAME=root
DB_PASSWORD=tu_password

Genera la clave de la aplicación:

php artisan key:generate

# Migraciones y seeders

php artisan migrate --seed

# Autenticación

La API utiliza autenticación con JWT.

Generar clave JWT:

php artisan jwt:secret

# Ejecutar servidor

php artisan serve

La API estará disponible en:

http://127.0.0.1:8000

# Notas importantes

Las imágenes NO se almacenan localmente
Se gestionan mediante Cloudinary
Los artículos usan media_id para relacionar imágenes
Sistema de roles (admin / usuario)

# Comandos útiles

php artisan migrate:fresh --seed
php artisan cache:clear
php artisan config:clear
