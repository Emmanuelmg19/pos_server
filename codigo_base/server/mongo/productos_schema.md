# Modelo de datos NoSQL — Colección `productos` (MongoDB)

## Justificación

El catálogo de productos se modela como documentos porque los atributos varían
según la categoría del producto (una prenda tiene talla y color, una bebida
tiene volumen y si es retornable, un artículo electrónico tiene garantía y
voltaje). En un modelo relacional esto obligaría a tablas de atributos
genéricos (EAV) o a muchas columnas nulas. En MongoDB cada documento incluye
solo los atributos que le aplican, dentro de un subdocumento `atributos`, sin
sacrificar consultas ni forzar un esquema rígido.

## Esquema conceptual

```
productos
├── _id            ObjectId
├── nombre         string
├── descripcion    string
├── categoria      string   (ej. "ropa", "bebidas", "electronica")
├── precio         decimal
├── activo         boolean
├── atributos      objeto variable según categoria
├── imagenes       array de strings (URLs)
├── fecha_creacion date
```

## Ejemplos de documentos (misma colección, atributos distintos)

```json
{
  "_id": "665f1a2b3c4d5e6f7a8b9c01",
  "nombre": "Playera cuello redondo",
  "descripcion": "Playera de algodón 100%",
  "categoria": "ropa",
  "precio": 249.00,
  "activo": true,
  "atributos": {
    "talla": "M",
    "color": "azul",
    "material": "algodón"
  },
  "imagenes": ["https://cdn.pos.local/playera-azul.jpg"],
  "fecha_creacion": "2026-07-05T10:00:00Z"
}
```

```json
{
  "_id": "665f1a2b3c4d5e6f7a8b9c02",
  "nombre": "Agua mineral 600ml",
  "descripcion": "Agua mineral sin gas",
  "categoria": "bebidas",
  "precio": 18.50,
  "activo": true,
  "atributos": {
    "volumen_ml": 600,
    "retornable": false
  },
  "imagenes": ["https://cdn.pos.local/agua-600.jpg"],
  "fecha_creacion": "2026-07-05T10:05:00Z"
}
```

```json
{
  "_id": "665f1a2b3c4d5e6f7a8b9c03",
  "nombre": "Audífonos inalámbricos",
  "descripcion": "Audífonos bluetooth con estuche de carga",
  "categoria": "electronica",
  "precio": 599.00,
  "activo": true,
  "atributos": {
    "garantia_meses": 12,
    "bluetooth": true,
    "bateria_horas": 20
  },
  "imagenes": ["https://cdn.pos.local/audifonos.jpg"],
  "fecha_creacion": "2026-07-05T10:10:00Z"
}
```

## Relación con PostgreSQL (persistencia poliglota)

El `_id` de cada producto (string) se referencia desde las tablas relacionales
`inventario` y `venta_detalle` en PostgreSQL como `producto_id`. No hay llave
foránea real entre motores distintos: la integridad se controla a nivel de
aplicación (Laravel valida que el producto exista en Mongo antes de insertar
en inventario o en una venta). Esto es un punto a explicar explícitamente en
la defensa oral: es la limitación esperada de un diseño políglota y se resuelve
en la capa de servicio, no en la base de datos.
