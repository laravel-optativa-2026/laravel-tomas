# Tema 04: Migraciones y Modelos en Laravel

| | |
|---|---|
| **Fecha de inicio** | 09/12/2026 |
| **Fecha de fin** | 09/12/2026 |
| **Tiempo dedicado** | 4 horas |
| **Rama de Git** | `tema04` |

---

## 1. 🎯 Objetivo del tema

Gestionar la estructura de la base de datos de forma versionada mediante **migraciones** en Laravel y vincular las tablas con **modelos Eloquent** (`Note` y `Employee`), aplicando claves primarias personalizadas no autoincrementales y propiedades de asignación masiva.

---

## 2. 🛠️ Desarrollo paso a paso

### 2.1 Configuración de conexión y migraciones iniciales

Configuramos la conexión MySQL en `src/.env` apuntando al servicio `mysql` de Docker y creamos la base de datos `laravel` con cotejamiento `utf8mb4` para lanzar las migraciones por defecto.

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=alumno
DB_PASSWORD=alumno
```

```sql
CREATE DATABASE `laravel` DEFAULT CHARACTER SET = 'utf8mb4';
```

```bash
docker compose exec php bash
php artisan migrate
```

### 2.2 Migración inicial de `employees`

Creamos la migración `create_employees_table` y definimos los campos en `database/migrations/` con `emp_id` como clave primaria entera no autoincremental.

```bash
php artisan make:migration create_employees_table
```

```php
// database/migrations/YYYY_MM_DD_HHMMSS_create_employees_table.php
public function up(): void
{
    Schema::create('employees', function (Blueprint $table) {
        $table->integer('emp_id')->primary();
        $table->string('emp_firstname', 100)->notNullable();
        $table->string('emp_lastname', 100)->notNullable();
        $table->date('emp_birth_date')->notNullable();
        $table->date('emp_hire_date')->notNullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('employees');
}
```

### 2.3 Segunda migración: añadir `salary` sin perder datos

Para alterar la tabla existente respetando el historial de migraciones, generamos `add_salary_to_employees_table` y ubicamos el campo `salary` después de `emp_hire_date`.

```bash
php artisan make:migration add_salary_to_employees_table
```

```php
// database/migrations/YYYY_MM_DD_HHMMSS_add_salary_to_employees_table.php
public function up(): void
{
    Schema::table('employees', function (Blueprint $table) {
        $table->float('salary')->notNullable()->after('emp_hire_date');
    });
}

public function down(): void
{
    Schema::table('employees', function (Blueprint $table) {
        $table->dropColumn('salary');
    });
}
```

```bash
php artisan migrate
```

![Migraciones ejecutadas y estructura de employees](img/tema04/01-migraciones-tabla-employees.png)

### 2.4 Configuración del modelo `Employee` y prueba Eloquent

Generamos el modelo `Employee` en `app/Models/Employee.php` y configuramos sus propiedades para adaptar Eloquent a una tabla con clave primaria personalizada (`emp_id`) sin autoincremento.

```bash
php artisan make:model Employee
```

```php
// app/Models/Employee.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'emp_id';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'emp_id',
        'emp_firstname',
        'emp_lastname',
        'emp_birth_date',
        'emp_hire_date',
        'salary',
    ];
}
```

Añadimos una ruta temporal `/crear-empleado` en `routes/web.php` para verificar la inserción mediante Eloquent:

```php
// routes/web.php
use App\Models\Employee;

Route::get('/crear-empleado', function () {
    $employee = new Employee();
    $employee->emp_id = 1001;
    $employee->emp_firstname = 'Carlos';
    $employee->emp_lastname = 'Pérez';
    $employee->emp_birth_date = '1995-05-15';
    $employee->emp_hire_date = '2024-09-01';
    $employee->salary = 2450.50;
    $employee->save();

    return 'Empleado creado correctamente';
});
```

---

## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|---------|----------------|
| `php artisan migrate` | Ejecuta todas las migraciones pendientes y las registra en la tabla `migrations`. |
| `php artisan migrate:status` | Muestra qué migraciones están aplicadas (`Ran`) y cuáles pendientes (`Pending`). |
| `php artisan migrate:rollback` | Revierte el último lote (`batch`) de migraciones ejecutando su método `down()`. |
| `php artisan make:migration <nombre>` | Crea un nuevo archivo de migración con marca de tiempo en `database/migrations/`. |
| `php artisan make:model <Nombre>` | Genera una clase de modelo Eloquent en `app/Models/`. |

---

## 4. 🐞 Problemas encontrados y soluciones

### Problema 1: Error `cp: .env: No such file or directory` y `no configuration file provided`

**Qué estaba haciendo:** Intentando copiar `.env` y ejecutar `docker compose` desde la carpeta raíz del repositorio.

**Error:**

```text
cp: .env: No such file or directory
no configuration file provided: not found
```

**Causa:** El archivo `docker-compose.yml` se encuentra dentro de `proyecto/`, mientras que el proyecto Laravel y su `.env` están alojados en la subcarpeta `proyecto/src/`.

**Solución:**

```bash
cd proyecto/src
cp .env.example .env
cd ..
docker compose exec php bash
```

**Fuente:** [Documentación oficial de Docker Compose - CLI](https://docs.docker.com/compose/reference/)

### Problema 2: Error al conectar el gestor de base de datos en el puerto `3306`

**Qué estaba haciendo:** Probando la conexión desde el equipo anfitrión hacia el contenedor MySQL de Docker en el puerto `3306`.

**Error:**

```text
Error al probar conexión en puerto 3306 (conflicto con servicio local MariaDB).
```

**Causa:** El puerto `3306` local estaba ocupado por otra instancia de MariaDB, mientras que el contenedor Docker (`proyecto-mysql-1`) publica el servicio en el puerto externo `3311`.

**Solución:** Configurar el cliente SQL externo en `127.0.0.1` y puerto `3311`, manteniendo `DB_HOST=mysql` y `DB_PORT=3306` en `src/.env` para la comunicación interna de Docker.

**Fuente:** [Documentación oficial de Laravel - Database Configuration](https://laravel.com/docs/12.x/database#configuration)

---

## 5. ✅ Resultado final

![Estado de migraciones y columnas de la tabla employees](img/tema04/98-resultado-estructura-employees.png)

![Registro de prueba insertado en employees desde Eloquent](img/tema04/99-resultado-registro-empleado.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** A versionar cambios en la base de datos mediante migraciones (`up()` y `down()`), alterar tablas existentes sin perder registros y configurar modelos Eloquent cuando la clave primaria no sigue la convención `id` autoincremental.
- **Qué me ha costado más:** Diferenciar el puerto interno de Docker (`3306` en `.env`) del puerto mapeado hacia el host (`3311` en el cliente SQL) y ubicar correctamente las rutas de `src/` frente a `proyecto/`.
- **Qué haría diferente / dudas pendientes:** Utilizar `php artisan make:model Nombre -m` cuando se creen entidades desde cero para generar modelo y migración en un solo paso.
