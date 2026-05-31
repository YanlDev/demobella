# Plan del Sistema — Academia "Demo Estética"

> **Versión**: 2.0 (Revisada)
> **Fecha**: Mayo 2026
> **Stack**: Laravel 13 + Inertia.js v3 + React 19 + Tailwind CSS 4
> **Objetivo**: Sistema web para gestión integral de una academia de belleza (cursos presenciales, control académico, certificación y landing público).

---

> ### ⚠️ Cambios respecto a v1.0
>
> Esta versión corrige cuatro grietas arquitectónicas detectadas en el plan original antes de iniciar la codificación:
>
> 1. **Rúbricas mutables vs. notas históricas** — rediseño completo del sistema de rúbricas con "snapshot" al evaluar.
> 2. **Restricción única de asistencia docente** — vinculada a sesión de clase, no a fecha.
> 3. **Control de cupos bajo concurrencia** — bloqueo a nivel de base de datos.
> 4. **Autoría de rúbricas** — soporte para rúbricas propuestas por el docente o por la academia.

---

## 1. Stack Tecnológico

### Backend

| Componente | Tecnología | Versión |
|------------|-----------|---------|
| Framework | Laravel | 13.x |
| Lenguaje | PHP | 8.5 |
| Autenticación | Laravel Fortify | 1.37+ |
| Roles/Permisos | Spatie/laravel-permission | ^6 |
| Base de datos | SQLite (dev) / PostgreSQL (prod) | 3 / 17 |
| PDF | barryvdh/laravel-dompdf | ^3 |
| QR | simplesoftwareio/simple-qrcode | ^4 |
| Testing | Pest | 4.x |
| Linting | Laravel Pint | 1.x |

### Frontend

| Componente | Tecnología | Versión |
|------------|-----------|---------|
| SPA | Inertia.js | 3.x |
| UI | React | 19.x |
| CSS | Tailwind CSS | 4.x |
| Iconos | Lucide React | latest |
| Componentes | Radix UI, Headless UI | latest |
| Toast | Sonner | latest |
| Tipado rutas | Laravel Wayfinder | 0.1.x |
| Bundler | Vite | 8.x |

### Herramientas de Desarrollo

| Herramienta | Uso |
|-------------|-----|
| Laravel Boost (MCP) | database-schema, database-query, search-docs, browser-logs |
| Laravel Pail | Visor de logs en terminal |
| Laravel Sail | Entorno Docker (opcional) |

---

## 2. Arquitectura de la Aplicación

### 2.1 Principio Rector

> "La academia ejecuta programas de formación por grupos, con seguimiento académico y certificación."

- **Curso ≠ Grupo**. Un curso (ej: Barbería Profesional) puede tener múltiples grupos (Marzo Mañana, Marzo Noche, Abril Intensivo).
- **El grupo es la unidad operativa**: tiene docente, horario, aula, estudiantes matriculados, sesiones, asistencia y evaluaciones.

### 2.2 Estructura de Directorios

```
app/
├── Actions/Fortify/          # (existente) Auth actions
├── Enums/                    # Roles, EstadoGrupo, MetodoPago, etc.
├── Http/
│   ├── Controllers/
│   │   ├── Admin/            # CRUD cursos, grupos, docentes, estudiantes
│   │   ├── Academic/         # Sesiones, asistencia, evaluaciones
│   │   ├── Certificate/      # Emisión y verificación
│   │   └── Settings/         # (existente) Profile, Security
│   ├── Middleware/
│   │   └── RoleMiddleware.php
│   └── Requests/             # Form Requests por entidad
├── Models/                   # Todos los modelos de negocio
├── Policies/                 # Authorization por modelo
├── Services/                 # Lógica de negocio compleja
│   ├── GradeCalculator.php   # Cálculo de promedios (usa snapshot)
│   ├── BalanceCalculator.php # Saldo pendiente matrícula
│   ├── ProgressTracker.php   # % avance del grupo
│   └── EnrollmentService.php # Matrícula con control de cupos (NUEVO)
└── Providers/
    └── AppServiceProvider.php

resources/js/
├── pages/
│   ├── admin/
│   │   ├── cursos/
│   │   ├── grupos/
│   │   ├── docentes/
│   │   ├── estudiantes/
│   │   ├── matriculas/
│   │   └── pagos/
│   ├── academic/
│   │   ├── sesiones/
│   │   ├── asistencia/
│   │   ├── rubricas/
│   │   └── evaluaciones/
│   ├── certificates/
│   ├── dashboard/
│   └── public/
│       └── verificar/
├── components/
├── layouts/
│   ├── AppLayout.tsx
│   └── AuthLayout.tsx
└── types/

database/
├── migrations/
├── factories/
└── seeders/
    └── DatabaseSeeder.php

tests/
├── Feature/
│   ├── Admin/
│   ├── Academic/
│   └── Certificate/
└── Unit/
    └── Services/
```

