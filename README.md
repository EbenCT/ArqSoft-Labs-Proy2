# Sistema de Gestión de Salas de Cómputo

### Arquitectura del Software – INF552 SA
**Patrón:** MVC (Model – View – Controller) en PHP nativo  
**Lenguaje:** PHP 100% nativo — sin frameworks  
**Base de datos:** MySQL 8.0

---

## Requisitos Previos

- **PHP** 8.0 o superior
- **MySQL** 8.0 (incluido en XAMPP, WAMP, Laragon, o instalado de forma independiente)

---

## Pasos para Ejecutar el Proyecto

### Paso 1 — Crear la base de datos

Abre tu gestor de MySQL (phpMyAdmin, MySQL Workbench, o la terminal de MySQL) y ejecuta el contenido del archivo `salas_computo_db.sql`.

**Opción A — Desde phpMyAdmin:**

1. Abre phpMyAdmin (generalmente en `http://localhost/phpmyadmin`)
2. Haz clic en la pestaña **Importar**
3. Selecciona el archivo `salas_computo_db.sql`
4. Haz clic en **Ejecutar**

**Opción B — Desde la terminal de MySQL:**

```bash
mysql -u root -p < salas_computo_db.sql
```

Esto creará la base de datos `salas_computo_db` con sus 5 tablas y datos de ejemplo.

---

### Paso 2 — Configurar la conexión a la base de datos

Abre el archivo `config/Conexion.php` y verifica que las credenciales coincidan con tu instalación de MySQL:

```php
$this->conexion = new PDO($dsn, 'root', '', $options);
```

| Parámetro | Valor por defecto |
|-----------|-------------------|
| Host      | localhost |
| Base de datos | salas_computo_db |
| Usuario   | root |
| Contraseña | *(vacía por defecto en XAMPP/WAMP)* |
| Puerto    | 3306 |

> **Nota:** Si tu MySQL tiene contraseña, cámbiala en el segundo parámetro del `new PDO(...)`.

---

### Paso 3 — Iniciar el servidor PHP

Abre una terminal en la carpeta raíz del proyecto (`salas-computo/`) y ejecuta:

```bash
php -S localhost:8000
```

> **Alternativa:** Si usas XAMPP o WAMP, puedes copiar la carpeta `salas-computo/` dentro de `htdocs/` (XAMPP) o `www/` (WAMP) y acceder desde `http://localhost/salas-computo/`.

---

### Paso 4 — Abrir en el navegador

Ingresa a la siguiente URL:

```
http://localhost:8000/index.php
```

¡Listo! El sistema cargará por defecto el módulo de **Laboratorios**.

---

## Opción Alternativa — Usar Docker para MySQL

Si prefieres no instalar MySQL localmente, puedes levantar un contenedor con Docker:

**1. Crear el contenedor:**

```bash
docker run --name salas_computo_db -e MYSQL_ROOT_PASSWORD=root -e MYSQL_DATABASE=salas_computo_db -p 3306:3306 -d mysql:8.0
```

**2. Esperar ~20 segundos e importar la base de datos:**

```bash
docker cp salas_computo_db.sql salas_computo_db:/tmp/salas_computo_db.sql
docker exec salas_computo_db mysql -uroot -proot --default-character-set=utf8mb4 salas_computo_db -e "source /tmp/salas_computo_db.sql"
```

**3. Cambiar la contraseña en `config/Conexion.php`:**

```php
// Cambiar de:
$this->conexion = new PDO($dsn, 'root', '', $options);
// A:
$this->conexion = new PDO($dsn, 'root', 'root', $options);
```

**Comandos útiles de Docker:**

| Acción | Comando |
|--------|---------|
| Detener el contenedor | `docker stop salas_computo_db` |
| Iniciar el contenedor | `docker start salas_computo_db` |
| Eliminar el contenedor | `docker rm -f salas_computo_db` |

---

## Navegación del Sistema

El sistema cuenta con 5 módulos accesibles desde la barra de navegación:

| Módulo | URL |
|--------|-----|
| Laboratorios | `index.php?modulo=laboratorio&accion=index` |
| Docentes | `index.php?modulo=docente&accion=index` |
| Tipo Reserva | `index.php?modulo=tipo_reserva&accion=index` |
| Mantenimientos | `index.php?modulo=mantenimiento&accion=index` |
| Reservas | `index.php?modulo=reserva&accion=index` |

Cada módulo permite **Crear**, **Editar** y **Eliminar** registros.

---

## Estructura del Proyecto

```
salas-computo/
├── config/
│   └── Conexion.php            ← Clase de conexión PDO
├── models/
│   ├── MLaboratorio.php
│   ├── MDocente.php
│   ├── MTipoReserva.php
│   ├── MMantenimiento.php
│   └── MReserva.php
├── controllers/
│   ├── CLaboratorio.php
│   ├── CDocente.php
│   ├── CTipoReserva.php
│   ├── CMantenimiento.php
│   └── CReserva.php
├── views/
│   ├── laboratorio/
│   │   └── index.php
│   ├── docente/
│   │   └── index.php
│   ├── tipo_reserva/
│   │   └── index.php
│   ├── mantenimiento/
│   │   └── index.php
│   └── reserva/
│       └── index.php
├── index.php                   ← Router principal
├── style.css                   ← Estilos CSS
├── salas_computo_db.sql        ← Script de base de datos
└── README.md                   ← Este archivo
```

---

*Universidad Autónoma Gabriel René Moreno — Facultad de Ingeniería en Ciencias de la Computación y Telecomunicaciones*
