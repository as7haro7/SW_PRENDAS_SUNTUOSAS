// ...existing code...
# SW Prendas Suntuosas

UMSA - Informática | Univ: Erick Fernando Poma Condori

## Descripción
Sistema web para la gestión automatizada de inventarios. Controla el flujo de mercancía y actualiza el stock en tiempo real mediante el registro de Compras (entradas) y Ventas (salidas).

## Tecnologías
- Lenguaje: PHP (Arquitectura MVC)  
- Base de datos: MySQL  
- Frontend: HTML, CSS, JavaScript

## Módulos / Características
- Seguridad: Login y roles (Admin / Vendedor)  
- Gestión: Clientes, Proveedores, Prendas  
- Operaciones: Compras y Ventas con actualización automática de stock

## Instalación rápida (Linux)
1. Copiar el proyecto al servidor web:
   - mv /ruta/al/proyecto /var/www/html/sw_prendas_suntuosas
2. Configurar conexión a la base de datos:
   - Editar el archivo de configuración (por ejemplo config/database.php o config.php) con las credenciales MySQL.
3. Importar la base de datos:
   - mysql -u USUARIO -p NOMBRE_BASE < ruta/al/archivo.sql
4. Asegurar permisos (si aplica):
   - sudo chown -R www-data:www-data /var/www/html/sw_prendas_suntuosas
   - sudo chmod -R 755 /var/www/html/sw_prendas_suntuosas

## Uso / Credenciales de prueba
- admin / 000  
- vendedor1 / 0000

## Estructura sugerida
- app/      (controladores, modelos, vistas)  
- public/   (entrada pública, assets)  
- config/   (configuración de DB y app)  
- database/ (script SQL, migraciones, seeders)  

## Contribuir
- Abrir un issue o enviar un pull request con cambios claros y pruebas.

## Licencia
Indicar la licencia del proyecto (por ejemplo MIT) o dejar "Todos los derechos reservados" según corresponda.