### 2.3 Convenciones de Código

- **PHP**: PHP 8.5 con constructor property promotion, return types, enum types para constantes
- **Nombres**: `isRegisteredForCourse()`, no `registered()` — descriptivos
- **Controladores**: Un controlador por entidad, acciones RESTful estándar
- **Servicios**: Clases en `app/Services/` para lógica de negocio reutilizable
- **Form Requests**: Validación en clases dedicadas, no en controladores
- **Policies**: Una policy por modelo para autorización granular
- **TypeScript**: Interfaces por modelo en `resources/js/types/`, funciones tipadas vía Wayfinder
- **React**: Componentes funcionales con hooks, un componente por archivo

---

## 3. Roles del Sistema

| Rol | Descripción | Permisos clave |
|-----|-------------|----------------|
| `admin` | Dueña/administradora | Todo |
| `docente` | Profesor/a | Ver sus grupos, pasar asistencia, proponer/usar rúbricas, poner notas |
| `recepcionista` | Personal de recepción | Gestionar matrículas, pagos, asistencia docentes |

> **Decisión**: Los estudiantes NO acceden al sistema. Solo personal interno.

---

## 4. Modelo Entidad-Relación (ERD)

### 4.1 Tabla: `roles` y `permissions` (Spatie)

Maneja Spatie automáticamente.

### 4.2 Tabla: `docentes`

| Columna | Tipo | Descripción |
|---------|------|-------------|
| id | bigint PK | |
| user_id | FK → users | Usuario asociado (para login) |
| especialidad | string(100) | Ej: "Colorimetría", "Barbería" |
| bio | text nullable | Biografía profesional |
| experiencia | text nullable | Experiencia laboral |
| activo | boolean default true | Soft-status |
| timestamps | | |

### 4.3 Tabla: `estudiantes`

| Columna | Tipo | Descripción |
|---------|------|-------------|
| id | bigint PK | |
| dni | string(20) unique | Documento de identidad |
| nombres | string(100) | Nombres completos |
| apellidos | string(100) | Apellidos |
| celular | string(20) | Teléfono |
| direccion | string(255) nullable | Dirección |
| fecha_nacimiento | date nullable | |
| foto | string(255) nullable | Ruta de foto |
| apoderado_nombre | string(100) nullable | Nombre del apoderado |
| apoderado_celular | string(20) nullable | Celular del apoderado |
| observaciones | text nullable | Notas internas |
| timestamps | | |

### 4.4 Tabla: `cursos`

| Columna | Tipo | Descripción |
|---------|------|-------------|
| id | bigint PK | |
| nombre | string(150) | Ej: "Barbería Profesional" |
| slug | string(150) unique | Para URL pública |
| duracion_horas | integer | Horas totales |
| precio_base | decimal(10,2) | Precio de referencia |
| descripcion | text nullable | |
| nota_minima_aprobatoria | decimal(4,2) default 11.00 | |
| visible_en_web | boolean default false | Mostrar en landing |
| estado | enum: activo, inactivo | |
| timestamps | | |

### 4.5 Tabla: `modulos_curso`

| Columna | Tipo | Descripción |
|---------|------|-------------|
| id | bigint PK | |
| curso_id | FK → cursos | |
| nombre | string(150) | Ej: "Corte básico" |
| orden | integer | Orden dentro del curso |
| timestamps | | |

### 4.6 Tabla: `grupos`

| Columna | Tipo | Descripción |
|---------|------|-------------|
| id | bigint PK | |
| curso_id | FK → cursos | |
| docente_id | FK → docentes | |
| codigo | string(50) unique | Auto: BARB-2026-MAR-NOCHE |
| aula | string(50) | |
| cupos | integer | Cantidad máxima |
| horario | string(100) | Ej: "Lun-Mié 18:00-21:00" |
| fecha_inicio | date | |
| fecha_fin | date | |
| sesiones_previstas | integer | Total sesiones planificadas |
| estado | enum: inscripcion, en_curso, finalizado, cancelado | |
| observaciones | text nullable | |
| timestamps | | |

### 4.7 Tabla: `matriculas`

| Columna | Tipo | Descripción |
|---------|------|-------------|
| id | bigint PK | |
| estudiante_id | FK → estudiantes | |
| grupo_id | FK → grupos | |
| precio_acordado | decimal(10,2) | Precio final (puede diferir del base) |
| estado | enum: activo, retirado, graduado | |
| fecha_inscripcion | date | |
| timestamps | | |

