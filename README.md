# TecnoStock
### Tu inventario, en orden

Sistema web de inventario desarrollado por Scarlet Alarcón.
Permite administrar productos tecnológicos y registrar sus
entradas y salidas de stock.

## Funcionalidades

- Inicio y cierre de sesión.
- Registro de productos con categoría, precio y existencias.
- Búsqueda por nombre, código o categoría.
- Edición de los datos de productos.
- Desactivación de productos sin borrar su historial.
- Registro de entradas y salidas con actualización del stock.
- Validación de stock disponible antes de realizar una salida.
- Alerta cuando el stock actual es menor al mínimo.
- Historial con fecha, producto, cantidad y usuario responsable.

## Tecnologías

- HTML5 y CSS.
- Bootstrap 5.
- JavaScript para validaciones en el navegador.
- PHP con PDO y validaciones en el servidor.
- MySQL 8.
- Git y GitHub para el control de versiones.

## Base de datos

El sistema utiliza cuatro tablas:

- categoria: clasifica los productos.
- producto: almacena sus datos, existencias y estado.
- usuario: contiene las cuentas de acceso.
- movimiento: registra las entradas y salidas de productos.

Cada producto pertenece a una categoría. Cada movimiento
está asociado a un producto y a un usuario.

## Reglas principales

- El código de cada producto debe ser único.
- Los precios y las existencias no pueden ser negativos.
- La cantidad de un movimiento debe ser un entero positivo.
- No se permiten salidas superiores al stock disponible.
- Las entradas aumentan el stock y las salidas lo disminuyen.
- Los productos se desactivan para conservar su historial.
- Las contraseñas se almacenan mediante hash.

## Instalación

1. Instalar PHP 8 con PDO para MySQL, Apache y MySQL 8.
   Se puede utilizar XAMPP para Apache y PHP.
2. Copiar la carpeta tecnostock dentro de htdocs.
3. Importar el archivo tecnostock.sql en MySQL 8.
4. Copiar conexion_ejemplo.php como conexion.php.
5. Configurar en conexion.php los datos de conexión
   correspondientes al equipo.
6. Iniciar Apache y el servicio de MySQL utilizado.
7. Abrir http://localhost/tecnostock/ en el navegador.

El archivo conexion.php se excluye del repositorio porque
contiene la configuración local de acceso a la base de datos.

Bootstrap se carga desde un CDN, por lo que necesita
conexión a internet.

## Uso

Iniciar sesión con una cuenta previamente registrada.
Desde el listado se pueden buscar, registrar, editar y
desactivar productos, además de acceder al formulario
de movimientos y consultar el historial.

## Cuenta de demostración

- Correo: admin@tecnostock.cl
- Contraseña: TecnoStock2026!

Cuenta de prueba para la evaluación del proyecto.
No corresponde a credenciales de una cuenta personal.

## Verificación del respaldo

Se probó la restauración del respaldo en una base separada
llamada tecnostock_prueba.

La consulta posterior confirmó:
- 3 categorías.
- 3 productos.
- 1 usuario.
- 2 movimientos.

El archivo de instalación es tecnostock.sql.
tecnostock_prueba.sql se utilizó únicamente para comprobar
la restauración.
