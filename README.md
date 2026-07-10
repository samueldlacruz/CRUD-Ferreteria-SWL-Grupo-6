# Proyecto Final - Grupo 6

**Escuela:** Ingeniería y Tecnología  
**Asignatura:** Desarrollo de proyectos con Software Libre  
**Facilitador:** Maikel Aparicio Reytor  

| Participante | ID | Carrera |
|---|---|---|
| Dilares Acosta Turbi | 100075228 | Informática Gerencial |
| Samuel de la Cruz G. | 100054452 | Ing. en Software |
| Carlos Grullón | 100023825 | Ing. en Software |
| Rawdys A. Arias | 100081085 | Ing. en Software |
| Eliomar R. Aguilera | 100065503 | Ing. en Software |
| Angel J. Duran P. | 100045975 | Ing. en Software |
| David Adames Castillo | 100044740 | Ing. en Software |

---

# Sistema de Gestión - Ferretería

Aplicación web CRUD para gestión de ferretería desarrollada con Laravel 13, PHP 8.3+, PostgreSQL y Bootstrap 5.

## Requisitos

- PHP 8.3+
- Composer
- PostgreSQL 16+
- Node.js 20+ y npm
- Docker y Docker Compose (opcional, para desarrollo)
- Apache 2.4+ con mod_rewrite (producción)
- Extensiones PHP: `pgsql`, `pdo_pgsql`, `mbstring`, `xml`, `curl`

## Instalación local

### 1. Clonar el repositorio

```bash
git clone <repositorio> ferreteria
cd ferreteria
```

### 2. Configurar variables de entorno

```bash
cp .env.example .env
```

Editar `.env` con los datos de tu PostgreSQL:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ferreteria
DB_USERNAME=ferreteria_user
DB_PASSWORD=ferreteria_pass
```

### 3. Instalar dependencias

```bash
composer install
npm install
npm run build
```

### 4. Generar clave de aplicación

```bash
php artisan key:generate
```

### 5. Crear la base de datos

Conéctate a PostgreSQL y crea la base de datos:

```sql
CREATE DATABASE ferreteria;
CREATE USER ferreteria_user WITH PASSWORD 'ferreteria_pass';
GRANT ALL PRIVILEGES ON DATABASE ferreteria TO ferreteria_user;
```

### 6. Poblar datos de prueba (opcional)

```bash
php artisan db:seed
```

### 7. Ejecutar servidor de desarrollo

```bash
php artisan serve
```

Acceder a http://localhost:8000

## Instalación con Docker

### Usar Docker para desarrollo

El proyecto incluye `docker-compose.yml` con:
- `app`: Servicio PHP 8.3 + Apache + Composer
- `db`: PostgreSQL 16 Alpine

```bash
docker compose up -d
```

Esto levanta:
- Aplicación en http://localhost:8080
- PostgreSQL en puerto `5433` (mapeado desde `5432` del contenedor)

### Credenciales Docker PostgreSQL

| Variable       | Valor            |
|----------------|------------------|
| Host           | db               |
| Puerto         | 5432             |
| Base de datos  | ferreteria       |
| Usuario        | ferreteria_user  |
| Contraseña     | ferreteria_pass  |

### Comandos útiles dentro del contenedor

```bash
# Ejecutar migraciones
docker compose exec app php artisan migrate

# Ejecutar seeders
docker compose exec app php artisan db:seed

# Ver logs de Laravel
docker compose exec app tail -f storage/logs/laravel.log
```

## Autenticación

El sistema usa login básico contra la tabla `usuarios` con contraseñas hasheadas en bcrypt.

| Ruta       | Descripción       |
|------------|-------------------|
| `/login`   | Formulario login  |
| `/logout`  | Cerrar sesión     |

## Rutas del sistema

| Método | Ruta                    | Descripción             |
|--------|-------------------------|-------------------------|
| GET    | `/dashboard`            | Panel principal         |
| GET    | `/categorias`           | Listar categorías       |
| GET    | `/categorias/create`    | Formulario crear        |
| POST   | `/categorias`           | Guardar categoría       |
| GET    | `/categorias/{id}/edit` | Editar categoría        |
| PUT    | `/categorias/{id}`      | Actualizar categoría    |
| DELETE | `/categorias/{id}`      | Eliminar categoría      |
| GET    | `/productos`            | Listar productos        |
| GET    | `/productos/create`     | Formulario crear        |
| POST   | `/productos`            | Guardar producto        |
| GET    | `/productos/{id}/edit`  | Editar producto         |
| PUT    | `/productos/{id}`       | Actualizar producto     |
| DELETE | `/productos/{id}`       | Eliminar producto       |

## Estructura del proyecto

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   └── LoginController.php
│   │   ├── CategoriaController.php
│   │   ├── DashboardController.php
│   │   └── ProductoController.php
│   └── Requests/
│       ├── StoreCategoriaRequest.php
│       └── StoreProductoRequest.php
├── Models/
│   ├── Categoria.php
│   ├── Producto.php
│   ├── Proveedor.php
│   └── User.php
├── Providers/
│   └── AppServiceProvider.php
database/
├── migrations/
└── seeders/
    ├── CategoriaSeeder.php
    ├── DatabaseSeeder.php
    └── ProductoSeeder.php
resources/
└── views/
    ├── auth/
    │   └── login.blade.php
    ├── categorias/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    ├── layouts/
    │   └── app.blade.php
    └── productos/
        ├── index.blade.php
        ├── create.blade.php
        └── edit.blade.php
routes/
└── web.php
```

## Despliegue en Apache2 (Linux Server)

### 1. Instalar requisitos

```bash
sudo apt update
sudo apt install apache2 postgresql php8.3 php8.3-pgsql php8.3-xml php8.3-mbstring php8.3-curl composer
```

### 2. Habilitar mod_rewrite

```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### 3. Copiar el proyecto

```bash
sudo cp -r ferreteria /var/www/html/
cd /var/www/html/ferreteria
composer install --no-dev --optimize-autoloader
npm install && npm run build
```

### 4. Configurar permisos

```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### 5. Configurar VirtualHost

Crear `/etc/apache2/sites-available/ferreteria.conf`:

```apache
<VirtualHost *:80>
    ServerName ferreteria.local
    DocumentRoot /var/www/html/ferreteria/public

    <Directory /var/www/html/ferreteria/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/ferreteria_error.log
    CustomLog ${APACHE_LOG_DIR}/ferreteria_access.log combined
</VirtualHost>
```

Habilitar el sitio:

```bash
sudo a2ensite ferreteria.conf
sudo a2dissite 000-default.conf
sudo systemctl reload apache2
```

### 6. Configurar .env para producción

```env
APP_ENV=production
APP_DEBUG=false
DB_HOST=localhost
```

### 7. Optimizar Laravel

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Seguridad

- CSRF implementado en todos los formularios
- Validación de datos con Form Requests
- SQL Injection prevenido mediante Eloquent ORM
- Escape automático de variables en Blade
- Contraseñas hasheadas con bcrypt
- Sesiones protegidas

## Tablas de la base de datos

El sistema usa las siguientes tablas existentes en PostgreSQL:

- `categorias` - CRUD completo
- `productos` - CRUD completo
- `proveedores` - Solo consulta (para select en productos)
- `usuarios` - Autenticación
- `movimientos_inventario` - Sin CRUD
- `ventas` - Sin CRUD
- `detalle_ventas` - Sin CRUD
- `clientes` - Sin CRUD
