# Documentación API — ERP Solunissi

**Base URL**: `http://localhost:8000/api`  
**Autenticación**: Bearer Token (Sanctum)  
**Formato de respuesta**: JSON

---

## Estructura de respuesta estándar

```json
{
  "success": true,
  "code": 200,
  "message": "Descripción del resultado",
  "payload": {}
}
```

---

## Módulo 1 — Autenticación (`/api/autenticacion`)

### POST /login
Inicia sesión y retorna un token de acceso.

**Público** · Sin autenticación requerida

**Body**:
```json
{
  "email": "usuario@gmail.com",
  "contrasena": "password123"
}
```

**Respuesta exitosa (200)**:
```json
{
  "success": true,
  "code": 200,
  "message": "Bienvenido, Juan.",
  "payload": {
    "usuarioID": 1,
    "nombre": "Juan",
    "apellidos": "Pérez",
    "email": "usuario@gmail.com",
    "rolID": 1,
    "nombreRol": "Administrador",
    "token": "1|aBcDeFgH..."
  }
}
```

---

### POST /logout
Revoca el token actual.

**Headers**: `Authorization: Bearer {token}`

**Respuesta (200)**:
```json
{ "success": true, "code": 200, "message": "Sesión cerrada correctamente", "payload": null }
```

---

### GET /
Lista todos los usuarios activos.

**Headers**: `Authorization: Bearer {token}`

---

### POST /
Crea un nuevo usuario.

**Body**:
```json
{
  "nombre": "string",
  "apellidos": "string",
  "telefono": "string (nullable)",
  "email": "string (gmail.com requerido)",
  "contrasena": "string",
  "rolID": 1
}
```

---

### GET /{id}
Detalle de usuario.

---

### PUT /{id}
Actualiza usuario.

**Body**: mismos campos que POST, más `estado: boolean`.

---

### DELETE /{id}
Desactiva usuario (soft delete → `estado = false`).

---

### GET /rol
Lista todos los roles disponibles.

---

## Módulo 2 — CRM (`/api/crm`)

> Todas las rutas requieren: `Authorization: Bearer {token}`

### Leads

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/lead`         | Listado (excluye convertidos) |
| POST   | `/lead`         | Crear lead |
| GET    | `/lead/{id}`    | Detalle de lead |
| PUT    | `/lead/{id}`    | Actualizar lead |
| DELETE | `/lead/{id}`    | Eliminar lead |

**POST /lead — Body**:
```json
{
  "nombre": "string (required)",
  "apellido": "string (required)",
  "empresa": "string (nullable)",
  "correo": "string|email|unique (required)",
  "telefono": "string (nullable)",
  "fuente": "string (required)"
}
```

**Estados de lead**: `nuevo`, `contactado`, `calificado`, `perdido`, `convertido`

---

### Clientes

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/cliente`        | Listado |
| POST   | `/cliente`        | Crear cliente (marca lead como convertido) |
| GET    | `/cliente/{id}`   | Detalle |
| PUT    | `/cliente/{id}`   | Actualizar |
| DELETE | `/cliente/{id}`   | Eliminar |

**POST /cliente — Body**:
```json
{
  "lead_id": 1,
  "ruc": "20123456789",
  "razon_social": "Empresa SAC",
  "tipo_cliente": "empresa",
  "direccion": "string (nullable)",
  "pais": "string (nullable)",
  "departamento": "string (nullable)",
  "provincia": "string (nullable)",
  "distrito": "string (nullable)",
  "web": "url (nullable)",
  "sector": "string (nullable)"
}
```

---

### Comunicaciones de Lead

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/lead-comunicacion`       | Listado |
| POST   | `/lead-comunicacion`       | Registrar |
| GET    | `/lead-comunicacion/{id}`  | Detalle |
| PUT    | `/lead-comunicacion/{id}`  | Actualizar |
| DELETE | `/lead-comunicacion/{id}`  | Eliminar |

**POST — Body**: `vendedor_id`, `lead_id`, `fecha`, `tipo`, `asunto`, `detalle (nullable)`

---

### Incidencias de Cliente

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/cliente-incidencia`       | Listado |
| POST   | `/cliente-incidencia`       | Crear |
| GET    | `/cliente-incidencia/{id}`  | Detalle |
| PUT    | `/cliente-incidencia/{id}`  | Actualizar |
| DELETE | `/cliente-incidencia/{id}`  | Eliminar |

