# Kameleon

Sistema de gestión de tareas para equipos: proyectos, tablero Kanban, flujo de estados validado, comentarios, log de actividad y notificaciones en segundo plano.

Prueba técnica Full-Stack — **Laravel + Vue 3 + TypeScript + Tailwind CSS**.

## Demo en vivo

**https://kameleon.haroldramirez.tech**

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@kameleon.test` | `password` |
| Miembro | `ana@kameleon.test` | `password` |
| Miembro | `luis@kameleon.test` | `password` |

> Ingresa como **administrador** para crear proyectos y asignar tareas, y como **miembro** para ver la experiencia restringida a las tareas asignadas.

---

## Stack

| Capa | Tecnología |
|---|---|
| Backend | PHP 8.4, Laravel 13, JWT (`php-open-source-saver/jwt-auth`), Pest |
| Frontend | Vue 3 (Composition API, `<script setup lang="ts">`), TypeScript estricto, Pinia, Vue Router, Axios |
| Estilos | Tailwind CSS 4 |
| Base de datos | MariaDB 11.8 |
| Build | Vite + pnpm |
| Despliegue | Docker, FrankenPHP, Nginx, Dokploy + Traefik |

## Estructura

Monorepo con dos aplicaciones independientes:

```
kameleon/
├── backend/                 API REST en Laravel (/api/v1)
├── frontend/                SPA en Vue 3 + TypeScript
├── docker-compose.yml       MariaDB para desarrollo local
└── docker-compose.prod.yml  Despliegue en producción (Dokploy)
```

---

## Requisitos

- PHP **8.3 o superior** (recomendado 8.4) con las extensiones `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `intl`, `zip`
- Composer 2
- Node.js **22 o superior** y pnpm
- Docker (para la base de datos)

## Instalación

### 1. Clonar el repositorio

```bash
git clone <url-del-repositorio> kameleon
cd kameleon
```

### 2. Levantar la base de datos

```bash
docker compose up -d
```

> Si ya tienes MySQL o MariaDB usando el puerto 3306, detenlo o cambia el puerto en `docker-compose.yml` y en `backend/.env`.

### 3. Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
```

### 4. Frontend

```bash
cd ../frontend
pnpm install
```

## Ejecución

Se necesitan **tres terminales**:

| Terminal | Carpeta | Comando | Qué hace |
|---|---|---|---|
| 1 | `backend/` | `php artisan serve` | API en http://localhost:8000 |
| 2 | `backend/` | `php artisan queue:work` | Procesa la cola (log de actividad y notificaciones) |
| 3 | `frontend/` | `pnpm dev` | App en **http://localhost:5173** |

Abre **http://localhost:5173**. Vite redirige las peticiones `/api` al backend, así que no hace falta configurar CORS en desarrollo.

## Usuarios de prueba

Todos con la contraseña **`password`**:

| Rol | Nombre | Correo |
|---|---|---|
| Administrador | Laura Gómez | `admin@kameleon.test` |
| Miembro | Ana Martínez | `ana@kameleon.test` |
| Miembro | Luis Rodríguez | `luis@kameleon.test` |

En desarrollo, la pantalla de login muestra botones para rellenar estas credenciales.

Los correos de notificación no se envían: se registran en `backend/storage/logs/laravel.log` (`MAIL_MAILER=log`).

---

## Funcionalidades

- **Autenticación JWT** con login, refresh, logout y límite de 5 intentos por minuto
- **Roles:** el administrador gestiona proyectos y asigna tareas; el miembro gestiona solo las tareas que tiene asignadas
- **Proyectos:** CRUD (solo admin), búsqueda con debounce, filtro por estado y paginación
- **Tareas:** CRUD con filtros por estado, prioridad, proyecto, responsable y búsqueda; borrado suave (soft delete)
- **Tablero Kanban** con drag and drop, optimistic update y alternativa accesible por teclado
- **Flujo de estados validado** en el backend
- **Comentarios** y **log de actividad** por tarea
- **Dashboard** con contadores por estado, tareas vencidas y próximas a vencer
- **Eventos y colas:** cada cambio de estado registra la actividad y notifica por correo en segundo plano

### Flujo de estados

```
pendiente ──► en_progreso ──► en_revision ──► completada
    ▲              │  ▲             │              │
    └──────────────┘  └─────────────┘              │
                      ▲                            │
                      └─────── reabrir ────────────┘
