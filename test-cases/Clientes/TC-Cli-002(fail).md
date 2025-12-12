# TC-Cli-0032- Registrar cliente incorrectamente
## Suite: Clientes
### Objetivo 
Validar que el sistema NO permite registrar un cliente con campo RUT sin formato obligatorio.

Precondiciones

Usuario no existe ne la base de datos.

### Pasos 
1. Seleccionar “Registrar Cliente”.
2. Completar todos los campos (Nombre, RUT con valor aaaaaa, Dirección ,Teléfono ).
3. Presionar “Registrar”.

### Resultado Esperado 
El sistema NO debe registra el cliente, ya que formato de rut no coincide, falta establecer reglas de negocio.

### Resultado Obtenido  
FAIL, se debe realizar mejora al código, debe restringir el campo rut al cumplimiento de formato rut.

### Evidencia 
Se adjunta captura en /test-evidence/Clientes/RCLI_FAIL.png

======