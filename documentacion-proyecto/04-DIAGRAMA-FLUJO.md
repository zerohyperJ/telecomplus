# Diagramas de Flujo del Sistema

## Flujo de Registro e Inicio de Sesión

```
INICIO
  |
  v
¿Usuario registrado?
  |
  +-- NO --> Ir a Registro
  |            |
  |            v
  |         Completar formulario
  |            |
  |            v
  |         Validar datos
  |            |
  |            v
  |         Crear cuenta
  |            |
  |            v
  |         Redirigir a Login
  |            |
  +-- SI ------+
               |
               v
          Ingresar credenciales
               |
               v
          Validar credenciales
               |
               v
          ¿Credenciales válidas?
               |
               +-- NO --> Mostrar error
               |            |
               |            v
               |         Reintentar
               |
               +-- SI --> Generar token JWT
                          |
                          v
                     ¿Rol del usuario?
                          |
                          +-- Cliente --> Dashboard Cliente
                          |
                          +-- Admin --> Panel Administración
```

## Flujo del Cliente

```
CLIENTE INICIA SESIÓN
         |
         v
    Dashboard Cliente
         |
         v
    ¿Tiene contrato?
         |
         +-- NO --> Mostrar botón "Solicitar Contrato"
         |            |
         |            v
         |         Click en botón
         |            |
         |            v
         |         Confirmar solicitud
         |            |
         |            v
         |         Crear contrato
         |            |
         |            v
         |         Generar número único
         |            |
         |            v
         |         Asignar fecha actual
         |            |
         |            v
         |         Guardar en base de datos
         |            |
         +-- SI ------+
                      |
                      v
                 Mostrar contrato
                      |
                      v
                 ¿Tiene servicio?
                      |
                      +-- NO --> Mostrar "Esperando asignación"
                      |
                      +-- SI --> Mostrar detalles del servicio
                                    |
                                    v
                                Ver plan contratado
                                    |
                                    v
                                Ver velocidad
                                    |
                                    v
                                Ver precio
                                    |
                                    v
                                Ver estado
                                    |
                                    v
                                ¿Estado suspendido?
                                    |
                                    +-- SI --> Mostrar alerta
                                    |
                                    +-- NO --> Servicio normal
```

## Flujo del Administrador

```
ADMIN INICIA SESIÓN
         |
         v
    Panel Administración
         |
         v
    Ver estadísticas
         |
         v
    ¿Qué acción realizar?
         |
         +-- Buscar contrato
         |      |
         |      v
         |   Ingresar número
         |      |
         |      v
         |   Buscar en BD
         |      |
         |      v
         |   ¿Encontrado?
         |      |
         |      +-- SI --> Mostrar detalles
         |      |
         |      +-- NO --> Mostrar error
         |
         +-- Ver clientes
         |      |
         |      v
         |   Listar clientes con contratos
         |      |
         |      v
         |   Mostrar información
         |
         +-- Gestionar contrato
         |      |
         |      v
         |   Seleccionar contrato
         |      |
         |      v
         |   ¿Qué hacer?
         |      |
         |      +-- Cambiar estado
         |      |      |
         |      |      v
         |      |   Actualizar estado
         |      |
         |      +-- Eliminar
         |             |
         |             v
         |          ¿Tiene servicios?
         |             |
         |             +-- SI --> Mostrar error
         |             |
         |             +-- NO --> Eliminar contrato
         |
         +-- Gestionar servicio
                |
                v
             ¿Qué hacer?
                |
                +-- Crear servicio
                |      |
                |      v
                |   Seleccionar contrato
                |      |
                |      v
                |   ¿Ya tiene servicio?
                |      |
                |      +-- SI --> Mostrar error
                |      |
                |      +-- NO --> Continuar
                |             |
                |             v
                |          Seleccionar plan
                |             |
                |             v
                |          Generar código
                |             |
                |             v
                |          Guardar servicio
                |
                +-- Editar servicio
                |      |
                |      v
                |   Seleccionar nuevo plan
                |      |
                |      v
                |   Actualizar datos
                |
                +-- Cambiar estado
                |      |
                |      v
                |   Activar o Suspender
                |      |
                |      v
                |   Actualizar estado
                |
                +-- Eliminar servicio
                       |
                       v
                    Confirmar
                       |
                       v
                    Eliminar
```

