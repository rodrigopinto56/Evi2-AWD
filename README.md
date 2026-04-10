# 🦅 Halcon Web App

**Application Web Design – Evidencia 2**
Ángel Rodrigo Pinto Sánchez | Universidad Tecmilenio

---

## Descripción

Sistema web para automatizar el ciclo de pedidos de la empresa Halcón.
Permite a clientes externos consultar el estado de su orden sin registro,
y a los departamentos internos gestionar el flujo completo: Ventas → Almacén → Ruta → Entregado.

---

## Cambios respecto a Evidencia 1

| Área | Descripción |
|------|-------------|
| **Models** | Role, User, Customer, Order, OrderEvidence, OrderStatusHistory con todas sus relaciones Eloquent |
| **Migrations** | 6 migraciones en orden correcto con FK e índices |
| **Seeders** | RoleSeeder, UserSeeder, CustomerSeeder, OrderSeeder (con historial y evidencias de prueba) |
| **Controllers** | AuthController, PublicTrackingController, DashboardController, UserController, OrderController |
| **Views** | Layout compartido + 12 vistas Blade (públicas y protegidas) |
| **Routes** | Rutas públicas y protegidas con middleware `auth` |

--
## Instalación

```bash
# 1. Clonar repositorio
git clone https://github.com/rodrigopinto56/Evi2-AWD.git
cd Evi2-AWD

# 2. Instalar dependencias PHP
composer install

# 3. Configurar entorno
cp .env.example .env
php artisan key:generate

# 4. Configurar base de datos en .env
#    DB_DATABASE=halcon_db
#    DB_USERNAME=root
#    DB_PASSWORD=secret

# 5. Ejecutar migraciones + seeders
php artisan migrate --seed

# 6. Enlace de storage (para fotos)
php artisan storage:link

# 7. Iniciar servidor
php artisan serve
```

---

## Usuarios de prueba (seeder)

| Email | Contraseña | Rol |
|-------|-----------|-----|
| admin@halcon.com | password | Admin |
| sales@halcon.com | password | Sales |
| purchasing@halcon.com | password | Purchasing |
| warehouse@halcon.com | password | Warehouse |
| route@halcon.com | password | Route |
| inactive@halcon.com | password | Inactivo (no puede entrar) |

---

## Estructura del proyecto

```
app/
  Models/
    Role.php
    User.php
    Customer.php
    Order.php
    OrderEvidence.php
    OrderStatusHistory.php
  Http/Controllers/
    AuthController.php
    PublicTrackingController.php
    DashboardController.php
    UserController.php
    OrderController.php

database/
  migrations/           (6 migraciones en orden)
  seeders/
    DatabaseSeeder.php
    RoleSeeder.php
    UserSeeder.php
    CustomerSeeder.php
    OrderSeeder.php

resources/views/
  layouts/app.blade.php
  auth/login.blade.php
  public/home.blade.php
  public/tracking.blade.php
  dashboard.blade.php
  orders/
    index.blade.php
    show.blade.php
    create.blade.php
    edit.blade.php
    archived.blade.php
  users/
    index.blade.php
    create.blade.php
    edit.blade.php

routes/web.php
```

---

## Flujo de estados

```
ORDERED → IN_PROCESS → IN_ROUTE → DELIVERED
```

| Transición | Rol autorizado |
|-----------|---------------|
| ORDERED → IN_PROCESS | Warehouse, Admin |
| IN_PROCESS → IN_ROUTE | Warehouse, Admin |
| IN_ROUTE → DELIVERED | Route, Admin |
| Subir fotos de evidencia | Route, Admin (solo en IN_ROUTE / DELIVERED) |

---

## Reglas de negocio implementadas

- Clientes **no se registran** — consultan solo por número de cliente + factura
- **Admin por defecto** — el primer usuario sembrado es Admin
- Solo personal de **Route** puede subir fotografías de evidencia
- **Eliminación lógica** (`SoftDeletes`) con opción de restauración (Admin)
- Acceso a rutas protegidas con middleware `auth`
- Control de roles dentro de cada Controller
