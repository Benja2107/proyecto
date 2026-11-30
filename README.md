# Inventario del Pañol UCSC

Sistema web del inventario del pañol del Instituto Tecnológico UCSC, sede Talcahuano. Los docentes ven el catálogo de insumos y los solicitan para sus clases, y el encargado del pañol administra los insumos y el stock. Los insumos se cargan desde el Excel del inventario y se actualizan solos cuando el Excel cambia.

Este documento explica cómo instalar, configurar y ejecutar el proyecto en otro equipo.

## Funciones principales

- Inicio de sesión con RUT o correo, con dos roles: encargado y docente.
- Catálogo de insumos con búsqueda por nombre, SKU o estante, filtros por tipo, estado del stock y área.
- Carga automática del Excel del inventario cada 5 minutos, solo si el archivo cambió.
- El catálogo se actualiza solo cada 10 minutos, sin recargar la página.
- El encargado puede agregar, editar y eliminar insumos desde la página.
- Descarga del stock en Excel, aviso de insumos agotados o con poco stock y lista de reposición.

El carro de solicitudes y las reservas los desarrolló mi compañero de práctica.

## Tecnologías

- PHP 8.2 o superior
- Laravel 12
- Livewire 4
- Tailwind CSS, que se carga desde internet
- Excel, donde está el inventario del pañol y desde donde se cargan los insumos
- PhpSpreadsheet 5, para leer y crear archivos Excel
- SQLite como base de datos, y un archivo .sql para usarlo en MySQL

No se necesita Node.js ni npm.

## Requisitos

