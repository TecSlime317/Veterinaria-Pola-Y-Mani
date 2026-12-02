# Veterinaria Pola y Maní - VeterinariaCRUD

Sistema web CRUD para administrar los **dueños**, **mascotas** y **citas** de una veterinaria. La aplicación usa una interfaz HTML/CSS y PHP con acceso a una base de datos MySQL o MariaDB.

## Funcionalidades

- Administración de dueños: registrar, consultar, actualizar y eliminar.
- Administración de mascotas: registrar, consultar, actualizar y eliminar.
- Administración de citas: agendar, consultar, actualizar y eliminar.
- Consulta del detalle de un dueño con sus mascotas y citas asociadas.
- Validación de datos en formularios y consultas de base de datos.
- Diseño adaptable con tablas desplazables en pantallas pequeñas.
- Separación de vistas HTML, lógica PHP, estilos CSS e imágenes.

## Tecnologías

- HTML5 y CSS3
- JavaScript con `fetch`
- PHP 8
- MySQL
- MySQLi

## Requisitos

- PHP 8.0 o superior
- Extensión `mysqli` habilitada en PHP
- MySQL 8 o MariaDB 10.4 o superior
- Servidor web como Apache
- Navegador web moderno

## Instalación (Desde Github)

### 1. Clonar el repositorio

```bash
git clone https://github.com/TecSlime317/Veterinaria-Pola-Y-Mani.git
cd Veterinaria-Pola-Y-Mani
```

### 2. Colocar el proyecto en el servidor

Coloca la carpeta del proyecto dentro del directorio público del servidor web, por ejemplo:

```text
/XAMPP/htdocs/Veterinaria-Pola-Y-Mani 
```

### 3. Crear la base de datos

Importa el archivo de respaldo:

```text
bd/veterinaria_pola_y_mani.sql
```

Desde phpMyAdmin puedes seleccionar **Importar**

### 4. Configurar la conexión

El proyecto incluye `php/conexionejemplo.php` como plantilla y `.gitignore` excluye `php/conexion.php`, donde debe mantenerse la configuración local.

Copia la plantilla con el nombre usado por los módulos, osea, cambia de conexionejemplo.php a conexion.php

Edita `php/conexion.php` y cambia los valores de `_host`, `_user`, `_pass` y `_db` según tu entorno:

```php
private $_host = "localhost";
private $_user = "TU_USUARIO";
private $_pass = "TU_CONTRASENA";
private $_db = "veterinaria_pola_y_mani";
```

No subas a Git usuarios, contraseñas ni archivos de configuración local reales. Usa credenciales con los permisos mínimos necesarios.

### 5. Ejecutar el proyecto con Apache

Inicia Apache y permite que PHP y MySQLi estén habilitados:

```bash
sudo systemctl start apache2
sudo systemctl enable apache2
sudo systemctl status apache2
```

O, si usas XAMPP, solo inicia Apache y MySQL

Luego abre el proyecto en el navegador:

```text
http://localhost/Veterinaria-Pola-Y-Mani/index.html
```

## Instalacion (Desde ZIP)

### 1. Descargar y extraer el proyecto

Descarga el archivo ZIP desde GitHub y descomprímelo. Puedes extraerlo manualmente o usar:

```bash
unzip Veterinaria-Pola-Y-Mani.zip
```

La carpeta extraída debe llamarse `Veterinaria-Pola-Y-Mani` o tener un nombre definido por ti.

### 2. Colocar el proyecto en Apache

Copia la carpeta extraída dentro del directorio público de Apache:

```bash
sudo cp -r Veterinaria-Pola-Y-Mani /var/www/html/
```

También puedes colocarla manualmente dentro de `htdocs` si utilizas XAMPP.

### 3. Crear la base de datos

Importa el archivo ubicado en:

```text
bd/veterinaria_pola_y_mani.sql
```

Desde phpMyAdmin, selecciona **Importar** y carga el archivo SQL.

### 4. Configurar la conexión

Copia la plantilla de conexionejemplo.php a un nuevo archivo llamado conexion.php:

Edita `php/conexion.php` y ajusta los datos de conexión:

```php
private $_host = "localhost";
private $_user = "TU_USUARIO";
private $_pass = "TU_CONTRASENA";
private $_db = "veterinaria_pola_y_mani";
```

### 5. Iniciar Apache y abrir el proyecto

```bash
sudo systemctl start apache2
sudo systemctl enable apache2
```

Si usas XAMPP, solo inicia Apache y MySQL

Abre en el navegador:

```text
http://localhost/Veterinaria-Pola-Y-Mani/index.html
```

## Uso

En la pantalla principal puedes entrar a:

- **Dueños:** listado, registro, consulta, edición y eliminación.
- **Mascotas:** listado, registro, consulta, edición y eliminación.
- **Citas:** listado, registro, consulta, edición y eliminación.

Las citas deben relacionarse con un dueño y una mascota existente. Al crear una cita, el formulario filtra las mascotas disponibles según el dueño seleccionado.

## Estructura del proyecto

```text
VeterinariaCRUD/
├── bd/
│   └── veterinaria_pola_y_mani.sql
├── css/
│   └── index.css
├── html/
│   ├── dueño/
│   ├── mascota/
│   └── cita/
├── img/
├── php/
│   ├── conexion.php
│   ├── conexionejemplo.php
│   ├── dueño/
│   ├── mascota/
│   └── cita/
└── index.html
```

- `html/` contiene las páginas y formularios de la interfaz.
- `php/` contiene la conexión, consultas y operaciones CRUD.
- `bd/` contiene el respaldo de la base de datos.
- `css/index.css` contiene los estilos compartidos.
- `img/` contiene las imágenes usadas por la portada.

## Esquema principal

### `dueno`

- `ID_Dueno`
- `Nombre`
- `Apellidos`
- `Edad`
- `Telefono`
- `CorreoElectronico`
- `Direccion`
- `Ciudad`
- `FechaDeInscripcion`

### `mascota`

- `ID_Mascota`
- `ID_Dueno`
- `Nombre`
- `Genero`
- `Especie`
- `Raza`
- `Peso`
- `FechaDeNacimiento`
- `Estado`

### `cita`

- `ID_Cita`
- `ID_Mascota`
- `ID_Dueno`
- `Fecha`
- `Hora`
- `Estado`

Las tablas incluyen llaves foráneas que relacionan cada mascota con un dueño y cada cita con una mascota y un dueño.

## Comprobación rápida

1. Abre `index.html` desde un servidor PHP.
2. Importa la base de datos.
3. Configura `php/conexion.php`.
4. Registra un dueño.
5. Registra una mascota asociada a ese dueño.
6. Agenda una cita seleccionando el dueño y su mascota.

## Colaboradores

- Jesus Alexander Peñaloza Vega [Alprox9](https://github.com/Alprox9)
- Marco Antonio Alejandro Beltran Ceja [awa123691](https://github.com/awa123691)
- Diego Alejandro Carballo Esquibel [diegoCar09](https://github.com/diegoCar09)
- Diego Alejandro Salorio Sanchez [Soul DV](https://github.com/SoulDV)
- Gael Antonio Raygoza Garcia [tecslime](https://github.com/TecSlime317)
- David Emiliano Carrizosa Manriquez [TheEmiNet612](https://github.com/TheEmiNet612)