> **unique**: (estudiante_id, grupo_id) — un estudiante no puede matricularse 2 veces al mismo grupo.
>
> **Nota de implementación**: El proceso de matrícula debe pasar por `EnrollmentService` para proteger los cupos con `lockForUpdate()` (ver sección 5.6).

### 4.8 Tabla: `pagos`

| Columna | Tipo | Descripción |
|---------|------|-------------|
| id | bigint PK | |
| matricula_id | FK → matriculas | |
| monto | decimal(10,2) | |
| metodo | enum: efectivo, transferencia, yape, plin | |
| fecha | date | |
| comprobante | string(255) nullable | N° operación / archivo |
| registrado_por | FK → users | Quién registró el pago |
| timestamps | | |

> **Regla**: Saldo pendiente = `precio_acordado - SUM(pagos.monto)`. NUNCA columna calculada.

### 4.9 Tabla: `asistencias_docente` *(corregida)*

| Columna | Tipo | Descripción |
|---------|------|-------------|
| id | bigint PK | |
| docente_id | FK → docentes | |
| sesion_id | FK → sesiones_clase | Vinculada a la sesión concreta |
| fecha | date | Redundante pero útil para queries de reporte |
| estado | enum: presente, tardanza, falta | |
| hora_entrada | time nullable | |
| hora_salida | time nullable | |
| registrado_por | FK → users | Admin o recepcionista |
| timestamps | | |

> **unique**: (docente_id, sesion_id) — un registro por docente por sesión dictada.
>
> **Corrección v2.0**: Se eliminó el unique `(docente_id, fecha)` de la v1.0. Un docente puede dictar el grupo de la mañana y el de la noche el mismo día; vincular la asistencia a `sesion_id` permite registrar ambas entradas/salidas sin conflicto y con trazabilidad exacta.

### 4.10 Tabla: `sesiones_clase`

| Columna | Tipo | Descripción |
|---------|------|-------------|
| id | bigint PK | |
| grupo_id | FK → grupos | |
| numero_sesion | integer | N° correlativo dentro del grupo |
| fecha | date | |
| tema | string(255) | |
| observaciones | text nullable | |
| timestamps | | |

### 4.11 Tabla: `asistencias`

| Columna | Tipo | Descripción |
|---------|------|-------------|
| id | bigint PK | |
| sesion_id | FK → sesiones_clase | |
| estudiante_id | FK → estudiantes | |
| estado | enum: presente, tardanza, falta | |
| timestamps | | |

> **unique**: (sesion_id, estudiante_id).

---

### 4.12 – 4.15 Sistema de Rúbricas *(rediseñado en v2.0)*

#### El problema que se resuelve

Una rúbrica es un **template vivo**: el docente o la academia pueden crearla, editarla o eliminar criterios entre ciclos. Sin embargo, una vez que un alumno ya tiene notas registradas contra esa rúbrica, **modificar los pesos o criterios no debe alterar retroactivamente sus notas**.

La solución es el patrón de **"snapshot al evaluar"**: cuando se crea una `evaluacion`, se congela una copia inmutable de la rúbrica en ese instante. Las notas de los alumnos apuntan siempre al snapshot, nunca a la rúbrica original editable.

#### Flujo de vida de una rúbrica

```
[Rúbrica base] ──── se edita libremente ────► [Rúbrica base actualizada]
       │
       │  al crear una Evaluación
       ▼
[Snapshot JSON en evaluaciones.rubrica_snapshot]
       │
       └──► notas_evaluacion apuntan al snapshot (criterio_snapshot_id)
            → el promedio en runtime NUNCA cambia aunque editen la rúbrica base
```

#### Autoría de rúbricas

| Origen | `creado_por_rol` | Quién puede aprobar |
|--------|-----------------|---------------------|
| Propuesta por el docente | `docente` | Admin aprueba antes de usar |
| Creada por la academia | `admin` | Disponible de inmediato |

#### 4.12 Tabla: `rubricas`

| Columna | Tipo | Descripción |
|---------|------|-------------|
| id | bigint PK | |
| curso_id | FK → cursos nullable | Rúbrica base del curso (null = genérica) |
| nombre | string(150) | Ej: "Evaluación práctica corte fade" |
| descripcion | text nullable | |
| creado_por | FK → users | Quién la creó |
| creado_por_rol | enum: admin, docente | Para distinguir el origen |
| aprobada | boolean default false | Admin aprueba rúbricas propuestas por docentes |
| timestamps | | |

