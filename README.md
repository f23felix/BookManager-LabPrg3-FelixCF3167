# BookManager — Proyecto final INF5170

Aplicación de gestión de tiendas y títulos hecha en PHP 8, MySQL, PDO y Bootstrap 5. La estructura separa conexión, modelos, vistas y elementos compartidos. El SQL original del curso está en `database/Base Datos Libreria.sql`; `database/.htaccess` impide servir esa carpeta como descarga desde Apache.

## Requisitos

- PHP 8.x con extensión `pdo_mysql` (si `mbstring` está activa se usa para el límite de caracteres; sin ella, funciona con `substr`).
- MySQL o MariaDB.
- Servidor local Apache (por ejemplo, XAMPP) o el servidor PHP integrado para desarrollo.
- Conexión a Internet para descargar Bootstrap e íconos desde CDN.

## Preparación local con XAMPP

1. Instala XAMPP y abre el panel de control. Inicia Apache; inicia el MySQL de XAMPP solo si no tienes otro servidor MySQL activo. Si ya usas el MySQL instalado, asegúrate de que PHP y ese servidor apunten al mismo puerto y base.
2. Abre `http://localhost/phpmyadmin` y crea una base llamada `dblibreria` con cotejamiento `latin1_swedish_ci` (el archivo proporcionado usa `latin1`).
3. Selecciona `dblibreria` → **Importar** → elige `database/Base Datos Libreria.sql` → **Importar**. Deben aparecer tablas como `tiendas`, `titulos` y `publicadores`.
4. Crea `C:\xampp\htdocs\BookManager` y extrae dentro el contenido de `BookManager.zip` (debe quedar `C:\xampp\htdocs\BookManager\index.php`).
5. Si MySQL local no usa `root` sin contraseña, copia `config/database.local.example.php` como `config/database.local.php` y actualiza las credenciales. Ese archivo está excluido de Git.
6. Abre `http://localhost/BookManager/`. En este equipo no se encontró `php` en el PATH, así que XAMPP es el camino local más sencillo para disponer de PHP y Apache.

Si ya tienes PHP en el PATH y MySQL instalado, puedes importar con `mysql -u root -p dblibreria < "database/Base Datos Libreria.sql"` y ejecutar `php -S localhost:8000 -t .` desde la carpeta del proyecto. Luego visita `http://localhost:8000`.

## Funciones implementadas

- Dashboard con conteo de tiendas, títulos y editoriales y últimos títulos.
- CRUD completo de tiendas: listado, alta, edición y eliminación con confirmación.
- CRUD completo de títulos: listado, alta, edición y eliminación con confirmación.
- El selector de editorial consulta `publicadores` desde el modelo `Titulo`.
- Consultas con variables usan PDO y sentencias preparadas. Formularios incluyen token CSRF, validación de campos y escape HTML.
- Estilos adaptables tipo dashboard basados en Bootstrap 5.

Los campos respetan la estructura recibida: `tiendas.id_tienda` admite 4 caracteres; `titulos.id_titulo`, 6; `titulos.precio` no puede ser negativo. IDs de tienda y título se escriben manualmente porque el esquema original no usa autoincremento.

## Publicación en InfinityFree

> La publicación requiere que el estudiante cree su cuenta/subdominio y tenga sus credenciales de hosting. No pongas credenciales en el repositorio.

1. Crea la cuenta y el subdominio gratuito desde InfinityFree. Desde el panel, crea una base MySQL y guarda de forma privada el host, el nombre completo de la base, usuario y contraseña. InfinityFree informa actualmente PHP 8.4 en su alojamiento gratuito; verifica la versión de tu cuenta antes de publicar.
2. Abre phpMyAdmin desde el panel del hosting. Selecciona la base remota e importa `database/Base Datos Libreria.sql`.
3. En tu computadora, crea `config/database.local.php` (o edítalo si ya existe) con credenciales remotas:

```php
<?php
return [
    'host' => 'sqlXXX.infinityfree.com',
    'name' => 'prefijo_dblibreria',
    'user' => 'prefijo_usuario',
    'pass' => 'CONTRASENA_REMOTA',
    'charset' => 'latin1',
];
```

4. Extrae el ZIP en tu computadora y sube su contenido (carpetas `assets`, `config`, `models`, `views`, `includes` y `index.php`) directamente a `htdocs`. El alojamiento gratuito no ofrece acceso SSH/Git, así que la subida se hace desde el administrador de archivos o un cliente FTP. No subas la copia del dump SQL ni `config/database.local.php` a GitHub. Para poner las credenciales en el sitio, crea `htdocs/config/database.local.php` directamente en el administrador de archivos y confirma que `.gitignore` no lo haya enviado al repositorio.
5. Usa GitHub para subir el código fuente sin credenciales ni dump de datos. Desde la carpeta del proyecto:

```bash
git init
git add .
git commit -m "Proyecto final BookManager"
git branch -M main
git remote add origin https://github.com/USUARIO/REPOSITORIO.git
git push -u origin main
```

6. Abre la URL pública y prueba listar, crear, editar y eliminar al menos un registro de cada módulo. Luego elimina los registros de prueba si deseas conservar los datos originales.
7. Toma las capturas que pide el profesor: panel de InfinityFree (oculta datos sensibles), URL pública funcionando y pantallas de las operaciones. Añade la explicación de la arquitectura POO y exporta el documento de 2–3 páginas a PDF.

## Seguridad antes de publicar

- `config/database.local.php` y los SQL están excluidos de Git.
- No compartas una captura que muestre contraseñas, tokens o credenciales MySQL.
- Después de importar la base, verifica que el hosting acepte la codificación `latin1` y que existan `tiendas`, `titulos` y `publicadores`.
- No pongas `display_errors` activo en producción. Si ocurre un error de conexión, revisa las credenciales en privado.

## Recursos del profesor

- [Video 1](https://www.youtube.com/watch?v=xmYta5-bUqQ&t=10s)
- [Video 2](https://www.youtube.com/watch?v=7DEpxuWL83w&t=1s)
