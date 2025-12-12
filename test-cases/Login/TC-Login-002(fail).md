# CP-001 - Login Incorrecto
## Suite: Usuarios
### Objetivo  
Validar que un usuario No registrado No puede iniciar sesión.

### Precondiciones  
- Usuario Juan_Perez no se encuentra creado en la base de datos.

### Pasos  
1. Acceder a index.php  
2. Ingresar usuario: Juan_Perez  
3. Ingresar contraseña: JP1234  
4. Presionar "Ingresar"

### Resultado Esperado  
El sistema muestra al usuario la leyenda "Credendenciales incorrectas".

### Resultado Obtenido  
FAIL

### Evidencia  
Se adjunta captura en /test-evidence/login/nok.png

========