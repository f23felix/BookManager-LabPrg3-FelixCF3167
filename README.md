# BookManager — Proyecto final INF5170

Aplicación de gestión de tiendas y títulos hecha en PHP 8, MySQL, PDO y Bootstrap 5. La estructura separa conexión, modelos, vistas y elementos compartidos. El SQL original del curso está en `database/Base Datos Libreria.sql`; `database/.htaccess` impide servir esa carpeta como descarga desde Apache.

## Requisitos

- PHP 8.x con extensión `pdo_mysql` (si `mbstring` está activa se usa para el límite de caracteres; sin ella, funciona con `substr`).
- MySQL o MariaDB.
- Servidor local Apache (por ejemplo, XAMPP) o el servidor PHP integrado para desarrollo.
- Conexión a Internet para descargar Bootstrap e íconos desde CDN.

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