## Flujo de Creación de Servicio

```
ADMIN DECIDE CREAR SERVICIO
         |
         v
    Seleccionar cliente
         |
         v
    Ver contratos del cliente
         |
         v
    ¿Contrato tiene servicio?
         |
         +-- SI --> Mostrar error
         |            |
         |            v
         |         "Ya tiene servicio"
         |            |
         |            v
         |         Cancelar operación
         |
         +-- NO --> Continuar
                      |
                      v
                 Abrir formulario
                      |
                      v
                 Seleccionar plan
                      |
                      +-- Básico
                      |     |
                      |     v
                      |  Precio: 25
                      |  Velocidad: 100
                      |
                      +-- Familiar
                      |     |
                      |     v
                      |  Precio: 40
                      |  Velocidad: 250
                      |
                      +-- Premium
                            |
                            v
                         Precio: 50
                         Velocidad: 500
                            |
                            v
                      Confirmar creación
                            |
                            v
                      Generar código único
                            |
                            v
                      Guardar en base de datos
                            |
                            v
                      Mostrar confirmación
                            |
                            v
                      Actualizar lista
```

## Flujo de Búsqueda de Contrato

```
ADMIN BUSCA CONTRATO
         |
         v
    Ingresar número de contrato
         |
         v
    Click en "Buscar"
         |
         v
    Enviar petición al servidor
         |
         v
    Buscar en base de datos
         |
         v
    ¿Contrato encontrado?
         |
         +-- NO --> Mostrar mensaje
         |            |
         |            v
         |         "No se encontró"
         |            |
         |            v
         |         Permitir nueva búsqueda
         |
         +-- SI --> Obtener datos completos
                      |
                      v
                   Obtener cliente
                      |
                      v
                   Obtener servicios
                      |
                      v
                   Mostrar información
                      |
                      v
                   Mostrar:
                   - Nombre cliente
                   - Email cliente
                   - Número contrato
                   - Fecha inicio
                   - Estado contrato
                   - Detalles servicio
```

## Flujo de Suspensión de Servicio

```
ADMIN SUSPENDE SERVICIO
         |
         v
    Localizar servicio en lista
         |
         v
    Click en botón "Suspender"
         |
         v
    Enviar petición al servidor
         |
         v
    Actualizar estado en BD
         |
         v
    Estado: "suspended"
         |
         v
    Respuesta exitosa
         |
         v
    Actualizar interfaz admin
         |
         v
    Botón cambia a "Activar"
         |
         v
    Color cambia a amarillo
         |
         v
    CLIENTE VE EL CAMBIO
         |
         v
    Cliente recarga dashboard
         |
         v
    Servicio aparece suspendido
         |
         v
    Fondo rojo
         |
         v
    Mensaje de advertencia
         |
         v
    Precio en rojo
```

## Flujo de Autenticación API

```
CLIENTE HACE PETICIÓN
         |
         v
    Incluir token en header
         |
         v
    Authorization: Bearer {token}
         |
         v
    Servidor recibe petición
         |
         v
    Extraer token del header
         |
         v
    ¿Token presente?
         |
         +-- NO --> Retornar 401
         |            |
         |            v
         |         "Unauthorized"
         |
         +-- SI --> Validar token
                      |
                      v
                   ¿Token válido?
                      |
                      +-- NO --> Retornar 401
                      |            |
                      |            v
                      |         "Token inválido"
                      |
                      +-- SI --> Decodificar token
                                    |
                                    v
                                Obtener usuario
                                    |
                                    v
                                Verificar rol
                                    |
                                    v
                                ¿Tiene permisos?
                                    |
                                    +-- NO --> Retornar 403
                                    |            |
                                    |            v
                                    |         "Forbidden"
                                    |
                                    +-- SI --> Procesar petición
                                                  |
                                                  v
                                              Retornar datos
```

---

Fecha de creación: Octubre 2025
Versión del documento: 1.0
