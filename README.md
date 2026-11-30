# Inventario del Pañol UCSC

Sistema web del inventario del pañol del Instituto Tecnológico UCSC (sede Talcahuano). Los docentes ven el catálogo de insumos y los solicitan para sus clases, y el encargado del pañol administra los insumos y el stock. Los insumos se cargan desde el Excel del inventario y se actualizan solos cuando el Excel cambia.

Este documento explica cómo instalar, configurar y ejecutar el proyecto en otro equipo.

## Funciones principales

- Inicio de sesión con RUT o correo, con dos roles: **encargado** y **docente**.
- Catálogo de insumos con búsqueda por nombre, SKU o estante, filtros por tipo, estado del stock y área, y orden.
- Importación automática del Excel del inventario cada 5 minutos (solo si el archivo cambió).
- El catálogo se actualiza solo cada 10 minutos, sin recargar la página.
- El encargado puede agregar, editar y eliminar insumos desde la web.
- Exportación del stock a Excel, aviso de insumos agotados o con poco stock y lista de reposición.

El carro de solicitudes y las reservas los desarrolló mi compañero de práctica.

## Tecnologías

| Tecnología | Versión | Uso |
|---|---|---|
| PHP | 8.2 o superior | Lenguaje del servidor |
| Laravel | 12 | Framework principal |
| Livewire | 4 | Catálogo dinámico (incluye Alpine.js) |
| Tailwind CSS | CDN | Diseño de las páginas |
| PhpSpreadsheet | 5 | Lectura y creación de archivos Excel |
| SQLite | 3 | Base de datos (también hay un `.sql` para MySQL) |

No se necesita Node.js ni `npm`: los estilos se cargan desde internet.

## Requisitos