```

| Desde | Puede pasar a |
|---|---|
| Pendiente | En progreso |
| En progreso | En revisión, Pendiente |
| En revisión | Completada, En progreso |
| Completada | En progreso (reabrir) |

Cualquier otra transición responde **422** con un mensaje en español.

### Permisos

| Acción | Admin | Miembro |
|---|:---:|:---:|
| Ver proyectos | ✅ | ✅ |
| Crear, editar y eliminar proyectos | ✅ | ❌ |
| Ver tareas | Todas | Solo las asignadas |
| Crear, eliminar y reasignar tareas | ✅ | ❌ |
| Editar tareas (título, descripción, prioridad, fecha) | ✅ | Solo las asignadas |
| Cambiar el estado y comentar | ✅ | Solo las asignadas |

---

## API

Todas las rutas usan el prefijo `/api/v1` y, salvo el login, exigen `Authorization: Bearer <token>`.

| Método | Ruta | Descripción |
|---|---|---|
| POST | `/auth/login` | Iniciar sesión |
| GET | `/auth/me` | Usuario autenticado |
| POST | `/auth/refresh` · `/auth/logout` | Renovar token · cerrar sesión |
| GET · POST | `/projects` | Listar (`search`, `status`, `per_page`) · crear (admin) |
| GET · PATCH · DELETE | `/projects/{id}` | Ver · editar (admin) · eliminar (admin) |
| GET · POST | `/tasks` | Listar (`status`, `priority`, `project_id`, `assigned_to`, `search`) · crear (admin) |
| GET · PATCH · DELETE | `/tasks/{id}` | Ver · editar · eliminar (admin) |
| PATCH | `/tasks/{id}/status` | Cambiar el estado (valida la transición) |
| GET · POST | `/tasks/{id}/comments` | Listar · agregar comentario |
| GET | `/tasks/{id}/activities` | Log de actividad |
| GET | `/dashboard` | Estadísticas |
| GET | `/users` | Usuarios para asignar (admin) |

---

## Decisiones de arquitectura

**API REST + SPA en lugar de Inertia.** El enunciado exige autenticación con JWT, que requiere un cliente sin estado. Inertia está diseñado para autenticación por sesión, así que se separó en una API versionada y una SPA independiente. Esto permite, además, desplegar cada parte por separado.

**Backend por capas.** Cada petición sigue el mismo recorrido:

```
Route → Middleware → Form Request (valida y autoriza) → Controller → Action → API Resource
```

- **Controladores delgados:** reciben, delegan y responden.
- **Actions** para la lógica de negocio (`ChangeTaskStatusAction`), testeables sin HTTP.
- **Form Requests** para toda la validación, con mensajes en español.
- **Policies** para los permisos por registro y **middleware `role`** para restricciones por ruta.
- **API Resources** como contrato de salida: nunca se devuelve un modelo crudo.

**La máquina de estados vive en el enum `TaskStatus`** (`allowedTransitions()`, `canTransitionTo()`). Al usar `match`, agregar un estado sin definir sus transiciones produce un error en vez de un comportamiento silencioso. El backend expone `allowed_transitions` en cada tarea, así que el frontend no duplica la regla.

**Enums como columnas `string`** y no como `ENUM` nativo: el esquema es portable a Oracle o SQL Server y agregar un valor no requiere alterar la tabla.

**Protección contra asignación masiva:** `role`, `owner_id`, `status` y `completed_at` no están en `$fillable`. El estado de una tarea solo puede cambiarse a través de su endpoint dedicado.

**Visibilidad por rol en dos niveles:** las Policies protegen cada registro y el scope `Task::visibleTo()` filtra los listados y el dashboard, así que un miembro nunca recibe tareas ajenas.

**Eventos y colas:** `TaskStatusChanged` implementa `ShouldDispatchAfterCommit` para no disparar listeners si la transacción falla. Los listeners corren en la cola (`database`) con reintentos, así que la API responde sin esperar el envío del correo.

**Índices** según las consultas reales: `[project_id, status]` (Kanban), `[assigned_to, status]` (mis tareas y dashboard), `priority` y `due_date` (filtros y vencimientos).

**Frontend:**
- Tipos que reflejan los API Resources; `vue-tsc` detecta cualquier desajuste.
- Servicios por recurso y una instancia de Axios con interceptores (token automático y cierre de sesión ante un 401).
- Stores de Pinia para la sesión y las notificaciones; composables para lógica reutilizable (`useAsync`, `useDebouncedRef`).
- Componentes base accesibles (`BaseInput`, `BaseSelect`, `BaseButton`, `BaseModal`) y una tabla genérica (`DataTable` con `generic="T"`).

### Trade-offs conocidos

- **Token en `localStorage`:** es simple, pero queda expuesto ante un ataque XSS. En producción se usaría una cookie `httpOnly` con un token de acceso de vida corta.
- **Desarrollo con `APP_DEBUG=true`:** en producción va en `false` para no exponer trazas internas.

---

## Despliegue

La demo corre en un VPS con [Dokploy](https://dokploy.com), usando `docker-compose.prod.yml`:

```
https://kameleon.haroldramirez.tech
        │
     Traefik (HTTPS con Let's Encrypt)
        ├── /api/*  ──► backend   Laravel sobre FrankenPHP
        └── /*      ──► frontend  build de Vue servido con Nginx

     worker   →  php artisan queue:work (misma imagen del backend)
     migrate  →  php artisan migrate --force en cada despliegue
```

- **Un solo dominio:** Traefik enruta por path, igual que el proxy de Vite en desarrollo, así que no hace falta CORS.
- **Backend:** imagen de FrankenPHP con `php.ini` de producción y dependencias sin `--dev`.
- **Frontend:** build multi-stage; en producción solo se sirve `dist/` con Nginx, con fallback a `index.html` para Vue Router.
- **Variables de entorno** gestionadas en Dokploy; ningún secreto se versiona.
- **Despliegue automático** al hacer merge en `main`.

---

## Mejoras futuras

- Tiempo real con Laravel Reverb para actualizar el tablero cuando otro usuario mueve una tarea
- Tests end-to-end con Playwright
- Cola con Redis y supervisor para el worker en producción
- Generación de los tipos del frontend desde una especificación OpenAPI