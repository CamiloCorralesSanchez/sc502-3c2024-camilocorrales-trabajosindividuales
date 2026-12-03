# Practica programada 4 - CRUD de productos

Base: P02_crud del backend (SC502_Backend_XAMPP) y del frontend (SC502_Frontend_Local_XAMPP). Cliente: Fetch.

GitHub: https://github.com/CamiloCorralesSanchez/sc502-3c2024-camilocorrales-trabajosindividuales

## Instalacion

1. Iniciar Apache y MySQL en XAMPP (Apache puerto 80, MySQL puerto 3306).
2. Copiar la carpeta SC502_Backend_MVC a C:\xampp\htdocs
3. Importar database/instalar.sql con phpMyAdmin (carpeta SC502_Backend_MVC/P04_productos). Crea la base sc502_productos_p04 con las tablas categorias y productos.
4. Abrir SC502_Frontend_Local/P04_productos/fetch/index.html con doble clic.

URL de la API: http://localhost/SC502_Backend_MVC/P04_productos/public/index.php

Si cambia el puerto de Apache o el usuario de MySQL, modificar assets/config.js o config.php.

## Datos de prueba

El script crea 3 categorias (Papeleria, Tecnologia, Limpieza) y 3 productos.

## API

- GET /productos
- GET /productos/{id}
- POST /productos
- PUT /productos/{id}
- DELETE /productos/{id}
- /categorias igual que en P02_crud
