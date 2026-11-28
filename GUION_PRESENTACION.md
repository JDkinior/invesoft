# 📋 Guion de Presentación - Invesoft

## **Duración: 10-15 minutos | Audiencia: Profesor**

---

## 1️⃣ INTRODUCCIÓN (1 minuto)

> "Buenos [días/tardes] profesor. Le presento **Invesoft**, un sistema de control de inventarios que desarrollé con Laravel y Blade PHP. Este sistema permite gestionar inventario, realizar compras y auditar todas las operaciones de manera segura."

**Tecnologías utilizadas:**
- **Backend:** Laravel 12 (PHP 8.2)
- **Base de datos:** MySQL/SQLite
- **Frontend:** Plantillas Blade, JavaScript
- **Seguridad:** Autenticación y sistema de roles

---

## 2️⃣ ESTRUCTURA Y FLUJO DE LA APLICACIÓN (2 minutos)

### **A. Acceso al Sistema**
> "Lo primero que hace un usuario es acceder al sistema. Tenemos dos opciones: inicio de sesión o registro."

**Muestra:**
- Pantalla de inicio de sesión (`/login`)
- Pantalla de Registro (`/register`)

**Características:**
- ✅ Registro de nuevos usuarios
- ✅ Validación de correo único
- ✅ Verificación de correo electrónico antes de acceder
- ✅ Reenvío del correo de verificación

---

### **B. Panel - Panel principal**
> "Una vez autenticado, el usuario accede al panel principal. Este es el corazón de la aplicación."

**Muestra:** `/`

**Elementos principales:**
- 📊 **Estadísticas clave:**
  - Total de productos en inventario
  - Órdenes de compra pendientes
  - Movimientos recientes
  - Información general de la empresa

- 🔍 **Datos personalizados** según el rol del usuario

---

## 3️⃣ MÓDULOS PRINCIPALES (8-10 minutos)

### **📦 MÓDULO 1: GESTIÓN DE INVENTARIO**
*Acceso: Todos los usuarios autenticados*

> "El módulo de inventario es donde gestionamos todos los productos de la empresa."

**Rutas:**
- `GET /inventory` - **Listar productos**
- `POST /inventory` - **Crear nuevo producto**
- `GET /inventory/{id}` - **Ver detalles del producto**
- `PUT /inventory/{id}` - **Editar producto**
- `DELETE /inventory/{id}` - **Eliminar producto**

**Funcionalidades:**
1. **Listar Productos** (`/inventory`)
   - Tabla con todos los productos
   - Filtros por categoría
   - Búsqueda por nombre
   - Stock disponible de cada producto
   - Acciones: Ver, Editar, Eliminar

2. **Crear Producto** (`/inventory/create`)
   - Formulario con campos:
     - ✍️ Nombre del producto
     - 📝 Descripción
     - 💰 Precio unitario
     - 📊 Stock inicial
     - 🏷️ Categoría
   - Validación de datos
   - Confirmación de creación

3. **Ver Detalles** (`/inventory/{id}`)
   - Información completa del producto
   - Historial de movimientos
   - Stock actual
   - Categoría asignada

4. **Editar Producto** (`/inventory/{id}/edit`)
   - Modificar cualquier aspecto del producto
   - Actualiza automáticamente el historial

5. **Eliminar Producto**
   - Confirmación antes de eliminar
   - Genera registro en auditoría

---

### **🛒 MÓDULO 2: ÓRDENES DE COMPRA (PROCUREMENT)**
*Acceso: Todos los usuarios autenticados*

> "Las órdenes de compra permiten hacer seguimiento a las compras que realiza la empresa."

**Rutas:**
- `GET /procurement` - **Listar órdenes**
- `POST /procurement` - **Crear orden**
- `GET /procurement/{id}/edit` - **Editar orden**
- `PUT /procurement/{id}` - **Actualizar orden**
- `POST /procurement/{id}/mark-received` - **Marcar como recibida**
- `POST /procurement/{id}/cancel` - **Cancelar orden**

**Funcionalidades:**

1. **Listar Órdenes de Compra** (`/procurement`)
   - Tabla de órdenes con estado
   - Estados: Pendiente, Recibida, Cancelada
   - Filtros por estado
   - Búsqueda por número de orden

2. **Crear Orden** (`/procurement/create`)
   - Seleccionar proveedor
   - Añadir productos a la orden
   - Cantidad y precio por unidad
   - Calcular total automático
   - Guardar como borrador

3. **Editar Orden** (`/procurement/{id}/edit`)
   - Modificar detalles antes de confirmar
   - Ajustar cantidades
   - Cambiar proveedor

4. **Marcar como Recibida** (`/procurement/{id}/mark-received`)
   - Confirma que llegó la compra
   - Actualiza automáticamente el inventario
   - Genera movimiento de entrada

5. **Cancelar Orden** (`/procurement/{id}/cancel`)
   - Cancela la compra si es necesario
   - Registra la razón
   - Se mantiene en historial

---

### **👥 MÓDULO 3: GESTIÓN DE USUARIOS** *(Solo administrador)*
*Acceso: Administrador de Empresa*

> "Solo los administradores pueden gestionar otros usuarios del sistema. Aquí controlamos quién tiene acceso y qué puede hacer."

**Rutas:**
- `GET /users` - **Listar usuarios**
- `POST /users` - **Crear usuario**
- `GET /users/{id}/edit` - **Editar usuario**
- `PUT /users/{id}` - **Actualizar usuario**
- `DELETE /users/{id}` - **Eliminar usuario**

**Funcionalidades:**

1. **Listar Usuarios** (`/users`)
   - Tabla de todos los usuarios de la empresa
   - Nombre, correo, rol
   - Estado (activo/inactivo)