> **Regla**: Solo las rúbricas con `aprobada = true` pueden aplicarse a una evaluación.
> Un admin puede editar y aprobar en un solo paso. Un docente crea con `aprobada = false`.

#### 4.13 Tabla: `criterios_rubrica`

| Columna | Tipo | Descripción |
|---------|------|-------------|
| id | bigint PK | |
| rubrica_id | FK → rubricas | |
| nombre | string(100) | Ej: "Técnica" |
| puntaje_max | decimal(5,2) | Puntaje máximo del criterio |
| peso | decimal(3,2) default 1.00 | Peso para promedio ponderado |
| orden | integer | |
| timestamps | | |

> **Nota**: Esta tabla es **editable libremente** mientras la rúbrica no tenga evaluaciones activas. Una vez que existe al menos una `evaluacion` que referenció esta rúbrica, el sistema **advierte** al usuario al intentar editar. El historial ya está protegido por el snapshot, pero la advertencia evita confusión.

#### 4.14 Tabla: `evaluaciones` *(campo clave añadido)*

| Columna | Tipo | Descripción |
|---------|------|-------------|
| id | bigint PK | |
| grupo_id | FK → grupos | |
| rubrica_id | FK → rubricas | Referencia a la rúbrica base (para trazabilidad) |
| rubrica_snapshot | JSON | **Copia congelada** de la rúbrica y sus criterios al momento de crear la evaluación |
| fecha | date | |
| observaciones | text nullable | |
| timestamps | | |

> **Estructura del `rubrica_snapshot`**:
> ```json
> {
>   "rubrica_id": 3,
>   "rubrica_nombre": "Evaluación práctica corte fade",
>   "criterios": [
>     { "id": 12, "nombre": "Técnica", "puntaje_max": 20, "peso": 0.50 },
>     { "id": 13, "nombre": "Presentación", "puntaje_max": 20, "peso": 0.30 },
>     { "id": 14, "nombre": "Tiempo", "puntaje_max": 10, "peso": 0.20 }
>   ]
> }
> ```
>
> Este JSON es **inmutable** tras la creación. El `GradeCalculator` lo usa para calcular promedios en runtime. La rúbrica base puede seguir editándose sin efecto sobre estas notas.

#### 4.15 Tabla: `notas_evaluacion`

| Columna | Tipo | Descripción |
|---------|------|-------------|
| id | bigint PK | |
| evaluacion_id | FK → evaluaciones | |
| estudiante_id | FK → estudiantes | |
| criterio_snapshot_id | integer | ID del criterio dentro del snapshot JSON |
| nota | decimal(5,2) | Nota obtenida |
| observacion | text nullable | |
| timestamps | | |

> **unique**: (evaluacion_id, estudiante_id, criterio_snapshot_id).
>
> **Regla**: El promedio final NO se almacena aquí. Se calcula en runtime usando el snapshot:
> `SUM(nota × criterio.peso) / SUM(criterio.peso)`. Solo se congela en `certificados.promedio_final`.
>
> **Nota**: `criterio_snapshot_id` es el `id` del criterio **dentro del JSON del snapshot**, no una FK a `criterios_rubrica`. Esto es intencional: desacopla las notas de la tabla editable.

### 4.16 Tabla: `certificados`

| Columna | Tipo | Descripción |
|---------|------|-------------|
| id | bigint PK | |
| codigo_unico | string(36) unique | UUID |
| matricula_id | FK → matriculas | |
| estudiante_id | FK → estudiantes | |
| grupo_id | FK → grupos | |
| promedio_final | decimal(5,2) | Promedio congelado al emitir |
| fecha_emision | date | |
| emitido_por | FK → users | |
| timestamps | | |

---

## 5. Reglas de Negocio Clave

### 5.1 Saldo Pendiente

```
saldo = matricula.precio_acordado - SUM(pagos WHERE matricula_id = X)
```

- Nunca se almacena en columna. Se calcula siempre.
- Si `saldo > 0`, NO se puede emitir certificado.

### 5.2 Promedio Final *(usa snapshot)*

```php
// GradeCalculator recibe la evaluacion con su snapshot
public function calcular(Evaluation $evaluacion): float
{
    $criterios = collect($evaluacion->rubrica_snapshot['criterios'])
        ->keyBy('id');

    $notas = $evaluacion->notas; // colección de notas_evaluacion

    $sumPonderada = 0;
    $sumPesos = 0;

    foreach ($notas->groupBy('estudiante_id') as $studentNotas) {
        // Por alumno: SUM(nota × peso) / SUM(pesos)
        // Los pesos vienen del snapshot, nunca de criterios_rubrica
    }
}
```