1. **PHP 8.2 o superior.** En Windows lo más simple es instalar [XAMPP](https://www.apachefriends.org/) y agregar `C:\xampp\php` a la variable de entorno `PATH`, para poder usar el comando `php` en la terminal.
2. **[Composer](https://getcomposer.org/)**, para instalar las dependencias de PHP.
3. **[Git](https://git-scm.com/)** o GitHub Desktop, para descargar el proyecto.
4. **Conexión a internet**, porque Tailwind CSS se carga desde internet.
5. **Extensiones de PHP activas.** En el archivo `php.ini` (en XAMPP está en `C:\xampp\php\php.ini`) hay que quitar el `;` del inicio de estas líneas, si lo tienen:

   ```ini
   extension=fileinfo
   extension=gd
   extension=mbstring
   extension=openssl
   extension=pdo_sqlite
   extension=sqlite3
   extension=zip
   ```

   Si se va a usar MySQL, también `extension=pdo_mysql`.

Para revisar que todo esté bien:

```powershell
php -v
composer -V
php -m
```

`php -v` debe mostrar la versión 8.2 o superior, y `php -m` debe listar las extensiones anteriores.

## Instalación

Los comandos están escritos para PowerShell en Windows. En Linux o macOS, las diferencias se indican en cada paso.

### 1. Descargar el proyecto

```powershell
git clone https://github.com/Benja2107/proyecto.git
cd proyecto
```

### 2. Instalar las dependencias

```powershell
composer install
```

Esto crea la carpeta `vendor` con Laravel, Livewire y PhpSpreadsheet.

### 3. Crear el archivo de configuración

```powershell
copy .env.example .env
php artisan key:generate
```

En Linux o macOS: `cp .env.example .env`.

El archivo `.env` tiene la configuración del equipo (base de datos, ubicación del Excel, etc.). **No se sube a GitHub**, por eso cada equipo crea el suyo a partir de `.env.example`. El comando `key:generate` crea la clave de seguridad de la aplicación.

### 4. Crear la base de datos

Por defecto el proyecto usa SQLite, que guarda la base de datos en un solo archivo y no necesita instalar nada más.

```powershell
New-Item database\database.sqlite
php artisan migrate
php artisan db:seed
```

En Linux o macOS: `touch database/database.sqlite`.

- `migrate` crea las tablas.
- `db:seed` crea dos cuentas de prueba (ver [Cuentas](#cuentas)).

### 5. Agregar el Excel del inventario

El Excel del inventario **no está en el repositorio**, porque es un archivo interno del pañol. Hay que pedírselo al encargado y copiarlo en:

```
storage/app/inventario.xlsx
```

Si el Excel está en otra carpeta, se puede indicar su ubicación en el `.env`, entre comillas si la ruta tiene espacios o ñ:

```env
INVENTARIO_EXCEL="C:\Users\usuario\Documents\Inventario.xlsx"
```

El Excel debe tener en la primera fila las columnas **Espacio Físico**, **Ítem Específico**, **Cantidad** y **SKU**. La columna **Fungible** es opcional. La letra del espacio físico (de la A a la H) define el área del insumo.

### 6. Cargar los insumos

```powershell
php artisan insumos:importar
```

El comando muestra cuántos insumos se crearon o actualizaron y qué filas se omitieron (por ejemplo, filas sin SKU o con SKU repetido).

## Ejecución

Se necesitan **dos terminales abiertas** en la carpeta del proyecto.

**Terminal 1**, el servidor:

```powershell
php artisan serve
```

Después se abre http://127.0.0.1:8000 en el navegador.

**Terminal 2**, la revisión automática del Excel cada 5 minutos:

```powershell
php artisan schedule:work
```

Si esta terminal se cierra, la página sigue funcionando, pero los cambios del Excel ya no se cargan solos. Si se cambia `INVENTARIO_EXCEL` en el `.env`, hay que cerrar y volver a abrir `schedule:work`.

## Cuentas

`php artisan db:seed` crea dos cuentas de prueba:

| Rol | RUT | Contraseña |
|---|---|---|
| Encargado | `11111111-1` | `11111111-1` |
| Docente | `22222222-2` | `22222222-2` |

Son solo para probar el sistema y no se deben usar en producción.

Para crear cuentas reales (el comando pide la contraseña dos veces, con un mínimo de 8 caracteres):

```powershell
php artisan usuarios:crear "Nombre Apellido" correo@ucsc.cl --rut=12345678-9 --rol=docente
```

El rol puede ser `docente` o `encargado`. Si el correo ya existe, se actualiza esa cuenta.

## Usar MySQL en vez de SQLite (opcional)

El archivo `database/panol_ucsc.sql` tiene la base de datos completa, con las tablas y los insumos, para MySQL o MariaDB (por ejemplo, el de XAMPP).

1. En phpMyAdmin, crear la base de datos `panol_ucsc` e importar el archivo `database/panol_ucsc.sql`.
2. En el `.env`, cambiar la conexión:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=panol_ucsc
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Limpiar la configuración guardada:

   ```powershell
   php artisan config:clear
   ```

Para generar de nuevo el `.sql` con los datos actuales: `php artisan bd:exportar-sql`.

## Puesta en producción

Para dejar el sistema en un servidor real, además de los pasos anteriores:

1. En el `.env`, cambiar `APP_ENV=production`, `APP_DEBUG=false` y `APP_URL` con la dirección del sitio.
2. Ejecutar `php artisan config:cache`, `php artisan route:cache` y `php artisan view:cache`.
3. Configurar el servidor web (por ejemplo, Apache) para que la raíz del sitio sea la carpeta `public`.
4. En vez de `schedule:work`, programar `php artisan schedule:run` para que se ejecute cada minuto: con el Programador de tareas en Windows o con `cron` en Linux.
5. Crear las cuentas reales con `usuarios:crear` y no usar las cuentas de prueba.

El detalle está en la Guía de instalación y despliegue del manual de ingeniería.

## Comandos útiles

| Comando | Para qué sirve |
|---|---|
| `php artisan serve` | Levanta el servidor en http://127.0.0.1:8000 |
| `php artisan schedule:work` | Deja corriendo la revisión del Excel cada 5 minutos |
| `php artisan insumos:importar` | Carga o actualiza los insumos desde el Excel |
| `php artisan insumos:importar --stock` | También reemplaza el stock de los insumos existentes con el del Excel |
| `php artisan usuarios:crear` | Crea o actualiza una cuenta de docente o encargado |
| `php artisan bd:exportar-sql` | Exporta la base de datos a `database/panol_ucsc.sql` |
| `php artisan config:clear` | Aplica los cambios hechos en el `.env` |

## Problemas comunes

| Problema | Solución |
|---|---|
| `php` no se reconoce como comando | Agregar `C:\xampp\php` a la variable de entorno `PATH` y abrir una terminal nueva. |
| `could not find driver` | Activar `extension=pdo_sqlite` (o `pdo_mysql`) en `php.ini`. |
| `Class "ZipArchive" not found` al importar el Excel | Activar `extension=zip` en `php.ini`. |
| `No application encryption key has been specified` | Ejecutar `php artisan key:generate`. |
| `Database file ... does not exist` | Crear el archivo `database\database.sqlite` (paso 4). |
| `No encontré el archivo` al importar | Revisar que esté en `storage/app/inventario.xlsx` o que la ruta de `INVENTARIO_EXCEL` sea correcta. |
| Cambié el `.env` y no pasa nada | Ejecutar `php artisan config:clear`. |
| La página se ve sin estilos | Revisar la conexión a internet. |
| Los insumos nuevos del Excel no aparecen | Revisar que `schedule:work` esté abierto y que la fila tenga SKU y nombre. El catálogo se actualiza cada 10 minutos, o al recargar la página. |

## Documentación

En la carpeta `docs/` están, en LaTeX:

- `manual-ingenieria/`: arquitectura, base de datos, requisitos, casos de uso e instalación.
- `manual-usuario/`: cómo usar el sistema, con capturas de pantalla.
- `informe/`: informe final de práctica.
