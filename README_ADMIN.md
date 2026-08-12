# Admin Dashboard - Caribe_travel

Esta rama añade un panel de administración básico protegido por roles (admin) para el proyecto Caribe_travel.

Archivos añadidos:
- db.php -> Conexión PDO (usa variables de entorno si es posible)
- auth_functions.php -> Helpers de sesión, roles y CSRF
- login.php / logout.php -> Autenticación
- admin/index.php -> Dashboard
- admin/users.php -> Listar / eliminar usuarios
- admin/content.php -> CRUD ejemplo para posts
- admin/db_tools.php -> Herramientas para crear/eliminar bases de datos (Peligro)
- sql/init.sql -> SQL de inicialización (usuarios y posts ejemplo)

Instrucciones rápidas:
1) Copia sql/init.sql y ejecútalo en MySQL para crear tablas base.
2) Genera un hash de contraseña para el admin con PHP:
   <?php echo password_hash('TuPassSeguro', PASSWORD_DEFAULT); ?>
   y pega el hash en la línea de INSERT dentro de init.sql, o crea el usuario manualmente.
3) Configura variables de entorno DB_HOST, DB_NAME, DB_USER, DB_PASS o edita db.php con tus credenciales.
4) Accede a /login.php y entra con el usuario admin.

Seguridad:
- Forzar HTTPS
- No usar credenciales root en la app
- Proteger admin/db_tools.php o deshabilitarlo si no lo necesitas
- Usar permisos mínimos para el usuario de la base de datos

Si quieres, adapto las rutas y estilos a la estructura actual del proyecto, o hago un PR directo contra la rama principal si me concedes permisos.