- PHP 8.2 o superior. En Windows lo más simple es instalar XAMPP (https://www.apachefriends.org) y agregar la carpeta C:\xampp\php a la variable de entorno PATH, para poder usar el comando php en la terminal.
- Composer (https://getcomposer.org), para instalar las dependencias.
- Git o GitHub Desktop, para descargar el proyecto.
- Conexión a internet, porque los estilos se cargan desde internet.

También hay que activar algunas extensiones de PHP. En el archivo php.ini (en XAMPP está en C:\xampp\php\php.ini) se quita el punto y coma del inicio de estas líneas, si lo tienen:

```
extension=fileinfo
extension=gd
extension=mbstring
extension=openssl
extension=pdo_sqlite
extension=sqlite3
extension=zip
```

Si se va a usar MySQL, también extension=pdo_mysql.

Para revisar que todo esté bien:

```
php -v
composer -V
php -m
```

El primer comando debe mostrar la versión 8.2 o superior, y el último debe listar las extensiones anteriores.

## Instalación

Los comandos están pensados para Windows. En Linux o macOS se indica lo que cambia.

### 1. Descargar el proyecto

```
git clone https://github.com/Benja2107/proyecto.git
cd proyecto
```

### 2. Instalar las dependencias

```
composer install
```

Esto crea la carpeta vendor con Laravel, Livewire y PhpSpreadsheet.

### 3. Crear el archivo de configuración

```
copy .env.example .env
php artisan key:generate
```

En Linux o macOS se usa cp en vez de copy.

El archivo .env guarda la configuración de cada equipo, como la base de datos y la ubicación del Excel. No se sube a GitHub, por eso cada equipo crea el suyo a partir de .env.example. El segundo comando crea la clave de seguridad de la aplicación.

### 4. Crear la base de datos

El proyecto usa SQLite, que guarda la base de datos en un solo archivo y no necesita instalar nada más.

```
New-Item database\database.sqlite
php artisan migrate
php artisan db:seed
```

En Linux o macOS el primer comando es touch database/database.sqlite.

El comando migrate crea las tablas y db:seed crea dos cuentas de prueba.

### 5. Agregar el Excel del inventario

El Excel del inventario no está en el repositorio, porque es un archivo interno del pañol. Hay que pedírselo al encargado y copiarlo en la carpeta storage/app con el nombre inventario.xlsx.

Si el Excel está en otra carpeta, se puede indicar su ubicación en el archivo .env, entre comillas si la ruta tiene espacios o ñ:

```
INVENTARIO_EXCEL="C:\Users\usuario\Documents\Inventario.xlsx"
```

El Excel debe tener en la primera fila las columnas Espacio Físico, Ítem Específico, Cantidad y SKU. La columna Fungible es opcional. La letra del espacio físico, de la A a la H, define el área del insumo.

### 6. Cargar los insumos

```
php artisan insumos:importar
```

El comando muestra cuántos insumos se crearon o actualizaron, y avisa qué filas se omitieron, por ejemplo las que no tienen SKU o lo tienen repetido.

## Ejecución

Se necesitan dos terminales abiertas en la carpeta del proyecto.

En la primera se levanta el servidor:

```
php artisan serve
```

Después se abre http://127.0.0.1:8000 en el navegador.

En la segunda se deja corriendo la revisión del Excel cada 5 minutos:

```
php artisan schedule:work
```

Si esta terminal se cierra, la página sigue funcionando, pero los cambios del Excel ya no se cargan solos. Si se cambia la ruta del Excel en el .env, hay que cerrarla y volver a abrirla.

## Cuentas

El comando db:seed crea dos cuentas de prueba:

- Encargado: RUT 11111111-1, contraseña 11111111-1
- Docente: RUT 22222222-2, contraseña 22222222-2

Son solo para probar el sistema y no se deben usar en producción.

Para crear una cuenta real se usa el siguiente comando. Pide la contraseña dos veces y debe tener al menos 8 caracteres.

```
php artisan usuarios:crear "Nombre Apellido" correo@ucsc.cl --rut=12345678-9 --rol=docente
```

El rol puede ser docente o encargado. Si el correo ya existe, se actualiza esa cuenta.

## Usar MySQL en vez de SQLite

Esto es opcional. El archivo database/panol_ucsc.sql tiene la base de datos completa, con las tablas y los insumos, para MySQL o MariaDB, por ejemplo el de XAMPP.

1. En phpMyAdmin, crear la base de datos panol_ucsc e importar el archivo database/panol_ucsc.sql.
2. En el archivo .env, cambiar la conexión:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=panol_ucsc
DB_USERNAME=root
DB_PASSWORD=
```

3. Ejecutar php artisan config:clear para que tome los cambios.

Para generar de nuevo el archivo .sql con los datos actuales se usa php artisan bd:exportar-sql.

## Puesta en producción

Para dejar el sistema en un servidor real, además de los pasos anteriores:

1. En el .env, poner APP_ENV=production, APP_DEBUG=false y en APP_URL la dirección del sitio.
2. Ejecutar php artisan config:cache, php artisan route:cache y php artisan view:cache.
3. Configurar el servidor web, por ejemplo Apache, para que la raíz del sitio sea la carpeta public.
4. En vez de dejar abierto schedule:work, programar php artisan schedule:run para que se ejecute cada minuto, con el Programador de tareas en Windows o con cron en Linux.
5. Crear las cuentas reales y no usar las de prueba.

El detalle está en la guía de instalación del manual de ingeniería.

## Comandos útiles

- php artisan serve: levanta el servidor en http://127.0.0.1:8000
- php artisan schedule:work: deja corriendo la revisión del Excel cada 5 minutos
- php artisan insumos:importar: carga o actualiza los insumos desde el Excel
- php artisan insumos:importar --stock: además reemplaza el stock de los insumos que ya existen con el del Excel
- php artisan usuarios:crear: crea o actualiza una cuenta
- php artisan bd:exportar-sql: exporta la base de datos a database/panol_ucsc.sql
- php artisan config:clear: aplica los cambios hechos en el .env

## Problemas comunes

- El comando php no se reconoce: agregar C:\xampp\php a la variable PATH y abrir una terminal nueva.
- Aparece "could not find driver": activar extension=pdo_sqlite en php.ini, o pdo_mysql si se usa MySQL.
- Aparece "Class ZipArchive not found" al importar el Excel: activar extension=zip en php.ini.
- Aparece "No application encryption key has been specified": ejecutar php artisan key:generate.
- Aparece que no existe el archivo database.sqlite: crearlo como se indica en el paso 4.
- Aparece "No encontré el archivo" al importar: revisar que el Excel esté en storage/app/inventario.xlsx o que la ruta del .env sea correcta.
- Se cambió el .env y no pasa nada: ejecutar php artisan config:clear.
- La página se ve sin estilos: revisar la conexión a internet.
- Los insumos nuevos del Excel no aparecen: revisar que schedule:work esté abierto y que la fila tenga SKU y nombre. El catálogo se actualiza cada 10 minutos, o al recargar la página.