- Se calcula en `App\Services\GradeCalculator`.
- No se almacena en `notas_evaluacion`.
- Solo se congela al emitir el certificado.
- **Los pesos usados son siempre los del `rubrica_snapshot`**, no los de la rúbrica base.

### 5.3 Avance del Grupo (%)

```
avance = COUNT(sesiones_clase WHERE grupo_id = X) / grupos.sesiones_previstas × 100
```

- Se calcula en `App\Services\ProgressTracker`.
- Se muestra en el dashboard del docente y admin.

### 5.4 Emisión de Certificado (Pre-condiciones)

1. `promedio_final >= curso.nota_minima_aprobatoria`
2. `saldo_pendiente(matricula) == 0`
3. `matricula.estado == 'activo'`

### 5.5 Asistencia Mínima

```
% = COUNT(asistencias WHERE estado IN ('presente','tardanza')) / COUNT(total sesiones) × 100
```

- Se puede configurar un % mínimo requerido para aprobar (en el curso).

### 5.6 Control de Cupos (race condition) *(nuevo en v2.0)*

El proceso de matrícula se encapsula en `EnrollmentService` y usa un bloqueo de base de datos para evitar sobreventa de cupos cuando dos recepcionistas actúan simultáneamente:

```php
// app/Services/EnrollmentService.php
public function enroll(Student $student, Group $group): Enrollment
{
    return DB::transaction(function () use ($student, $group) {
        // lockForUpdate() bloquea la fila hasta que termine la transacción
        $grupo = Group::lockForUpdate()->findOrFail($group->id);

        $ocupados = Enrollment::where('grupo_id', $grupo->id)
            ->where('estado', '!=', 'retirado')
            ->count();

        if ($ocupados >= $grupo->cupos) {
            throw new GroupFullException("El grupo {$grupo->codigo} no tiene cupos disponibles.");
        }

        return Enrollment::create([
            'estudiante_id' => $student->id,
            'grupo_id'      => $grupo->id,
            'estado'        => 'activo',
            'fecha_inscripcion' => now()->toDateString(),
        ]);
    });
}
```

> **Importante**: Nunca matricular directamente desde el controlador. Siempre pasar por `EnrollmentService::enroll()`.

### 5.7 Ciclo de vida de una Rúbrica *(nuevo en v2.0)*

```
[Docente crea rúbrica]      → aprobada = false
[Admin revisa y aprueba]    → aprobada = true
[Se usa en evaluación]      → snapshot JSON congelado
[Admin edita la rúbrica]    → solo afecta evaluaciones futuras
[Admin elimina criterio]    → solo si rubrica NO tiene evaluaciones asociadas
                              si tiene → mostrar aviso, no bloquear (snapshot protege el historial)
```

> **Regla de negocio**: No se puede eliminar una `rubrica` si tiene `evaluaciones` asociadas. Sí se puede archivarla (soft-delete o campo `activa`). Sus evaluaciones antiguas siguen funcionando con el snapshot.

---

## 6. Fases de Implementación

### FASE 1 — Administración Académica (CORE) 🟡 PARCIAL (60%)

> **Implementado**: Mayo 2026 | **Tests**: 135 passing

**Objetivo**: Toda la estructura base. Sin esto no hay nada que gestionar.

**Migraciones**:

1. `create_permission_tables` (Spatie)
2. `add_role_to_users`
3. `create_docentes_table`
4. `create_estudiantes_table`
5. `create_cursos_table`
6. `create_modulos_curso_table`
7. `create_grupos_table`
8. `create_matriculas_table`
9. `create_pagos_table`
10. `create_asistencias_docente_table`

**Modelos**: Course, Module, Group, Teacher, Student, Enrollment, Payment, TeacherAttendance

**Enums**: `CourseStatus`, `GroupStatus`, `EnrollmentStatus`, `PaymentMethod`, `AttendanceStatus`

**CRUDs completos (Inertia + React)**:

| Feature | Estado | Backend | Frontend |
|---------|--------|---------|----------|
| Cursos + Módulos (admin) | ❌ PENDIENTE | DB ✅ / Controller ❌ | ❌ |
| Docentes | ✅ COMPLETO | Controller + Policy + FormRequest | index.tsx (CRUD inline) |
| Estudiantes | ✅ COMPLETO | Controller + Policy + FormRequest | index.tsx (CRUD inline) |
| Grupos | ✅ COMPLETO | Controller + Policy + FormRequest | index.tsx (CRUD inline) + enrollments.tsx |
| Matrículas | ✅ COMPLETO | Controller + Policy + FormRequest + EnrollmentService | enrollments.tsx |
| Pagos | ❌ PENDIENTE | DB ✅ / Controller ❌ | ❌ |
| Asistencia de docentes | ❌ PENDIENTE | DB ✅ / Controller ❌ | ❌ |

