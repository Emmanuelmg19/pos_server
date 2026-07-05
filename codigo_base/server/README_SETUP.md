# Cómo integrar esto a tu proyecto Laravel (pos_server)

## 1. Crear el proyecto (si no lo has hecho)
```bash
curl -s "https://laravel.build/pos_server?with=pgsql" | bash
cd pos_server
./vendor/bin/sail up -d
```

## 2. Agregar MongoDB
```bash
./vendor/bin/sail composer require mongodb/laravel-mongodb
```

Agregar a `docker-compose.yml` (junto a los demás servicios):
```yaml
mongodb:
    image: mongo:7
    ports:
        - '27017:27017'
    volumes:
        - 'sail-mongodb:/data/db'
    networks:
        - sail

volumes:
    sail-mongodb:
        driver: local
```
(agrega `sail-mongodb` a la sección `volumes` raíz del archivo si ya tienes otros volúmenes).

En `config/database.php`, dentro de `'connections' => [...]`, agrega:
```php
'mongodb' => [
    'driver' => 'mongodb',
    'dsn' => env('MONGODB_URI', 'mongodb://mongodb:27017'),
    'database' => env('MONGODB_DATABASE', 'pos_productos'),
],
```

En `.env`:
```
MONGODB_URI=mongodb://mongodb:27017
MONGODB_DATABASE=pos_productos
```

Reinicia Sail: `./vendor/bin/sail down && ./vendor/bin/sail up -d`

## 3. Copiar los archivos de este paquete

| Archivo aquí | Destino en tu proyecto |
|---|---|
| `database/migrations/*.php` | `database/migrations/` |
| `app/Models/*.php` | `app/Models/` |
| `mongo/Producto.php` | `app/Models/Producto.php` |
| `mongo/ProductoSeeder.php` | `database/seeders/ProductoSeeder.php` |

## 4. Correr migraciones y seeder
```bash
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed --class=ProductoSeeder
```

## 5. Verificar (para tus capturas de evidencia)
- **Postgres**: abre DBeaver, conecta a `localhost:5432`, verifica las 5 tablas creadas.
- **Mongo**: 
```bash
./vendor/bin/sail exec mongodb mongosh pos_productos --eval "db.productos.find().pretty()"
```
o conéctate con MongoDB Compass a `mongodb://localhost:27017/pos_productos` y muestra la colección `productos` con los 3 documentos.

Ambas capturas son la evidencia que necesitas para el documento del primer avance.