**POST — Body**: `cliente_id`, `fecha`, `tipo`, `asunto`, `detalle`, `prioridad (baja|media|alta|critica)`

---

## Módulo 3 — Ventas (`/api/venta`)

> Todas las rutas requieren: `Authorization: Bearer {token}`

### Contratos

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/contrato`       | Listado |
| POST   | `/contrato`       | Crear contrato + proyecto automático |
| GET    | `/contrato/{id}`  | Detalle |
| PUT    | `/contrato/{id}`  | Actualizar |
| DELETE | `/contrato/{id}`  | Eliminar |

**POST /contrato — Body**:
```json
{
  "cliente_id": 1,
  "tipo_servicio": "Instalación eléctrica",
  "descripcion": "string (nullable)",
  "fecha_firma": "2025-01-15",
  "fecha_vencimiento": "2025-12-31",
  "monto_total": 50000.00
}
```

> Al crear un contrato se genera automáticamente un proyecto en estado `programado`.

**Estados**: `activo`, `vencido`, `cancelado`, `completado`

---

### Pagos de Contrato

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/contrato-pago`       | Listado |
| POST   | `/contrato-pago`       | Registrar pago + asiento contable automático |
| GET    | `/contrato-pago/{id}`  | Detalle |
| PUT    | `/contrato-pago/{id}`  | Actualizar estado |
| DELETE | `/contrato-pago/{id}`  | Eliminar |

**POST — Body**: `contrato_id`, `monto`, `fecha_pago`, `medio_pago`

---

### Facturas

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/factura`       | Listado |
| POST   | `/factura`       | Crear factura |
| GET    | `/factura/{id}`  | Detalle |
| PUT    | `/factura/{id}`  | Actualizar estado |
| DELETE | `/factura/{id}`  | Eliminar |

**Estados**: `emitida`, `pagada`, `anulada`

---

## Módulo 4 — Inventario (`/api/inventario`)

> Todas las rutas requieren: `Authorization: Bearer {token}`

### Almacenes

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/almacen`       | Listado |
| POST   | `/almacen`       | Crear (código auto-generado ALM-XXXX) |
| GET    | `/almacen/{id}`  | Detalle |
| PUT    | `/almacen/{id}`  | Actualizar |
| DELETE | `/almacen/{id}`  | Eliminar |

**POST — Body**:
```json
{
  "nombre": "Almacén Central",
  "tipo_almacen": "principal",
  "ubicacion": "string (nullable)",
  "stock_minimo": 10,
  "stock_maximo": 1000,
  "alerta_stock": true
}
```

**tipos_almacen**: `principal`, `secundario`, `temporal`, `obra`

---

### Materiales

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/material`       | Listado |
| POST   | `/material`       | Crear (código auto-generado MAT-XXXXX) |
| GET    | `/material/{id}`  | Detalle |
| PUT    | `/material/{id}`  | Actualizar |
| DELETE | `/material/{id}`  | Eliminar |

**POST — Body**: `nombre`, `unidad_medida`

---

### Stock por Almacén

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/almacen-material`       | Listado de stock en almacenes |
| GET    | `/almacen-material/{id}`  | Detalle de registro stock |

---

### Movimientos de Inventario

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/movimiento`       | Historial de movimientos |
| POST   | `/movimiento`       | Registrar movimiento (actualiza stock automáticamente) |
| GET    | `/movimiento/{id}`  | Detalle con materiales |

**POST — Body**:
```json
{
  "tipo": "entrada",
  "origen_movimiento": "compra",
  "almacen_destino_id": 1,
  "proyecto_id": 1,
  "referencia": "OC-00001",
  "detalles": [
    { "material_id": 1, "cantidad": 50 },
    { "material_id": 2, "cantidad": 20 }
  ]
}
```

**tipos**: `entrada`, `salida`, `traslado`, `devolucion`

---

## Módulo 5 — Compras (`/api/compra`)

> Todas las rutas requieren: `Authorization: Bearer {token}`

### Solicitudes de Compra

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/solicitud-compra`       | Listado |
| GET    | `/solicitud-compra/{id}`  | Detalle |

