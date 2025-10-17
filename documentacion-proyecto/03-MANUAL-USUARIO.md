
Hola esta es la guia de manual de usuario para el uso de la aplicacion

 Para Clientes

### Registro en el Sistema

#### Acceder a la Página de Registro

1. Abra su navegador web
2. Ingrese a: http://localhost:3000/register
3. Verá un formulario de registro

#### Completar el Formulario

Complete los siguientes campos:

**Nombre Completo**
- Ingrese su nombre y apellido
- Ejemplo: Juan Pérez

**Correo Electrónico**
- Debe ser un email válido
- Será su usuario para iniciar sesión
- Ejemplo: juan.perez@email.com

**Contraseña**
- Mínimo 8 caracteres
- Se recomienda usar letras, números y símbolos
- Ejemplo: MiContraseña123

**Confirmar Contraseña**
- Debe ser idéntica a la contraseña anterior

#### Finalizar Registro

1. Haga clic en el botón "Registrarse"
2. Si todo es correcto, será redirigido automáticamente
3. Ya puede iniciar sesión con sus credenciales

### Iniciar Sesión

#### Acceder al Login

1. Vaya a: http://localhost:3000/login
2. Verá el formulario de inicio de sesión

#### Ingresar Credenciales

1. Ingrese su correo electrónico
2. Ingrese su contraseña
3. Haga clic en "Iniciar Sesión"

#### Después del Login

- Si es cliente: Será redirigido a su dashboard personal
- Si es administrador: Será redirigido al panel de administración

### Dashboard del Cliente

#### Visualizar su Información

Al ingresar verá:

**Información Personal**
- Su nombre completo
- Su correo electrónico

**Estado del Contrato**
- Si tiene un contrato, verá sus detalles
- Si no tiene contrato, verá un mensaje indicándolo

#### Solicitar un Contrato

Si aún no tiene contrato:

1. Haga clic en el botón "Solicitar Contrato"
2. Aparecerá una ventana de confirmación
3. Lea la información sobre el proceso
4. Haga clic en "Crear Contrato"
5. Su contrato será creado automáticamente

**Información Importante:**
- Solo puede tener un contrato activo
- El número de contrato se genera automáticamente
- La fecha de inicio es la fecha actual
- El administrador asignará su servicio

#### Ver Detalles del Contrato

Una vez que tiene un contrato, verá:

**Número de Contrato**
- Código único de identificación
- Ejemplo: CT2927697D

**Fecha de Inicio**
- Día en que se creó el contrato

**Estado del Contrato**
- Activo: Contrato vigente
- Inactivo: Contrato pausado
- Suspendido: Contrato suspendido temporalmente
- Cancelado: Contrato terminado

#### Ver Detalles del Servicio

Si el administrador ya asignó un servicio, verá:

**Plan Contratado**
- Nombre del plan (Básico, Familiar o Premium)

**Velocidad de Internet**
- Megabits por segundo contratados
- Ejemplo: 100 Mbps

**Precio Mensual**
- Costo del servicio
- Ejemplo: 25 dólares

**Código de Servicio**
- Identificador único del servicio

**Estado del Servicio**
- Activo: Puede usar el servicio normalmente
- Suspendido: Servicio temporalmente deshabilitado

#### Servicio Suspendido

Si su servicio aparece como suspendido:

1. Verá un mensaje de advertencia en color rojo
2. El precio también aparecerá en rojo
3. Debe contactar con soporte para resolver el problema
4. Generalmente se debe a falta de pago

#### Cerrar Sesión

Para salir del sistema:

1. Haga clic en el botón "Cerrar Sesión"
2. Será redirigido a la página de login
3. Sus datos están seguros

## Para Administradores

### Acceso al Panel de Administración

#### Iniciar Sesión como Admin

1. Vaya a: http://localhost:3000/login
2. Ingrese las credenciales de administrador:
   - Email: admin@telecomplus.com
   - Contraseña: admin123
3. Será redirigido al panel de administración

### Dashboard Administrativo

#### Visualizar Estadísticas

En la parte superior verá cuatro tarjetas con:

**Clientes Registrados**
- Número total de clientes con contratos
- Solo cuenta clientes que tienen al menos un contrato

**Contratos Totales**
- Cantidad total de contratos en el sistema

**Servicios Activos**
- Número de servicios creados

**Contratos Activos**
- Contratos con estado "activo"

#### Planes Disponibles

En el lateral izquierdo verá los tres planes:

**Plan Básico**
- 25 dólares mensuales
- 100 Mbps de internet
- TV Básica

**Plan Familiar**
- 40 dólares mensuales
- 250 Mbps de internet
- TV Premium

