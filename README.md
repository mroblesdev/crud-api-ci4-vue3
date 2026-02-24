#  CRUD API Rest + CodeIgniter 4 y Vue 3

Este proyecto es un ejemplo de una API RESTful para realizar operaciones CRUD (Crear, Leer, Actualizar, Eliminar) utilizando CodeIgniter 4 en el backend y Vue 3 en el frontend.

## Requisitos
- PHP 8.2 o superior
    - Extensión intl
    - Extensión mbstring
    - Extensión MySQLi
- Servidor web (Apache, Nginx, etc.)
- MySQL 5.7 o superior
- Composer
- Node.js y npm

## Instalación

### Backend (CodeIgniter 4)
1. Clona el repositorio:
   ```bash
   git clone https://github.com/mroblesdev/crud-api-ci4-vue3.git
    ```
2. Navega al directorio del proyecto:
    ```bash
    cd crud-api-ci4-vue3/backend-ci4
    ```
3. Instala las dependencias de Composer:
    ```bash
    composer install
    ```
4. Crea una base de datos en MySQL llamada `crud_api` (puedes usar otro nombre, pero asegúrate de actualizar la configuración en el siguiente paso).

5. Configura la base de datos en el archivo `.env`:
    ```
    database.default.hostname = localhost
    database.default.database = crud_api
    database.default.username = usuario
    database.default.password = password
    database.default.DBDriver = MySQLi
    ```
6. Ejecuta las migraciones para crear las tablas necesarias:
    ```bash
    php spark migrate
    ```
7. Inicia el servidor de desarrollo:
    ```bash
    php spark serve
    ```

### Frontend (Vue 3)
1. Navega al directorio del frontend:
    ```bash
    cd crud-api-ci4-vue3/frontend-vue3
    ```
2. Instala las dependencias de npm:
    ```bash
    npm install
    ```
3. Configura la URL base de la API en el archivo `src/components/Users.vue`:
    ```javascript
    // Cambia esto si tu servidor de backend está en otra URL o puerto
    const BASE_URL = 'http://localhost/crud-api/public/api/users';
    ```

3. Inicia el servidor de desarrollo:
    ```bash
    npm run serve
    ```

## Uso
- La aplicación permite crear, leer, actualizar y eliminar registros de usuarios.
- Puedes interactuar con la API a través de la interfaz de usuario proporcionada por Vue 3 o utilizando herramientas como Postman para probar los endpoints de la API.

## Contribuciones

Siéntete libre de contribuir al proyecto.

## Expresiones de Gratitud 🎁

- Comenta a otros sobre este proyecto 📢
- Invitame una cerveza 🍺 o un café ☕ [Da clic aquí](https://www.paypal.com/paypalme/markorobles?locale.x=es_XC.).