---

### Proveedores

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/proveedor`       | Listado |
| POST   | `/proveedor`       | Registrar |
| GET    | `/proveedor/{id}`  | Detalle |
| PUT    | `/proveedor/{id}`  | Actualizar |
| DELETE | `/proveedor/{id}`  | Desactivar |

**POST — Body**: `razon_social`, `ruc (11 dígitos)`, `nombre_comercial`, `direccion`, `telefono`, `correo`, `pagina_web`, `contacto_nombre`, `contacto_telefono`, `contacto_correo`

---

### Cotizaciones

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/cotizacion`       | Listado |
| POST   | `/cotizacion`       | Crear |
| GET    | `/cotizacion/{id}`  | Detalle |
| PUT    | `/cotizacion/{id}`  | Actualizar |
| DELETE | `/cotizacion/{id}`  | Eliminar |
| GET    | `/cotizacion/{id}/solicitud-compra` | Cotizaciones de una solicitud |

---

### Órdenes de Compra

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/orden-compra`           | Listado |
| POST   | `/orden-compra/{id}`      | Generar desde cotización |
| GET    | `/orden-compra/{id}`      | Detalle |
| PUT    | `/orden-compra/{id}`      | Actualizar |
| DELETE | `/orden-compra/{id}`      | Eliminar |

---

## Módulo 6 — Logística (`/api/logistica`)

> Todas las rutas requieren: `Authorization: Bearer {token}`

### Materiales Pendientes

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/material-pendiente`       | Listado |
| GET    | `/material-pendiente/{id}`  | Detalle |

---

### Traslados

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/traslado`                  | Listado |
| POST   | `/traslado`                  | Crear traslado |
| GET    | `/traslado/{id}`             | Detalle |
| PATCH  | `/traslado/{id}/llegada`     | Confirmar llegada |

**POST — Body**: `soli_mat_pend_id`, `chofer_id`, `almacen_origen_id`, `almacen_destino_id`, `fecha_salida`

---

### Despachos

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/despacho`                    | Listado |
| GET    | `/despacho/{id}`               | Detalle |
| GET    | `/despacho/{id}/solicitud`     | Despachos de una solicitud |
| PATCH  | `/despacho/{id}/entrega`       | Marcar como entregado |

---

## Módulo 7 — Producción (`/api/produccion`)

> Todas las rutas requieren: `Authorization: Bearer {token}`

### Materiales de Proyecto

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| POST   | `/proyecto-material`                  | Asignar material a proyecto |
| GET    | `/proyecto-material/{id}`             | Detalle |
| GET    | `/proyecto-material/proyecto/{id}`    | Materiales de un proyecto |
| DELETE | `/proyecto-material/{id}`             | Eliminar |

---

### Solicitudes de Material desde Producción

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/solicitud-material`       | Listado |
| POST   | `/solicitud-material`       | Crear solicitud |
| GET    | `/solicitud-material/{id}`  | Detalle |
| PUT    | `/solicitud-material/{id}`  | Actualizar |
| DELETE | `/solicitud-material/{id}`  | Eliminar |

---

### Avances de Proyecto

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/proyecto-avance`                  | Listado |
| POST   | `/proyecto-avance`                  | Registrar avance |
| GET    | `/proyecto-avance/{id}`             | Detalle |
| GET    | `/proyecto-avance/{id}/proyecto`    | Avances de un proyecto |
| PUT    | `/proyecto-avance/{id}`             | Actualizar |
| DELETE | `/proyecto-avance/{id}`             | Eliminar |

**POST — Body**: `proyecto_id`, `titulo`, `descripcion`, `fecha_registro`, `porcentaje_avance (0-100)`, `estado`