**Dashboard inicial**: ✅ KPIs básicos (total estudiantes, docentes activos, grupos activos, cursos) + tabla de grupos recientes

**Seeders**:

- Roles (admin, docente, recepcionista)
- 3-5 cursos de ejemplo con módulos
- 5-10 estudiantes de prueba
- 2-3 docentes de prueba
- 2-3 grupos con matrículas

**Tests**:

- `tests/Feature/Admin/GroupTest.php` ✅
- `tests/Feature/Admin/StudentTest.php` ✅
- `tests/Feature/Admin/EnrollmentTest.php` ✅
- `tests/Feature/Admin/EnrollmentServiceTest.php` ✅
- `tests/Feature/Admin/BalanceCalculatorTest.php` ✅
- `tests/Feature/Admin/CourseTest.php` ❌
- `tests/Feature/Admin/PaymentTest.php` ❌
- `tests/Feature/Admin/TeacherAttendanceTest.php` ❌
- `tests/Unit/Services/EnrollmentServiceTest.php` ✅

---

### FASE 2 — Control Académico 🔴 PENDIENTE (10% — solo schema)

> **Estado**: Migraciones y modelos creados. Faltan controladores, frontend y tests.
> **Tests**: Solo GradeCalculator y ProgressTracker unit test existen.

**Objetivo**: Reemplazar el cuaderno físico. Sesiones, asistencia, rúbricas con snapshot, evaluaciones.

**Migraciones**:

1. `create_sesiones_clase_table`
2. `create_asistencias_table`
3. `create_rubricas_table`
4. `create_criterios_rubrica_table`
5. `create_evaluaciones_table` — incluye columna `rubrica_snapshot` (JSON)
6. `create_notas_evaluacion_table`

**Modelos**: ClassSession, Attendance, Rubric, RubricCriterion, Evaluation, EvaluationGrade

**Funcionalidades**:

| Feature | Estado | Backend | Frontend |
|---------|--------|---------|----------|
| CRUD Rúbricas (crear/aprobar) | ❌ PENDIENTE | DB ✅ / Controller ❌ | ❌ |
| Sesiones de clase (crear por grupo) | ❌ PENDIENTE | DB ✅ / Controller ❌ | ❌ |
| Asistencia de estudiantes (por sesion) | ❌ PENDIENTE | DB ✅ / Controller ❌ | ❌ |
| Asistencia de docente (por sesion) | ❌ PENDIENTE | DB ✅ / Controller ❌ | ❌ |
| Evaluaciones con snapshot | ❌ PENDIENTE | DB ✅ / Controller ❌ | ❌ |
| Notas por criterio/estudiante | ❌ PENDIENTE | DB ✅ / Controller ❌ | ❌ |
| Promedios automaticos (desde snapshot) | ✅ COMPLETO | GradeCalculator | — |

**Dashboard académico**:

- % avance del grupo (sesiones dictadas / previstas)
- % asistencia por estudiante
- Promedio del grupo por evaluación
- Cruce docente: asistencias docente vs avance de su grupo

**Services**:

- `GradeCalculator` — promedio ponderado **desde `rubrica_snapshot`**
- `ProgressTracker` — % avance grupo

**Tests**:

- `tests/Unit/Services/GradeCalculatorTest.php` ✅
- `tests/Unit/Services/ProgressTrackerTest.php` ✅
- `tests/Feature/Academic/ClassSessionTest.php` ❌
- `tests/Feature/Academic/AttendanceTest.php` ❌
- `tests/Feature/Academic/RubricTest.php` ❌
- `tests/Feature/Academic/EvaluationTest.php` ❌
- `tests/Feature/Academic/GradeTest.php` ❌

> **Test crítico a incluir**:
> ```php
> test('editar los pesos de una rúbrica no altera el promedio de evaluaciones pasadas', function () {
>     $rubrica = Rubric::factory()->withCriterios()->create();
>     $evaluacion = Evaluation::factory()->create(['rubrica_id' => $rubrica->id]);
>     // ... crear notas y calcular promedio original
>     $promedioOriginal = app(GradeCalculator::class)->calcular($evaluacion);
>
>     // Editar el peso de un criterio en la rúbrica base
>     $rubrica->criterios()->first()->update(['peso' => 0.99]);
>
>     // El promedio debe ser idéntico (usa snapshot, no la rúbrica modificada)
>     $promedioPostEdicion = app(GradeCalculator::class)->calcular($evaluacion->fresh());
>     expect($promedioPostEdicion)->toBe($promedioOriginal);
> });
> ```

