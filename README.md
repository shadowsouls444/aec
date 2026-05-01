### Instrucciones para correr en el back el servidor

## 1. PREPARAR LA BASE DE DATOS
1. Abre MySQL (puede ser MySQL Workbench o consola).
2. Ejecuta el siguiente Script en MySQL:

```sql
CREATE DATABASE aec;
USE aec;

CREATE TABLE contactos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    apellido VARCHAR(100),
    email VARCHAR(150)
);

CREATE TABLE telefonos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(20),
    contacto_id INT NULL,
    FOREIGN KEY (contacto_id) REFERENCES contactos(id)
    ON DELETE SET NULL
);

INSERT INTO contactos (nombre, apellido, email) VALUES
('Juan', 'Perez', 'juan@mail.com'),
('María', 'Gomez', 'maria@mail.com'),
('Carlos', 'Rodriguez', 'carlos@mail.com'),
('Ana', 'Martinez', 'ana@mail.com'),
('Luis', 'Fernandez', 'luis@mail.com');

INSERT INTO telefonos (numero, contacto_id) VALUES
('3001234567', 1),
('3019876543', 1),
('3105551111', 2),
('3207778888', 3),
('3159990000', 4);
```

## 2. CONFIGURACION DEL BACKEND
1. Clonar o copiar el proyecto dentro de: **C:\xampp\htdocs\AEC**
2. Iniciar servicios en XAMPP:
- Apache
- MySQL

### HACER PRUEBAS DE LA API
Se utilizo Postman para realizar las pruebas de los endpoints.

# ENDPOINTS

1. Crear contacto
**METHOD:** POST  
**URL:** http://localhost/AEC/index.php/contactos  
**Body (JSON):**
```json
{
  "nombre": "Carlos",
  "apellido": "Omi344",
  "email": "carlos@mail.com"
}
```

2. Obtener todos los contactos
**METHOD:** GET  
**URL:** http://localhost/AEC/index.php/contactos

3. Actualizar contacto
**METHOD:** PUT  
**URL:** http://localhost/AEC/index.php/contactos/{id}  
**Body (JSON):**
```json
{
  "nombre": "Carlos",
  "apellido": "Omi344",
  "email": "carlos@mail.com"
}
```

4. Eliminar un contacto
**METHOD:** DELETE  
**URL:** http://localhost/AEC/index.php/contactos

5. Asignar telefono a un contacto.
**NOTA**: `{id}` corresponde al ID del contacto.
**METHOD:** POST 
**URL:** http://localhost/AEC/index.php/contactos/{id}/telefonos
**Body (JSON):**
```json
{
  "numero": "3001234567"
}
```