---

### Incidencias de Proyecto

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/proyecto-incidencia`                  | Listado |
| POST   | `/proyecto-incidencia`                  | Crear |
| GET    | `/proyecto-incidencia/{id}`             | Detalle |
| GET    | `/proyecto-incidencia/{id}/proyecto`    | Incidencias de un proyecto |
| PUT    | `/proyecto-incidencia/{id}`             | Actualizar |
| DELETE | `/proyecto-incidencia/{id}`             | Eliminar |

---

## Módulo 8 — Proyectos (`/api/proyecto`)

> Todas las rutas requieren: `Authorization: Bearer {token}`

### Proyectos

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/`               | Listado |
| GET    | `/{id}`           | Detalle |
| PUT    | `/{id}`           | Actualizar (asignar almacén, supervisor, fechas) |
| DELETE | `/{id}`           | Eliminar |
| POST   | `/{id}/finalizar` | Finalizar proyecto (genera factura automáticamente) |

**PUT — Body**: `almacen_id (nullable)`, `supervisor_id (nullable)`, `fecha_inicio`, `fecha_fin`, `estado`

> **POST /{id}/finalizar**: Cierra el proyecto, calcula el saldo pendiente y genera la factura final con asiento contable automático.

---

### Tareas de Proyecto

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/{proyectoId}/tarea`       | Tareas de un proyecto |
| POST   | `/{proyectoId}/tarea`       | Crear tarea |
| GET    | `/tarea/{id}`               | Detalle |
| PUT    | `/tarea/{id}`               | Actualizar |
| DELETE | `/tarea/{id}`               | Eliminar |

**POST — Body**: `descripcion`, `responsable_id (nullable)`, `fecha_inicio`, `fecha_fin`, `progreso (0-100)`

---

## Módulo 9 — RRHH (`/api/rrhh`)

> Todas las rutas requieren: `Authorization: Bearer {token}`

### Cargos

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/cargos`       | Listado |
| POST   | `/cargos`       | Crear |
| GET    | `/cargos/{id}`  | Detalle |
| PUT    | `/cargos/{id}`  | Actualizar |
| DELETE | `/cargos/{id}`  | Eliminar |

**POST — Body**: `nombre (unique)`, `salario_base`

---

### Empleados

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/empleados`        | Listado general |
| POST   | `/empleados`        | Crear |
| GET    | `/empleados/{id}`   | Detalle |
| PUT    | `/empleados/{id}`   | Actualizar |
| DELETE | `/empleados/{id}`   | Desactivar |
| GET    | `/vendedores`       | Empleados con cargo vendedor |
| GET    | `/supervisores`     | Empleados con cargo supervisor |
| GET    | `/choferes`         | Empleados con cargo chofer |
| GET    | `/tecnicos`         | Empleados con cargo técnico |

**POST — Body**: `cargo_id`, `dni (8 dígitos, unique)`, `nombres`, `apellidos`, `email (unique)`, `telefono`, `direccion`, `fecha_ingreso`

---

### Equipos Operativos

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/equipos-operativos`  | Listado con miembros |
| POST   | `/equipos-operativos`  | Crear equipo y asignar empleados |

**POST — Body**: `nombre`, `proyecto_id (nullable)`, `empleado_ids: [1, 2, 3]`

---

### Asistencia

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/asistencia`  | Historial |
| POST   | `/asistencia`  | Registrar asistencia del equipo |

**POST — Body**:
```json
{
  "equipo_operativo_id": 1,
  "detalles": [
    { "empleado_id": 1, "estado": "presente", "horas_extra": 2 },
    { "empleado_id": 2, "estado": "ausente", "observacion": "Enfermedad" }
  ]
}
```

**estados**: `presente`, `ausente`, `tardanza`, `permiso`

---

### Nómina

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/nomina`              | Listado |
| POST   | `/nomina`              | Crear período de nómina |
| GET    | `/nomina/{id}`         | Detalle |
| POST   | `/nomina/{id}/cerrar`  | Cerrar nómina |
| GET    | `/nomina/{id}/reporte` | Reporte PDF |