---

### FASE 3 — Certificados ✅ COMPLETADO

> **Implementado**: Mayo 2026 | **Tests**: 135 total en proyecto

**Objetivo**: Emitir certificados con código único y verificación pública.

**Paquetes instalados**:
- `barryvdh/laravel-dompdf` v3.1.2
- `endroid/qr-code` v6.1.3

**Migraciones**:

1. `create_certificados_table`

**Funcionalidades**:

- Emitir certificado (admin) — valida reglas de negocio
- Generar PDF con `barryvdh/laravel-dompdf`
- QR de verificación con `endroid/qr-code`
- Listado de certificados emitidos
- Ruta pública: `/verificar-certificado/{codigo}` y `/verificar-certificado` (formulario)
- Descarga de certificado desde el panel

**Modelo/Enum**:
- `Certificate` con relaciones a Enrollment, Student, Group, Course
- `CertificateType` enum: participacion, aprobacion, excelencia

**Controlador**:
- `CertificateController` con políticas de autorización

**Tests**:

- `tests/Feature/IssueCertificateTest.php`
- `tests/Feature/VerifyCertificateTest.php`
- `tests/Feature/CertificateVerificationTest.php`

---

### FASE 4 — Landing Público ✅ COMPLETADO

> **Implementado**: Mayo 2026 | **Tests**: 135 total en proyecto

**Objetivo**: Presencia web para captar nuevos estudiantes.

**Páginas**:

- `/` — Hero + cursos destacados (`visible_en_web = true`)
- `/cursos` — Catálogo con filtros
- `/cursos/{slug}` — Detalle del curso
- `/verificar-certificado` — Formulario de búsqueda
- `/verificar-certificado/{codigo}` — Resultado de verificación

**Componentes**:

- Navbar público (rose/brand themed)
- Hero section
- CourseCard
- CourseGrid
- Footer con contacto
- PublicFooter
- PublicNavbar

**Paleta de colores (rose/pink academia)**:
```css
--color-primary: oklch(0.55 0.15 355); /* Rose 500 */
--color-accent: oklch(0.96 0.02 340);   /* Pink 100 */
```

**Tests**:

- `tests/Feature/LandingTest.php`
- `tests/Feature/CourseCatalogTest.php`
- `tests/Feature/CertificateVerificationTest.php`

---

### FASE 5 — Mejoras Futuras (Backlog)

- Notificaciones WhatsApp/email (pago pendiente, inicio de grupo)
- Reportes avanzados (Excel/PDF de ingresos, asistencia, rendimiento)
- Gráficos de progreso por estudiante
- Módulo de inventario (productos de belleza)
- App móvil para docentes (pasar asistencia desde el celular)
- Recordatorios automáticos de pago

---

## 7. Lineamientos de Desarrollo

### 7.1 Cómo usar Laravel Boost en el desarrollo

| Tarea | Herramienta Boost | Cuándo usarla |
|-------|-------------------|---------------|
| Ver estructura de BD | `database-schema` | Antes de crear migraciones |
| Consultas de prueba | `database-query` | Para verificar datos seeded, probar queries |
| Buscar documentación | `search-docs` | Antes de implementar cualquier feature |
| Debug frontend | `browser-logs` | Cuando hay errores JS en el navegador |
| URLs absolutas | `get-absolute-url` | Para generar URLs de certificados, emails, etc. |
| Ver último error | `last-error` | Cuando algo falla en el backend |

### 7.2 Flujo de trabajo para cada feature

1. `search-docs` → buscar documentación relevante del paquete
2. `database-schema` → revisar tablas existentes
3. Crear migración con `php artisan make:migration`
4. Crear modelo con `php artisan make:model` (con `-f` para factory, `-s` para seeder)
5. Crear controlador con `php artisan make:controller`
6. Crear Form Request con `php artisan make:request`
7. Crear Policy con `php artisan make:policy`
8. Crear tests con `php artisan make:test --pest`
9. Implementar página React en `resources/js/pages/`
10. Correr `vendor/bin/pint --dirty --format agent` para formatear PHP
11. Correr `php artisan test --compact --filter=TestName` para verificar

### 7.3 Testing con Pest

Cada feature debe tener al menos:

- **Feature test**: Prueba el flujo completo (HTTP request → response → DB assertion)
- **Unit test** (si hay Service): Prueba la lógica de cálculo aislada

Ejemplo:

```php
test('no se puede matricular a un estudiante dos veces al mismo grupo', function () {
    $student = Student::factory()->create();
    $group = Group::factory()->create();

    Enrollment::factory()->create([
        'estudiante_id' => $student->id,
        'grupo_id' => $group->id,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.enrollments.store'), [
            'estudiante_id' => $student->id,
            'grupo_id' => $group->id,
        ]);

    $response->assertSessionHasErrors('estudiante_id');
});
```

