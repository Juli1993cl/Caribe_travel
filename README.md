# Caribe Travel - Versión PHP & MySQL

Este directorio contiene una versión **100% equivalente y completamente funcional** de la aplicación Caribe Travel, construida exclusivamente utilizando **PHP nativo (PDO)**, **MySQL** y estilos impecables de **Tailwind CSS**.

---

## 🌟 Características Clave Replicadas
1. **Catálogo de 9 Destinos**: Incluye todos los lugares exóticos (Cartagena, Tayrona, Cabo de la Vela, San Andrés, Palomino, Capurganá, Mompox, Rincón del Mar, Coveñas) cargados directamente desde la base de datos MySQL.
2. **Detección de Moneda y Conversión (COP / USD)**: 
   - Detecta de forma inteligente la ubicación del usuario (usando sus cabeceras de lenguaje del navegador y husos horarios) para presentar las tarifas en Pesos Colombianos (COP) o Dólares Americanos (USD).
   - Incluye selectores de palanca manual en el encabezado persistidos mediante sesiones y cookies de 30 días.
3. **Calculadora Interactiva de Presupuestos**:
   - Selector interactivo de categoría de hospedaje (Económico, Estándar, Premium).
   - Deslizadores en tiempo real para Noches (1-14) y Viajeros (1-10) con cálculos dinámicos de habitaciones necesarias y desglose en la divisa seleccionada.
4. **Buzón de Consultas en Vivo**:
   - Los usuarios registrados pueden enviar preguntas de forma directa sobre cada destino.
   - Los mensajes se guardan en la base de datos MySQL vinculados al usuario y destino correspondientes.
5. **Panel de Administración Completo**:
   - **Edición de Tarifas**: El administrador puede editar en cualquier momento los costos diarios de alimentación, actividades y las tres categorías de hospedaje de cualquier destino, actualizándose instantáneamente.
   - **Respuestas en Tiempo Real**: Bandeja de entrada de consultas con interfaz interactiva para enviar respuestas inmediatas a los buzones de los usuarios.

---

## 🛠️ Instrucciones de Instalación y Uso

### 1. Requisitos Previos
- Servidor web con soporte para **PHP 7.4 o superior** (XAMPP, MAMP, Laragon, WampServer o PHP nativo).
- Servidor de base de datos **MySQL 5.7 o superior** (o MariaDB).

### 2. Configurar la Base de Datos
1. Inicie su servidor MySQL (ej. a través del panel de XAMPP).
2. Abra su gestor de bases de datos preferido (phpMyAdmin, TablePlus, DBeaver) o la terminal de comandos.
3. Cree una nueva base de datos llamada `caribe_travel`:
   ```sql
   CREATE DATABASE caribe_travel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
4. Importe el archivo `database.sql` adjunto en esta carpeta:
   - **Desde la consola de comandos**:
     ```bash
     mysql -u tu_usuario -p caribe_travel < database.sql
     ```
   - **Desde phpMyAdmin**: Seleccione la base de datos `caribe_travel`, haga clic en la pestaña **Importar (Import)**, seleccione `database.sql` y presione **Continuar**.

### 3. Ajustar las Credenciales de Conexión
Abra el archivo `config.php` y configure los datos correspondientes a su servidor MySQL:
```php
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'caribe_travel');
define('DB_USER', 'root'); // Nombre de usuario de su base de datos
define('DB_PASS', '');     // Contraseña de su base de datos
```

### 4. Lanzar la Aplicación
- **Usando el servidor incorporado de PHP**:
  Navegue en su terminal hasta esta carpeta (`/php-caribe/`) y ejecute:
  ```bash
  php -S localhost:8000
  ```
  Abra su navegador web e ingrese a `http://localhost:8000`.

- **Usando XAMPP / MAMP / Laragon**:
  Mueva la carpeta entera `php-caribe` dentro del directorio público de su servidor (usualmente `htdocs` o `www`) y acceda mediante la URL local `http://localhost/php-caribe`.

---

## 🔐 Cuentas de Acceso Preconfiguradas para Pruebas

Para facilitar la evaluación de roles y funcionalidades, la base de datos se inicializa con los siguientes usuarios de prueba:

### 👤 Rol: Viajero Estándar
- **Correo Electrónico**: `user@caribe.com`
- **Contraseña**: `123456`
- **Funciones**: Explorar el catálogo, usar la calculadora de presupuesto, enviar consultas personalizadas al administrador sobre destinos y ver el buzón de respuestas.

### 🔑 Rol: Administrador de la Plataforma
- **Correo Electrónico**: `admin@caribe.com`
- **Contraseña**: `admin123`
- **Funciones**: Todas las de usuario estándar, más el acceso al panel administrativo donde puede:
  1. Modificar los precios de todos los rubros de cualquier destino.
  2. Leer las consultas enviadas por todos los usuarios y responderlas directamente.