**Plan Premium**
- 50 dólares mensuales
- 500 Mbps de internet
- TV Premium Plus

### Buscar Contratos

#### Usar el Buscador

1. Localice la sección "Buscar Contrato"
2. Ingrese el número de contrato en el campo de búsqueda
3. Ejemplo: CT2927697D
4. Haga clic en "Buscar"

#### Resultados de la Búsqueda

Si el contrato existe, verá:
- Nombre del cliente
- Email del cliente
- Número de contrato
- Fecha de inicio
- Estado del contrato
- Detalles del servicio (si tiene)

Si no existe:
- Mensaje indicando que no se encontró el contrato

#### Limpiar Búsqueda

Para realizar una nueva búsqueda:
1. Haga clic en el botón "Limpiar"
2. El formulario se reiniciará

### Gestionar Clientes

#### Ver Lista de Clientes

En la sección "Clientes" verá:
- Nombre de cada cliente
- Email de cada cliente
- Estado del contrato
- Información del servicio

**Nota:** Solo aparecen clientes que tienen contratos

#### Información del Cliente

Para cada cliente puede ver:

**Datos Personales**
- Nombre completo
- Correo electrónico

**Contrato**
- Número de contrato
- Estado (con indicador de color)
- Fecha de inicio

**Servicio**
- Plan contratado
- Velocidad
- Precio
- Código de servicio
- Estado del servicio

#### Cambiar Estado del Contrato

Para activar o desactivar un contrato:

1. Localice el cliente en la lista
2. Haga clic en el badge de estado del contrato
3. El estado cambiará automáticamente
4. Verde: Activo
5. Gris: Inactivo

#### Eliminar Contrato

Para eliminar un contrato:

1. Solo puede eliminar contratos SIN servicios
2. Haga clic en el botón "Eliminar Contrato"
3. Confirme la acción en el diálogo
4. El contrato será eliminado permanentemente

**Advertencia:** Esta acción no se puede deshacer

#### Agregar Servicio a un Contrato

Si un contrato no tiene servicio:

1. Verá el mensaje "Sin servicio asignado"
2. Haga clic en "Agregar Servicio"
3. Seleccione el plan deseado
4. Los precios y velocidades se actualizan automáticamente
5. Haga clic en "Crear Servicio"

### Gestionar Servicios

#### Ver Todos los Servicios

En la sección "Todos los Servicios" verá:
- Lista completa de servicios activos
- Información del cliente asociado
- Detalles del plan
- Estado del servicio

#### Editar un Servicio

Para cambiar el plan de un servicio:

1. Localice el servicio en la lista
2. Haga clic en el botón "Editar"
3. Seleccione el nuevo plan
4. Revise el precio y velocidad
5. Haga clic en "Actualizar Servicio"

#### Suspender o Activar Servicio

Para cambiar el estado de un servicio:

1. Localice el servicio
2. Haga clic en el botón "Suspender" o "Activar"
3. El cambio es inmediato
4. El cliente verá el cambio en su dashboard

**Uso común:** Suspender por falta de pago

#### Eliminar un Servicio

Para eliminar un servicio:

1. Haga clic en el botón "Eliminar"
2. Confirme la acción
3. El servicio será eliminado permanentemente

**Advertencia:** Esta acción no se puede deshacer

### Cerrar Sesión

Para salir del panel:

1. Haga clic en "Salir" en la esquina superior derecha
2. Será redirigido al login

## Consejos y Mejores Prácticas

### Para Clientes

- Guarde su número de contrato en un lugar seguro
- Revise regularmente el estado de su servicio
- Contacte a soporte si ve su servicio suspendido
- No comparta sus credenciales de acceso

### Para Administradores

- Verifique los datos antes de crear servicios
- Use la búsqueda para encontrar contratos rápidamente
- Suspenda servicios en lugar de eliminarlos cuando sea posible
- Mantenga actualizada la información de contacto de los clientes
- Revise las estadísticas regularmente

## Preguntas Frecuentes

**¿Puedo tener más de un contrato?**
No, el sistema permite un máximo de un contrato por cliente.

**¿Puedo cambiar mi plan?**
Debe contactar al administrador para cambiar su plan.

**¿Qué significa "servicio suspendido"?**
Significa que temporalmente no puede usar el servicio. Contacte a soporte.

**¿Cómo recupero mi contraseña?**
Actualmente debe contactar al administrador para restablecer su contraseña.

**¿Puedo cancelar mi contrato?**
Debe contactar al administrador para procesar la cancelación.

---

Fecha de creación: Octubre 2025
Versión del documento: 1.0