### 7.4 Convenciones de Rutas

```
# Admin
admin.cursos.index      GET    /admin/cursos
admin.cursos.create     GET    /admin/cursos/create
admin.cursos.store      POST   /admin/cursos
admin.cursos.edit       GET    /admin/cursos/{curso}/edit
admin.cursos.update     PUT    /admin/cursos/{curso}
admin.cursos.destroy    DELETE /admin/cursos/{curso}

admin.grupos.index      GET    /admin/grupos
admin.matriculas.index  GET    /admin/matriculas
admin.matriculas.pagos  POST   /admin/matriculas/{matricula}/pagos

# Academic
academic.rubricas.index        GET   /academic/rubricas
academic.rubricas.aprobar      POST  /academic/rubricas/{rubrica}/aprobar
academic.sesiones.create       GET   /academic/grupos/{grupo}/sesiones/create
academic.asistencia.edit       GET   /academic/sesiones/{sesion}/asistencia
academic.asistencia-docente.edit GET /academic/sesiones/{sesion}/asistencia-docente
academic.evaluaciones.create   GET   /academic/grupos/{grupo}/evaluaciones/create

# Certificate
certificates.index    GET   /certificates
certificates.issue    POST  /certificates
certificates.verify   GET   /verificar-certificado/{codigo}
```

### 7.5 Políticas de Autorización (Spatie + Policies)

```php
// Solo admin puede aprobar rúbricas
Gate::define('approve-rubric', fn (User $user) => $user->hasRole('admin'));

// Docente puede crear rúbricas (quedan pendientes de aprobación)
Gate::define('create-rubric', fn (User $user) =>
    $user->hasAnyRole(['admin', 'docente'])
);

// Docente solo ve sus grupos
Gate::define('view-group', function (User $user, Group $group) {
    if ($user->hasRole('admin')) return true;
    return $user->teacher->id === $group->docente_id;
});
```

---

## 8. Instalación de Paquetes Requeridos

```bash
# Roles y permisos
composer require spatie/laravel-permission

# PDF
composer require barryvdh/laravel-dompdf

# QR codes
composer require simplesoftwareio/simple-qrcode

# Publicar migraciones y config
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

---

## 9. Resumen de la Estrategia

```
F1 (Core) ──────► F2 (Académico) ──────► F3 (Certificados) ──────► F4 (Landing)
  🟡 60%             🔴 10%               ✅ COMPLETADO          ✅ COMPLETADO

  Sin F1 no hay      Sin F2 no hay         ✅ Emitir, QR,        ✅ Home + cursos +
  nada que gestionar control real          verificar online      verificar publico

FALTANTE F1:
  ❌ CRUD Cursos (admin)
  ❌ Pagos
  ❌ Asistencia docentes

FALTANTE F2:
  ❌ Rubricas CRUD + aprobacion
  ❌ Sesiones de clase
  ❌ Asistencia estudiantes
  ❌ Evaluaciones con snapshot + notas
```

**Dependencias entre fases**:

- F2 depende de F1 (necesita grupos y estudiantes)
- F3 depende de F2 (necesita evaluaciones y promedios)
- F4 depende de F1 (necesita cursos con `visible_en_web`) y F3 (verificación pública)

---

## 10. Decisiones de Arquitectura Registradas

Esta sección documenta el *por qué* de las decisiones más importantes, para referencia futura.

| Decisión | Alternativa descartada | Razón |
|----------|----------------------|-------|
| Snapshot JSON en `evaluaciones` | FK a `criterios_rubrica` | Evita que editar la rúbrica base altere retroactivamente el historial de notas |
| `criterio_snapshot_id` (no FK real) | FK a `criterios_rubrica` | Las notas históricas deben ser inmutables; una FK real seguiría apuntando al criterio editable |
| `lockForUpdate()` en matrícula | Validar cupos en controlador | El controlador no es atómico; dos requests simultáneos pueden pasar la validación a la vez |
| Asistencia docente vinculada a `sesion_id` | Unique por `(docente_id, fecha)` | Un docente puede dictar dos grupos en el mismo día (mañana y noche) |
| Flujo de aprobación de rúbricas | Cualquier docente aplica cualquier rúbrica | La academia mantiene control pedagógico sobre qué criterios se evalúan oficialmente |
| Promedios calculados en runtime | Columna `promedio` en `notas_evaluacion` | Evita inconsistencia de datos; solo se congela el definitivo en `certificados` |