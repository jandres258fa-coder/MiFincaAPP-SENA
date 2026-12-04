# MiFincaAPP — entrega organizada para Visual Studio Code

Proyecto base Laravel 12 + Vue 3 + Inertia + MySQL.

## 1. Abrir en Visual Studio Code
1. Descomprime el ZIP.
2. Abre Visual Studio Code.
3. Selecciona **Archivo > Abrir carpeta**.
4. Abre la carpeta `MiFincaAPP_Completo`.
5. Abre **Terminal > Nueva terminal**.

## 2. Requisitos
- PHP 8.2 o superior y extensiones requeridas por Laravel.
- Composer.
- Node.js LTS y npm.
- MySQL 8.
- Git.

Comprueba:
```powershell
php -v
composer -V
node -v
npm -v
git --version
```

## 3. Instalar
```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
npm install
```
Edita `.env` y configura la base MySQL:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mifincaapp
DB_USERNAME=root
DB_PASSWORD=
```
Crea en MySQL una base de datos llamada `mifincaapp`. Después:
```powershell
php artisan migrate
npm run dev
```
En otra terminal:
```powershell
php artisan serve
```
Abre http://127.0.0.1:8000

## 4. Usuario
Regístrate desde `/registro`. No hay contraseñas de prueba incluidas.

## 5. Git y GitHub
Si esta carpeta no tiene `.git`, inicia tu repositorio:
```powershell
git init
git add .
git commit -m "Entrega inicial MiFincaAPP"
```
Crea un repositorio vacío en GitHub y copia su URL:
```powershell
git branch -M main
git remote add origin URL_DE_TU_REPOSITORIO
git push -u origin main
```
No publiques `.env`, contraseñas ni datos reales.

## 6. Pruebas y compilación
```powershell
php artisan test
npm run build
```
Ejecuta las pruebas solo con una base de datos de pruebas, nunca con información real.

## 7. Qué contiene
- Registro e inicio/cierre de sesión.
- Panel inicial.
- Crear, listar y actualizar fincas.
- Asignación de usuarios a fincas.
- Registro/listado de potreros.
- Registro de animales y movimientos con validaciones básicas.
- Estructura de historial de movimientos.
- Componentes Vue e interfaz adaptable.
- Configuración de Composer corregida y carpeta duplicada/fragmentos eliminados.

## 8. Estado real frente a las nueve tareas del manual M02
Este ZIP es una base de trabajo organizada y mejorada, pero **no se debe presentar como las nueve tareas aprobadas** sin completar la integración y ejecutar las pruebas del manual.

| Tarea | Alcance del manual | Estado en este ZIP |
|---|---|---|
| FIN-01 | Un usuario puede pertenecer a varias fincas | Base de relación disponible; falta validar roles y membresías activas completas |
| FIN-02 | Cada persona ve solo sus fincas | Filtros básicos; requiere pruebas negativas completas en index/show/update |
| FIN-03 | Municipio correcto y responsable | Formulario básico; falta catálogo DIVIPOLA y validación territorial completa |
| FIN-04 | Editar/cerrar sin borrar historia | Edición básica; falta baja lógica auditada |
| POT-01 | Potreros y conteo real | Registro básico; falta contrato completo de estados/capacidad nullable |
| POT-02 | Traslado e historial | Acción básica; falta consolidar servicio único y modelo histórico del manual |
| POT-03 | Dos usuarios no ocupan el último cupo | Bloqueo transaccional básico; requiere prueba de concurrencia real en MySQL |
| FIN-05 | Cambiar finca activa sin fuga de datos | Selector de finca y revalidación pendientes |
| FIN-06 | Revisar relaciones y auditoría | Migraciones iniciales; falta diccionario ER, rollback y pruebas de actualización MySQL |

**Importante:** El manual M02 indica coordinación entre D1, D2, D3, D4, D5 y líder. Esta entrega organiza el proyecto D2 y no inventa módulos completos de usuarios, sanidad y finanzas que no estaban en el ZIP recibido. Deben integrarse con los responsables del equipo y aprobarse en Pull Request.

## 9. Próximo paso recomendado
Abre la carpeta en VS Code y ejecuta primero `composer install`, luego `npm install`, después `php artisan migrate` y finalmente `npm run build`. Si aparece un error, copia el texto exacto o envía una captura.