---

### Boletas de Pago

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/boleta-pago`       | Listado |
| POST   | `/boleta-pago`       | Generar boleta |
| GET    | `/boleta-pago/{id}`  | Detalle |

---

## Módulo 10 — Contabilidad (`/api/contabilidad`)

> Todas las rutas requieren: `Authorization: Bearer {token}`

### Centros de Costo

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/centros-costo`       | Listado |
| POST   | `/centros-costo`       | Crear |
| GET    | `/centros-costo/{id}`  | Detalle |
| PUT    | `/centros-costo/{id}`  | Actualizar |
| DELETE | `/centros-costo/{id}`  | Eliminar |

---

### Tipos de Transacción

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/tipos-transaccion`       | Listado |
| POST   | `/tipos-transaccion`       | Crear |
| GET    | `/tipos-transaccion/{id}`  | Detalle |
| PUT    | `/tipos-transaccion/{id}`  | Actualizar |
| DELETE | `/tipos-transaccion/{id}`  | Eliminar |

---

### Cuentas Contables

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/cuentas-contables`       | Listado (ordenado por código) |
| POST   | `/cuentas-contables`       | Crear |
| GET    | `/cuentas-contables/{id}`  | Detalle |
| PUT    | `/cuentas-contables/{id}`  | Actualizar |
| DELETE | `/cuentas-contables/{id}`  | Eliminar |

**POST — Body**: `codigo (unique)`, `nombre`, `tipo (activo|pasivo|patrimonio|ingreso|gasto)`, `descripcion`

---

### Transacciones Contables

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/transaccion-contable`       | Listado |
| POST   | `/transaccion-contable`       | Registrar asiento contable (detalles debe/haber) |
| GET    | `/transaccion-contable/{id}`  | Detalle con cuentas |
| PUT    | `/transaccion-contable/{id}`  | Actualizar estado |
| DELETE | `/transaccion-contable/{id}`  | Eliminar |

**POST — Body**:
```json
{
  "transaccion_contable_id": 1,
  "detalles": [
    { "cuenta_contable_id": 1, "debe": 1000.00, "haber": 0 },
    { "cuenta_contable_id": 2, "debe": 0, "haber": 1000.00 }
  ]
}
```

---

## Módulo 11 — KPI (`/api/kpi`)

> Requiere: `Authorization: Bearer {token}`

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET    | `/`  | Dashboard de indicadores del ERP |

---

## Control de Acceso (RBAC)

Usar middleware `role` en rutas que requieran roles específicos:

```php
Route::middleware(['auth:sanctum', 'role:Administrador'])->group(function () {
    // Solo administradores
});

Route::middleware(['auth:sanctum', 'role:Administrador,Supervisor'])->group(function () {
    // Administradores o supervisores
});
```

**Roles del sistema** (definidos en `tbl_rol`):
- `Administrador`
- `Supervisor`
- `Vendedor`
- `Almacenero`
- `Contador`
- `Chofer`
- `Técnico`

---

## Flujos de Negocio

### Flujo de Venta
```
Lead → Cliente → Contrato → Proyecto (auto) → Finalizar Proyecto → Factura (auto)
```

### Flujo de Compra
```
Solicitud Material → Compra → Cotización → Orden Compra → Movimiento Inventario (entrada)
```

### Flujo de Logística
```
SolicitudMaterialPendiente → Traslado → Confirmar Llegada
                           → Despacho → Confirmar Entrega
```

### Flujo de Producción
```
Proyecto → Asignar Materiales → Solicitar Materiales → Registrar Avances → Registrar Incidencias → Finalizar
```

### Flujo de RRHH
```
Cargo → Empleado → Equipo Operativo → Asistencia → Nómina → Boleta de Pago
```

---

## Comandos para ejecutar el proyecto

```bash
# Instalar dependencias
composer install

# Ejecutar migraciones (incluye tabla personal_access_tokens)
php artisan migrate

# Iniciar servidor de desarrollo
composer run dev

# Ejecutar tests
php artisan test
```
