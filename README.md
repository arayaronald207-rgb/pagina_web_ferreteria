# El Cruce Digital

Sistema web de catálogo y solicitudes de proforma para **Ferretería El Cruce** (Mollejones de Platanares, Pérez Zeledón, Costa Rica).

Proyecto final del curso ISB-32 Programación Avanzada, Facultad de Ingenierías, Universidad Internacional San Isidro Labrador.

Profesor: MSc. Jeison Eduardo Mena Marín.

Autor: Ronald Mauricio Araya Oviedo.

## Qué hace

**Área pública**

- Catálogo por categorías con búsqueda por nombre, código o descripción.
- Detalle de cada producto y consulta por WhatsApp.
- Lista «Mi solicitud» y formulario para pedir una proforma.
- No muestra precios ni existencias y no procesa pagos.

**Panel administrativo**

- Resumen con productos, categorías y solicitudes pendientes.
- Productos: registro, edición, publicación, fotografías, importación desde Excel y acciones masivas (estas últimas, solo para el administrador).
- Categorías, que se pueden mostrar u ocultar en el catálogo.
- Solicitudes con sus estados: Pendiente, En proceso, Atendida y Cancelada.
- Usuarios con rol de administrador o empleado. Solo el administrador gestiona las cuentas.

## Tecnologías

PHP, MariaDB, HTML, CSS, JavaScript y Bootstrap 5.3.9, sobre XAMPP.

## Requisitos

- XAMPP con PHP 8.2 y MariaDB 10.4. El proyecto se desarrolló con PHP 8.2.12 y MariaDB 10.4.32.
- Un navegador actualizado (Chrome, Edge o Firefox).
- Para las pruebas de navegador (opcional): Python 3, Playwright y Google Chrome.

El sistema usa `pdo_mysql`, `mbstring`, `fileinfo` y `pdo_sqlite`, que normalmente vienen activas en XAMPP. Para comprobarlas, ejecuta `C:\xampp\php\php.exe -m`. Si falta alguna, quita el punto y coma del inicio de su línea en `C:\xampp\php\php.ini` y reinicia Apache.

## Instalación

`C:\xampp` es la ruta habitual. Si XAMPP está en otra carpeta, usa esa ruta en los pasos y comandos.

1. Instala XAMPP e inicia **Apache** y **MySQL** desde su panel de control.
2. Si descargas el proyecto desde GitHub con **Code → Download ZIP**, la carpeta se llama `pagina_web_ferreteria-main`: cámbiale el nombre a `pagina_web_ferreteria`.
3. Copia la carpeta del proyecto en `C:\xampp\htdocs\pagina_web_ferreteria`.
4. Abre `http://localhost/phpmyadmin`. Sin seleccionar ninguna base, entra en **Importar** y elige `base_datos/instalacion.sql`. Se crea la base `ferreteria_el_cruce` con datos de demostración.
5. Copia `.env.example` con el nombre `.env`, en la misma carpeta, y revisa la conexión como se explica abajo.
6. Abre `http://localhost/pagina_web_ferreteria/public/`.

Para instalar solo se usa `base_datos/instalacion.sql`. Los archivos de `base_datos/migraciones/` son el historial del desarrollo y no hay que ejecutarlos.

Si ya importaste el archivo antes, elimina la base ferreteria_el_cruce en phpMyAdmin y vuelve a importarlo. 

phpMyAdmin puede mostrar avisos «#1046 Base de datos no seleccionada» debajo de cada consulta. Si arriba dice «Importación ejecutada exitosamente», la base se creó bien.

Apache debe poder escribir en la carpeta `almacenamiento/`. Sus subcarpetas se crean solas.

### Configuración

El archivo `.env` queda así en una instalación nueva de XAMPP:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ferreteria_el_cruce
DB_USERNAME=root
DB_PASSWORD=
```

Las seis variables son obligatorias. Si tu MySQL usa otro puerto, usuario o contraseña, cambia esos valores. Las variables `APP_` del archivo de ejemplo se pueden dejar como están.

El usuario `root` sin contraseña es solo para la instalación local: cámbialo antes de publicar el sitio.

## Cuentas de demostración

Son solo para probar el sistema en tu computadora. Cámbialas antes de publicar el sitio.

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `administrador@demo.test` | `5NVU2tqYtS42XDxS` |
| Empleado | `empleado@demo.test` | `6GghcERYeVJB7RbP` |

El panel se abre desde «Acceso al personal», al final de las páginas públicas.

## Datos de demostración

- 9 categorías: 7 visibles y 2 ocultas.
- 91 productos: 90 publicados y 1 oculto. Los códigos son de demostración.
- 3 solicitudes ficticias en distintos estados.

Los productos no incluyen fotografías. Puedes agregar una desde el panel: **Productos → Editar → Fotografía**. Se aceptan JPG, PNG y WebP de hasta 5 MB.

## Pruebas (opcional)

Ejecútalas desde la carpeta principal del proyecto. Las que terminan en `_sin_mysql.php` no necesitan la base de datos; las de navegador usan Python, Playwright y Google Chrome:

```text
C:\xampp\php\php.exe pruebas\probar_filtros_catalogo_sin_mysql.php
python -m venv tmp\venv-pruebas
tmp\venv-pruebas\Scripts\python.exe -m pip install playwright
tmp\venv-pruebas\Scripts\python.exe pruebas\probar_interfaz.py
```

- Las pruebas de navegador buscan PHP en `CRUCE_PHP`, el PATH, `C:\xampp` y `C:\xampp2`. `CRUCE_EXCEL` es opcional para `probar_importador.py`.
- `pruebas/medir_rendimiento.py` mide el tiempo de carga de las páginas públicas (RNF005).

## Estructura

```text
pagina_web_ferreteria/
├── almacenamiento/        # Fotografías, importaciones y registros (privado)
├── app/
│   ├── Servicios/         # Lógica del sistema
│   └── Vistas/            # Plantillas y vistas del panel
├── base_datos/
│   ├── instalacion.sql    # Base completa con datos de demostración
│   └── migraciones/       # Historial del desarrollo
├── config/
│   └── conexion.php       # Conexión con la base de datos
├── pruebas/               # Pruebas automáticas
├── public/                # Páginas del sitio y del panel
│   └── assets/            # Estilos, JavaScript, imágenes y bibliotecas
├── .env.example           # Configuración de ejemplo
└── README.md
```

## Créditos

- Bootstrap 5.3.9 (licencia MIT), incluido de forma local. La licencia está en `public/assets/vendor/bootstrap/LICENSE`.
- Bootstrap Icons (licencia MIT). La licencia está en `public/assets/vendor/bootstrap-icons/LICENSE`.
- Los nombres de marcas que aparecen en el sitio pertenecen a sus dueños y se usan solo para indicar qué productos vende la ferretería.