2. **Crear Usuario** (`/users/create`)
   - Formulario para nuevo usuario
   - Asignar rol (Administrador o usuario regular)
   - Correo y credenciales iniciales
   - Se envía invitación por correo

3. **Editar Usuario** (`/users/{id}/edit`)
   - Cambiar rol
   - Desactivar usuario
   - Cambiar información personal

4. **Eliminar Usuario**
   - Solo admin puede eliminar
   - Confirmación requerida

---

### **📋 MÓDULO 4: AUDITORÍA** *(Solo administrador)*
*Acceso: Administrador de Empresa*

> "La auditoría registra TODAS las acciones que se realizan en el sistema. Esto es crítico para la seguridad y el control."

**Rutas:**
- `GET /audits` - **Ver registros de auditoría**
- `GET /audits/export` - **Exportar auditoría (CSV/Excel)**

**Funcionalidades:**

1. **Ver registros** (`/audits`)
   - Tabla con todos los cambios
   - Información registrada:
     - 👤 Quién hizo el cambio (usuario)
     - ⏰ Cuándo lo hizo (fecha y hora)
     - 📝 Qué hizo (acción)
     - 📦 Qué objeto modificó
     - 🔍 Valores antes y después
   - Filtros por usuario, fecha, tipo de acción
   - Búsqueda

2. **Exportar Auditoría** (`/audits/export`)
   - Descarga en formato CSV o Excel
   - Contiene todos los registros
   - Útil para informes y cumplimiento normativo

---

### **📊 MÓDULO 5: ANALÍTICA** *(Solo administrador)*
*Acceso: Administrador de Empresa*

> "Las analíticas proporcionan insights sobre el rendimiento del inventario y las compras."

**Rutas:**
- `GET /analytics` - **Ver analíticas**

**Potencial:**
- 📈 Gráficos de movimiento de inventario
- 💰 Análisis de gastos en compras
- 🎯 Productos más movidos
- ⚠️ Alertas de bajo stock

---

## 4️⃣ SISTEMA DE SEGURIDAD (2 minutos)

> "La seguridad es fundamental en cualquier sistema empresarial. Implementamos varias capas de protección:"

### **🔐 Autenticación**
- ✅ Sistema de login seguro
- ✅ Verificación de email obligatoria
- ✅ Sesiones protegidas

### **🛡️ Autorización (Roles)**
- ✅ **Administrador de empresa**: Acceso total, gestión de usuarios, auditoría
- ✅ **Usuario Regular**: Gestión de inventario y órdenes de compra

### **📝 Auditoría**
- ✅ Cada acción se registra con:
  - Usuario que la realizó
  - Fecha y hora exacta
  - Tipo de operación
  - Cambios efectuados

### **Middleware de Protección**
- ✅ Verificación de autenticación en rutas protegidas
- ✅ Verificación de rol en rutas administrativas
- ✅ Protección contra acceso no autorizado

---

## 5️⃣ FLUJO DE UN CASO DE USO COMPLETO (3 minutos)

> "Permítame mostrar un caso de uso completo: Una compra de inventario"

### **Escenario: Comprar nuevos productos y actualizar inventario**

**Paso 1: El usuario accede al sistema**
- Inicio de sesión con usuario y contraseña

**Paso 2: Crea una orden de compra**
- Va a `/procurement/create`
- Selecciona proveedor
- Añade productos: 10 unidades de "Widget A"
- Establece precio unitario
- Guarda la orden (Estado: Pendiente)

**Paso 3: La orden se registra en auditoría**
- Se crea automáticamente un registro:
  - Quién: Usuario actual
  - Qué: Creación de orden de compra
  - Cuándo: Fecha/hora actual
  - Detalles: Número de orden, productos

**Paso 4: El producto llega**
- Usuario marca la orden como "Recibida"
- Sistema automáticamente:
  - Suma 10 unidades al inventario del "Widget A"
  - Registra un movimiento de entrada
  - Crea un nuevo log de auditoría

**Paso 5: Administrador revisa la auditoría**
- Accede a `/audits`
- Puede ver todo lo que pasó
- Puede exportar para informes

---

## 6️⃣ VENTAJAS DEL SISTEMA (1 minuto)

> "Este sistema proporciona varios beneficios:"

✨ **Para los usuarios operativos:**
- Interface intuitiva y fácil de usar
- Gestión centralizada del inventario
- Seguimiento claro de órdenes de compra

✨ **Para los administradores:**
- Control total sobre usuarios y permisos
- Auditoría completa de todas las operaciones
- Datos para toma de decisiones

✨ **Para la seguridad:**
- Registro de quién hace qué y cuándo
- Prevención de accesos no autorizados
- Cumplimiento normativo

---

## 7️⃣ TECNOLOGÍAS Y BUENAS PRÁCTICAS (1 minuto)

> "El sistema está construido siguiendo mejores prácticas:"

🏗️ **Arquitectura:**
- MVC (Model-View-Controller)
- Separación de responsabilidades
- Controladores limpios

🔧 **Base de datos:**
- Modelos Eloquent ORM
- Migraciones para control de versión
- Relaciones bien definidas

🧪 **Calidad:**
- Validación de datos en backend
- Manejo de errores
- Registros del sistema

---

## 8️⃣ CONCLUSIÓN (30 segundos)

> "En resumen, hemos desarrollado **Invesoft**, un sistema completo de control de inventarios que es:
> - ✅ **Seguro**: Con autenticación, autorización y auditoría
> - ✅ **Funcional**: Cubre todos los procesos de gestión de inventario
> - ✅ **Escalable**: Listo para crecer y añadir nuevas funcionalidades
> - ✅ **Profesional**: Construido con Laravel y mejores prácticas
